<?php

require_once __DIR__ . '/../config/connection.database.php';

class Fidelidade
{
    private PDO $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function listarPlanos(): array
    {
        $stmt = $this->pdo->query(
            "SELECT * FROM planos WHERE ativo = 1 ORDER BY nivel"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function planoDoUsuario(int $usuarioId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.*, cp.iniciado_em
             FROM cliente_planos cp
             JOIN planos p ON p.id = cp.plano_id
             WHERE cp.usuario_id = :usuario_id
             LIMIT 1"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        $plano = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($plano) {
            return $plano;
        }

        $bronze = $this->buscarPlanoPorNome('Bronze');
        if ($bronze) {
            $this->alterarPlano($usuarioId, (int) $bronze['id'], false);
            return $this->planoDoUsuario($usuarioId);
        }
        return [];
    }

    public function buscarPlano(int $planoId): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM planos WHERE id = :id AND ativo = 1");
        $stmt->execute([':id' => $planoId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarPlanoPorNome(string $nome): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM planos WHERE nome = :nome AND ativo = 1");
        $stmt->execute([':nome' => $nome]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function alterarPlano(int $usuarioId, int $planoId, bool $registrarHistorico = true): bool
    {
        $plano = $this->buscarPlano($planoId);
        if (!$plano) {
            throw new InvalidArgumentException('Plano inválido.');
        }

        $stmt = $this->pdo->prepare(
            "INSERT INTO cliente_planos (usuario_id, plano_id)
             VALUES (:usuario_id, :plano_id)
             ON DUPLICATE KEY UPDATE
               plano_id = VALUES(plano_id),
               atualizado_em = CURRENT_TIMESTAMP"
        );
        $ok = $stmt->execute([':usuario_id' => $usuarioId, ':plano_id' => $planoId]);
        if ($ok && $registrarHistorico) {
            $this->notificar(
                $usuarioId,
                'Plano atualizado',
                "Seu plano foi alterado para {$plano['nome']}."
            );
        }
        return $ok;
    }

    public function saldo(int $usuarioId): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO pontos_saldo (usuario_id, saldo)
             VALUES (:usuario_id, 0)
             ON DUPLICATE KEY UPDATE usuario_id = usuario_id"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);

        $stmt = $this->pdo->prepare("SELECT saldo FROM pontos_saldo WHERE usuario_id = :usuario_id");
        $stmt->execute([':usuario_id' => $usuarioId]);
        return (int) $stmt->fetchColumn();
    }

    public function historico(int $usuarioId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM pontos_historico
             WHERE usuario_id = :usuario_id
             ORDER BY criado_em DESC, id DESC"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function creditar(
        int $usuarioId,
        int $pontos,
        string $descricao,
        string $origemTipo,
        int $origemId
    ): bool {
        if ($pontos < 1 || $origemId < 1) {
            return false;
        }

        $propriaTransacao = !$this->pdo->inTransaction();
        if ($propriaTransacao) {
            $this->pdo->beginTransaction();
        }
        try {
            $stmt = $this->pdo->prepare(
                "INSERT INTO pontos_historico
                 (usuario_id, pontos, tipo, descricao, origem_tipo, origem_id)
                 VALUES (:usuario_id, :pontos, 'credito', :descricao, :origem_tipo, :origem_id)"
            );
            $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':pontos' => $pontos,
                ':descricao' => $descricao,
                ':origem_tipo' => $origemTipo,
                ':origem_id' => $origemId
            ]);

            $stmt = $this->pdo->prepare(
                "INSERT INTO pontos_saldo (usuario_id, saldo)
                 VALUES (:usuario_id, :pontos)
                 ON DUPLICATE KEY UPDATE saldo = saldo + VALUES(saldo)"
            );
            $stmt->execute([':usuario_id' => $usuarioId, ':pontos' => $pontos]);
            if ($propriaTransacao) {
                $this->pdo->commit();
            }
            return true;
        } catch (PDOException $e) {
            if ($propriaTransacao && $this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            if ((int) $e->errorInfo[1] === 1062) {
                return false;
            }
            throw $e;
        }
    }

    public function creditarConclusaoAgendamento(int $usuarioId, int $agendamentoId): bool
    {
        $plano = $this->planoDoUsuario($usuarioId);
        $multiplicador = max(1, (int) ($plano['multiplicador_pontos'] ?? 1));
        return $this->creditar(
            $usuarioId,
            10 * $multiplicador,
            "Pontos do agendamento concluído #{$agendamentoId}",
            'agendamento',
            $agendamentoId
        );
    }

    public function creditarConclusaoPedido(int $usuarioId, int $pedidoId): bool
    {
        $stmt = $this->pdo->prepare("SELECT total FROM pedidos WHERE id = :id");
        $stmt->execute([':id' => $pedidoId]);
        $total = (float) $stmt->fetchColumn();
        $plano = $this->planoDoUsuario($usuarioId);
        $multiplicador = max(1, (int) ($plano['multiplicador_pontos'] ?? 1));
        $pontos = (int) floor($total / 10) * $multiplicador;
        if ($pontos < 1) {
            return false;
        }
        return $this->creditar(
            $usuarioId,
            $pontos,
            "Pontos do pedido concluído #{$pedidoId}",
            'pedido',
            $pedidoId
        );
    }

    public function solicitarResgate(int $usuarioId, int $planoId): array
    {
        $plano = $this->buscarPlano($planoId);
        if (!$plano) {
            throw new InvalidArgumentException('Benefício inválido.');
        }
        $atual = $this->planoDoUsuario($usuarioId);
        if ((int) $atual['nivel'] >= (int) $plano['nivel']) {
            throw new InvalidArgumentException('Solicite apenas um benefício de nível superior.');
        }

        $custos = ['Prata' => 500, 'Ouro' => 1200];
        $custo = $custos[$plano['nome']] ?? 0;
        if ($custo < 1) {
            throw new InvalidArgumentException('Este plano não possui resgate disponível.');
        }
        $this->pdo->beginTransaction();
        try {
            $stmtSaldo = $this->pdo->prepare(
                "SELECT usuario_id, saldo
                 FROM pontos_saldo
                 WHERE usuario_id = :usuario_id
                 FOR UPDATE"
            );
            $stmtSaldo->execute([':usuario_id' => $usuarioId]);
            $saldoRow = $stmtSaldo->fetch(PDO::FETCH_ASSOC);
            if (!$saldoRow) {
                $inserirSaldo = $this->pdo->prepare(
                    "INSERT INTO pontos_saldo (usuario_id, saldo) VALUES (:usuario_id, 0)"
                );
                $inserirSaldo->execute([':usuario_id' => $usuarioId]);
                $stmtSaldo->execute([':usuario_id' => $usuarioId]);
                $saldoRow = $stmtSaldo->fetch(PDO::FETCH_ASSOC);
            }
            $saldo = (int) ($saldoRow['saldo'] ?? 0);
            if ($saldo < $custo) {
                $this->pdo->rollBack();
                throw new DomainException("Você precisa de {$custo} pontos para solicitar o plano {$plano['nome']}.");
            }

            $stmtDuplicado = $this->pdo->prepare(
                "SELECT id FROM planos_resgates
                 WHERE usuario_id = :usuario_id
                   AND plano_id = :plano_id
                   AND status = 'pendente'
                 LIMIT 1
                 FOR UPDATE"
            );
            $stmtDuplicado->execute([
                ':usuario_id' => $usuarioId,
                ':plano_id' => $planoId
            ]);
            if ($stmtDuplicado->fetchColumn()) {
                $this->pdo->rollBack();
                throw new DomainException('Já existe uma solicitação pendente para este plano.');
            }

            $stmt = $this->pdo->prepare(
                "INSERT INTO planos_resgates
                 (usuario_id, plano_id, pontos_utilizados)
                 VALUES (:usuario_id, :plano_id, :pontos)"
            );
            $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':plano_id' => $planoId,
                ':pontos' => $custo
            ]);
            $resgateId = (int) $this->pdo->lastInsertId();

            $stmt = $this->pdo->prepare(
                "INSERT INTO pontos_historico
                 (usuario_id, pontos, tipo, descricao, origem_tipo, origem_id)
                 VALUES (:usuario_id, :pontos, 'debito', :descricao, 'resgate', :origem_id)"
            );
            $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':pontos' => -$custo,
                ':descricao' => "Solicitação do plano {$plano['nome']}",
                ':origem_id' => $resgateId
            ]);
            $stmt = $this->pdo->prepare(
                "UPDATE pontos_saldo SET saldo = saldo - :pontos WHERE usuario_id = :usuario_id"
            );
            $stmt->execute([':pontos' => $custo, ':usuario_id' => $usuarioId]);
            $this->pdo->commit();
            return ['id' => $resgateId, 'plano' => $plano['nome']];
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function listarResgates(int $usuarioId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT r.*, p.nome AS plano_nome
             FROM planos_resgates r
             JOIN planos p ON p.id = r.plano_id
             WHERE r.usuario_id = :usuario_id
             ORDER BY r.solicitado_em DESC"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function notificar(int $usuarioId, string $titulo, string $mensagem): void
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO usuario_notificacoes (usuario_id,tipo,titulo,mensagem)
             VALUES (:usuario_id,'plano',:titulo,:mensagem)"
        );
        $stmt->execute([
            ':usuario_id' => $usuarioId,
            ':titulo' => $titulo,
            ':mensagem' => $mensagem
        ]);
    }

    public function listarTodosResgates(): array
    {
        $stmt = $this->pdo->query(
            "SELECT r.*, p.nome AS plano_nome, u.nome_completo, u.email
             FROM planos_resgates r
             JOIN planos p ON p.id = r.plano_id
             JOIN usuarios u ON u.id = r.usuario_id
             ORDER BY r.solicitado_em DESC"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function atualizarResgate(int $resgateId, string $status): bool
    {
        if (!in_array($status, ['confirmado', 'cancelado'], true)) {
            throw new InvalidArgumentException('Status de resgate inválido.');
        }
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                "SELECT r.usuario_id, r.plano_id, r.pontos_utilizados, r.status
                 FROM planos_resgates r
                 WHERE r.id = :id
                 FOR UPDATE"
            );
            $stmt->execute([':id' => $resgateId]);
            $resgate = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$resgate || $resgate['status'] !== 'pendente') {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare(
                "UPDATE planos_resgates SET status = :status WHERE id = :id"
            );
            $stmt->execute([':status' => $status, ':id' => $resgateId]);

            if ($status === 'confirmado') {
                $this->alterarPlano(
                    (int) $resgate['usuario_id'],
                    (int) $resgate['plano_id']
                );
            } else {
                $stmtSaldo = $this->pdo->prepare(
                    "SELECT usuario_id FROM pontos_saldo
                     WHERE usuario_id = :usuario_id
                     FOR UPDATE"
                );
                $stmtSaldo->execute([':usuario_id' => (int) $resgate['usuario_id']]);
                if (!$stmtSaldo->fetchColumn()) {
                    $stmtSaldo = $this->pdo->prepare(
                        "INSERT INTO pontos_saldo (usuario_id, saldo) VALUES (:usuario_id, 0)"
                    );
                    $stmtSaldo->execute([':usuario_id' => (int) $resgate['usuario_id']]);
                }
                $stmt = $this->pdo->prepare(
                    "UPDATE pontos_saldo
                     SET saldo = saldo + :pontos
                     WHERE usuario_id = :usuario_id"
                );
                $stmt->execute([
                    ':pontos' => (int) $resgate['pontos_utilizados'],
                    ':usuario_id' => (int) $resgate['usuario_id']
                ]);
                $stmt = $this->pdo->prepare(
                    "INSERT INTO pontos_historico
                     (usuario_id,pontos,tipo,descricao,origem_tipo,origem_id)
                     VALUES (:usuario_id,:pontos,'credito','Pontos devolvidos por resgate cancelado','cancelamento_resgate',:resgate_id)"
                );
                $stmt->execute([
                    ':usuario_id' => (int) $resgate['usuario_id'],
                    ':pontos' => (int) $resgate['pontos_utilizados'],
                    ':resgate_id' => $resgateId
                ]);
            }
            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }
}
