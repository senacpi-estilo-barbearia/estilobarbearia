<?php

require_once __DIR__ . '/../../../backend/services/sessao.php';
iniciar_sessao();
require_once __DIR__ . '/../../../backend/services/entrada.php';
normalizar_entrada();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

require_once __DIR__ . '/../../../backend/models/usuario.php';

// Verifica se existe uma sessão autenticada.
if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

// Somente administradores podem acessar.
if (($_SESSION['usuario']['tipo'] ?? '') !== 'admin') {
    header('Location: ../meuPerfil.php');
    exit;
}

$usuarioModel = new Usuario();

$idAdmin = (int) ($_SESSION['usuario']['id'] ?? 0);

// Confirma o tipo de conta diretamente no banco.
$admin = $usuarioModel->buscarPorId($idAdmin);

if (!$admin || ($admin['tipo'] ?? '') !== 'admin') {
    $_SESSION = [];
    session_destroy();

    header('Location: ../login.php');
    exit;
}

// Valida o ID recebido pela URL.
$idCliente = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$idCliente || $idCliente <= 0) {
    header('Location: clientes.php');
    exit;
}

// Busca o cliente.
$cliente = $usuarioModel->buscarPorId($idCliente);

// Impede a visualização de administradores ou IDs inexistentes.
if (!$cliente || ($cliente['tipo'] ?? '') !== 'cliente') {
    header('Location: clientes.php');
    exit;
}

// Protege a exibição dos dados.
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

$nomeCliente = (string) ($cliente['nome_completo'] ?? '');

// Formata a data de nascimento.
$dataNascimento = 'Não informado';

if (!empty($cliente['data_nascimento'])) {
    $data = strtotime($cliente['data_nascimento']);

    if ($data !== false) {
        $dataNascimento = date('d/m/Y', $data);
    }
}

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">

    <title>Detalhes do Cliente | Estilo Barbearia</title>

    <link rel="stylesheet" href="../../css/admin.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">

    <style>
        .detail-card {
            padding: 28px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .client-heading {
            display: flex;
            align-items: center;
            gap: 18px;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--border);
        }

        .client-avatar {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            flex-shrink: 0;
            background: var(--gold);
            border-radius: 50%;
            color: #111;
            font-size: 25px;
            font-weight: 700;
        }

        .client-heading h2 {
            font-family: 'Kadwa', serif;
            font-size: 21px;
            color: var(--white);
        }

        .client-heading p {
            margin-top: 5px;
            color: var(--gray);
            font-size: 13px;
        }

        .client-fields {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
            padding: 28px 0;
        }

        .field-label {
            display: block;
            margin-bottom: 8px;
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            letter-spacing: .8px;
            text-transform: uppercase;
        }

        .field-value {
            color: var(--white);
            font-size: 14px;
            overflow-wrap: anywhere;
        }

        .client-type {
            display: inline-block;
            padding: 6px 12px;
            background: rgba(212, 175, 55, .12);
            border: 1px solid rgba(212, 175, 55, .3);
            border-radius: 20px;
            color: var(--gold);
            font-size: 12px;
            font-weight: 600;
        }

        .back-button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 18px;
            background: var(--gold);
            border-radius: 8px;
            color: #111;
            font-size: 13px;
            font-weight: 700;
            text-decoration: none;
            transition: opacity .2s;
        }

        .back-button:hover {
            opacity: .85;
        }

        .delete-button {
            padding: 12px 20px;
            border: 1px solid #dc3545;
            border-radius: 8px;
            background: transparent;
            color: #dc3545;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }

        .delete-button:hover {
            background: #dc3545;
            color: white;
        }

        .feedback-message {
            padding: 14px 18px;
            margin-bottom: 20px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }

        .feedback-success {
            background: rgba(40, 167, 69, 0.12);
            border: 1px solid rgba(40, 167, 69, 0.4);
            color: #5bd879;
        }

        .feedback-error {
            background: rgba(220, 53, 69, 0.12);
            border: 1px solid rgba(220, 53, 69, 0.4);
            color: #ff6b78;
        }

        @media (max-width: 600px) {
            .detail-card {
                padding: 20px;
            }

            .client-fields {
                grid-template-columns: 1fr;
                gap: 20px;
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

            <h1>Detalhes do cliente</h1>

            <p>
                Consulte as informações da conta selecionada.
            </p>

        </section>

        <section class="detail-card">

            <div class="client-heading">

                <div class="client-avatar">
                    <?php
                    $inicialCliente = function_exists('mb_substr')
                        ? mb_strtoupper(mb_substr($nomeCliente, 0, 1, 'UTF-8'), 'UTF-8')
                        : strtoupper(substr($nomeCliente, 0, 1));

                    echo escapar($inicialCliente);
                    ?>
                </div>

                <div>
                    <h2><?= escapar($nomeCliente) ?></h2>
                    <p>Cliente cadastrado na Estilo Barbearia</p>
                </div>

            </div>

            <div class="client-fields">

                <div>
                    <span class="field-label">ID do cliente</span>
                    <p class="field-value">
                        #<?= (int) $cliente['id'] ?>
                    </p>
                </div>

                <div>
                    <span class="field-label">Tipo de conta</span>
                    <span class="client-type">Cliente</span>
                </div>

                <div>
                    <span class="field-label">Nome completo</span>
                    <p class="field-value">
                        <?= escapar($nomeCliente) ?>
                    </p>
                </div>

                <div>
                    <span class="field-label">Nome de usuário</span>
                    <p class="field-value">
                        <?= escapar((string) ($cliente['nome_usuario'] ?: 'Não informado')) ?>
                    </p>
                </div>

                <div>
                    <span class="field-label">E-mail</span>
                    <p class="field-value">
                        <?= escapar((string) $cliente['email']) ?>
                    </p>
                </div>

                <div>
                    <span class="field-label">Telefone</span>
                    <p class="field-value">
                        <?= escapar((string) ($cliente['telefone'] ?: 'Não informado')) ?>
                    </p>
                </div>

                <div>
                    <span class="field-label">Data de nascimento</span>
                    <p class="field-value">
                        <?= escapar($dataNascimento) ?>
                    </p>
                </div>

            </div>

            <div style="display: flex; gap: 12px; flex-wrap: wrap;">

                <a href="editar_cliente.php?id=<?= (int) $cliente['id'] ?>"
                   class="back-button">
                    ✎ Editar cliente
                </a>

                <a href="clientes.php"
                   class="back-button"
                   style="background: transparent; border: 1px solid var(--border); color: var(--white);">
                    ← Voltar para clientes
                </a>

                <form
                    action="excluir_cliente.php"
                    method="POST"
                    onsubmit="return confirm('Tem certeza de que deseja excluir este cliente? Essa ação não poderá ser desfeita.');"
                >
                    <input
                        type="hidden"
                        name="id"
                        value="<?= (int) $cliente['id'] ?>"
                    >

                    <input
                        type="hidden"
                        name="csrf_token"
                        value="<?= htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') ?>"
                    >

                    <button
                        type="submit"
                        class="delete-button"
                    >
                        🗑 Excluir cliente
                    </button>
                </form>
            </div>

        </section>

        <footer class="page-footer">
            Estilo Barbearia · Painel Administrativo
        </footer>
    </main>
</div>
</body>
</html>