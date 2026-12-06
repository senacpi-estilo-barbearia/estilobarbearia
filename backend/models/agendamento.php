<?php

require_once __DIR__ . '/../config/connection.database.php';
require_once __DIR__ . '/../services/event_bus.php';

class Agendamento
{
    private PDO $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    /**
     * Retorna o ID do usuário visitante (cadastro opcional).
     * Cria um visitante padrão no banco se ainda não existir.
     */
    public function obterUsuarioVisitante(): int
    {
        $email = 'visitante@estilobarbearia.local';

        $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($usuario) {
            return (int) $usuario['id'];
        }

        $stmt = $this->pdo->prepare(
            "INSERT IGNORE INTO usuarios (nome_completo, email, senha_hash, tipo)
             VALUES (:nome, :email, :senha, 'cliente')"
        );
        $stmt->execute([
            ':nome' => 'Visitante',
            ':email' => $email,
            ':senha' => password_hash(bin2hex(random_bytes(32)), PASSWORD_DEFAULT),
        ]);

        $stmt = $this->pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
        $stmt->execute([':email' => $email]);
        return (int) $stmt->fetchColumn();
    }

    public function listarServicos(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM servicos WHERE ativo = 1 ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarProfissionais(?int $servicoId = null): array
    {
        if ($servicoId !== null) {
            $stmt = $this->pdo->prepare(
                "SELECT p.*
                 FROM profissionais p
                 JOIN profissional_servicos ps ON ps.profissional_id = p.id
                 WHERE p.ativo = 1 AND ps.servico_id = :servico_id
                 ORDER BY p.id"
            );
            $stmt->execute([':servico_id' => $servicoId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        $stmt = $this->pdo->query("SELECT * FROM profissionais WHERE ativo = 1 ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarServico(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM servicos WHERE id = :id AND ativo = 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarProfissional(int $id, ?int $servicoId = null): array|false
    {
        $sql = "SELECT p.* FROM profissionais p WHERE p.id = :id AND p.ativo = 1";
        $params = [':id' => $id];
        if ($servicoId !== null) {
            $sql .= " AND EXISTS (
                SELECT 1 FROM profissional_servicos ps
                WHERE ps.profissional_id = p.id AND ps.servico_id = :servico_id
            )";
            $params[':servico_id'] = $servicoId;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function horariosDisponiveis(int $profissionalId, string $data, int $duracao): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.hora_agendamento, s.duracao_minutos
             FROM agendamentos a
             JOIN servicos s ON s.id = a.servico_id
             WHERE a.profissional_id = :profissional_id
               AND a.data_agendamento = :data
               AND a.status = 'confirmado'"
        );
        $stmt->execute([
            ':profissional_id' => $profissionalId,
            ':data' => $data
        ]);

        $ocupados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $horarios = [];

        for ($hora = 9; $hora < 19; $hora++) {
            foreach ([0, 30] as $minuto) {
                $horario = sprintf('%02d:%02d', $hora, $minuto);
                $inicio = strtotime("$data $horario");
                $fim = $inicio + ($duracao * 60);
                $disponivel = $inicio > time();
                $fimDia = strtotime("$data 19:00");

                if ($fim > $fimDia) {
                    $disponivel = false;
                }

                foreach ($ocupados as $ocupado) {
                    $inicioOcupado = strtotime("$data {$ocupado['hora_agendamento']}");
                    $duracaoOcupada = (int) $ocupado['duracao_minutos'] * 60;
                    if ($inicio < $inicioOcupado + $duracaoOcupada && $fim > $inicioOcupado) {
                        $disponivel = false;
                    }
                }

                $horarios[] = ['hora' => $horario, 'disponivel' => $disponivel];
            }
        }

        return $horarios;
    }

    public function criar(int $usuarioId, int $servicoId, int $profissionalId, string $data, string $hora): int
    {
        $servico = $this->buscarServico($servicoId);
        if (!$servico) {
            throw new InvalidArgumentException('Serviço inválido.');
        }
        $profissional = $this->buscarProfissional($profissionalId, $servicoId);
        if (!$profissional) {
            throw new InvalidArgumentException('O profissional não realiza este serviço.');
        }

        $dataHora = DateTime::createFromFormat('Y-m-d H:i', "$data $hora");
        if (!$dataHora || $dataHora->format('Y-m-d H:i') !== "$data $hora") {
            throw new InvalidArgumentException('Data ou horário inválido.');
        }
        if ($dataHora->getTimestamp() <= time()) {
            throw new InvalidArgumentException('Escolha uma data e horário futuros.');
        }
        if (
            (int) $dataHora->format('N') > 5 ||
            $dataHora->format('H:i') < '09:00' ||
            $dataHora->format('H:i') >= '19:00' ||
            (int) $dataHora->format('i') % 30 !== 0
        ) {
            throw new InvalidArgumentException('Escolha um horário disponível em um dia útil.');
        }
        $fimAtendimento = (clone $dataHora)->modify("+{$servico['duracao_minutos']} minutes");
        if ($fimAtendimento > new DateTime("$data 19:00")) {
            throw new InvalidArgumentException('O serviço precisa terminar até as 19:00.');
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                "SELECT id
                 FROM profissionais
                 WHERE id = :id AND ativo = 1
                 FOR UPDATE"
            );
            $stmt->execute([':id' => $profissionalId]);
            if (!$stmt->fetchColumn()) {
                throw new InvalidArgumentException('Profissional inválido.');
            }

            $fim = (clone $dataHora)->modify("+{$servico['duracao_minutos']} minutes");
            $stmt = $this->pdo->prepare(
                "SELECT a.hora_agendamento, s.duracao_minutos
                 FROM agendamentos a
                 JOIN servicos s ON s.id = a.servico_id
                 WHERE a.profissional_id = :profissional_id
                   AND a.data_agendamento = :data
                   AND a.status = 'confirmado'"
            );
            $stmt->execute([
                ':profissional_id' => $profissionalId,
                ':data' => $data
            ]);

            $ocupados = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($ocupados as $ocupado) {
                $ocupadoInicio = DateTime::createFromFormat('Y-m-d H:i:s', "$data {$ocupado['hora_agendamento']}");
                if (!$ocupadoInicio) {
                    continue;
                }
                $ocupadoFim = (clone $ocupadoInicio)->modify("+{$ocupado['duracao_minutos']} minutes");
                if ($dataHora < $ocupadoFim && $fim > $ocupadoInicio) {
                    throw new RuntimeException('Este horário acabou de ser reservado.');
                }
            }

            $stmt = $this->pdo->prepare(
                "INSERT INTO agendamentos
                 (usuario_id, servico_id, profissional_id, data_agendamento, hora_agendamento)
                 VALUES (:usuario_id, :servico_id, :profissional_id, :data, :hora)"
            );
            $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':servico_id' => $servicoId,
                ':profissional_id' => $profissionalId,
                ':data' => $data,
                ':hora' => $hora
            ]);
            $id = (int) $this->pdo->lastInsertId();

            // Outbox: o evento nasce na mesma transação do agendamento.
            $this->publicarEvento('agendamento.criado', [
                'id' => $id,
                'usuario_id' => $usuarioId,
                'servico_nome' => (string) $servico['nome'],
                'profissional_nome' => (string) $profissional['nome'],
                'data_agendamento' => $data,
                'hora_agendamento' => $hora,
                'status' => 'confirmado',
                'duracao_minutos' => (int) $servico['duracao_minutos'],
            ], 'criado');

            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function listarUsuario(int $usuarioId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.*, s.nome AS servico, s.preco, s.duracao_minutos,
                    p.nome AS profissional
             FROM agendamentos a
             JOIN servicos s ON s.id = a.servico_id
             JOIN profissionais p ON p.id = a.profissional_id
             WHERE a.usuario_id = :usuario_id
             ORDER BY a.data_agendamento DESC, a.hora_agendamento DESC"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarPorId(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.id, a.usuario_id, a.servico_id, a.profissional_id,
                    a.data_agendamento, a.hora_agendamento, a.status,
                    s.nome AS servico_nome, s.preco AS servico_preco, s.duracao_minutos,
                    p.nome AS profissional_nome, p.especialidade AS profissional_especialidade
             FROM agendamentos a
             JOIN servicos s ON s.id = a.servico_id
             JOIN profissionais p ON p.id = a.profissional_id
             WHERE a.id = :id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function cancelar(int $id, int $usuarioId): bool
    {
        $this->pdo->beginTransaction();
        try {
            $agendamento = $this->buscarParaEvento(
                'a.id = :id AND a.usuario_id = :usuario_id AND a.status = \'confirmado\'',
                [':id' => $id, ':usuario_id' => $usuarioId]
            );
            if (!$agendamento) {
                $this->pdo->commit();
                return false;
            }

            $stmt = $this->pdo->prepare(
                "UPDATE agendamentos
                 SET status = 'cancelado'
                 WHERE id = :id AND usuario_id = :usuario_id AND status = 'confirmado'"
            );
            $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);
            if ($stmt->rowCount() < 1) {
                $this->pdo->commit();
                return false;
            }

            $agendamento['status'] = 'cancelado';
            $this->publicarEvento('agendamento.cancelado', $agendamento, 'cancelado');

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function listarParaAdmin(array $filtros = []): array
    {
        $where = [];
        $params = [];

        if (!empty($filtros['status'])) {
            $where[] = 'a.status = :status';
            $params[':status'] = $filtros['status'];
        }
        if (!empty($filtros['data'])) {
            $where[] = 'a.data_agendamento = :data';
            $params[':data'] = $filtros['data'];
        }
        if (!empty($filtros['profissional_id'])) {
            $where[] = 'a.profissional_id = :profissional_id';
            $params[':profissional_id'] = (int) $filtros['profissional_id'];
        }

        $sql = "SELECT a.id, a.data_agendamento, a.hora_agendamento, a.status,
                       u.nome_completo AS cliente, u.telefone,
                       s.nome AS servico, s.preco, s.duracao_minutos,
                       p.nome AS profissional
                FROM agendamentos a
                JOIN usuarios u ON u.id = a.usuario_id
                JOIN servicos s ON s.id = a.servico_id
                JOIN profissionais p ON p.id = a.profissional_id";
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY a.data_agendamento DESC, a.hora_agendamento DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function atualizarStatusAdmin(int $id, string $status): bool
    {
        if (!in_array($status, ['cancelado', 'concluido'], true)) {
            throw new InvalidArgumentException('Status de agendamento inválido.');
        }

        $this->pdo->beginTransaction();
        try {
            $agendamento = $this->buscarParaEvento(
                'a.id = :id AND a.status = \'confirmado\'',
                [':id' => $id]
            );
            if (!$agendamento) {
                $this->pdo->commit();
                return false;
            }

            $sql = "UPDATE agendamentos
                    SET status = :status
                    WHERE id = :id AND status = 'confirmado'";
            if ($status === 'concluido') {
                $sql .= " AND TIMESTAMP(data_agendamento, hora_agendamento) <= NOW()";
            }

            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':status' => $status, ':id' => $id]);
            if ($stmt->rowCount() < 1) {
                $this->pdo->commit();
                return false;
            }

            $agendamento['status'] = $status;
            $this->publicarEvento(
                $status === 'concluido' ? 'agendamento.concluido' : 'agendamento.cancelado',
                $agendamento,
                $status
            );

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function listarPorProfissionalEData(int $profissionalId, string $data): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.id, a.data_agendamento, a.hora_agendamento, a.status,
                    u.nome_completo AS cliente, s.nome AS servico, s.duracao_minutos
             FROM agendamentos a
             JOIN usuarios u ON u.id = a.usuario_id
             JOIN servicos s ON s.id = a.servico_id
             WHERE a.profissional_id = :profissional_id
               AND a.data_agendamento = :data
               AND a.status = 'confirmado'
             ORDER BY a.hora_agendamento"
        );
        $stmt->execute([':profissional_id' => $profissionalId, ':data' => $data]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cancelarPorProfissional(int $id, int $profissionalId): bool
    {
        $this->pdo->beginTransaction();
        try {
            $agendamento = $this->buscarParaEvento(
                'a.id = :id AND a.profissional_id = :profissional_id AND a.status = \'confirmado\'',
                [':id' => $id, ':profissional_id' => $profissionalId]
            );
            if (!$agendamento) {
                $this->pdo->commit();
                return false;
            }

            $stmt = $this->pdo->prepare(
                "UPDATE agendamentos
                 SET status = 'cancelado'
                 WHERE id = :id
                   AND profissional_id = :profissional_id
                   AND status = 'confirmado'"
            );
            $stmt->execute([':id' => $id, ':profissional_id' => $profissionalId]);
            if ($stmt->rowCount() < 1) {
                $this->pdo->commit();
                return false;
            }

            $agendamento['status'] = 'cancelado';
            $this->publicarEvento('agendamento.cancelado', $agendamento, 'cancelado');

            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    /**
     * Busca o agendamento com os dados necessários para montar o evento,
     * travando a linha até o fim da transação.
     *
     * @param array<string, mixed> $parametros
     * @return array<string, mixed>|false
     */
    private function buscarParaEvento(string $condicao, array $parametros): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.id, a.usuario_id, a.data_agendamento, a.hora_agendamento, a.status,
                    s.nome AS servico_nome, s.duracao_minutos,
                    p.nome AS profissional_nome
             FROM agendamentos a
             JOIN servicos s ON s.id = a.servico_id
             JOIN profissionais p ON p.id = a.profissional_id
             WHERE $condicao
             FOR UPDATE"
        );
        $stmt->execute($parametros);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /**
     * Grava o evento no outbox. Deve ser chamado dentro da transação que
     * alterou o agendamento.
     *
     * @param array<string, mixed> $agendamento
     */
    private function publicarEvento(string $tipo, array $agendamento, string $sufixo): void
    {
        $id = (int) $agendamento['id'];

        (new EventBus($this->pdo))->registrar(
            $tipo,
            'agendamento',
            $id,
            [
                'agendamento_id' => $id,
                'usuario_id' => (int) $agendamento['usuario_id'],
                'servico' => (string) $agendamento['servico_nome'],
                'profissional' => (string) $agendamento['profissional_nome'],
                'data' => (string) $agendamento['data_agendamento'],
                'hora' => substr((string) $agendamento['hora_agendamento'], 0, 5),
                'status' => (string) $agendamento['status'],
                'duracao_minutos' => isset($agendamento['duracao_minutos'])
                    ? (int) $agendamento['duracao_minutos']
                    : null,
            ],
            'agendamento:' . $id . ':' . $sufixo
        );
    }

    public function contarConfirmadosHoje(): int
    {
        $stmt = $this->pdo->query(
            "SELECT COUNT(*) FROM agendamentos
             WHERE status = 'confirmado' AND data_agendamento = CURRENT_DATE()"
        );
        return (int) $stmt->fetchColumn();
    }
}
