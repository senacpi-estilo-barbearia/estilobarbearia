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
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$mensagem = '';
$tipo = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    if (!is_string($csrf) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
        $mensagem = 'Solicitação inválida.';
        $tipo = 'erro';
    } else {
        try {
            $resultado = $model->solicitarResgate($usuarioId, (int) ($_POST['plano_id'] ?? 0));
            $mensagem = "Solicitação para o plano {$resultado['plano']} enviada à barbearia.";
            $tipo = 'sucesso';
        } catch (DomainException | InvalidArgumentException | PDOException $e) {
            $mensagem = $e instanceof PDOException ? 'Não foi possível solicitar o plano.' : $e->getMessage();
            $tipo = 'erro';
        }
    }
}
$planoAtual = $model->planoDoUsuario($usuarioId);
$planos = $model->listarPlanos();
$saldo = $model->saldo($usuarioId);
$resgates = $model->listarResgates($usuarioId);
$nome = (string) ($_SESSION['usuario']['nome'] ?? 'Cliente');
function plano_e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meu Plano | Estilo Barbearia</title>
    <link rel="stylesheet" href="../css/meuPerfil.css">
    <link rel="stylesheet" href="../css/navigation.css">
    <link rel="stylesheet" href="../css/site-responsive.css">
    <style>
        .plan-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}.plan-card{padding:22px;background:#161616;border:1px solid rgba(255,255,255,.09);border-radius:12px}.plan-card.current{border-color:#e9c664}.plan-card h2{font-family:'Kadwa',serif}.plan-card ul{color:#bbb;padding-left:18px;line-height:1.8}.plan-card button{width:100%;margin-top:12px;padding:12px;border:0;border-radius:8px;background:#e9c664;color:#111;font-weight:700}.plan-card button:disabled{opacity:.5}.plan-info{display:flex;gap:18px;align-items:center;margin-bottom:24px}.plan-info strong{color:#e9c664;font-size:22px}.resgate{padding:14px;background:#161616;border:1px solid rgba(255,255,255,.09);border-radius:10px;margin-top:10px}@media(max-width:900px){.plan-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="dashboard">
    <?php renderClientNavigation('plano', $nome); ?>
    <main class="main-content">
        <header class="top-header"><span class="section-label">FIDELIDADE</span><div class="user-info"><?= plano_e($nome) ?></div></header>
        <section class="page-title"><h1>Meu Plano</h1><p>Benefícios da sua assinatura administrativa.</p></section>
        <?php if ($mensagem): ?><div style="margin-bottom:20px;padding:14px;border:1px solid <?= $tipo==='erro'?'#dc3545':'#2ea043' ?>;border-radius:8px"><?= plano_e($mensagem) ?></div><?php endif; ?>
        <section class="plan-info"><strong>Plano <?= plano_e($planoAtual['nome'] ?? 'Bronze') ?></strong><span><?= (int) $saldo ?> pontos disponíveis</span></section>
        <section class="plan-grid">
            <?php foreach ($planos as $plano): ?>
                <article class="plan-card <?= (int) $plano['id'] === (int) ($planoAtual['id'] ?? 0) ? 'current' : '' ?>">
                    <h2>Plano <?= plano_e($plano['nome']) ?></h2>
                    <ul>
                        <li><?= plano_e($plano['cortes_mensais']) ?> corte(s) por mês</li>
                        <li>Acúmulo de pontos <?= (int) $plano['multiplicador_pontos'] ?>x</li>
                        <li><?= (int) $plano['desconto_produtos'] ?>% desconto em produtos</li>
                        <li><?= $plano['agendamento_prioritario'] ? 'Agendamento prioritário' : 'Agendamento padrão' ?></li>
                        <li>Barba grátis: <?= plano_e($plano['barba_gratis_mensais']) ?>/mês</li>
                        <?php if ((int) $plano['produtos_exclusivos']): ?><li>Produtos exclusivos</li><?php endif; ?>
                    </ul>
                    <?php if ((int) $plano['id'] === (int) ($planoAtual['id'] ?? 0)): ?>
                        <button disabled>Plano atual</button>
                    <?php else: ?>
                        <form method="POST">
                            <input type="hidden" name="csrf_token" value="<?= plano_e($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="plano_id" value="<?= (int) $plano['id'] ?>">
                            <button type="submit">Solicitar plano com pontos</button>
                        </form>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </section>
        <section style="margin-top:24px"><h2>Solicitações</h2>
            <?php foreach ($resgates as $resgate): ?><div class="resgate"><strong><?= plano_e($resgate['plano_nome']) ?></strong> · <?= plano_e($resgate['status']) ?> · <?= (int) $resgate['pontos_utilizados'] ?> pontos</div><?php endforeach; ?>
            <?php if (!$resgates): ?><p style="color:#999">Nenhuma solicitação realizada.</p><?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
