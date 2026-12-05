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

    public function buscarProfissionalVinculado(int $usuarioId): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.id, p.nome, p.ativo
             FROM profissional_usuarios pu
             JOIN profissionais p ON p.id = pu.profissional_id
             WHERE pu.usuario_id = :usuario_id
             LIMIT 1"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function criarAcessoBarbeiro(int $profissionalId, string $email, string $senha): int
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare("SELECT nome FROM profissionais WHERE id = :id FOR UPDATE");
            $stmt->execute([':id' => $profissionalId]);
            $profissional = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$profissional) {
                throw new InvalidArgumentException('Profissional não encontrado.');
            }

            $stmt = $this->pdo->prepare(
                "SELECT 1 FROM profissional_usuarios WHERE profissional_id = :id LIMIT 1"
            );
            $stmt->execute([':id' => $profissionalId]);
            if ($stmt->fetchColumn()) {
                throw new InvalidArgumentException('Este profissional já possui acesso.');
            }

            $stmt = $this->pdo->prepare(
                "INSERT INTO usuarios (nome_completo, email, senha_hash, tipo)
                 VALUES (:nome, :email, :senha_hash, 'barbeiro')"
            );
            $stmt->execute([
                ':nome' => $profissional['nome'],
                ':email' => $email,
                ':senha_hash' => password_hash($senha, PASSWORD_DEFAULT)
            ]);
            $usuarioId = (int) $this->pdo->lastInsertId();

            $stmt = $this->pdo->prepare(
                "INSERT INTO profissional_usuarios (profissional_id, usuario_id)
                 VALUES (:profissional_id, :usuario_id)"
            );
            $stmt->execute([
                ':profissional_id' => $profissionalId,
                ':usuario_id' => $usuarioId
            ]);

            $this->pdo->commit();
            return $usuarioId;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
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
