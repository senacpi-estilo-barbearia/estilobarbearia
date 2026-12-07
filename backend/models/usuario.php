<?php

require_once __DIR__ . '/../config/connection.database.php';

class Usuario {
    private PDO $pdo;

    public function __construct()
    {
        global $pdo;

        $this->pdo = $pdo;
    }

    // Cadastrar um novo cliente
    public function criar(array $dados): int
    {
        $sql = "INSERT INTO usuarios (
                    nome_completo,
                    nome_usuario,
                    telefone,
                    data_nascimento,
                    email,
                    senha_hash,
                    tipo
                ) VALUES (
                    :nome_completo,
                    :nome_usuario,
                    :telefone,
                    :data_nascimento,
                    :email,
                    :senha_hash,
                    'cliente'
                )";

        $stmt = $this->pdo->prepare($sql);

        $senhaHash = password_hash(
            $dados['senha'],
            PASSWORD_DEFAULT
        );

        $stmt->execute([
            ':nome_completo' => $dados['nome_completo'],
            ':nome_usuario' => $dados['nome_usuario'] ?: null,
            ':telefone' => $dados['telefone'] ?: null,
            ':data_nascimento' => $dados['data_nascimento'] ?: null,
            ':email' => $dados['email'],
            ':senha_hash' => $senhaHash
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    // Buscar usuário pelo e-mail
    public function buscarPorEmail(string $email): array|false
    {
        $sql = "SELECT * FROM usuarios WHERE email = :email LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':email' => $email
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Buscar usuário pelo ID
    public function buscarPorId(int $id): array|false
    {
        $sql = "SELECT * FROM usuarios WHERE id = :id LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Atualizar dados pessoais
    public function atualizarPerfil(int $id, array $dados): bool
    {
        $sql = "UPDATE usuarios SET
                    nome_completo = :nome_completo,
                    nome_usuario = :nome_usuario,
                    telefone = :telefone,
                    data_nascimento = :data_nascimento,
                    email = :email
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome_completo' => $dados['nome_completo'],
            ':nome_usuario' => $dados['nome_usuario'] ?: null,
            ':telefone' => $dados['telefone'] ?: null,
            ':data_nascimento' => $dados['data_nascimento'] ?: null,
            ':email' => $dados['email'],
            ':id' => $id
        ]);
    }

    public function atualizarFotoPerfil(int $id, ?string $caminho): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE usuarios SET foto_perfil = :foto_perfil WHERE id = :id"
        );
        return $stmt->execute([':foto_perfil' => $caminho, ':id' => $id]);
    }

    // Listar todos os clientes
    public function listarClientes(): array
    {
        $sql = "SELECT
                    id,
                    nome_completo,
                    nome_usuario,
                    telefone,
                    data_nascimento,
                    email
                FROM usuarios
                WHERE tipo = 'cliente'
                ORDER BY nome_completo ASC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contarClientes(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM usuarios WHERE tipo = 'cliente'");
        return (int) $stmt->fetchColumn();
    }

    // Atualizar dados de um cliente
    public function atualizarCliente(int $id, array $dados): bool
    {
        $sql = "UPDATE usuarios SET
                    nome_completo = :nome_completo,
                    nome_usuario = :nome_usuario,
                    telefone = :telefone,
                    data_nascimento = :data_nascimento,
                    email = :email
                WHERE id = :id
                AND tipo = 'cliente'";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome_completo' => $dados['nome_completo'],
            ':nome_usuario' => $dados['nome_usuario'] ?: null,
            ':telefone' => $dados['telefone'] ?: null,
            ':data_nascimento' => $dados['data_nascimento'] ?: null,
            ':email' => $dados['email'],
            ':id' => $id
        ]);
    }
    
    // Excluir um cliente
    public function excluirCliente(int $id): bool
    {
        $sql = "DELETE FROM usuarios
                WHERE id = :id
                AND tipo = 'cliente'";
    
        $stmt = $this->pdo->prepare($sql);
    
        $stmt->execute([
            ':id' => $id
        ]);
    
        return $stmt->rowCount() > 0;
    }
}
