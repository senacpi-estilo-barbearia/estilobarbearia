<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estilo Barbearia | Minha Rotina</title>
    <link rel="stylesheet" href="../css/rotine.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/navegacao.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <script>EstiloNavegacao.menuConta('rotina')</script>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <header class="page-header">

            <div>
                <span class="greeting">[ OLÁ, RAFAEL ]</span>
                <h1>Seu estilo em dia</h1>
            </div>

            <button class="schedule-button">
                Fazer Agendamento
            </button>

        </header>

        <!-- CARDS PRINCIPAIS -->
        <section class="stats-grid">

            <article class="info-card">

                <span class="card-label">PRÓXIMO AGENDAMENTO</span>

                <h2>Sex, 28 Ago · 14:30</h2>

                <p>Corte + Barba · Lucas “Razor”</p>

                <button class="card-button" data-href="meusAgendamentos.php">
                    Ver detalhes
                </button>

            </article>

            <article class="info-card">

                <span class="card-label">CORTE FAVORITO</span>

                <h2>Degradê baixo</h2>

                <p>Último em 30 jul · 45 min</p>

                <button class="card-button" data-href="escolha-serviço.php">
                    Agendar novamente
                </button>

            </article>

            <article class="info-card">

                <span class="card-label">CLUBE DO BARBEIRO</span>

                <h2>Plano Barbeiro</h2>

                <p>1 de 2 cortes usado este mês</p>

                <div class="progress">
                    <div class="progress-fill"></div>
                </div>

                <span class="progress-text">50%</span>

            </article>

        </section>

        <!-- HISTÓRICO E PROFISSIONAIS -->
        <section class="content-grid">

            <article class="info-card history-card">

                <h3>Histórico recente</h3>

                <div class="history-item">
                    30 JUL · Degradê baixo · Felipe
                </div>

                <div class="history-item">
                    02 JUL · Corte + Barba · Lucas
                </div>

                <div class="history-item">
                    08 JUN · Corte simples · Rodrigo
                </div>

            </article>

            <article class="info-card professionals-card">

                <h3>Profissionais para você</h3>

                <div class="professionals-grid">

                    <div class="professional">
                        <img src="https://placehold.co/146x150" alt="Lucas">
                        <strong>Lucas</strong>
                        <span>Disponível amanhã</span>
                    </div>

                    <div class="professional">
                        <img src="https://placehold.co/146x150" alt="Felipe">
                        <strong>Felipe</strong>
                        <span>Disponível amanhã</span>
                    </div>

                    <div class="professional">
                        <img src="https://placehold.co/146x150" alt="Rodrigo">
                        <strong>Rodrigo</strong>
                        <span>Disponível amanhã</span>
                    </div>

                </div>

            </article>

        </section>

        <!-- RECOMENDAÇÕES -->
        <section class="info-card recommendations">

            <h3>Recomendado para manter o visual</h3>

            <div class="recommendations-grid">

                <div class="recommendation-item">
                    Pomada Matte
                </div>

                <div class="recommendation-item">
                    Óleo para Barba
                </div>

                <div class="recommendation-item">
                    Limpeza facial
                </div>

            </div>

        </section>

    </main>

</div>

  <script src="../js/main.js" defer></script>
</body>
</html>
