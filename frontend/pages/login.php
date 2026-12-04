<?php

require_once __DIR__ . '/../../backend/services/sessao.php';
iniciar_sessao();
require_once __DIR__ . '/../../backend/services/entrada.php';
normalizar_entrada();

require_once __DIR__ . '/../../backend/controllers/auth_controller.php';

// Páginas do cliente para onde o login pode devolver o usuário (?destino=).
// Lista fechada: nunca aceita um endereço livre, o que evitaria redirecionamento para outro site.
$destinosPermitidos = [
    'rotine.php', 'meuPerfil.php', 'meusAgendamentos.php', 'notificacao.php',
    'seguranca.php', 'privacidadeConta.php', 'privacidadeContaConfirmar.php'
];
$destino = $_POST['destino'] ?? $_GET['destino'] ?? '';
if (!is_string($destino) || !in_array($destino, $destinosPermitidos, true)) {
    $destino = '';
}

// O cliente entra sempre por meuPerfil.php: é ali que a interface fica sabendo da sessão real
// (data-sessao-real) e, em seguida, o navegacao.js leva o cliente ao destino pedido.
$paginaInicialCliente = 'meuPerfil.php' . ($destino !== '' ? '?destino=' . rawurlencode($destino) : '');

// Redirecionar usuários que já estão autenticados
if (isset($_SESSION['usuario'])) {
    if ($_SESSION['usuario']['tipo'] === 'admin') {
        header('Location: admin/index.php');
    } else {
        header('Location: ' . $paginaInicialCliente);
    }

    exit;
}

// Gerar token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensagem = '';
$tipoMensagem = '';

$email = '';

// Processar login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = strtolower(trim($_POST['email'] ?? ''));
    $senha = $_POST['senha'] ?? '';
    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        $mensagem = 'Solicitação inválida. Atualize a página.';
        $tipoMensagem = 'erro';

    } else {

        try {

            $authController = new AuthController();

            $resultado = $authController->login($email, $senha);

            if ($resultado['sucesso']) {

                // Gerar novo token após autenticação
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                // Redirecionar conforme o tipo de usuário
                if ($resultado['tipo'] === 'admin') {
                    header('Location: admin/index.php');
                } else {
                    header('Location: ' . $paginaInicialCliente);
                }

                exit;

            } else {

                $mensagem = $resultado['mensagem'];
                $tipoMensagem = 'erro';

            }

        } catch (PDOException $e) {

            $mensagem = 'Não foi possível realizar o login. Tente novamente.';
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
<html lang="pt-BR" data-sessao-real="nenhuma">

<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Estilo Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #080808;
            color: white;
            font-family: 'Instrument Sans', sans-serif;
        }

        .login-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
            background: #080808;
        }

        /* Imagem lateral */
        .login-image {
            width: 32%;
            height: 100vh;
        }

        .login-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Conteúdo principal */
        .login-content {
            flex: 1;
            max-width: 850px;
            margin: 0 auto;
            padding: 82px 70px 64px;
            display: flex;
            flex-direction: column;
            gap: 28px;
        }

        /* Cabeçalho */
        .brand-name {
            color: #E9C664;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .login-header {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .login-header h1 {
            font-family: 'Kadwa', serif;
            font-size: 42px;
            line-height: 1.12;
            text-transform: uppercase;
        }

        .login-header p {
            color: #999999;
            font-size: 15px;
            line-height: 1.5;
        }

        /* Navegação entre login e cadastro */
        .login-tabs {
            display: flex;
            padding: 5px;
            background: #151515;
            border-radius: 999px;
        }

        .login-tabs a {
            flex: 1;
            padding: 12px;
            text-align: center;
            color: #999999;
            font-size: 14px;
            text-decoration: none;
            border-radius: 999px;
        }

        .login-tabs .active {
            background: #E9C664;
            color: #080808;
            font-weight: 700;
        }

        /* Formulário */
        .login-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
        }

        .form-group label {
            color: #E9C664;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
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

        /* Opções de acesso */
        .login-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 9px;
            color: #999999;
            font-size: 13px;
        }

        .remember-me input {
            accent-color: #E9C664;
            width: 18px;
            height: 18px;
        }

        .forgot-password {
            color: #E9C664;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
        }

        .mensagem {
            padding: 14px;
            border-radius: 8px;
            font-size: 14px;
            line-height: 20px;
        }

        .mensagem.erro {
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid #dc3545;
            color: #ff8b94;
        }

        /* Botão de acesso */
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
            background: #D8B653;
        }

        /* Rodapé */
        .login-footer {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            text-align: center;
        }

        .login-footer p {
            color: #999999;
            font-size: 14px;
        }

        .login-footer a {
            color: #E9C664;
            font-weight: 700;
            text-decoration: none;
        }

        .login-footer .terms {
            font-size: 13px;
            line-height: 1.5;
        }

        /* Responsividade */
        @media (max-width: 900px) {
            .login-image {
                display: none;
            }

            .login-content {
                width: 100%;
                padding: 50px 24px;
            }
        }

        @media (max-width: 500px) {
            .login-header h1 {
                font-size: 32px;
            }

            .login-options {
                flex-wrap: wrap;
            }
        }
    </style>
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>

<body>

    <div class="login-container">

        <!-- Imagem lateral -->
        <div class="login-image">
            <img src="../assets/images/main-background.png" alt="Interior da barbearia">
        </div>

        <!-- Conteúdo do login -->
        <main class="login-content">

            <header class="login-header">
                <span class="brand-name">ESTILO BARBEARIA</span>

                <h1>Bem-vindo de volta</h1>

                <p>
                    Entre para acessar seus horários, benefícios e tudo
                    o que preparamos para o seu próximo corte.
                </p>
            </header>

            <!-- Navegação -->
            <nav class="login-tabs">
                <a href="login.php" class="active">Entrar</a>
                <a href="cadastro.php">Criar conta</a>
            </nav>

            <!-- Mensagens -->
            <?php if ($mensagem !== ''): ?>
                <div class="mensagem <?= escapar($tipoMensagem) ?>" role="alert">
                    <?= escapar($mensagem) ?>
                </div>
            <?php endif; ?>

            <!-- Formulário -->
            <form class="login-form" id="login-form" method="POST" action="login.php">

                <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="destino" value="<?= escapar($destino) ?>">

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= escapar($email) ?>"
                        placeholder="seuemail@exemplo.com"
                        maxlength="191"
                        autocomplete="username"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">Senha</label>
                    <input
                        type="password"
                        id="password"
                        name="senha"
                        placeholder="Digite sua senha"
                        autocomplete="current-password"
                        required
                    >
                </div>

                <!-- Opções -->
                <div class="login-options">

                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        Lembrar de mim
                    </label>

                    <a href="#" class="forgot-password">
                        Esqueceu a senha?
                    </a>

                </div>

            </form>

            <!-- Botão -->
            <button type="submit" form="login-form" class="submit-button">
                Entrar na minha conta
            </button>

            <!-- Rodapé -->
            <footer class="login-footer">

                <p>
                    Ainda não tem uma conta?
                    <a href="cadastro.php">Criar conta</a>
                </p>

                <p class="terms">
                    Ao continuar, você concorda com os Termos de Uso
                    e Política de Privacidade.
                </p>

            </footer>

        </main>

    </div>

  <script src="../js/main.js" defer></script>
</body>

</html>