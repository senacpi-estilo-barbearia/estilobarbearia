<?php

require_once __DIR__ . '/../config/connection.database.php';

class Servico
{
    private PDO $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function listarTodos(): array
    {
        $stmt = $this->pdo->query(
            "SELECT s.*,
                    (SELECT COUNT(*) FROM profissional_servicos ps WHERE ps.servico_id = s.id) AS total_profissionais
             FROM servicos s
             ORDER BY s.ativo DESC, s.nome"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM servicos WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function criar(array $dados): int
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO servicos (nome, descricao, preco, duracao_minutos)
             VALUES (:nome, :descricao, :preco, :duracao)"
        );
        $stmt->execute([
            ':nome' => $dados['nome'],
            ':descricao' => $dados['descricao'] !== '' ? $dados['descricao'] : null,
            ':preco' => $dados['preco'],
            ':duracao' => $dados['duracao_minutos']
        ]);
        return (int) $this->pdo->lastInsertId();
    }

    public function atualizar(int $id, array $dados): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE servicos
             SET nome = :nome, descricao = :descricao, preco = :preco, duracao_minutos = :duracao
             WHERE id = :id"
        );
        return $stmt->execute([
            ':nome' => $dados['nome'],
            ':descricao' => $dados['descricao'] !== '' ? $dados['descricao'] : null,
            ':preco' => $dados['preco'],
            ':duracao' => $dados['duracao_minutos'],
            ':id' => $id
        ]);
    }

    public function alterarAtivo(int $id, bool $ativo): bool
    {
        $stmt = $this->pdo->prepare("UPDATE servicos SET ativo = :ativo WHERE id = :id");
        $stmt->execute([':ativo' => $ativo ? 1 : 0, ':id' => $id]);
        // Sem linhas alteradas, o registro pode já estar no estado pedido: confere se existe.
        return $stmt->rowCount() > 0 || $this->buscar($id) !== false;
    }

    public function contarAtivos(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM servicos WHERE ativo = 1");
        return (int) $stmt->fetchColumn();
    }
}
