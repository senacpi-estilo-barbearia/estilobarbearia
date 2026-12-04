<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha a Data | Estilo Barbearia</title>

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
            min-height: 100vh;
            background: #0A0A0A;
            color: #FFFFFF;
            font-family: 'Instrument Sans', sans-serif;
        }

        button {
            font: inherit;
        }

        /* CABEÇALHO E ETAPAS */
        .hero {
            width: 100%;
            padding: 60px 80px 40px;
            background:
                linear-gradient(rgba(10, 10, 10, 0.85), rgba(10, 10, 10, 0.85)),
                url("https://placehold.co/1645x238") center/cover no-repeat;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);

            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 24px;
            flex-wrap: wrap;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .step-number {
            width: 36px;
            height: 36px;
            border: 1px solid #666666;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;

            color: #666666;
            font-family: 'Kadwa', serif;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .step.completed .step-number,
        .step.active .step-number {
            background: #E9C664;
            border-color: #E9C664;
            color: #0A0A0A;
        }

        .step-label {
            color: #666666;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .step.completed .step-label {
            color: #FFFFFF;
        }

        .step.active .step-label {
            color: #E9C664;
        }

        .step-line {
            width: 24px;
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
        }

        .step.completed .step-line,
        .step.active .step-line {
            background: #E9C664;
        }

        .hero-title {
            width: 100%;
            color: #FFFFFF;
            font-family: 'Kadwa', serif;
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            text-align: center;
            text-transform: uppercase;
        }

        .hero-description {
            max-width: 600px;
            color: #999999;
            font-size: 16px;
            text-align: center;
            line-height: 1.5;
        }

        /* CONTEÚDO PRINCIPAL */
        .main-content {
            width: 100%;
            padding: 60px 24px 80px;

            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 40px;
        }

        /* CALENDÁRIO */
        .calendar-card {
            width: 100%;
            max-width: 640px;
            padding: 32px;
            background: #161616;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;

            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* RESUMO DA RESERVA */
        .booking-summary {
            width: 100%;
            padding: 16px 24px;
            background: rgba(233, 198, 100, 0.10);
            border: 1px solid #E9C664;
            border-radius: 100px;

            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 16px;
        }

        .summary-service,
        .summary-professional {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .summary-title {
            color: #E9C664;
            font-family: 'Kadwa', serif;
            font-size: 18px;
            font-weight: 700;
        }

        .summary-description {
            color: #E9C664;
            font-size: 14px;
        }

        /* NAVEGAÇÃO DO MÊS */
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .month-title {
            color: #FFFFFF;
            font-family: 'Kadwa', serif;
            font-size: 20px;
            font-weight: 700;
            text-transform: uppercase;
            text-align: center;
        }

        .month-button {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.08);
            border: none;
            border-radius: 8px;
            color: #FFFFFF;
            font-size: 20px;
            cursor: pointer;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .month-button:first-child {
            color: #999999;
        }

        .month-button:hover {
            background: rgba(233, 198, 100, 0.15);
            color: #E9C664;
        }

        /* DIAS DA SEMANA */
        .weekdays,
        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 8px;
        }

        .weekday {
            color: #E9C664;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
        }

        /* DIAS DO CALENDÁRIO */
        .calendar-day {
            width: 100%;
            aspect-ratio: 1;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid transparent;
            border-radius: 12px;

            display: flex;
            justify-content: center;
            align-items: center;

            color: #FFFFFF;
            font-family: 'Kadwa', serif;
            font-size: 16px;
            font-weight: 700;
        }

        .calendar-day.empty {
            background: transparent;
            border-color: transparent;
            pointer-events: none;
        }

        .calendar-day.unavailable {
            background: transparent;
            color: #666666;
            cursor: not-allowed;
        }

        .calendar-day.available {
            cursor: pointer;
            transition: 0.2s;
        }

        .calendar-day.available:hover {
            border-color: #E9C664;
            color: #E9C664;
        }

        .calendar-day.selected {
            background: #E9C664;
            color: #0A0A0A;
            border-color: #E9C664;
        }

        /* BOTÕES DE NAVEGAÇÃO */
        .navigation-buttons {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
        }

        .button {
            min-height: 52px;
            padding: 16px 32px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .button-back {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #999999;
        }

        .button-back:hover {
            border-color: #E9C664;
            color: #E9C664;
        }

        .button-next {
            padding-left: 48px;
            padding-right: 48px;
            background: #E9C664;
            border: 1px solid #E9C664;
            color: #0A0A0A;

            display: flex;
            align-items: center;
            gap: 8px;
        }

        .button-next:hover {
            background: #F2D681;
        }

        /* RESPONSIVIDADE */
        @media (max-width: 900px) {
            .hero {
                padding: 48px 32px 36px;
            }

            .steps {
                gap: 12px;
            }

            .step {
                gap: 8px;
            }

            .step-line {
                width: 16px;
            }

            .hero-title {
                font-size: 38px;
            }

            .main-content {
                padding-top: 48px;
            }
        }

        @media (max-width: 600px) {
            .hero {
                padding: 36px 20px 30px;
            }

            .steps {
                width: 100%;
                gap: 12px;
            }

            .step {
                flex-direction: column;
                gap: 5px;
            }

            .step-number {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }

            .step-label {
                font-size: 9px;
            }

            .step-line {
                width: 10px;
                margin-bottom: 18px;
            }

            .hero-title {
                font-size: 30px;
            }

            .hero-description {
                font-size: 14px;
            }

            .main-content {
                padding: 32px 16px 48px;
                gap: 28px;
            }

            .calendar-card {
                padding: 20px 14px;
                gap: 20px;
            }

            .booking-summary {
                padding: 14px;
                border-radius: 16px;
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .summary-title {
                font-size: 16px;
            }

            .summary-description {
                font-size: 12px;
            }

            .month-title {
                font-size: 17px;
            }

            .weekdays,
            .calendar-days {
                gap: 5px;
            }

            .weekday {
                font-size: 11px;
            }

            .calendar-day {
                border-radius: 8px;
                font-size: 13px;
            }

            .navigation-buttons {
                gap: 10px;
            }

            .button {
                min-height: 46px;
                padding: 12px 22px;
                font-size: 13px;
            }

            .button-next {
                padding-left: 28px;
                padding-right: 28px;
            }
        }

        @media (max-width: 360px) {
            .step-label {
                font-size: 8px;
            }

            .step-line {
                width: 5px;
            }

            .calendar-card {
                padding: 16px 10px;
            }

            .weekdays,
            .calendar-days {
                gap: 3px;
            }
        }
    </style>
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>

<body>

    <!-- CABEÇALHO -->
    <header class="hero">

        <!-- ETAPAS DA RESERVA -->
        <div class="steps">

            <div class="step completed">
                <div class="step-number">1</div>
                <span class="step-label">Serviço</span>
                <div class="step-line"></div>
            </div>

            <div class="step completed">
                <div class="step-number">2</div>
                <span class="step-label">Profissional</span>
                <div class="step-line"></div>
            </div>

            <div class="step active">
                <div class="step-number">3</div>
                <span class="step-label">Data</span>
                <div class="step-line"></div>
            </div>

            <div class="step">
                <div class="step-number">4</div>
                <span class="step-label">Horário</span>
            </div>

        </div>

        <h1 class="hero-title">Escolha a Data</h1>

        <p class="hero-description">
            Selecione o melhor dia no nosso calendário para o seu atendimento premium.
        </p>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <!-- CALENDÁRIO -->
        <section class="calendar-card">

            <!-- RESUMO DA RESERVA -->
            <div class="booking-summary">

                <div class="summary-service">
                    <span class="summary-title">Corte Simples</span>
                    <span class="summary-description">R$ 35,00 • 30 minutos</span>
                </div>

                <div class="summary-professional">
                    <span class="summary-title">Lucas 'Razor' Silva</span>
                </div>

            </div>

            <!-- MÊS -->
            <div class="calendar-header">

                <button class="month-button" type="button" aria-label="Mês anterior">
                    ‹
                </button>

                <h2 class="month-title">Agosto 2026</h2>

                <button class="month-button" type="button" aria-label="Próximo mês">
                    ›
                </button>

            </div>

            <!-- DIAS DA SEMANA -->
            <div class="weekdays">
                <span class="weekday">Dom</span>
                <span class="weekday">Seg</span>
                <span class="weekday">Ter</span>
                <span class="weekday">Qua</span>
                <span class="weekday">Qui</span>
                <span class="weekday">Sex</span>
                <span class="weekday">Sáb</span>
            </div>

            <!-- DIAS DO MÊS -->
            <div class="calendar-days">

                <!-- Espaços anteriores ao primeiro dia do mês -->
                <div class="calendar-day empty"></div>
                <div class="calendar-day empty"></div>
                <div class="calendar-day empty"></div>
                <div class="calendar-day empty"></div>
                <div class="calendar-day empty"></div>
                <div class="calendar-day empty"></div>

                <button class="calendar-day unavailable" disabled>1</button>
                <button class="calendar-day unavailable" disabled>2</button>
                <button class="calendar-day available">3</button>
                <button class="calendar-day available">4</button>
                <button class="calendar-day available">5</button>
                <button class="calendar-day available">6</button>
                <button class="calendar-day available">7</button>
                <button class="calendar-day unavailable" disabled>8</button>
                <button class="calendar-day unavailable" disabled>9</button>
                <button class="calendar-day available">10</button>
                <button class="calendar-day available">11</button>
                <button class="calendar-day available">12</button>
                <button class="calendar-day available">13</button>
                <button class="calendar-day available">14</button>
                <button class="calendar-day unavailable" disabled>15</button>
                <button class="calendar-day unavailable" disabled>16</button>
                <button class="calendar-day available">17</button>
                <button class="calendar-day available">18</button>
                <button class="calendar-day available">19</button>
                <button class="calendar-day available">20</button>
                <button class="calendar-day available">21</button>
                <button class="calendar-day unavailable" disabled>22</button>
                <button class="calendar-day unavailable" disabled>23</button>
                <button class="calendar-day available">24</button>
                <button class="calendar-day available">25</button>
                <button class="calendar-day available">26</button>
                <button class="calendar-day available">27</button>
                <button class="calendar-day selected">28</button>
                <button class="calendar-day unavailable" disabled>29</button>
                <button class="calendar-day unavailable" disabled>30</button>
                <button class="calendar-day available">31</button>

            </div>

        </section>

        <!-- BOTÕES -->
        <div class="navigation-buttons">

            <a class="button button-back" href="escolha-profissional.php">
                Voltar
            </a>

            <a class="button button-next" href="escolha-horario.php">
                Próximo <span>→</span>
            </a>

        </div>

    </main>

    <script>
        // Seleção múltipla de datas: cada dia clicável alterna seu próprio estado
        // ao ser clicado, sem desmarcar os demais. Inclui o dia que já vem
        // selecionado no HTML (ex.: 28) para que também possa ser desmarcado.
        document.addEventListener('DOMContentLoaded', function () {
            var dias = document.querySelectorAll('.calendar-day:not(.empty):not(.unavailable)');

            dias.forEach(function (dia) {
                dia.addEventListener('click', function () {
                    dia.classList.toggle('selected');
                });
            });
        });
    </script>

</body>
</html>