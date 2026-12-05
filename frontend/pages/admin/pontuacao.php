<?php
require_once __DIR__ . '/_bootstrap.php';

$paginaProgramaAtiva = 'pontuacao';
$clientesPrograma = [
    ['nome' => 'Rafael Santos', 'detalhe' => 'Última visita: 12 nov 2026', 'saldo' => 750],
    ['nome' => 'Bruno Oliveira', 'detalhe' => 'Cliente ativo', 'saldo' => 420],
    ['nome' => 'Lucas Almeida', 'detalhe' => 'Cliente ativo', 'saldo' => 310],
    ['nome' => 'Pedro Costa', 'detalhe' => 'Cliente ativo', 'saldo' => 180],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Pontuação | Painel Administrativo</title>
    <link rel="stylesheet" href="../../css/admin-programa.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="programa-admin">
<?php require __DIR__ . '/../../components/admin-programa-nav.php'; ?>
<main class="programa-main">
    <header class="programa-title">
        <div><span class="programa-eyebrow">[ GESTÃO ]</span><h1>PONTUAÇÃO</h1><p>Acompanhe a fidelidade dos clientes e as regras do programa.</p></div>
        <span class="programa-switch">Programa desativado</span>
    </header>
    <p class="programa-notice" role="status">Prévia demonstrativa. Os saldos e as regras ainda não estão conectados ao banco de dados.</p>
    <div class="pontuacao-grid">
        <section class="programa-card regras-card" aria-labelledby="regras-titulo">
            <h2 id="regras-titulo">Recompense cada visita</h2>
            <p class="regra-destaque">R$ 1 gasto = 1 ponto</p>
            <ul class="regras-lista">
                <li>Os pontos são liberados após o atendimento.</li>
                <li>Validade dos pontos: 12 meses.</li>
                <li>Resgates a partir de 100 pontos.</li>
            </ul>
            <span class="programa-button">Programa inativo</span>
        </section>
        <section class="programa-card saldos-card" aria-labelledby="saldos-titulo">
            <h2 id="saldos-titulo">Clientes do programa</h2>
            <div class="saldos-cabecalho" aria-hidden="true"><span>CLIENTE</span><span>SALDO</span></div>
            <ul class="saldos-lista">
                <?php foreach ($clientesPrograma as $cliente): ?>
                    <li>
                        <div><strong><?= admin_e($cliente['nome']) ?></strong><small><?= admin_e($cliente['detalhe']) ?></small></div>
                        <strong class="saldo-valor"><?= (int) $cliente['saldo'] ?> <small>pontos</small></strong>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </div>
    <p class="programa-observacao">Resgates descontam o saldo do cliente e geram um comprovante.</p>
</main>
<footer class="programa-footer">ESTILO BARBEARIA / PREMIUM BARBER SHOP</footer>
</body>
</html>
