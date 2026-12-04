<?php
session_start();
require_once __DIR__ . '/../../backend/services/auth_guard.php';
if (!verificarContaSessao('cliente')) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../../backend/models/fidelidade.php';
require_once __DIR__ . '/../../frontend/includes/navigation/client_navigation.php';
$model = new Fidelidade();
$usuarioId = (int) $_SESSION['usuario']['id'];
$saldo = $model->saldo($usuarioId);
$historico = $model->historico($usuarioId);
$plano = $model->planoDoUsuario($usuarioId);
$nome = (string) ($_SESSION['usuario']['nome'] ?? 'Cliente');
function pontos_e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pontuação | Estilo Barbearia</title>
    <link rel="stylesheet" href="../css/meuPerfil.css">
    <link rel="stylesheet" href="../css/navigation.css">
    <link rel="stylesheet" href="../css/site-responsive.css">
    <style>
        .score-card{display:flex;justify-content:space-between;align-items:center;padding:28px;background:#161616;border:1px solid rgba(233,198,100,.35);border-radius:12px}.score-card strong{font-size:48px;color:#e9c664}.history-list{margin-top:20px}.history-row{display:flex;justify-content:space-between;gap:16px;padding:16px;border-bottom:1px solid rgba(255,255,255,.08)}.history-row span{color:#aaa}.credit{color:#7ee787!important}.debit{color:#ff8b94!important}@media(max-width:600px){.score-card{align-items:flex-start;flex-direction:column}.history-row{flex-direction:column}}
    </style>
</head>
<body>
<div class="dashboard">
    <?php renderClientNavigation('pontuacao', $nome); ?>
    <main class="main-content">
        <header class="top-header"><span class="section-label">FIDELIDADE</span><div class="user-info"><?= pontos_e($nome) ?></div></header>
        <section class="page-title"><h1>Minha Pontuação</h1><p>Plano <?= pontos_e($plano['nome'] ?? 'Bronze') ?> · Acúmulo <?= (int) ($plano['multiplicador_pontos'] ?? 1) ?>x</p></section>
        <section class="score-card"><div><span>SALDO DISPONÍVEL</span><br><strong><?= (int) $saldo ?></strong> pontos</div><a class="nav-item" href="meu-plano.php">Usar pontos</a></section>
        <section class="history-list">
            <h2>Histórico</h2>
            <?php foreach ($historico as $item): ?>
                <div class="history-row">
                    <div><strong><?= pontos_e($item['descricao']) ?></strong><br><span><?= pontos_e((new DateTimeImmutable($item['criado_em']))->format('d/m/Y H:i')) ?></span></div>
                    <strong class="<?= (int) $item['pontos'] >= 0 ? 'credit' : 'debit' ?>"><?= (int) $item['pontos'] >= 0 ? '+' : '' ?><?= (int) $item['pontos'] ?> pts</strong>
                </div>
            <?php endforeach; ?>
            <?php if (!$historico): ?><p style="color:#999;padding:18px 0">Ainda não há movimentações de pontos.</p><?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
