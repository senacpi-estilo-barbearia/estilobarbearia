<?php

require_once __DIR__ . '/../../../backend/services/sessao.php';
iniciar_sessao();
require_once __DIR__ . '/../../../backend/services/entrada.php';
normalizar_entrada();

require_once __DIR__ . '/../../../backend/models/usuario.php';

// Verifica autenticação.
if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

// Somente administradores.
if (($_SESSION['usuario']['tipo'] ?? '') !== 'admin') {
    header('Location: ../meuPerfil.php');
    exit;
}

$usuarioModel = new Usuario();

$idAdmin = (int) ($_SESSION['usuario']['id'] ?? 0);
$admin = $usuarioModel->buscarPorId($idAdmin);

// Confirma o tipo da conta no banco.
if (!$admin || ($admin['tipo'] ?? '') !== 'admin') {
    $_SESSION = [];
    session_destroy();

    header('Location: ../login.php');
    exit;
}

// Valida o ID do cliente.
$idCliente = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idCliente || $idCliente <= 0) {
    header('Location: clientes.php');
    exit;
}

$cliente = $usuarioModel->buscarPorId($idCliente);

if (!$cliente || ($cliente['tipo'] ?? '') !== 'cliente') {
    header('Location: clientes.php');
    exit;
}

// Token CSRF.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$csrfToken = $_SESSION['csrf_token'];

$erros = [];

$nome = $cliente['nome_completo'] ?? '';
$nomeUsuario = $cliente['nome_usuario'] ?? '';
$email = $cliente['email'] ?? '';
$telefone = $cliente['telefone'] ?? '';
$dataNascimento = $cliente['data_nascimento'] ?? '';

// Processamento do formulário.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $tokenEnviado = $_POST['csrf_token'] ?? '';

    if (!is_string($tokenEnviado) || !hash_equals($csrfToken, $tokenEnviado)) {
        $erros[] = 'Sessão de formulário inválida. Atualize a página e tente novamente.';
    }

    $nome = trim((string) ($_POST['nome_completo'] ?? ''));
    $nomeUsuario = trim((string) ($_POST['nome_usuario'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $telefone = trim((string) ($_POST['telefone'] ?? ''));
    $dataNascimento = trim((string) ($_POST['data_nascimento'] ?? ''));

    // Validação do nome.
    if ($nome === '') {
        $erros[] = 'Informe o nome completo do cliente.';
    }

    // Validação do e-mail.
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $erros[] = 'Informe um endereço de e-mail válido.';
    } else {
        $emailExistente = $usuarioModel->buscarPorEmail($email);

        if ($emailExistente && (int) $emailExistente['id'] !== $idCliente) {
            $erros[] = 'Este e-mail já está sendo utilizado por outra conta.';
        }
    }

    // Validação da data de nascimento.
    if ($dataNascimento !== '') {
        $dataValida = DateTime::createFromFormat('!Y-m-d', $dataNascimento);

        if (!$dataValida || $dataValida->format('Y-m-d') !== $dataNascimento || $dataValida > new DateTime('today')) {
            $erros[] = 'Informe uma data de nascimento válida.';
        }
    }

    // Validação do nome de usuário (mesmo formato exigido no perfil do cliente).
    if ($nomeUsuario !== '' && (!preg_match('/^[a-zA-Z0-9._]+$/', $nomeUsuario) || strlen($nomeUsuario) > 50)) {
        $erros[] = 'Nome de usuário inválido. Use apenas letras, números, ponto ou sublinhado, com até 50 caracteres.';
    }

    if (empty($erros)) {

        $dados = [
            'nome_completo' => $nome,
            'nome_usuario' => $nomeUsuario,
            'email' => $email,
            'telefone' => $telefone,
            'data_nascimento' => $dataNascimento
        ];

        try {
            $atualizado = $usuarioModel->atualizarCliente($idCliente, $dados);

            if ($atualizado) {
                header('Location: cliente.php?id=' . $idCliente . '&atualizado=1');
                exit;
            }

            $erros[] = 'Não foi possível atualizar os dados do cliente.';

        } catch (PDOException $e) {
            $erros[] = 'Ocorreu um erro ao atualizar os dados. Verifique as informações e tente novamente.';
        }
    }
}

// Proteção contra XSS.
function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

$nomeAdmin = trim((string) ($admin['nome_completo'] ?? 'Administrador'));

if ($nomeAdmin === '') {
    $nomeAdmin = 'Administrador';
}

$inicialAdmin = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($nomeAdmin, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($nomeAdmin, 0, 1));

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">

    <title>Editar Cliente | Estilo Barbearia</title>

    <link rel="stylesheet" href="../../css/admin.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">

    <style>
        .edit-card {
            padding: 28px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .edit-card h2 {
            margin-bottom: 8px;
            font-family: 'Kadwa', serif;
            font-size: 21px;
        }

        .edit-description {
            margin-bottom: 25px;
            color: var(--gray);
            font-size: 13px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 22px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .form-group.full {
            grid-column: 1 / -1;
        }

        .form-group label {
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .form-group input {
            width: 100%;
            padding: 13px 14px;
            background: #101010;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--white);
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .form-group input:focus {
            border-color: var(--gold);
        }

        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        .save-button,
        .cancel-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 43px;
            padding: 0 20px;
            border-radius: 8px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .save-button {
            background: var(--gold);
            border: none;
            color: #111;
        }

        .cancel-button {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--white);
        }

        .error-message {
            margin-bottom: 22px;
            padding: 15px;
            background: rgba(220, 60, 60, .1);
            border: 1px solid rgba(220, 60, 60, .35);
            border-radius: 8px;
            color: #ff9999;
            font-size: 13px;
        }

        .error-message ul {
            padding-left: 20px;
        }

        @media (max-width: 600px) {
            .edit-card {
                padding: 20px;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full {
                grid-column: auto;
            }

            .form-actions {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">

        <a href="../index.php" class="brand">
            <div class="brand-icon">✂</div>
            <div class="brand-name">
                ESTILO<br>BARBEARIA
            </div>
        </a>

        <div class="sidebar-section-label">PAINEL</div>

        <nav class="navigation" aria-label="Navegação administrativa">

            <a href="index.php" class="nav-item">
                <span>▦</span>
                Visão geral
            </a>

            <a href="agendamentos.php" class="nav-item">
                <span>▣</span>
                Agendamentos
            </a>

            <a href="pedidos.php" class="nav-item">
                <span>▤</span>
                Pedidos
            </a>

            <a href="clientes.php" class="nav-item active">
                <span>♙</span>
                Clientes
            </a>

            <a href="servicos.php" class="nav-item">
                <span>✂</span>
                Serviços
            </a>

            <a href="produtos.php" class="nav-item">
                <span>▤</span>
                Produtos
            </a>

            <a href="profissionais.php" class="nav-item">
                <span>♧</span>
                Profissionais
            </a>

        </nav>

        <div class="sidebar-section-label">CONTA</div>

        <nav class="navigation" aria-label="Configurações da conta">
            <a href="meuPerfil.php" class="nav-item">
                <span>♙</span>
                Meu perfil
            </a>
        </nav>

        <div class="sidebar-footer">

            <a href="../index.php" class="footer-button">
                ↩ Voltar ao site
            </a>

            <a href="../logout.php" class="footer-button logout">
                ⇥ Sair da conta
            </a>

        </div>

    </aside>

    <main class="main-content">

        <header class="top-header">

            <div>
                <span class="section-label">ÁREA ADMINISTRATIVA</span>
                <p class="header-subtitle">Gerenciamento da barbearia</p>
            </div>

            <div class="user-info">

                <div class="user-avatar-small">
                    <?= escapar($inicialAdmin) ?>
                </div>

                <div class="user-details">
                    <strong><?= escapar($nomeAdmin) ?></strong>
                    <span>Administrador</span>
                </div>

            </div>

        </header>

        <section class="page-title">

            <span class="section-label">GERENCIAMENTO</span>

            <h1>Editar cliente</h1>

            <p>Atualize as informações cadastrais do cliente.</p>

        </section>

        <section class="edit-card">

            <h2><?= escapar($cliente['nome_completo']) ?></h2>

            <p class="edit-description">
                ID do cliente: #<?= (int) $cliente['id'] ?>
            </p>

            <?php if (!empty($erros)): ?>

                <div class="error-message">
                    <ul>
                        <?php foreach ($erros as $erro): ?>
                            <li><?= escapar($erro) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>

            <?php endif; ?>

            <form method="POST" action="editar_cliente.php?id=<?= (int) $idCliente ?>">

                <input
                    type="hidden"
                    name="csrf_token"
                    value="<?= escapar($csrfToken) ?>"
                >

                <div class="form-grid">

                    <div class="form-group full">
                        <label for="nome_completo">Nome completo</label>

                        <input
                            type="text"
                            id="nome_completo"
                            name="nome_completo"
                            value="<?= escapar($nome) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="nome_usuario">Nome de usuário</label>

                        <input
                            type="text"
                            id="nome_usuario"
                            name="nome_usuario"
                            value="<?= escapar($nomeUsuario) ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail</label>

                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="<?= escapar($email) ?>"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label for="telefone">Telefone</label>

                        <input
                            type="tel"
                            id="telefone"
                            name="telefone"
                            value="<?= escapar($telefone) ?>"
                        >
                    </div>

                    <div class="form-group">
                        <label for="data_nascimento">Data de nascimento</label>

                        <input
                            type="date"
                            id="data_nascimento"
                            name="data_nascimento"
                            value="<?= escapar($dataNascimento) ?>"
                        >
                    </div>

                </div>

                <div class="form-actions">

                    <button type="submit" class="save-button">
                        Salvar alterações
                    </button>

                    <a href="cliente.php?id=<?= (int) $idCliente ?>" class="cancel-button">
                        Cancelar
                    </a>

                </div>

            </form>

        </section>

        <footer class="page-footer">
            Estilo Barbearia · Painel Administrativo
        </footer>

    </main>
</div>
</body>
</html>