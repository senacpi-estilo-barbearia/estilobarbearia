<?php
session_start();
require_once __DIR__ . '/../../backend/services/auth_guard.php';
if (!verificarContaSessao('cliente')) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../../backend/models/usuario.php';
require_once __DIR__ . '/../../frontend/includes/navigation/client_navigation.php';

$usuarioModel = new Usuario();
$usuarioId = (int) $_SESSION['usuario']['id'];
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    if (is_string($csrf) && hash_equals($_SESSION['csrf_token'], $csrf)) {
        $usuarioModel->marcarNotificacoesLidas($usuarioId);
    }
    header('Location: notificacao.php');
    exit;
}
$notificacoes = $usuarioModel->listarNotificacoes($usuarioId);
$nome = (string) ($_SESSION['usuario']['nome'] ?? 'Cliente');
$naoLidas = count(array_filter($notificacoes, static fn (array $n): bool => (int) $n['lida'] !== 1));
function notificacao_e(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificações | Estilo Barbearia</title>
    <link rel="stylesheet" href="../css/notificacao.css">
    <link rel="stylesheet" href="../css/navigation.css">
    <link rel="stylesheet" href="../css/site-responsive.css">
</head>
<body>
<div class="dashboard">
    <?php renderClientNavigation('notificacoes', $nome); ?>
    <main class="main-content">
        <header class="topbar"><span class="breadcrumb">[ SUA CONTA ]</span><div class="user"><div class="avatar"><?= notificacao_e(function_exists('mb_substr') ? mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'), 'UTF-8') : strtoupper(substr($nome, 0, 1))) ?></div><span><?= notificacao_e($nome) ?></span></div></header>
        <section class="page-heading"><h1>Notificações</h1><p>Acompanhe atualizações da sua conta, agendamentos e pedidos.</p></section>
        <?php if ($naoLidas): ?>
            <form method="POST"><input type="hidden" name="csrf_token" value="<?= notificacao_e($_SESSION['csrf_token']) ?>"><button class="save-button" type="submit">Marcar todas como lidas</button></form>
        <?php endif; ?>
        <section class="settings-card" style="margin-top:20px">
            <?php if (!$notificacoes): ?><p style="padding:30px;color:#999">Nenhuma notificação por enquanto.</p><?php endif; ?>
            <?php foreach ($notificacoes as $notificacao): ?>
                <article style="padding:18px 24px;border-bottom:1px solid rgba(255,255,255,.08);<?= (int) $notificacao['lida'] ? '' : 'border-left:3px solid #e9c664' ?>">
                    <strong><?= notificacao_e($notificacao['titulo']) ?></strong>
                    <p style="color:#aaa"><?= notificacao_e($notificacao['mensagem']) ?></p>
                    <small style="color:#777"><?= notificacao_e((new DateTimeImmutable($notificacao['criado_em']))->format('d/m/Y H:i')) ?></small>
                </article>
            <?php endforeach; ?>
        </section>
    </main>
</div>
</body>
</html>
