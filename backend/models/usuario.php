<?php

require_once __DIR__ . '/../config/connection.database.php';

class Usuario {
    private PDO $pdo;
    public static function cpfValido(string $cpf): bool
    {
        $cpf = preg_replace('/\D/', '', $cpf) ?? '';
        if (strlen($cpf) !== 11 || preg_match('/^(\d)\1{10}$/', $cpf)) {
            return false;
        }

        for ($t = 9; $t < 11; $t++) {
            $soma = 0;
            for ($i = 0; $i < $t; $i++) {
                $soma += (int) $cpf[$i] * (($t + 1) - $i);
            }
            $digito = ((10 * $soma) % 11) % 10;
            if ((int) $cpf[$t] !== $digito) {
                return false;
            }
        }
        return true;
    }

    public static function normalizarCpf(string $cpf): string
    {
        return preg_replace('/\D/', '', $cpf) ?? '';
    }

    public function __construct()
    {
        global $pdo;

        $this->pdo = $pdo;
    }

    // Cadastrar um novo cliente
    public function criar(array $dados): int
    {
        $cpf = isset($dados['cpf']) && trim((string) $dados['cpf']) !== ''
            ? self::normalizarCpf((string) $dados['cpf'])
            : null;
        if ($cpf !== null && (!self::cpfValido($cpf))) {
            throw new InvalidArgumentException('Informe um CPF válido.');
        }
        if ($cpf !== null && $this->buscarPorCpf($cpf)) {
            throw new DomainException('Este CPF já está cadastrado.');
        }

        $sql = "INSERT INTO usuarios (
                    nome_completo,
                    nome_usuario,
                    telefone,
                    data_nascimento,
                    cpf,
                    email,
                    senha_hash,
                    foto_perfil,
                    tipo
                ) VALUES (
                    :nome_completo,
                    :nome_usuario,
                    :telefone,
                    :data_nascimento,
                    :cpf,
                    :email,
                    :senha_hash,
                    :foto_perfil,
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
            ':cpf' => $cpf,
            ':email' => $dados['email'],
            ':foto_perfil' => $dados['foto_perfil'] ?? null,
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

    public function buscarPorCpf(string $cpf): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM usuarios WHERE cpf = :cpf LIMIT 1"
        );
        $stmt->execute([':cpf' => self::normalizarCpf($cpf)]);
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
        $cpf = isset($dados['cpf']) && trim((string) $dados['cpf']) !== ''
            ? self::normalizarCpf((string) $dados['cpf'])
            : null;
        if ($cpf !== null && !self::cpfValido($cpf)) {
            throw new InvalidArgumentException('Informe um CPF válido.');
        }
        if ($cpf !== null) {
            $existente = $this->buscarPorCpf($cpf);
            if ($existente && (int) $existente['id'] !== $id) {
                throw new DomainException('Este CPF já está cadastrado em outra conta.');
            }
        }
        $sql = "UPDATE usuarios SET
                    nome_completo = :nome_completo,
                    nome_usuario = :nome_usuario,
                    telefone = :telefone,
                    data_nascimento = :data_nascimento,
                    cpf = :cpf,
                    email = :email
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome_completo' => $dados['nome_completo'],
            ':nome_usuario' => $dados['nome_usuario'] ?: null,
            ':telefone' => $dados['telefone'] ?: null,
            ':data_nascimento' => $dados['data_nascimento'] ?: null,
            ':cpf' => $cpf,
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

    public function alterarSenha(int $id, string $senhaAtual, string $novaSenha): bool
    {
        $usuario = $this->buscarPorId($id);
        if (!$usuario || !password_verify($senhaAtual, (string) $usuario['senha_hash'])) {
            throw new DomainException('A senha atual está incorreta.');
        }
        if (strlen($novaSenha) < 8) {
            throw new InvalidArgumentException('A nova senha deve possuir pelo menos 8 caracteres.');
        }
        if (password_verify($novaSenha, (string) $usuario['senha_hash'])) {
            throw new InvalidArgumentException('A nova senha deve ser diferente da senha atual.');
        }

        $stmt = $this->pdo->prepare(
            "UPDATE usuarios SET senha_hash = :senha_hash WHERE id = :id"
        );
        return $stmt->execute([
            ':senha_hash' => password_hash($novaSenha, PASSWORD_DEFAULT),
            ':id' => $id
        ]);
    }

    public function preferencias(int $id): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT perfil_publico, ranking_publico, recomendacoes, dados_uso
             FROM usuario_preferencias WHERE usuario_id = :id"
        );
        $stmt->execute([':id' => $id]);
        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
        return $dados ?: [
            'perfil_publico' => 0,
            'ranking_publico' => 0,
            'recomendacoes' => 1,
            'dados_uso' => 0
        ];
    }

    public function salvarPreferencias(int $id, array $dados): bool
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO usuario_preferencias
             (usuario_id, perfil_publico, ranking_publico, recomendacoes, dados_uso)
             VALUES (:id, :perfil, :ranking, :recomendacoes, :dados)
             ON DUPLICATE KEY UPDATE
               perfil_publico = VALUES(perfil_publico),
               ranking_publico = VALUES(ranking_publico),
               recomendacoes = VALUES(recomendacoes),
               dados_uso = VALUES(dados_uso)"
        );
        return $stmt->execute([
            ':id' => $id,
            ':perfil' => !empty($dados['perfil_publico']) ? 1 : 0,
            ':ranking' => !empty($dados['ranking_publico']) ? 1 : 0,
            ':recomendacoes' => !empty($dados['recomendacoes']) ? 1 : 0,
            ':dados' => !empty($dados['dados_uso']) ? 1 : 0
        ]);
    }

    public function listarEnderecos(int $id): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM usuario_enderecos
             WHERE usuario_id = :id
             ORDER BY principal DESC, id DESC"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function salvarEndereco(int $id, array $dados, ?int $enderecoId = null): int
    {
        $this->pdo->beginTransaction();
        try {
            if (!empty($dados['principal'])) {
                $stmt = $this->pdo->prepare(
                    "UPDATE usuario_enderecos SET principal = 0 WHERE usuario_id = :id"
                );
                $stmt->execute([':id' => $id]);
            }
            if ($enderecoId) {
                $stmt = $this->pdo->prepare(
                    "UPDATE usuario_enderecos SET
                       apelido=:apelido, cep=:cep, logradouro=:logradouro,
                       numero=:numero, complemento=:complemento, bairro=:bairro,
                       cidade=:cidade, uf=:uf, principal=:principal
                     WHERE id=:endereco_id AND usuario_id=:id"
                );
            } else {
                $stmt = $this->pdo->prepare(
                    "INSERT INTO usuario_enderecos
                     (usuario_id, apelido, cep, logradouro, numero, complemento, bairro, cidade, uf, principal)
                     VALUES (:id, :apelido, :cep, :logradouro, :numero, :complemento, :bairro, :cidade, :uf, :principal)"
                );
            }
            $params = [
                ':id' => $id,
                ':apelido' => $dados['apelido'],
                ':cep' => $dados['cep'],
                ':logradouro' => $dados['logradouro'],
                ':numero' => $dados['numero'],
                ':complemento' => $dados['complemento'] ?: null,
                ':bairro' => $dados['bairro'],
                ':cidade' => $dados['cidade'],
                ':uf' => strtoupper($dados['uf']),
                ':principal' => !empty($dados['principal']) ? 1 : 0
            ];
            if ($enderecoId) {
                $params[':endereco_id'] = $enderecoId;
            }
            $stmt->execute($params);
            $resultado = $enderecoId ?: (int) $this->pdo->lastInsertId();
            $this->pdo->commit();
            return $resultado;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function excluirEndereco(int $id, int $enderecoId): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM usuario_enderecos WHERE id = :endereco_id AND usuario_id = :id"
        );
        $stmt->execute([':endereco_id' => $enderecoId, ':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function listarNotificacoes(int $id): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM usuario_notificacoes
             WHERE usuario_id = :id
             ORDER BY criado_em DESC, id DESC"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function marcarNotificacoesLidas(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE usuario_notificacoes SET lida = 1 WHERE usuario_id = :id"
        );
        return $stmt->execute([':id' => $id]);
    }

    public function dadosParaExportacao(int $id): array
    {
        $usuario = $this->buscarPorId($id);
        if (!$usuario) {
            return [];
        }
        unset($usuario['senha_hash']);

        $stmt = $this->pdo->prepare(
            "SELECT id, total, status, status_pagamento, criado_em
             FROM pedidos WHERE usuario_id = :id ORDER BY criado_em DESC"
        );
        $stmt->execute([':id' => $id]);
        $pedidos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $this->pdo->prepare(
            "SELECT id, data_agendamento, hora_agendamento, status, criado_em
             FROM agendamentos WHERE usuario_id = :id ORDER BY criado_em DESC"
        );
        $stmt->execute([':id' => $id]);
        $agendamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'usuario' => $usuario,
            'preferencias' => $this->preferencias($id),
            'enderecos' => $this->listarEnderecos($id),
            'pedidos' => $pedidos,
            'agendamentos' => $agendamentos
        ];
    }

    public function desativarConta(int $id, string $senha): bool
    {
        $usuario = $this->buscarPorId($id);
        if (!$usuario || !password_verify($senha, (string) $usuario['senha_hash'])) {
            throw new DomainException('A senha está incorreta.');
        }
        $stmt = $this->pdo->prepare(
            "UPDATE usuarios SET ativo = 0 WHERE id = :id AND tipo = 'cliente'"
        );
        return $stmt->execute([':id' => $id]);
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
                    cpf,
                    email,
                    ativo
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

    public function contarClientesAtivos(): int
    {
        $stmt = $this->pdo->query(
            "SELECT COUNT(*) FROM usuarios WHERE tipo = 'cliente' AND ativo = 1"
        );
        return (int) $stmt->fetchColumn();
    }

    // Atualizar dados de um cliente
    public function atualizarCliente(int $id, array $dados): bool
    {
        $cpf = isset($dados['cpf']) && trim((string) $dados['cpf']) !== ''
            ? self::normalizarCpf((string) $dados['cpf'])
            : null;
        if ($cpf !== null && !self::cpfValido($cpf)) {
            throw new InvalidArgumentException('Informe um CPF válido.');
        }
        if ($cpf !== null) {
            $existente = $this->buscarPorCpf($cpf);
            if ($existente && (int) $existente['id'] !== $id) {
                throw new DomainException('Este CPF já está cadastrado em outra conta.');
            }
        }
        $sql = "UPDATE usuarios SET
                    nome_completo = :nome_completo,
                    nome_usuario = :nome_usuario,
                    telefone = :telefone,
                    data_nascimento = :data_nascimento,
                    cpf = :cpf,
                    email = :email
                WHERE id = :id
                AND tipo = 'cliente'";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            ':nome_completo' => $dados['nome_completo'],
            ':nome_usuario' => $dados['nome_usuario'] ?: null,
            ':telefone' => $dados['telefone'] ?: null,
            ':data_nascimento' => $dados['data_nascimento'] ?: null,
            ':cpf' => $cpf,
            ':email' => $dados['email'],
            ':id' => $id
        ]);
    }
    
    // Exclusão administrativa usa desativação lógica para preservar o histórico.
    public function excluirCliente(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE usuarios SET ativo = 0
             WHERE id = :id AND tipo = 'cliente'"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function reativarCliente(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE usuarios SET ativo = 1
             WHERE id = :id AND tipo = 'cliente'"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->rowCount() > 0;
    }
}