<?php

require_once __DIR__ . '/../config/connection.database.php';

class Produto
{
    private PDO $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function listarTodos(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM produtos ORDER BY ativo DESC, nome");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarAtivos(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM produtos WHERE ativo = 1 ORDER BY nome");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarAtivosPorIds(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(
            array_map('intval', $ids),
            static fn (int $id): bool => $id > 0
        )));
        if (!$ids) {
            return [];
        }

        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $this->pdo->prepare(
            "SELECT * FROM produtos WHERE ativo = 1 AND id IN ($placeholders)"
        );
        $stmt->execute($ids);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarAtivo(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM produtos WHERE id = :id AND ativo = 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM produtos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function criar(string $nome, float $preco, ?string $descricao = null, ?string $imagem = null): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO produtos (nome, preco, descricao, imagem)
             VALUES (:nome, :preco, :descricao, :imagem)"
        );
        $stmt->execute([
            ':nome' => $nome,
            ':preco' => $preco,
            ':descricao' => $descricao,
            ':imagem' => $imagem
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function atualizar(
        int $id,
        string $nome,
        float $preco,
        ?string $descricao = null,
        ?string $imagem = null
    ): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE produtos
             SET nome = :nome, preco = :preco, descricao = :descricao, imagem = :imagem
             WHERE id = :id"
        );
        return $stmt->execute([
            ':nome' => $nome,
            ':preco' => $preco,
            ':descricao' => $descricao,
            ':imagem' => $imagem,
            ':id' => $id
        ]);
    }

    public function alterarAtivo(int $id, bool $ativo): bool
    {
        $stmt = $this->pdo->prepare("UPDATE produtos SET ativo = :ativo WHERE id = :id");
        $stmt->execute([':ativo' => $ativo ? 1 : 0, ':id' => $id]);
        // Sem linhas alteradas, o registro pode já estar no estado pedido: confere se existe.
        return $stmt->rowCount() > 0 || $this->buscar($id) !== false;
    }

    public function contarAtivos(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM produtos WHERE ativo = 1");
        return (int) $stmt->fetchColumn();
    }
}
