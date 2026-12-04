<?php

session_start();

require_once __DIR__ . '/../../backend/controllers/auth_controller.php';

// Token de proteção CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensagem = '';
$tipoMensagem = '';

$valores = [
    'nome_completo' => '',
    'telefone' => '',
    'data_nascimento' => '',
    'cpf' => '',
    'email' => ''
];

// Recuperar mensagem após redirecionamento
if (isset($_SESSION['flash_cadastro'])) {
    $mensagem = $_SESSION['flash_cadastro']['mensagem'];
    $tipoMensagem = $_SESSION['flash_cadastro']['tipo'];

    unset($_SESSION['flash_cadastro']);
}

// Processar formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $valores = [
        'nome_completo' => trim($_POST['nome_completo'] ?? ''),
        'telefone' => trim($_POST['telefone'] ?? ''),
        'data_nascimento' => trim($_POST['data_nascimento'] ?? ''),
        'cpf' => trim($_POST['cpf'] ?? ''),
        'email' => strtolower(trim($_POST['email'] ?? ''))
    ];

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        $mensagem = 'Solicitação inválida. Atualize a página e tente novamente.';
        $tipoMensagem = 'erro';

    } else {

        $authController = new AuthController();

        $resultado = $authController->cadastrar([
            'nome_completo' => $valores['nome_completo'],
            'nome_usuario' => '',
            'telefone' => $valores['telefone'],
            'data_nascimento' => $valores['data_nascimento'],
            'cpf' => $valores['cpf'],
            'email' => $valores['email'],
            'senha' => $_POST['senha'] ?? ''
        ]);

        if ($resultado['sucesso']) {

            // Gerar novo token após o cadastro
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            $_SESSION['flash_cadastro'] = [
                'mensagem' => $resultado['mensagem'],
                'tipo' => 'sucesso'
            ];

            header('Location: cadastro.php');
            exit;

        } else {
            $mensagem = $resultado['mensagem'];
            $tipoMensagem = 'erro';
        }
    }
}

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Criar conta - Estilo Barbearia</title>
    <link rel="stylesheet" href="../css/site-responsive.css">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #080808;
            font-family: 'Instrument Sans', sans-serif;
            color: white;
        }

        .register-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
            background: #080808;
        }

        .register-image {
            width: 32%;
            height: 100vh;
        }

        .register-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .register-content {
            flex: 1;
            max-width: 850px;
            margin: 0 auto;
            padding: 52px 70px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .brand-name,
        .avatar-section label,
        .form-group label {
            color: #E9C664;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        h1 {
            font-family: 'Kadwa', serif;
            font-size: 42px;
            text-transform: uppercase;
        }

        .register-tabs {
            display: flex;
            padding: 5px;
            background: #151515;
            border-radius: 999px;
        }

        .register-tabs a {
            flex: 1;
            padding: 12px;
            text-align: center;
            color: #999;
            text-decoration: none;
            font-size: 12px;
        }

        .register-tabs .active {
            background: #E9C664;
            color: #080808;
            border-radius: 999px;
            font-weight: 700;
        }

        .avatar-section {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .avatar-list {
            display: flex;
            gap: 14px;
        }

        .avatar {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            border: 1px solid #444;
            background: #1D1D1D;
            cursor: pointer;
        }

        .avatar.selected {
            border: 3px solid #E9C664;
        }

        .register-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            flex: 1;
        }

        .form-row {
            display: flex;
            gap: 14px;
        }

        .form-group input {
            width: 100%;
            height: 50px;
            padding: 0 16px;
            background: #1D1D1D;
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 8px;
            color: white;
            outline: none;
        }

        .form-group input:focus {
            border-color: #E9C664;
        }

        .submit-button {
            width: 100%;
            padding: 14px 22px;
            background: #E9C664;
            border: none;
            border-radius: 8px;
            color: #080808;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #d8b653;
        }

        .mensagem {
            padding: 14px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 20px;
        }

        .mensagem.sucesso {
            background: rgba(46, 160, 67, 0.15);
            border: 1px solid #2ea043;
            color: #7ee787;
        }

        .mensagem.erro {
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid #dc3545;
            color: #ff8b94;
        }

        footer {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        footer p {
            color: #999;
            font-size: 12px;
            line-height: 18px;
        }

        footer a {
            color: #E9C664;
            text-decoration: none;
        }

        .login-link {
            font-size: 14px;
            font-weight: 700;
        }

        @media (max-width: 900px) {

            .register-image {
                display: none;
            }

            .register-content {
                width: 100%;
                padding: 40px 24px;
            }
        }

        @media (max-width: 500px) {

            .form-row {
                flex-direction: column;
            }

            h1 {
                font-size: 32px;
            }
        }

    </style>
</head>

<body>

    <div class="register-container">

        <div class="register-image">

            <img
                src="../assets/images/main-background.png"
                alt="Barbearia"
            >

        </div>

        <main class="register-content">

            <header>

                <span class="brand-name">
                    ESTILO BARBEARIA
                </span>

                <h1>Sua cadeira está reservada</h1>

            </header>

            <nav class="register-tabs">

                <a href="login.php">
                    Entrar
                </a>

                <a href="cadastro.php" class="active">
                    Criar conta
                </a>

            </nav>

            <?php if ($mensagem !== ''): ?>

                <div
                    class="mensagem <?= escapar($tipoMensagem) ?>"
                    role="alert"
                >
                    <?= escapar($mensagem) ?>

                    <?php if ($tipoMensagem === 'sucesso'): ?>

                        <p style="margin-top: 8px;">
                            <a href="login.php">
                                Faça login para acessar sua conta.
                            </a>
                        </p>

                    <?php endif; ?>

                </div>

            <?php endif; ?>

            <form
                class="register-form"
                method="POST"
                action="cadastro.php"
            >

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= escapar($_SESSION['csrf_token']) ?>"
                >

                <div class="form-group">

                    <label for="name">
                        Nome completo
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="nome_completo"
                        placeholder="Digite seu nome completo"
                        value="<?= escapar($valores['nome_completo']) ?>"
                        maxlength="150"
                        autocomplete="name"
                        required
                    >

                </div>

                <div class="form-row">

                    <div class="form-group">

                        <label for="phone">
                            Telefone
                        </label>

                        <input
                            type="tel"
                            id="phone"
                            name="telefone"
                            placeholder="(00) 00000-0000"
                            value="<?= escapar($valores['telefone']) ?>"
                            maxlength="20"
                            autocomplete="tel"
                        >

                    </div>

                    <div class="form-group">

                        <label for="birth">
                            Data de nascimento
                        </label>

                        <input
                            type="date"
                            id="birth"
                            name="data_nascimento"
                            value="<?= escapar($valores['data_nascimento']) ?>"
                            autocomplete="bday"
                        >

                    </div>

                </div>

                <div class="form-group">
                    <label for="cpf">CPF</label>
                    <input
                        type="text"
                        id="cpf"
                        name="cpf"
                        placeholder="000.000.000-00"
                        value="<?= escapar($valores['cpf']) ?>"
                        maxlength="14"
                        inputmode="numeric"
                        autocomplete="off"
                        required
                    >
                </div>

                <div class="form-group">

                    <label for="email">
                        E-mail
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="seuemail@exemplo.com"
                        value="<?= escapar($valores['email']) ?>"
                        maxlength="191"
                        autocomplete="email"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="password">
                        Senha
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="senha"
                        placeholder="Mínimo de 8 caracteres"
                        minlength="8"
                        autocomplete="new-password"
                        required
                    >

                </div>

                <button
                    type="submit"
                    class="submit-button"
                >
                    Criar minha conta
                </button>

            </form>

            <footer>

                <p>
                    Ao continuar, você concorda com os Termos de Uso e a
                    <a href="privacidadeConta.php">Política de Privacidade</a>.
                </p>

                <a href="login.php" class="login-link">
                    Já tem conta? Entrar
                </a>

            </footer>

        </main>

    </div>

</body>

</html>