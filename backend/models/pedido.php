<?php

require_once __DIR__ . '/../config/connection.database.php';

class Pedido
{
    public const PAGAMENTO = 'na_retirada';

    public const STATUS = [
        'pendente' => 'Pendente',
        'em_preparacao' => 'Em preparação',
        'pronto_retirada' => 'Pronto para retirada',
        'concluido' => 'Concluído',
        'cancelado' => 'Cancelado'
    ];

    private PDO $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function criarDoCarrinho(int $usuarioId, string $chaveIdempotencia): int
    {
        if (!preg_match('/^[a-f0-9]{64}$/', $chaveIdempotencia)) {
            throw new InvalidArgumentException('Chave de finalização inválida.');
        }

        $existente = $this->buscarIdempotente($usuarioId, $chaveIdempotencia);
        if ($existente) {
            return (int) $existente['id'];
        }

        $this->pdo->beginTransaction();
        try {
            $existente = $this->buscarIdempotente($usuarioId, $chaveIdempotencia);
            if ($existente) {
                $this->pdo->commit();
                return (int) $existente['id'];
            }

            $stmt = $this->pdo->prepare(
                "SELECT ci.produto_id, ci.quantidade, p.nome, p.preco, p.ativo
                 FROM carrinho_itens ci
                 LEFT JOIN produtos p ON p.id = ci.produto_id
                 WHERE ci.usuario_id = :usuario_id
                 FOR UPDATE"
            );
            $stmt->execute([':usuario_id' => $usuarioId]);
            $itens = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $existente = $this->buscarIdempotente($usuarioId, $chaveIdempotencia);
            if ($existente) {
                $this->pdo->commit();
                return (int) $existente['id'];
            }
            if (!$itens) {
                throw new DomainException('Seu carrinho está vazio.');
            }

            $totalCentavos = 0;
            foreach ($itens as $item) {
                $quantidade = (int) $item['quantidade'];
                if ($quantidade < 1 || $quantidade > 99) {
                    throw new DomainException('Uma quantidade no carrinho é inválida. Revise os itens.');
                }
                if ((int) ($item['ativo'] ?? 0) !== 1) {
                    throw new DomainException('Há um produto indisponível no carrinho. Remova-o antes de continuar.');
                }

                $totalCentavos += $this->precoEmCentavos((string) $item['preco']) * $quantidade;
            }

            $stmt = $this->pdo->prepare(
                "INSERT INTO pedidos (usuario_id, chave_idempotencia, total)
                 VALUES (:usuario_id, :chave, :total)"
            );
            $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':chave' => $chaveIdempotencia,
                ':total' => $this->centavosEmDecimal($totalCentavos)
            ]);
            $pedidoId = (int) $this->pdo->lastInsertId();

            $inserirItem = $this->pdo->prepare(
                "INSERT INTO pedido_itens
                 (pedido_id, produto_id, nome_produto, preco_unitario, quantidade, subtotal)
                 VALUES (:pedido_id, :produto_id, :nome, :preco, :quantidade, :subtotal)"
            );
            foreach ($itens as $item) {
                $precoCentavos = $this->precoEmCentavos((string) $item['preco']);
                $quantidade = (int) $item['quantidade'];
                $inserirItem->execute([
                    ':pedido_id' => $pedidoId,
                    ':produto_id' => (int) $item['produto_id'],
                    ':nome' => (string) $item['nome'],
                    ':preco' => $this->centavosEmDecimal($precoCentavos),
                    ':quantidade' => $quantidade,
                    ':subtotal' => $this->centavosEmDecimal($precoCentavos * $quantidade)
                ]);
            }

            $stmt = $this->pdo->prepare("DELETE FROM carrinho_itens WHERE usuario_id = :usuario_id");
            $stmt->execute([':usuario_id' => $usuarioId]);
            $stmt = $this->pdo->prepare(
                "INSERT INTO usuario_notificacoes
                 (usuario_id, tipo, titulo, mensagem)
                 VALUES (:usuario_id, 'pedido', :titulo, :mensagem)"
            );
            $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':titulo' => 'Pedido recebido',
                ':mensagem' => "Seu pedido #{$pedidoId} foi registrado e aguarda preparação para retirada."
            ]);
            $this->pdo->commit();
            return $pedidoId;
        } catch (PDOException $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            $existente = $this->buscarIdempotente($usuarioId, $chaveIdempotencia);
            if ($existente) {
                return (int) $existente['id'];
            }
            throw $e;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function listarDoUsuario(int $usuarioId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, total, status, status_pagamento, criado_em, atualizado_em
             FROM pedidos WHERE usuario_id = :usuario_id ORDER BY criado_em DESC, id DESC"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarDoUsuario(int $pedidoId, int $usuarioId): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, total, status, status_pagamento, criado_em, atualizado_em
             FROM pedidos WHERE id = :id AND usuario_id = :usuario_id"
        );
        $stmt->execute([':id' => $pedidoId, ':usuario_id' => $usuarioId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listarItens(int $pedidoId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT nome_produto, preco_unitario, quantidade, subtotal
             FROM pedido_itens WHERE pedido_id = :pedido_id ORDER BY id"
        );
        $stmt->execute([':pedido_id' => $pedidoId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarAdmin(?string $inicio, ?string $fim, ?string $status): array
    {
        $where = [];
        $params = [];
        if ($inicio !== null) {
            $where[] = 'p.criado_em >= :inicio';
            $params[':inicio'] = $inicio . ' 00:00:00';
        }
        if ($fim !== null) {
            $where[] = 'p.criado_em < :fim';
            $params[':fim'] = (new DateTimeImmutable($fim))->modify('+1 day')->format('Y-m-d') . ' 00:00:00';
        }
        if ($status !== null && isset(self::STATUS[$status])) {
            $where[] = 'p.status = :status';
            $params[':status'] = $status;
        }

        $sql = "SELECT p.id, p.usuario_id, p.total, p.status, p.status_pagamento,
                       p.criado_em, p.atualizado_em, u.nome_completo
                FROM pedidos p
                INNER JOIN usuarios u ON u.id = p.usuario_id";
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' ORDER BY p.criado_em DESC, p.id DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarAdmin(int $pedidoId): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.id, p.usuario_id, p.total, p.status, p.status_pagamento,
                    p.criado_em, p.atualizado_em, u.nome_completo, u.email
             FROM pedidos p
             INNER JOIN usuarios u ON u.id = p.usuario_id
             WHERE p.id = :id"
        );
        $stmt->execute([':id' => $pedidoId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function atualizarStatus(int $pedidoId, string $novoStatus): bool
    {
        $transicoes = [
            'pendente' => ['em_preparacao', 'cancelado'],
            'em_preparacao' => ['pronto_retirada', 'cancelado'],
            'pronto_retirada' => ['concluido']
        ];
        if ($pedidoId < 1 || !isset(self::STATUS[$novoStatus])) {
            return false;
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("SELECT status FROM pedidos WHERE id = :id FOR UPDATE");
            $stmt->execute([':id' => $pedidoId]);
            $statusAtual = $stmt->fetchColumn();
            if ($statusAtual === false || !in_array($novoStatus, $transicoes[$statusAtual] ?? [], true)) {
                $this->pdo->rollBack();
                return false;
            }

            $stmt = $this->pdo->prepare("UPDATE pedidos SET status = :status WHERE id = :id");
            $stmt->execute([':status' => $novoStatus, ':id' => $pedidoId]);
            $stmt = $this->pdo->prepare(
                "INSERT INTO usuario_notificacoes
                 (usuario_id, tipo, titulo, mensagem)
                 SELECT usuario_id, 'pedido', 'Pedido atualizado',
                        CONCAT('Seu pedido #', id, ' foi atualizado para: ', :status)
                 FROM pedidos WHERE id = :id"
            );
            $stmt->execute([':status' => self::STATUS[$novoStatus], ':id' => $pedidoId]);
            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function confirmarPagamento(int $pedidoId): bool
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                "SELECT usuario_id, status, status_pagamento
                 FROM pedidos WHERE id = :id FOR UPDATE"
            );
            $stmt->execute([':id' => $pedidoId]);
            $pedido = $stmt->fetch(PDO::FETCH_ASSOC);
            if (
                !$pedido ||
                $pedido['status'] !== 'concluido' ||
                $pedido['status_pagamento'] === 'pago'
            ) {
                $this->pdo->rollBack();
                return false;
            }
            $stmt = $this->pdo->prepare(
                "UPDATE pedidos SET status_pagamento = 'pago'
                 WHERE id = :id AND status = 'concluido'"
            );
            $stmt->execute([':id' => $pedidoId]);
            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }
            $stmt = $this->pdo->prepare(
                "INSERT INTO usuario_notificacoes
                 (usuario_id, tipo, titulo, mensagem)
                 VALUES (:usuario_id, 'pedido', 'Pagamento confirmado',
                         CONCAT('O pagamento do pedido #', :pedido_id, ' foi confirmado na retirada.'))"
            );
            $stmt->execute([
                ':usuario_id' => (int) $pedido['usuario_id'],
                ':pedido_id' => $pedidoId
            ]);
            require_once __DIR__ . '/fidelidade.php';
            (new Fidelidade())->creditarConclusaoPedido((int) $pedido['usuario_id'], $pedidoId);
            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    private function buscarIdempotente(int $usuarioId, string $chave): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT id FROM pedidos
             WHERE usuario_id = :usuario_id AND chave_idempotencia = :chave
             FOR UPDATE"
        );
        $stmt->execute([':usuario_id' => $usuarioId, ':chave' => $chave]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    private function precoEmCentavos(string $preco): int
    {
        if (!preg_match('/^([0-9]+)(?:\.([0-9]{1,2}))?$/', $preco, $partes)) {
            throw new RuntimeException('O preço de um produto está inválido no cadastro.');
        }

        $centavos = str_pad($partes[2] ?? '', 2, '0');
        return ((int) $partes[1] * 100) + (int) $centavos;
    }

    private function centavosEmDecimal(int $centavos): string
    {
        return intdiv($centavos, 100) . '.' . str_pad((string) ($centavos % 100), 2, '0', STR_PAD_LEFT);
    }
}
