<?php

require_once __DIR__ . '/../../../backend/services/sessao.php';
iniciar_sessao();
require_once __DIR__ . '/../../../backend/services/entrada.php';
normalizar_entrada();

require_once __DIR__ . '/../../../backend/models/usuario.php';

// Somente administradores autenticados podem acessar esta página.
if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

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

    header('Location: ../login.php');
    exit;
}

// Função para proteger a saída de dados.
function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

$nomeAdmin = trim((string) ($admin['nome_completo'] ?? 'Administrador'));

if ($nomeAdmin === '') {
    $nomeAdmin = 'Administrador';
}

$inicial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($nomeAdmin, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($nomeAdmin, 0, 1));

// Busca os clientes cadastrados.
$clientes = $usuarioModel->listarClientes();

// Pesquisa por nome, nome de usuário, e-mail ou telefone.
$pesquisa = trim((string) ($_GET['busca'] ?? ''));

if ($pesquisa !== '') {
    $clientes = array_filter($clientes, function ($cliente) use ($pesquisa) {
        $campos = [
            $cliente['nome_completo'] ?? '',
            $cliente['nome_usuario'] ?? '',
            $cliente['email'] ?? '',
            $cliente['telefone'] ?? ''
        ];

        foreach ($campos as $campo) {
            if (stripos((string) $campo, $pesquisa) !== false) {
                return true;
            }
        }

        return false;
    });

    $clientes = array_values($clientes);
}

$totalClientes = count($clientes);

// Recuperar mensagens de feedback da sessão.
$mensagemSucesso = $_SESSION['mensagem_sucesso'] ?? '';
$mensagemErro = $_SESSION['mensagem_erro'] ?? '';

// Exibir cada mensagem apenas uma vez.
unset(
    $_SESSION['mensagem_sucesso'],
    $_SESSION['mensagem_erro']
);

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">

    <title>Clientes | Painel Administrativo - Estilo Barbearia</title>

    <link rel="stylesheet" href="../../css/admin.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">

    <style>
        .clients-card {
            padding: 26px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
        }

        .clients-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            margin-bottom: 24px;
        }

        .clients-header h2 {
            font-family: 'Kadwa', serif;
            font-size: 21px;
        }

        .clients-header p {
            margin-top: 5px;
            color: var(--gray);
            font-size: 13px;
        }

        .clients-count {
            color: var(--gold);
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-bottom: 24px;
        }

        .search-form input {
            width: 100%;
            min-width: 0;
            padding: 13px 15px;
            background: #101010;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--white);
            font-family: inherit;
            font-size: 14px;
            outline: none;
        }

        .search-form input:focus {
            border-color: var(--gold);
        }

        .search-form button {
            padding: 0 22px;
            background: var(--gold);
            border: none;
            border-radius: 8px;
            color: #111;
            font-family: inherit;
            font-weight: 700;
            cursor: pointer;
        }

        .clear-search {
            display: flex;
            align-items: center;
            color: var(--gray);
            font-size: 13px;
            white-space: nowrap;
        }

        .table-container {
            width: 100%;
            overflow-x: auto;
        }

        .clients-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .clients-table th {
            padding: 15px 12px;
            color: var(--muted);
            font-size: 11px;
            letter-spacing: .8px;
            text-transform: uppercase;
            border-bottom: 1px solid var(--border);
        }

        .clients-table td {
            padding: 17px 12px;
            color: var(--gray);
            font-size: 13px;
            border-bottom: 1px solid var(--border);
        }

        .clients-table tbody tr:last-child td {
            border-bottom: none;
        }

        .client-name {
            color: var(--white);
            font-weight: 600;
        }

        .empty-state {
            padding: 45px 20px;
            text-align: center;
            color: var(--gray);
        }

        .empty-state strong {
            display: block;
            margin-bottom: 8px;
            color: var(--white);
            font-size: 15px;
        }

        .empty-state p {
            font-size: 13px;
            line-height: 1.6;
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
            .clients-card {
                padding: 18px;
            }

            .clients-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 8px;
            }

            .search-form {
                flex-wrap: wrap;
            }

            .search-form button {
                min-height: 43px;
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

            <a href="clientes.php" class="nav-item active" aria-current="page">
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
                    <?= escapar($inicial) ?>
                </div>

                <div class="user-details">
                    <strong><?= escapar($nomeAdmin) ?></strong>
                    <span>Administrador</span>
                </div>
            </div>
        </header>

        <section class="page-title">
            <span class="section-label">GERENCIAMENTO</span>

            <h1>Clientes</h1>

            <p>
                Consulte os clientes cadastrados na Estilo Barbearia.
            </p>
        </section>

        <section class="clients-card">
            <?php if ($mensagemSucesso !== ''): ?>
                <div class="feedback-message feedback-success" role="status">
                    <?= escapar((string) $mensagemSucesso) ?>
                </div>
            <?php endif; ?>

            <?php if ($mensagemErro !== ''): ?>
                <div class="feedback-message feedback-error" role="alert">
                    <?= escapar((string) $mensagemErro) ?>
                </div>
            <?php endif; ?>
            <div class="clients-header">
                <div>
                    <h2>Lista de clientes</h2>
                    <p>Consulte as informações das contas cadastradas.</p>
                </div>

                <span class="clients-count">
                    <?= $totalClientes ?>
                    <?= $totalClientes === 1 ? 'cliente encontrado' : 'clientes encontrados' ?>
                </span>
            </div>

            <form method="GET" action="clientes.php" class="search-form">
                <input
                    type="search"
                    name="busca"
                    placeholder="Pesquisar por nome, usuário, e-mail ou telefone..."
                    value="<?= escapar($pesquisa) ?>"
                    aria-label="Pesquisar clientes"
                >

                <button type="submit">Pesquisar</button>

                <?php if ($pesquisa !== ''): ?>
                    <a href="clientes.php" class="clear-search">Limpar</a>
                <?php endif; ?>
            </form>

            <?php if (empty($clientes)): ?>

                <div class="empty-state">
                    <strong>
                        <?= $pesquisa !== ''
                            ? 'Nenhum cliente encontrado.'
                            : 'Nenhum cliente cadastrado.' ?>
                    </strong>

                    <p>
                        <?= $pesquisa !== ''
                            ? 'Tente pesquisar utilizando outros termos.'
                            : 'Os clientes cadastrados aparecerão nesta área.' ?>
                    </p>
                </div>

            <?php else: ?>

                <div class="table-container">
                    <table class="clients-table">

                        <thead>
                            <tr>
                                <th>Nome completo</th>
                                <th>Nome de usuário</th>
                                <th>E-mail</th>
                                <th>Telefone</th>
                                <th>Ações</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($clientes as $cliente): ?>

                                <tr>
                                    <td class="client-name">
                                        <?= escapar((string) ($cliente['nome_completo'] ?? '')) ?>
                                    </td>

                                    <td>
                                        <?= escapar((string) ($cliente['nome_usuario'] ?? '—')) ?: '—' ?>
                                    </td>

                                    <td>
                                        <?= escapar((string) ($cliente['email'] ?? '')) ?>
                                    </td>

                                    <td>
                                        <?= escapar((string) ($cliente['telefone'] ?? '')) ?: '—' ?>
                                    </td>
                                    <td>
                                        <a
                                            href="cliente.php?id=<?= (int) $cliente['id'] ?>"
                                            style="color: var(--gold); text-decoration: none; font-weight: 600;"
                                        >
                                            Ver detalhes →
                                        </a>
                                    </td>
                                </tr>

                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>
        </section>

        <footer class="page-footer">
            Estilo Barbearia · Painel Administrativo
        </footer>
    </main>
</div>
</body>
</html>