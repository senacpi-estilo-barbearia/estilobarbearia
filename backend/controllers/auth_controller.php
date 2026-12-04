<?php

require_once __DIR__ . '/../models/usuario.php';

class AuthController
{
    private Usuario $usuarioModel;

    public function __construct()
    {
        $this->usuarioModel = new Usuario();
    }

    // Iniciar sessão, caso ainda não esteja iniciada
    private function iniciarSessao(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // Cadastrar cliente
    public function cadastrar(array $dados): array
    {
        $nome = trim($dados['nome_completo'] ?? '');
        $email = strtolower(trim($dados['email'] ?? ''));
        $senha = $dados['senha'] ?? '';

        $nomeUsuario = trim($dados['nome_usuario'] ?? '');
        $telefone = trim($dados['telefone'] ?? '');
        $nascimento = $dados['data_nascimento'] ?? '';
        $cpf = Usuario::normalizarCpf((string) ($dados['cpf'] ?? ''));

        // Validar campos obrigatórios
        if ($nome === '' || $email === '' || $senha === '') {
            return [
                'sucesso' => false,
                'mensagem' => 'Preencha todos os campos obrigatórios.'
            ];
        }

        // Validar e-mail
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'sucesso' => false,
                'mensagem' => 'Informe um e-mail válido.'
            ];
        }

        if ($cpf === '' || !Usuario::cpfValido($cpf)) {
            return [
                'sucesso' => false,
                'mensagem' => 'Informe um CPF válido.'
            ];
        }

        if ($this->usuarioModel->buscarPorCpf($cpf)) {
            return [
                'sucesso' => false,
                'mensagem' => 'Este CPF já está cadastrado.'
            ];
        }

        // Validar senha
        if (strlen($senha) < 8) {
            return [
                'sucesso' => false,
                'mensagem' => 'A senha deve possuir pelo menos 8 caracteres.'
            ];
        }

        // Validar data de nascimento
        if ($nascimento !== '') {
            $data = DateTime::createFromFormat('!Y-m-d', $nascimento);

            if (!$data || $data->format('Y-m-d') !== $nascimento) {
                return [
                    'sucesso' => false,
                    'mensagem' => 'Informe uma data de nascimento válida.'
                ];
            }
        }

        // Verificar se o e-mail já está cadastrado
        if ($this->usuarioModel->buscarPorEmail($email)) {
            return [
                'sucesso' => false,
                'mensagem' => 'Este e-mail já está cadastrado.'
            ];
        }

        try {
            $id = $this->usuarioModel->criar([
                'nome_completo' => $nome,
                'nome_usuario' => $nomeUsuario,
                'telefone' => $telefone,
                'data_nascimento' => $nascimento,
                'cpf' => $cpf,
                'email' => $email,
                'senha' => $senha
            ]);

            return [
                'sucesso' => true,
                'mensagem' => 'Conta criada com sucesso!',
                'id' => $id
            ];

        } catch (PDOException $e) {
            return [
                'sucesso' => false,
                'mensagem' => 'Não foi possível realizar o cadastro.'
            ];
        }
    }

    // Realizar login
    public function login(string $email, string $senha): array
    {
        $email = strtolower(trim($email));

        if ($email === '' || $senha === '') {
            return [
                'sucesso' => false,
                'mensagem' => 'Informe seu e-mail e sua senha.'
            ];
        }

        // Buscar usuário
        $usuario = $this->usuarioModel->buscarPorEmail($email);

        // Verificar existência e senha
        if (
            !$usuario ||
            !password_verify($senha, $usuario['senha_hash'])
        ) {
            return [
                'sucesso' => false,
                'mensagem' => 'E-mail ou senha incorretos.'
            ];
        }

        if (array_key_exists('ativo', $usuario) && (int) $usuario['ativo'] !== 1) {
            return [
                'sucesso' => false,
                'mensagem' => 'Esta conta está desativada.'
            ];
        }

        // Verificar tipo de conta
        if (!in_array($usuario['tipo'], ['cliente', 'admin'], true)) {
            return [
                'sucesso' => false,
                'mensagem' => 'Tipo de conta inválido.'
            ];
        }

        // Criar sessão
        $this->iniciarSessao();

        session_regenerate_id(true);

        $_SESSION['usuario'] = [
            'id' => (int) $usuario['id'],
            'nome' => $usuario['nome_completo'],
            'email' => $usuario['email'],
            'tipo' => $usuario['tipo']
        ];

        return [
            'sucesso' => true,
            'mensagem' => 'Login realizado com sucesso!',
            'tipo' => $usuario['tipo']
        ];
    }

    // Encerrar sessão
    public function logout(): void
    {
        $this->iniciarSessao();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();

            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }
}
