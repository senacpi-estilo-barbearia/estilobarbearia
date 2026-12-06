<?php

require_once __DIR__ . '/../config/connection.database.php';
require_once __DIR__ . '/listeners/notificacao_agendamento_listener.php';

/**
 * Processa os eventos gravados no outbox.
 *
 * Pode ser chamado logo após a operação de negócio (processamento imediato,
 * best-effort) ou pelo worker de linha de comando, que reprocessa pendências.
 * Cada listener tem seu próprio registro de processamento, o que torna a
 * execução idempotente.
 */
class EventDispatcher
{
    private const LISTENERS = [
        'agendamento.criado' => [NotificacaoAgendamentoListener::class],
        'agendamento.cancelado' => [NotificacaoAgendamentoListener::class],
        'agendamento.concluido' => [NotificacaoAgendamentoListener::class],
    ];

    private PDO $pdo;
    private int $maxTentativas = 5;

    public function __construct(?PDO $pdo = null)
    {
        if ($pdo !== null) {
            $this->pdo = $pdo;
            return;
        }

        global $pdo;
        $this->pdo = $pdo;
    }

    /**
     * Processa os eventos pendentes ou que falharam e já podem ser tentados.
     * Devolve a quantidade de eventos processados com sucesso.
     */
    public function processarPendentes(int $limite = 50): int
    {
        $this->recuperarProcessamentosTravados();

        $limite = max(1, min(500, $limite));
        $stmt = $this->pdo->query(
            "SELECT id
             FROM eventos
             WHERE status IN ('pendente', 'falhou')
               AND disponivel_em <= NOW()
             ORDER BY id
             LIMIT $limite"
        );

        return $this->processarIds($stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    /**
     * Processa os eventos pendentes de um agregado. Usado logo após a
     * operação de negócio, para a notificação aparecer na hora.
     */
    public function processarPorAgregado(string $agregadoTipo, int $agregadoId, int $limite = 20): int
    {
        if ($agregadoId < 1) {
            return 0;
        }

        $limite = max(1, min(100, $limite));
        $stmt = $this->pdo->prepare(
            "SELECT id
             FROM eventos
             WHERE status IN ('pendente', 'falhou')
               AND disponivel_em <= NOW()
               AND agregado_tipo = :agregado_tipo
               AND agregado_id = :agregado_id
             ORDER BY id
             LIMIT $limite"
        );
        $stmt->execute([
            ':agregado_tipo' => $agregadoTipo,
            ':agregado_id' => $agregadoId,
        ]);

        return $this->processarIds($stmt->fetchAll(PDO::FETCH_COLUMN));
    }

    /**
     * Reserva e processa um único evento. Devolve false quando ele não estava
     * disponível (já processado ou reservado por outro processo).
     */
    public function processarEvento(int $eventoId): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE eventos
             SET status = 'processando'
             WHERE id = :id
               AND status IN ('pendente', 'falhou')
               AND disponivel_em <= NOW()"
        );
        $stmt->execute([':id' => $eventoId]);
        if ($stmt->rowCount() < 1) {
            return false;
        }

        $evento = $this->buscarEvento($eventoId);
        if (!$evento) {
            return false;
        }

        try {
            foreach ($this->listenersPara((string) $evento['tipo']) as $classe) {
                if ($this->jaProcessado($eventoId, $classe)) {
                    continue;
                }

                try {
                    $this->executar($classe, $evento);
                } catch (Throwable $e) {
                    $this->registrarProcessamento($eventoId, $classe, 'falhou', $e->getMessage());
                    throw $e;
                }

                $this->registrarProcessamento($eventoId, $classe, 'processado', null);
            }

            $this->concluir($eventoId);
            return true;
        } catch (Throwable $e) {
            $this->falhar($evento, $e);
            throw $e;
        }
    }

    /**
     * @param array<int, int|string> $ids
     */
    private function processarIds(array $ids): int
    {
        $processados = 0;
        foreach ($ids as $id) {
            try {
                if ($this->processarEvento((int) $id)) {
                    $processados++;
                }
            } catch (Throwable $e) {
                // O erro já foi registrado no evento; o worker tenta de novo depois.
            }
        }

        return $processados;
    }

    /**
     * @return array<string, mixed>|false
     */
    private function buscarEvento(int $eventoId): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM eventos WHERE id = :id");
        $stmt->execute([':id' => $eventoId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * @return array<int, string>
     */
    private function listenersPara(string $tipo): array
    {
        return self::LISTENERS[$tipo] ?? [];
    }

    private function jaProcessado(int $eventoId, string $classe): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT 1
             FROM evento_processamentos
             WHERE evento_id = :evento_id
               AND listener = :listener
               AND status = 'processado'
             LIMIT 1"
        );
        $stmt->execute([
            ':evento_id' => $eventoId,
            ':listener' => $classe,
        ]);

        return (bool) $stmt->fetchColumn();
    }

    /**
     * @param array<string, mixed> $evento
     */
    private function executar(string $classe, array $evento): void
    {
        if (!class_exists($classe)) {
            throw new RuntimeException('Listener não encontrado: ' . $classe);
        }

        $listener = new $classe($this->pdo);
        if (!method_exists($listener, 'handle')) {
            throw new RuntimeException('Listener sem o método handle: ' . $classe);
        }

        $listener->handle($evento);
    }

    private function registrarProcessamento(
        int $eventoId,
        string $classe,
        string $status,
        ?string $erro
    ): void {
        $stmt = $this->pdo->prepare(
            "INSERT INTO evento_processamentos
                (evento_id, listener, status, tentativas, erro, processado_em)
             VALUES
                (:evento_id, :listener, :status, 1, :erro, :processado_em)
             ON DUPLICATE KEY UPDATE
                status = VALUES(status),
                tentativas = tentativas + 1,
                erro = VALUES(erro),
                processado_em = VALUES(processado_em)"
        );
        $stmt->execute([
            ':evento_id' => $eventoId,
            ':listener' => $classe,
            ':status' => $status,
            ':erro' => $erro === null ? null : substr($erro, 0, 1000),
            ':processado_em' => $status === 'processado' ? date('Y-m-d H:i:s') : null,
        ]);
    }

    private function concluir(int $eventoId): void
    {
        $stmt = $this->pdo->prepare(
            "UPDATE eventos
             SET status = 'processado', processado_em = NOW(), ultimo_erro = NULL
             WHERE id = :id"
        );
        $stmt->execute([':id' => $eventoId]);
    }

    /**
     * @param array<string, mixed> $evento
     */
    private function falhar(array $evento, Throwable $erro): void
    {
        $tentativas = (int) ($evento['tentativas'] ?? 0) + 1;
        $status = $tentativas >= $this->maxTentativas ? 'esgotado' : 'falhou';
        $espera = min(3600, 30 * (2 ** max(0, $tentativas - 1)));

        $stmt = $this->pdo->prepare(
            "UPDATE eventos
             SET status = :status,
                 tentativas = :tentativas,
                 ultimo_erro = :erro,
                 disponivel_em = :disponivel_em
             WHERE id = :id"
        );
        $stmt->execute([
            ':status' => $status,
            ':tentativas' => $tentativas,
            ':erro' => substr($erro->getMessage(), 0, 1000),
            ':disponivel_em' => date('Y-m-d H:i:s', time() + $espera),
            ':id' => (int) $evento['id'],
        ]);
    }

    /**
     * Devolve para a fila eventos que estavam em processamento e ficaram
     * travados (por exemplo, o processo morreu no meio).
     */
    private function recuperarProcessamentosTravados(): void
    {
        $this->pdo->exec(
            "UPDATE eventos
             SET status = 'falhou',
                 ultimo_erro = COALESCE(ultimo_erro, 'Processamento interrompido.'),
                 disponivel_em = NOW()
             WHERE status = 'processando'
               AND atualizado_em < DATE_SUB(NOW(), INTERVAL 15 MINUTE)"
        );
    }
}
