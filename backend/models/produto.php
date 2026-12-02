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

    public function buscar(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM produtos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function criar(string $nome, float $preco): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO produtos (nome, preco) VALUES (:nome, :preco)"
        );
        $stmt->execute([':nome' => $nome, ':preco' => $preco]);
        return (int) $this->pdo->lastInsertId();
    }

    public function atualizar(int $id, string $nome, float $preco): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE produtos SET nome = :nome, preco = :preco WHERE id = :id"
        );
        return $stmt->execute([':nome' => $nome, ':preco' => $preco, ':id' => $id]);
    }

    public function alterarAtivo(int $id, bool $ativo): bool
    {
        $stmt = $this->pdo->prepare("UPDATE produtos SET ativo = :ativo WHERE id = :id");
        $stmt->execute([':ativo' => $ativo ? 1 : 0, ':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function contarAtivos(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM produtos WHERE ativo = 1");
        return (int) $stmt->fetchColumn();
    }
}
