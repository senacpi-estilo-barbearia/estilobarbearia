<?php

require_once __DIR__ . '/../models/usuario.php';
require_once __DIR__ . '/../services/sessao.php';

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
            iniciar_sessao();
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

        // Validar campos obrigatórios
        if ($nome === '' || $email === '' || $senha === '') {
            return [
                'sucesso' => false,
                'mensagem' => 'Preencha todos os campos obrigatórios.'
            ];
        }

        // Validar tamanhos (limites das colunas do banco)
        if (mb_strlen($nome, 'UTF-8') > 150) {
            return ['sucesso' => false, 'mensagem' => 'O nome completo deve ter no máximo 150 caracteres.'];
        }
        if (strlen($email) > 191) {
            return ['sucesso' => false, 'mensagem' => 'O e-mail deve ter no máximo 191 caracteres.'];
        }
        if (strlen($telefone) > 20) {
            return ['sucesso' => false, 'mensagem' => 'O telefone deve ter no máximo 20 caracteres.'];
        }
        if (strlen($nomeUsuario) > 50) {
            return ['sucesso' => false, 'mensagem' => 'O nome de usuário deve ter no máximo 50 caracteres.'];
        }

        // Validar e-mail
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'sucesso' => false,
                'mensagem' => 'Informe um e-mail válido.'
            ];
        }

        // Validar senha
        if (strlen($senha) < 8) {
            return [
                'sucesso' => false,
                'mensagem' => 'A senha deve possuir pelo menos 8 caracteres.'
            ];
        }

        // O bcrypt só considera os 72 primeiros bytes: senhas maiores seriam truncadas em silêncio.
        if (strlen($senha) > 72) {
            return [
                'sucesso' => false,
                'mensagem' => 'A senha deve possuir no máximo 72 caracteres.'
            ];
        }

        // Validar data de nascimento
        if ($nascimento !== '') {
            $data = DateTime::createFromFormat('!Y-m-d', $nascimento);

            if (!$data || $data->format('Y-m-d') !== $nascimento || $data > new DateTime('today')) {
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
    // Hash de uma senha qualquer, usado só para o tempo de resposta do login não revelar se o e-mail existe.
    private const HASH_FALSO = '$2y$10$05U0rzk7BRIY6.LzA49lFuS0HY5LQz99R9J42HQFBQulOnm8uSlKe';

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

        // Sempre confere um hash (um falso, se o e-mail não existe): o tempo de resposta é o mesmo.
        $senhaConfere = password_verify($senha, $usuario ? $usuario['senha_hash'] : self::HASH_FALSO);

        // Verificar existência e senha
        if (!$usuario || !$senhaConfere) {
            return [
                'sucesso' => false,
                'mensagem' => 'E-mail ou senha incorretos.'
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
