<?php
require_once __DIR__ . '/_bootstrap.php';

$paginaProgramaAtiva = 'portfolio';
$trabalhos = [
    ['nome' => 'Degradê baixo', 'arquivo' => 'degrade-baixo.jpeg', 'servico' => 'Corte masculino'],
    ['nome' => 'Taper cacheado', 'arquivo' => 'taper-cacheado.jpeg', 'servico' => 'Corte masculino'],
    ['nome' => 'Clássico + barba', 'arquivo' => 'classico-barba.jpeg', 'servico' => 'Corte masculino'],
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Portfólio | Painel Administrativo</title>
    <link rel="stylesheet" href="../../css/admin-programa.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="programa-admin">
<?php require __DIR__ . '/../../components/admin-programa-nav.php'; ?>
<main class="programa-main">
    <header class="programa-title portfolio-title">
        <div><span class="programa-eyebrow">[ GESTÃO ]</span><h1>PORTFÓLIO</h1><p>Publique seus melhores trabalhos e inspire novos estilos.</p></div>
        <button class="programa-button" type="button" disabled aria-describedby="aviso-portfolio">+ Adicionar foto</button>
    </header>
    <p class="programa-notice" id="aviso-portfolio" role="status">Prévia demonstrativa. O envio e a publicação de fotos ainda não estão conectados ao painel.</p>
    <section class="portfolio-section" aria-labelledby="portfolio-heading">
        <span class="programa-eyebrow">TRABALHOS PUBLICADOS</span>
        <h2 id="portfolio-heading">Seu trabalho merece ser visto.</h2>
        <div class="portfolio-grid">
            <?php foreach ($trabalhos as $trabalho): ?>
                <article class="programa-card portfolio-card">
                    <img src="../../assets/portfolio/admin/<?= rawurlencode($trabalho['arquivo']) ?>" alt="Trabalho de barbearia: <?= admin_e($trabalho['nome']) ?>">
                    <div class="portfolio-caption">
                        <h3><?= admin_e($trabalho['nome']) ?></h3>
                        <p>Publicado · <?= admin_e($trabalho['servico']) ?></p>
                        <span>Visível para os clientes</span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </section>
</main>
<footer class="programa-footer">ESTILO BARBEARIA / PREMIUM BARBER SHOP</footer>
</body>
</html>
