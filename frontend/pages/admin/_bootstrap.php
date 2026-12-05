<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../../../backend/models/usuario.php';
require_once __DIR__ . '/../../../backend/services/image_upload_service.php';

if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

if (($_SESSION['usuario']['tipo'] ?? '') !== 'admin') {
    if (($_SESSION['usuario']['tipo'] ?? '') === 'barbeiro') {
        header('Location: ../barbeiro/agenda.php');
    } else {
        header('Location: ../meuPerfil.php');
    }
    exit;
}

$adminModel = new Usuario();
$adminAccount = $adminModel->buscarPorId((int) ($_SESSION['usuario']['id'] ?? 0));
if (!$adminAccount || ($adminAccount['tipo'] ?? '') !== 'admin') {
    $_SESSION = [];
    session_destroy();
    header('Location: ../login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$adminName = trim((string) ($adminAccount['nome_completo'] ?? 'Administrador'));
if ($adminName === '') {
    $adminName = 'Administrador';
}
$adminInitial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($adminName, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($adminName, 0, 1));
$adminPhotoUrl = (new ImageUploadService())->publicUrl((string) ($adminAccount['foto_perfil'] ?? ''));

function admin_e(mixed $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function admin_csrf_valid(): bool
{
    $token = $_POST['csrf_token'] ?? '';
    return is_string($token)
        && isset($_SESSION['csrf_token'])
        && hash_equals($_SESSION['csrf_token'], $token);
}

function admin_flash(string $type, string $message): void
{
    $_SESSION['admin_flash'] = ['type' => $type, 'message' => $message];
}

function admin_take_flash(): array
{
    $flash = $_SESSION['admin_flash'] ?? [];
    unset($_SESSION['admin_flash']);
    return is_array($flash) ? $flash : [];
}

function admin_render_header(string $title, string $activePage, string $description): void
{
    global $adminName, $adminInitial, $adminPhotoUrl;
    ?>
    <!DOCTYPE html>
    <html lang="pt-BR">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="robots" content="noindex, nofollow">
        <title><?= admin_e($title) ?> | Painel Administrativo</title>
        <link rel="stylesheet" href="../../css/admin.css">
        <link rel="stylesheet" href="../../css/admin-modules.css">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
    </head>
    <body>
    <div class="dashboard">
        <aside class="sidebar">
            <a href="../index.html" class="brand">
                <div class="brand-icon">✂</div>
                <div class="brand-name">ESTILO<br>BARBEARIA</div>
            </a>
            <div class="sidebar-section-label">PAINEL</div>
            <nav class="navigation" aria-label="Navegação administrativa">
                <a href="index.php" class="nav-item <?= $activePage === 'inicio' ? 'active' : '' ?>"><span>▦</span>Visão geral</a>
                <a href="agenda.php" class="nav-item <?= $activePage === 'agenda' ? 'active' : '' ?>"><span>▣</span>Agendamentos</a>
                <a href="agenda-profissional.php" class="nav-item <?= $activePage === 'agenda-profissional' ? 'active' : '' ?>"><span>▣</span>Agenda por profissional</a>
                <a href="pedidos.php" class="nav-item <?= $activePage === 'pedidos' ? 'active' : '' ?>"><span>▤</span>Pedidos</a>
                <a href="clientes.php" class="nav-item <?= $activePage === 'clientes' ? 'active' : '' ?>"><span>♙</span>Clientes</a>
                <a href="servicos.php" class="nav-item <?= $activePage === 'servicos' ? 'active' : '' ?>"><span>✂</span>Serviços</a>
                <a href="produtos.php" class="nav-item <?= $activePage === 'produtos' ? 'active' : '' ?>"><span>▤</span>Produtos</a>
                <a href="portfolio.php" class="nav-item <?= $activePage === 'portfolio' ? 'active' : '' ?>"><span>▧</span>Portfólio</a>
                <a href="profissionais.php" class="nav-item <?= $activePage === 'profissionais' ? 'active' : '' ?>"><span>♧</span>Profissionais</a>
                <a href="acessos_barbeiros.php" class="nav-item <?= $activePage === 'acessos_barbeiros' ? 'active' : '' ?>"><span>♙</span>Acessos dos barbeiros</a>
            </nav>
            <div class="sidebar-section-label">CONTA</div>
            <nav class="navigation" aria-label="Configurações da conta">
                <a href="meuPerfil.php" class="nav-item"><span>♙</span>Meu perfil</a>
            </nav>
            <div class="sidebar-footer">
                <a href="../index.html" class="footer-button">↩ Voltar ao site</a>
                <a href="../logout.php" class="footer-button logout">⇥ Sair da conta</a>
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
                        <?php if ($adminPhotoUrl): ?><img src="<?= admin_e($adminPhotoUrl) ?>" alt=""><?php else: ?><?= admin_e($adminInitial) ?><?php endif; ?>
                    </div>
                    <div class="user-details"><strong><?= admin_e($adminName) ?></strong><span>Administrador</span></div>
                </div>
            </header>
            <section class="page-title">
                <span class="section-label">GERENCIAMENTO</span>
                <h1><?= admin_e($title) ?></h1>
                <p><?= admin_e($description) ?></p>
            </section>
    <?php
}

function admin_render_footer(): void
{
    ?>
            <footer class="page-footer">Estilo Barbearia · Painel Administrativo</footer>
        </main>
    </div>
    </body>
    </html>
    <?php
}
