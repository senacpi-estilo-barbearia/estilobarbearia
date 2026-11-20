<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analytics | Estilo Barbearia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">

    <style>
        /* CONFIGURAÇÕES GERAIS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background-color: #080808;
            color: #ffffff;
            font-family: 'Instrument Sans', sans-serif;
            min-height: 100vh;
        }

        /* CABEÇALHO */
        .header {
            width: 100%;
            min-height: 80px;
            padding: 0 64px;
            background-color: #111111;
            border-bottom: 1px solid rgba(255, 255, 255, 0.09);

            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
        }

        .brand {
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand-name {
            font-family: 'Kadwa', serif;
            font-size: 20px;
            font-weight: 700;
            color: #ffffff;
        }

        .brand-subtitle {
            color: #E9C664;
            font-size: 9px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .navigation {
            display: flex;
            align-items: center;
            gap: 28px;
            flex-wrap: wrap;
        }

        .navigation a {
            color: #999999;
            font-size: 14px;
            text-decoration: none;
            transition: color 0.2s;
        }

        .navigation a:hover,
        .navigation a.active {
            color: #E9C664;
        }

        .navigation a.active {
            font-weight: 700;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .profile-avatar {
            width: 36px;
            height: 36px;
            background-color: rgba(233, 198, 100, 0.13);
            border: 1px solid #E9C664;
            border-radius: 50%;
        }

        .profile-name {
            font-size: 14px;
            color: #ffffff;
        }

        /* CONTEÚDO PRINCIPAL */
        .main-content {
            width: 100%;
            padding: 52px;
            display: flex;
            flex-direction: column;
            gap: 26px;
        }

        /* TÍTULO E FILTRO */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            gap: 20px;
            flex-wrap: wrap;
        }

        .section-label {
            color: #E9C664;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        .page-title {
            font-family: 'Kadwa', serif;
            font-size: 42px;
            font-weight: 700;
            text-transform: uppercase;
            color: #ffffff;
        }

        .period-filter {
            display: flex;
            align-items: center;
            padding: 5px;
            background-color: #151515;
            border-radius: 999px;
        }

        .period-option {
            padding: 10px 22px;
            border-radius: 999px;
            font-size: 12px;
            color: #999999;
            cursor: pointer;
        }

        .period-option.active {
            background-color: #E9C664;
            color: #000000;
            font-weight: 700;
        }

        /* CARDS DE INDICADORES */
        .metrics-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .metric-card {
            min-width: 0;
            padding: 24px;
            background-color: #151515;
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 12px;

            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 16px;
        }

        .metric-label {
            color: #E9C664;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .metric-value {
            font-family: 'Kadwa', serif;
            font-size: 34px;
            font-weight: 700;
            color: #ffffff;
        }

        .metric-growth {
            color: #25D366;
            font-size: 13px;
            font-weight: 700;
        }

        /* ÁREA DOS GRÁFICOS */
        .analytics-grid {
            display: grid;
            grid-template-columns: minmax(0, 1fr) 380px;
            gap: 20px;
            align-items: start;
        }

        .analytics-card {
            padding: 24px;
            background-color: #151515;
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 12px;
            min-width: 0;
        }

        .analytics-title {
            font-family: 'Kadwa', serif;
            font-size: 22px;
            font-weight: 700;
            color: #ffffff;
        }

        .analytics-subtitle {
            color: #999999;
            font-size: 15px;
            line-height: 22.5px;
        }

        /* FATURAMENTO COMPARATIVO */
        .revenue-card {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .chart-area {
            width: 100%;
            height: 290px;
            padding: 15px;
            background-color: #111111;
            border-radius: 8px;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .revenue-chart {
            display: block;
            width: 100%;
            height: 100%;
            overflow: visible;
        }

        .chart-line-current {
            fill: none;
            stroke: #E9C664;
            stroke-width: 2.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .chart-line-previous {
            fill: none;
            stroke: #999999;
            stroke-width: 1.5;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .chart-legend {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 12px;
        }

        .legend-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
        }

        .legend-current {
            color: #E9C664;
        }

        .legend-current .legend-dot {
            background-color: #E9C664;
        }

        .legend-previous {
            color: #999999;
        }

        .legend-previous .legend-dot {
            background-color: #999999;
        }

        /* RECEITA POR SERVIÇO */
        .services-card {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        /* GRÁFICO EM FORMATO DE ANEL */
        .services-chart {
            width: 220px;
            height: 220px;
            max-width: 100%;
            aspect-ratio: 1;

            background: conic-gradient(
                #E9C664 0deg 300deg,
                transparent 300deg 360deg
            );

            border-radius: 50%;
            align-self: center;
            position: relative;
            flex-shrink: 0;
        }

        .services-chart::before {
            content: "";
            position: absolute;
            width: 65%;
            height: 65%;
            background-color: #151515;
            border-radius: 50%;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        /* LEGENDA DOS SERVIÇOS */
        .service-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .service-item {
            display: flex;
            flex-direction: column;
            gap: 3px;
        }

        .service-name {
            color: #999999;
            font-size: 14px;
            line-height: 18px;
        }

        .service-percentage {
            color: #ffffff;
            font-size: 12px;
        }

        /* RESPONSIVIDADE */
        @media (max-width: 1200px) {
            .header {
                padding: 20px 32px;
                flex-wrap: wrap;
            }

            .navigation {
                gap: 18px;
            }

            .main-content {
                padding: 32px;
            }

            .metrics-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .analytics-grid {
                grid-template-columns: minmax(0, 1fr) 320px;
            }
        }

        @media (max-width: 850px) {
            .header {
                justify-content: space-between;
            }

            .navigation {
                order: 3;
                width: 100%;
                padding: 10px 0;
            }

            .analytics-grid {
                grid-template-columns: 1fr;
            }

            .services-chart {
                width: 200px;
                height: 200px;
            }
        }

        @media (max-width: 600px) {
            .header {
                padding: 18px 20px;
                gap: 15px;
            }

            .brand-name {
                font-size: 17px;
            }

            .navigation {
                gap: 14px;
            }

            .navigation a {
                font-size: 12px;
            }

            .main-content {
                padding: 25px 20px;
                gap: 22px;
            }

            .page-header {
                align-items: flex-start;
                flex-direction: column;
            }

            .page-title {
                font-size: 30px;
            }

            .metrics-grid {
                grid-template-columns: 1fr;
            }

            .metric-card {
                padding: 20px;
            }

            .metric-value {
                font-size: 30px;
            }

            .analytics-card {
                padding: 18px;
            }

            .chart-area {
                height: 230px;
                padding: 12px;
            }

            .services-chart {
                width: 180px;
                height: 180px;
            }
        }
    </style>
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>

<body>

    <!-- CABEÇALHO -->
    <header class="header">

        <div class="brand">
            <span class="brand-name">ESTILO BARBEARIA</span>
            <span class="brand-subtitle">PREMIUM BARBER SHOP</span>
        </div>

        <nav class="navigation">
            <a href="index.php" class="active">Início</a>
            <a href="index.php#servicos">Serviços</a>
            <a href="pontuacao.php">Pontuação</a>
            <a href="#">Resgatar</a>
            <a href="portfolio.php">Portfólio</a>
            <a href="meu-plano.php">Meu Plano</a>
        </nav>

        <div class="profile">
            <div class="profile-avatar"></div>
            <span class="profile-name">ADM</span>
        </div>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <!-- TÍTULO E FILTRO -->
        <section class="page-header">

            <div>
                <p class="section-label">[ Gestão ]</p>
                <h1 class="page-title">Analytics da barbearia</h1>
            </div>

            <div class="period-filter">
                <span class="period-option active">Mensal</span>
                <span class="period-option">Anual</span>
            </div>

        </section>

        <!-- INDICADORES -->
        <section class="metrics-grid">

            <div class="metric-card">
                <span class="metric-label">Novos clientes</span>
                <strong class="metric-value">128</strong>
                <span class="metric-growth">↑ 18,4%</span>
            </div>

            <div class="metric-card">
                <span class="metric-label">Clientes recorrentes</span>
                <strong class="metric-value">72%</strong>
                <span class="metric-growth">↑ 6,2%</span>
            </div>

            <div class="metric-card">
                <span class="metric-label">Faturamento</span>
                <strong class="metric-value">R$ 48,6 mil</strong>
                <span class="metric-growth">↑ 12,8%</span>
            </div>

            <div class="metric-card">
                <span class="metric-label">Ticket médio</span>
                <strong class="metric-value">R$ 86,40</strong>
                <span class="metric-growth">↑ 4,1%</span>
            </div>

        </section>

        <!-- GRÁFICOS E ANÁLISES -->
        <section class="analytics-grid">

            <!-- FATURAMENTO COMPARATIVO -->
            <div class="analytics-card revenue-card">

                <div>
                    <h2 class="analytics-title">Faturamento comparativo</h2>
                    <p class="analytics-subtitle">Mar — Ago 2026</p>
                </div>

                <div class="chart-area">

                    <svg
                        class="revenue-chart"
                        viewBox="0 0 700 290"
                        preserveAspectRatio="none"
                        xmlns="http://www.w3.org/2000/svg"
                        aria-label="Gráfico ilustrativo de faturamento comparativo"
                    >
                        <!-- Linha do mês anterior -->
                        <path
                            class="chart-line-previous"
                            d="M 70 175 L 70 220 Q 70 235 105 240 L 420 240"
                        />

                        <path
                            class="chart-line-previous"
                            d="M 150 185 L 210 165 L 285 190 L 375 160"
                        />

                        <!-- Linha do mês atual -->
                        <path
                            class="chart-line-current"
                            d="M 70 115 L 70 220 Q 70 230 105 235 L 420 235"
                        />

                        <path
                            class="chart-line-current"
                            d="M 150 170 L 210 145 L 285 180 L 375 135"
                        />
                    </svg>

                </div>

                <div class="chart-legend">

                    <span class="legend-item legend-current">
                        <span class="legend-dot"></span>
                        Este mês
                    </span>

                    <span class="legend-item legend-previous">
                        <span class="legend-dot"></span>
                        Mês anterior
                    </span>

                </div>

            </div>

            <!-- RECEITA POR SERVIÇO -->
            <div class="analytics-card services-card">

                <h2 class="analytics-title">Receita por serviço</h2>

                <div
                    class="services-chart"
                    role="img"
                    aria-label="Gráfico ilustrativo de receita por serviço"
                ></div>

                <div class="service-list">

                    <div class="service-item">
                        <span class="service-name">Corte + barba</span>
                        <span class="service-percentage">42%</span>
                    </div>

                    <div class="service-item">
                        <span class="service-name">Corte</span>
                        <span class="service-percentage">31%</span>
                    </div>

                    <div class="service-item">
                        <span class="service-name">Barba</span>
                        <span class="service-percentage">18%</span>
                    </div>

                    <div class="service-item">
                        <span class="service-name">Outros</span>
                        <span class="service-percentage">9%</span>
                    </div>

                </div>

            </div>

        </section>

    </main>

</body>
</html>