<?php

require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/agendamento.php';
require_once __DIR__ . '/../../../backend/models/servico.php';
require_once __DIR__ . '/../../../backend/models/produto.php';

$nomeAdmin = $adminName;
$inicial = $adminInitial;
$agendamentosHoje = (new Agendamento())->contarConfirmadosHoje();
$clientesAtivos = $adminModel->contarClientes();
$servicosAtivos = (new Servico())->contarAtivos();
$produtosAtivos = (new Produto())->contarAtivos();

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

        <a href="../index.php" class="brand">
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

            <a href="agenda.php" class="nav-item">
                <span>▣</span>
                Agendamentos
            </a>

            <a href="agenda-profissional.php" class="nav-item">
                <span>▣</span>
                Agenda por profissional
            </a>

            <a href="pedidos.php" class="nav-item">
                <span>▤</span>
                Pedidos
            </a>

            <a href="clientes.php" class="nav-item">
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

            <a href="portfolio.php" class="nav-item">
                <span>▧</span>
                Portfólio
            </a>

            <a href="profissionais.php" class="nav-item">
                <span>♧</span>
                Profissionais
            </a>

            <a href="acessos_barbeiros.php" class="nav-item">
                <span>♙</span>
                Acessos dos barbeiros
            </a>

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
                    <?php if ($adminPhotoUrl): ?><img src="<?= escapar($adminPhotoUrl) ?>" alt=""><?php else: ?><?= escapar($inicial) ?><?php endif; ?>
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
                    <span class="summary-status">Hoje</span>
                </div>

                <p class="summary-label">Agendamentos</p>
                <strong class="summary-value"><?= $agendamentosHoje ?></strong>

                <span class="summary-description">
                    Atendimentos confirmados para hoje
                </span>

            </article>

            <article class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-icon">♙</span>
                    <span class="summary-status">Cadastrados</span>
                </div>

                <p class="summary-label">Clientes</p>
                <strong class="summary-value"><?= $clientesAtivos ?></strong>

                <span class="summary-description">
                    Clientes com cadastro no sistema
                </span>

            </article>

            <article class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-icon">✂</span>
                    <span class="summary-status">Disponíveis</span>
                </div>

                <p class="summary-label">Serviços</p>
                <strong class="summary-value"><?= $servicosAtivos ?></strong>

                <span class="summary-description">
                    Serviços ativos para agendamento
                </span>

            </article>

            <article class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-icon">▤</span>
                    <span class="summary-status">Disponíveis</span>
                </div>

                <p class="summary-label">Produtos</p>
                <strong class="summary-value"><?= $produtosAtivos ?></strong>

                <span class="summary-description">
                    Produtos ativos para retirada na loja
                </span>

            </article>

        </section>

        <section class="development-card">

            <div class="development-indicator"></div>

            <div>
                <h2>Painel operacional</h2>

                <p>
                    Use o menu para atualizar a agenda, os cadastros da equipe,
                    os serviços e o catálogo de produtos disponíveis para retirada.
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
