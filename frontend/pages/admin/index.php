<?php

session_start();

// Impedir acesso de usuários não autenticados.
if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

// Esta área é exclusiva para administradores.
if (($_SESSION['usuario']['tipo'] ?? '') !== 'admin') {
    header('Location: ../meuPerfil.php');
    exit;
}

$nomeAdmin = trim((string) ($_SESSION['usuario']['nome'] ?? 'Administrador'));

if ($nomeAdmin === '') {
    $nomeAdmin = 'Administrador';
}

$inicial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($nomeAdmin, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($nomeAdmin, 0, 1));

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
    <meta name="robots" content="noindex, nofollow">

    <title>Painel Administrativo | Estilo Barbearia</title>

    <link rel="stylesheet" href="../../css/admin.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
</head>

<body>

<div class="dashboard">

    <aside class="sidebar">

        <a href="../index.html" class="brand">
            <div class="brand-icon">✂</div>

            <div class="brand-name">
                ESTILO<br>BARBEARIA
            </div>
        </a>

        <div class="sidebar-section-label">PAINEL</div>

        <nav class="navigation" aria-label="Navegação administrativa">

            <a href="index.php" class="nav-item active" aria-current="page">
                <span>▦</span>
                Visão geral
            </a>

            <span class="nav-item disabled" aria-disabled="true">
                <span>▣</span>
                Agendamentos
                <small>Em breve</small>
            </span>

            <span class="nav-item disabled" aria-disabled="true">
                <span>♙</span>
                Clientes
                <small>Em breve</small>
            </span>

            <span class="nav-item disabled" aria-disabled="true">
                <span>✂</span>
                Serviços
                <small>Em breve</small>
            </span>

            <span class="nav-item disabled" aria-disabled="true">
                <span>▤</span>
                Produtos
                <small>Em breve</small>
            </span>

            <span class="nav-item disabled" aria-disabled="true">
                <span>♧</span>
                Profissionais
                <small>Em breve</small>
            </span>

        </nav>

        <!-- CONTA -->
        <div class="sidebar-section-label">CONTA</div>

        <nav class="navigation" aria-label="Configurações da conta">

            <a href="meuPerfil.php" class="nav-item">
                <span>♙</span>
                Meu perfil
            </a>

        </nav>

        <div class="sidebar-footer">

            <a href="../index.html" class="footer-button">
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

            <span class="section-label">VISÃO GERAL</span>

            <h1>Painel administrativo</h1>

            <p>
                Bem-vindo(a)! Aqui você poderá acompanhar e gerenciar a Estilo Barbearia.
            </p>

        </section>

        <section class="welcome-card">

            <div class="welcome-content">

                <span class="welcome-label">ESTILO BARBEARIA</span>

                <h2>Olá, <?= escapar($nomeAdmin) ?>!</h2>

                <p>
                    O ambiente administrativo está preparado. As ferramentas de gestão
                    serão disponibilizadas conforme os módulos forem implementados.
                </p>

            </div>

            <div class="welcome-icon" aria-hidden="true">✂</div>

        </section>

        <section class="section-heading">

            <div>
                <h2>Resumo do sistema</h2>
                <p>Indicadores que farão parte do painel.</p>
            </div>

        </section>

        <section class="summary-grid" aria-label="Indicadores administrativos">

            <article class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-icon">▣</span>
                    <span class="summary-status">Em desenvolvimento</span>
                </div>

                <p class="summary-label">Agendamentos</p>
                <strong class="summary-value">—</strong>

                <span class="summary-description">
                    Aguardando módulo de agendamentos
                </span>

            </article>

            <article class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-icon">♙</span>
                    <span class="summary-status">Em desenvolvimento</span>
                </div>

                <p class="summary-label">Clientes</p>
                <strong class="summary-value">—</strong>

                <span class="summary-description">
                    Aguardando módulo de clientes
                </span>

            </article>

            <article class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-icon">✂</span>
                    <span class="summary-status">Em desenvolvimento</span>
                </div>

                <p class="summary-label">Serviços</p>
                <strong class="summary-value">—</strong>

                <span class="summary-description">
                    Aguardando cadastro de serviços
                </span>

            </article>

            <article class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-icon">▤</span>
                    <span class="summary-status">Em desenvolvimento</span>
                </div>

                <p class="summary-label">Produtos</p>
                <strong class="summary-value">—</strong>

                <span class="summary-description">
                    Aguardando cadastro de produtos
                </span>

            </article>

        </section>

        <section class="development-card">

            <div class="development-indicator"></div>

            <div>
                <h2>Próximas funcionalidades</h2>

                <p>
                    O painel será ampliado com gerenciamento de agendamentos,
                    clientes, serviços, produtos e profissionais.
                </p>
            </div>

        </section>

        <footer class="page-footer">
            Estilo Barbearia · Painel administrativo
        </footer>

    </main>

</div>

</body>
</html>