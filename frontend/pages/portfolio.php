<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Portfólio da Estilo Barbearia: cortes, barbas, degradês e pigmentação realizados em nossa casa.">
    <title>Portfólio | Estilo Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&family=Instrument+Sans:wght@400;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/site.css">
    <link rel="stylesheet" href="../css/navegacao.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>
<body>
    <script>EstiloNavegacao.topo()</script>

    <main id="conteudo">
        <div class="portfolio-cabecalho">
            <div class="titulo-secao">
                <p class="rotulo">[ Galeria ]</p>
                <h1>Nosso Portfólio</h1>
                <p>Inspire-se com os cortes, barbas e alinhamentos de alta performance realizados em nossa casa.</p>
            </div>
        </div>

        <ul class="filtros-galeria" aria-label="Filtrar trabalhos por categoria">
            <li><button class="chip" type="button" aria-pressed="true" data-categoria-filtro="todos">Todos</button></li>
            <li><button class="chip" type="button" aria-pressed="false" data-categoria-filtro="cortes">Cortes</button></li>
            <li><button class="chip" type="button" aria-pressed="false" data-categoria-filtro="barba">Barba</button></li>
            <li><button class="chip" type="button" aria-pressed="false" data-categoria-filtro="degrade">Degradê</button></li>
            <li><button class="chip" type="button" aria-pressed="false" data-categoria-filtro="pigmentacao">Pigmentação</button></li>
        </ul>

        <section class="galeria" aria-label="Galeria de trabalhos">
            <!--
                Cada trabalho deve ser adicionado como:
                <li data-categoria="cortes degrade"><figure><img src="..." alt="..."><figcaption>...</figcaption></figure></li>
                O frame "Gallery-Row-1" do Figma ainda não possui imagens.
            -->
            <ul class="galeria-grade" role="list">
                <li data-categoria="cortes"><figure><img src="../assets/portfolio/foto-1.png" alt="Corte de cabelo moderno"><figcaption>Corte moderno</figcaption></figure></li>
                <li data-categoria="cortes"><figure><img src="../assets/portfolio/foto-2.png" alt="Corte de cabelo clássico"><figcaption>Corte clássico</figcaption></figure></li>
                <li data-categoria="barba"><figure><img src="../assets/portfolio/foto-3.png" alt="Barba completa"><figcaption>Barba completa</figcaption></figure></li>
                <li data-categoria="barba"><figure><img src="../assets/portfolio/foto-4.png" alt="Barba bem aparada"><figcaption>Barba aparada</figcaption></figure></li>
                <li data-categoria="degrade"><figure><img src="../assets/portfolio/foto-5.png" alt="Degradê baixo"><figcaption>Degradê baixo</figcaption></figure></li>
                <li data-categoria="degrade"><figure><img src="../assets/portfolio/foto-6.png" alt="Degradê médio"><figcaption>Degradê médio</figcaption></figure></li>
                <li data-categoria="pigmentacao"><figure><img src="../assets/portfolio/foto-7.png" alt="Pigmentação de barba"><figcaption>Pigmentação</figcaption></figure></li>
                <li data-categoria="pigmentacao"><figure><img src="../assets/portfolio/foto-8.png" alt="Camuflagem de fios brancos"><figcaption>Camuflagem</figcaption></figure></li>
            </ul>
            <div class="galeria-vazia" hidden>
                <strong>Galeria em preparação</strong>
                <p id="estado-galeria" aria-live="polite">As fotos dos trabalhos da casa serão publicadas em breve.</p>
                <a href="escolha-serviço.php">Agende seu horário →</a>
            </div>
        </section>
    </main>

    <?php require __DIR__ . '/../components/rodape-site.php'; ?>

    <script src="../js/site.js" defer></script>
</body>
</html>
