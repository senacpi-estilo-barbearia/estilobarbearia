<?php
$paginaProgramaAtiva = $paginaProgramaAtiva ?? '';
?>
<header class="programa-nav">
    <a class="programa-brand" href="index.php" aria-label="Estilo Barbearia — painel">
        <strong>ESTILO BARBEARIA</strong>
        <span>PREMIUM BARBER SHOP</span>
    </a>
    <nav class="programa-links" aria-label="Navegação administrativa">
        <a href="index.php">Analytics</a>
        <a href="servicos.php">Serviços</a>
        <a href="portfolio.php" <?= $paginaProgramaAtiva === 'portfolio' ? 'aria-current="page"' : '' ?>>Portfólio</a>
    </nav>
    <div class="programa-conta">
        <span><?= admin_e($adminName) ?></span>
        <a href="../logout.php">Sair</a>
    </div>
</header>
