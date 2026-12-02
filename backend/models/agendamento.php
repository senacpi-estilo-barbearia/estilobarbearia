<?php

require_once __DIR__ . '/../config/connection.database.php';

class Agendamento
{
    private PDO $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function listarServicos(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM servicos WHERE ativo = 1 ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarProfissionais(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM profissionais WHERE ativo = 1 ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarServico(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM servicos WHERE id = :id AND ativo = 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarProfissional(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM profissionais WHERE id = :id AND ativo = 1");
        $stmt->execute([':id' => $id]);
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

    public function cancelar(int $id, int $usuarioId): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE agendamentos
             SET status = 'cancelado'
             WHERE id = :id AND usuario_id = :usuario_id AND status = 'confirmado'"
        );
        $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);
        return $stmt->rowCount() > 0;
    }
}
