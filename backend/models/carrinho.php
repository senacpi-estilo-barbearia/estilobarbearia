<?php

require_once __DIR__ . '/../config/connection.database.php';

class Carrinho
{
    private PDO $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function listar(int $usuarioId): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT ci.produto_id, ci.quantidade, p.nome, p.preco, p.imagem, p.ativo
             FROM carrinho_itens ci
             LEFT JOIN produtos p ON p.id = ci.produto_id
             WHERE ci.usuario_id = :usuario_id
             ORDER BY ci.atualizado_em DESC"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function quantidadeTotal(int $usuarioId): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COALESCE(SUM(quantidade), 0)
             FROM carrinho_itens
             WHERE usuario_id = :usuario_id"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        return (int) $stmt->fetchColumn();
    }

    public function adicionar(int $usuarioId, int $produtoId): void
    {
        if ($produtoId < 1) {
            throw new InvalidArgumentException('Produto inválido.');
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                "SELECT id FROM produtos WHERE id = :id AND ativo = 1 FOR UPDATE"
            );
            $stmt->execute([':id' => $produtoId]);
            if (!$stmt->fetchColumn()) {
                throw new DomainException('Produto indisponível. Atualize a loja e tente novamente.');
            }

            $stmt = $this->pdo->prepare(
                "SELECT quantidade FROM carrinho_itens
                 WHERE usuario_id = :usuario_id AND produto_id = :produto_id
                 FOR UPDATE"
            );
            $stmt->execute([':usuario_id' => $usuarioId, ':produto_id' => $produtoId]);
            $quantidade = $stmt->fetchColumn();
            if ($quantidade !== false && (int) $quantidade >= 99) {
                throw new DomainException('O limite é de 99 unidades por produto.');
            }

            if ($quantidade === false) {
                $stmt = $this->pdo->prepare(
                    "INSERT INTO carrinho_itens (usuario_id, produto_id, quantidade)
                     VALUES (:usuario_id, :produto_id, 1)"
                );
                $stmt->execute([':usuario_id' => $usuarioId, ':produto_id' => $produtoId]);
            } else {
                $stmt = $this->pdo->prepare(
                    "UPDATE carrinho_itens
                     SET quantidade = quantidade + 1
                     WHERE usuario_id = :usuario_id AND produto_id = :produto_id"
                );
                $stmt->execute([':usuario_id' => $usuarioId, ':produto_id' => $produtoId]);
            }
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function definirQuantidade(int $usuarioId, int $produtoId, int $quantidade): void
    {
        if ($produtoId < 1 || $quantidade < 1 || $quantidade > 99) {
            throw new InvalidArgumentException('Escolha uma quantidade entre 1 e 99.');
        }

        $stmt = $this->pdo->prepare(
            "SELECT ci.produto_id, p.ativo
             FROM carrinho_itens ci
             LEFT JOIN produtos p ON p.id = ci.produto_id
             WHERE ci.usuario_id = :usuario_id AND ci.produto_id = :produto_id"
        );
        $stmt->execute([':usuario_id' => $usuarioId, ':produto_id' => $produtoId]);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$item) {
            throw new DomainException('Este item não está no carrinho.');
        }
        if ((int) ($item['ativo'] ?? 0) !== 1) {
            throw new DomainException('Este produto está indisponível. Remova-o do carrinho.');
        }

        $stmt = $this->pdo->prepare(
            "UPDATE carrinho_itens ci
             INNER JOIN produtos p ON p.id = ci.produto_id AND p.ativo = 1
             SET ci.quantidade = :quantidade
             WHERE ci.usuario_id = :usuario_id AND ci.produto_id = :produto_id"
        );
        $stmt->execute([
            ':quantidade' => $quantidade,
            ':usuario_id' => $usuarioId,
            ':produto_id' => $produtoId
        ]);
        if ($stmt->rowCount() === 0) {
            $stmt = $this->pdo->prepare(
                "SELECT produto_id
                 FROM carrinho_itens
                 WHERE usuario_id = :usuario_id AND produto_id = :produto_id"
            );
            $stmt->execute([':usuario_id' => $usuarioId, ':produto_id' => $produtoId]);
            if (!$stmt->fetchColumn()) {
                throw new DomainException('Este item não está no carrinho.');
            }
            $this->assertProductActive($produtoId);
        }
    }

    public function diminuir(int $usuarioId, int $produtoId): void
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                "SELECT ci.quantidade, p.ativo
                 FROM carrinho_itens ci
                 LEFT JOIN produtos p ON p.id = ci.produto_id
                 WHERE ci.usuario_id = :usuario_id AND ci.produto_id = :produto_id
                 FOR UPDATE"
            );
            $stmt->execute([':usuario_id' => $usuarioId, ':produto_id' => $produtoId]);
            $item = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$item) {
                throw new DomainException('Este item não está no carrinho.');
            }
            if ((int) ($item['ativo'] ?? 0) !== 1) {
                throw new DomainException('Este produto está indisponível. Remova-o do carrinho.');
            }

            if ((int) $item['quantidade'] <= 1) {
                $this->remover($usuarioId, $produtoId);
            } else {
                $stmt = $this->pdo->prepare(
                    "UPDATE carrinho_itens
                     SET quantidade = quantidade - 1
                     WHERE usuario_id = :usuario_id AND produto_id = :produto_id"
                );
                $stmt->execute([':usuario_id' => $usuarioId, ':produto_id' => $produtoId]);
            }
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function remover(int $usuarioId, int $produtoId): void
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM carrinho_itens
             WHERE usuario_id = :usuario_id AND produto_id = :produto_id"
        );
        $stmt->execute([':usuario_id' => $usuarioId, ':produto_id' => $produtoId]);
    }

    public function limpar(int $usuarioId): void
    {
        $stmt = $this->pdo->prepare("DELETE FROM carrinho_itens WHERE usuario_id = :usuario_id");
        $stmt->execute([':usuario_id' => $usuarioId]);
    }

    private function assertProductActive(int $produtoId): void
    {
        $stmt = $this->pdo->prepare("SELECT ativo FROM produtos WHERE id = :id");
        $stmt->execute([':id' => $produtoId]);
        if ((int) $stmt->fetchColumn() !== 1) {
            throw new DomainException('Produto indisponível. Atualize o carrinho.');
        }
    }
}
