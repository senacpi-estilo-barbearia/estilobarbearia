<?php

require_once __DIR__ . '/../formato_data.php';

/**
 * Listener de notificações para o ciclo de vida do agendamento.
 *
 * Grava uma notificação na conta do cliente. A chave única
 * (evento_id, usuario_id, tipo) garante idempotência quando o evento é
 * reprocessado pelo worker.
 */
class NotificacaoAgendamentoListener
{
    private PDO $pdo;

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
     * @param array<string, mixed> $evento
     */
    public function handle(array $evento): void
    {
        $payload = json_decode((string) ($evento['payload'] ?? ''), true);
        if (!is_array($payload)) {
            throw new RuntimeException('Payload do evento de agendamento inválido.');
        }

        $usuarioId = (int) ($payload['usuario_id'] ?? 0);
        if ($usuarioId < 1) {
            throw new RuntimeException('Evento sem usuário de destino.');
        }

        $notificacao = $this->montar((string) $evento['tipo'], $payload);
        if ($notificacao === null) {
            return;
        }

        $stmt = $this->pdo->prepare(
            "INSERT INTO notificacoes
                (usuario_id, evento_id, tipo, titulo, mensagem, link)
             VALUES
                (:usuario_id, :evento_id, :tipo, :titulo, :mensagem, :link)
             ON DUPLICATE KEY UPDATE id = id"
        );
        $stmt->execute([
            ':usuario_id' => $usuarioId,
            ':evento_id' => (int) $evento['id'],
            ':tipo' => $notificacao['tipo'],
            ':titulo' => $notificacao['titulo'],
            ':mensagem' => $notificacao['mensagem'],
            ':link' => $notificacao['link'],
        ]);
    }

    /**
     * @param array<string, mixed> $payload
     * @return array{tipo: string, titulo: string, mensagem: string, link: string}|null
     */
    private function montar(string $tipoEvento, array $payload): ?array
    {
        $servico = (string) ($payload['servico'] ?? 'serviço');
        $profissional = (string) ($payload['profissional'] ?? 'profissional');
        $data = (string) ($payload['data'] ?? '');
        $hora = (string) ($payload['hora'] ?? '');
        $quando = trim(FormatoData::dataBr($data) . ($hora !== '' ? ' às ' . FormatoData::hora($hora) : ''));

        return match ($tipoEvento) {
            'agendamento.criado' => [
                'tipo' => 'agendamento_confirmado',
                'titulo' => 'Agendamento confirmado',
                'mensagem' => sprintf(
                    'Seu %s com %s foi confirmado para %s.',
                    $servico,
                    $profissional,
                    $quando
                ),
                'link' => 'meusAgendamentos.php',
            ],
            'agendamento.cancelado' => [
                'tipo' => 'agendamento_cancelado',
                'titulo' => 'Agendamento cancelado',
                'mensagem' => sprintf(
                    'O %s com %s em %s foi cancelado.',
                    $servico,
                    $profissional,
                    $quando
                ),
                'link' => 'meusAgendamentos.php',
            ],
            'agendamento.concluido' => [
                'tipo' => 'agendamento_concluido',
                'titulo' => 'Atendimento concluído',
                'mensagem' => sprintf(
                    'Seu %s com %s foi concluído. Obrigado pela visita!',
                    $servico,
                    $profissional
                ),
                'link' => 'agendamento.php',
            ],
            default => null,
        };
    }
}
