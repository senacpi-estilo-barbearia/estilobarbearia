<?php
require_once __DIR__ . '/_bootstrap.php';

$paginaProgramaAtiva = 'resgatar';
$recompensas = [
    ['numero' => '01', 'tipo' => 'SERVIÇO COMPLETO', 'nome' => 'Corte masculino', 'descricao' => 'Um corte completo, do seu jeito.', 'pontos' => 500],
    ['numero' => '02', 'tipo' => 'DESCONTO EM REAIS', 'nome' => 'R$ 10 de desconto', 'descricao' => 'Para usar no próximo atendimento.', 'pontos' => 100],
    ['numero' => '03', 'tipo' => 'DESCONTO PERCENTUAL', 'nome' => '20% de desconto', 'descricao' => 'Em um serviço de até R$ 100.', 'pontos' => 200],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Resgatar | Painel Administrativo</title>
    <link rel="stylesheet" href="../../css/admin-programa.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="programa-admin">
<?php require __DIR__ . '/../../components/admin-programa-nav.php'; ?>
<main class="programa-main">
    <header class="programa-title">
        <div><span class="programa-eyebrow">[ GESTÃO ]</span><h1>RESGATAR</h1><p>Defina os cortes e descontos disponíveis para troca por pontos.</p></div>
        <span class="programa-switch">Programa desativado</span>
    </header>
    <p class="programa-notice" role="status">Prévia demonstrativa. Configurações de benefícios ainda não são persistidas.</p>
    <section class="programa-card recompensas-resumo" aria-label="Resumo do programa">
        <div><span class="programa-eyebrow">BENEFÍCIOS DO PROGRAMA</span><h2>03 recompensas disponíveis</h2></div>
        <p>As trocas ficam disponíveis na área do cliente.</p>
    </section>
    <section class="recompensas-grid" aria-label="Benefícios de demonstração">
        <?php foreach ($recompensas as $recompensa): ?>
            <article class="programa-card recompensa-card">
                <span class="programa-eyebrow"><?= admin_e($recompensa['numero']) ?> / <?= admin_e($recompensa['tipo']) ?></span>
                <h2><?= admin_e($recompensa['nome']) ?></h2>
                <p class="recompensa-descricao"><?= admin_e($recompensa['descricao']) ?></p>
                <p class="recompensa-custo"><strong><?= (int) $recompensa['pontos'] ?></strong><span>pontos</span></p>
                <p class="recompensa-status">Ativo · visível para o cliente</p>
                <button class="programa-button secondary" type="button" disabled aria-describedby="aviso-configuracao">Configurar benefício</button>
            </article>
        <?php endforeach; ?>
    </section>
    <p class="programa-observacao" id="aviso-configuracao">Regras: um benefício por atendimento. Descontos não cumulativos. A configuração será habilitada quando houver persistência para o programa de pontos.</p>
</main>
<footer class="programa-footer">ESTILO BARBEARIA / PREMIUM BARBER SHOP</footer>
</body>
</html>
