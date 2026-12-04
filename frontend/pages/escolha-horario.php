<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha o Horário | Estilo Barbearia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">

    <style>
        /* ==============================
           CONFIGURAÇÕES GERAIS
        ============================== */

        :root {
            --background: #0A0A0A;
            --surface: #161616;
            --surface-light: rgba(255, 255, 255, 0.08);
            --gold: #E9C664;
            --white: #FFFFFF;
            --gray: #999999;
            --gray-dark: #666666;
            --border: rgba(255, 255, 255, 0.08);
            --font-title: 'Kadwa', serif;
            --font-text: 'Instrument Sans', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: var(--background);
            color: var(--white);
            font-family: var(--font-text);
        }

        button {
            font: inherit;
            cursor: pointer;
        }

        /* ==============================
           CABEÇALHO E ETAPAS
        ============================== */

        .page-header {
            width: 100%;
            padding: 60px 80px 40px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 48px;

            background:
                linear-gradient(
                    rgba(10, 10, 10, 0.85),
                    rgba(10, 10, 10, 0.85)
                ),
                url("https://placehold.co/1645x238");

            background-size: cover;
            background-position: center;

            border-bottom: 1px solid var(--border);
        }

        .progress-container {
            width: 100%;
            display: flex;
            justify-content: center;
        }

        .progress-steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
        }

        .progress-step {
            display: flex;
            align-items: center;
            gap: 12px;
            white-space: nowrap;
        }

        .step-number {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            display: flex;
            justify-content: center;
            align-items: center;

            border: 1px solid var(--gray-dark);
            border-radius: 50%;

            color: var(--gray-dark);
            font-family: var(--font-title);
            font-size: 14px;
            font-weight: 700;
        }

        .step-label {
            color: var(--gray-dark);
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .progress-step.completed .step-number,
        .progress-step.active .step-number {
            background: var(--gold);
            border-color: var(--gold);
            color: var(--background);
        }

        .progress-step.completed .step-label,
        .progress-step.active .step-label {
            color: var(--gold);
        }

        .progress-step.active .step-label {
            color: var(--white);
        }

        .step-line {
            width: 24px;
            height: 1px;
            background: var(--gold);
        }

        .page-heading {
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
            text-align: center;
        }

        .page-heading h1 {
            color: var(--white);
            font-family: var(--font-title);
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .page-heading p {
            max-width: 600px;
            color: var(--gray);
            font-size: 16px;
            line-height: 1.5;
        }

        /* ==============================
           CONTEÚDO PRINCIPAL
        ============================== */

        .main-content {
            width: 100%;
            padding: 60px 80px 80px;

            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 40px;
        }

        /* ==============================
           RESUMO DO AGENDAMENTO
        ============================== */

        .booking-summary {
            width: 640px;
            max-width: 100%;
            padding: 16px 24px;

            display: flex;
            align-items: center;
            gap: 16px;

            background: rgba(233, 198, 100, 0.10);
            border: 1px solid var(--gold);
            border-radius: 100px;
        }

        .summary-service,
        .summary-professional {
            flex: 1;
            min-width: 0;

            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .summary-title {
            color: var(--gold);
            font-family: var(--font-title);
            font-size: 18px;
            font-weight: 700;
        }

        .summary-description {
            color: var(--gold);
            font-size: 14px;
        }

        /* ==============================
           DATA SELECIONADA
        ============================== */

        .selected-date {
            padding: 16px 24px;

            display: flex;
            align-items: center;
            justify-content: center;
            gap: 16px;

            background: rgba(233, 198, 100, 0.10);
            border: 1px solid var(--gold);
            border-radius: 100px;
        }

        .calendar-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;

            background: var(--gold);
            border-radius: 3px;
        }

        .selected-date span {
            color: var(--gold);
            font-family: var(--font-title);
            font-size: 18px;
            font-weight: 700;
        }

        /* ==============================
           CARD DE HORÁRIOS
        ============================== */

        .schedule-card {
            width: 800px;
            max-width: 100%;
            padding: 40px;

            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 16px;
        }

        .time-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 16px;
        }

        .time-option {
            min-height: 52px;
            display: flex;
            align-items: center;
            justify-content: center;

            background: var(--surface-light);
            border: 1px solid var(--border);
            border-radius: 12px;

            color: var(--white);
            font-size: 16px;
            font-weight: 500;

            transition: background 0.2s, border-color 0.2s;
        }

        .time-option:hover:not(.unavailable) {
            border-color: var(--gold);
        }

        .time-option.selected {
            background: var(--gold);
            border-color: var(--gold);
            color: var(--background);
            font-weight: 700;
        }

        .time-option.unavailable {
            opacity: 0.4;
            background: transparent;
            color: var(--gray-dark);
            cursor: not-allowed;
        }

        /* ==============================
           BOTÕES DE NAVEGAÇÃO
        ============================== */

        .navigation-buttons {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
        }

        .btn {
            min-height: 52px;
            padding: 16px 32px;

            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;

            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            text-decoration: none;
            text-align: center;
        }

        .btn-back {
            background: transparent;
            border: 1px solid var(--border);
            color: var(--gray);
        }

        .btn-next {
            padding-left: 48px;
            padding-right: 48px;

            background: var(--gold);
            border: 1px solid var(--gold);
            color: var(--background);
        }

        .btn-next:hover {
            background: #D9B653;
        }

        /* ==============================
           RESPONSIVIDADE
        ============================== */

        @media (max-width: 900px) {
            .page-header {
                padding: 40px 32px;
                gap: 32px;
            }

            .main-content {
                padding: 40px 32px 60px;
            }

            .progress-steps {
                gap: 16px;
            }

            .progress-step {
                gap: 8px;
            }

            .step-line {
                width: 14px;
            }

            .schedule-card {
                padding: 28px;
            }

            .time-grid {
                grid-template-columns: repeat(4, minmax(0, 1fr));
            }
        }

        @media (max-width: 600px) {
            .page-header {
                padding: 32px 20px;
                gap: 28px;
            }

            .progress-steps {
                width: 100%;
                gap: 8px;
                flex-wrap: wrap;
            }

            .progress-step {
                gap: 6px;
            }

            .step-number {
                width: 28px;
                height: 28px;
                font-size: 12px;
            }

            .step-label {
                font-size: 10px;
            }

            .step-line {
                width: 8px;
            }

            .page-heading h1 {
                font-size: 32px;
            }

            .page-heading p {
                font-size: 14px;
            }

            .main-content {
                padding: 32px 20px 48px;
                gap: 24px;
            }

            .booking-summary {
                padding: 14px 18px;
                gap: 10px;
                border-radius: 16px;
            }

            .summary-title {
                font-size: 15px;
            }

            .summary-description {
                font-size: 12px;
            }

            .summary-professional .summary-title {
                font-size: 14px;
            }

            .selected-date {
                width: 100%;
                padding: 14px;
                border-radius: 12px;
            }

            .selected-date span {
                font-size: 15px;
            }

            .schedule-card {
                padding: 20px;
            }

            .time-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 10px;
            }

            .time-option {
                min-height: 48px;
                font-size: 14px;
            }

            .navigation-buttons {
                gap: 10px;
            }

            .btn {
                min-height: 48px;
                padding: 14px 20px;
                font-size: 13px;
            }

            .btn-next {
                padding-left: 24px;
                padding-right: 24px;
            }
        }

        @media (max-width: 360px) {
            .time-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .booking-summary {
                flex-direction: column;
                align-items: flex-start;
            }

            .navigation-buttons {
                flex-direction: column-reverse;
                width: 100%;
            }

            .navigation-buttons .btn {
                width: 100%;
            }
        }
    </style>
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>

<body>

    <!-- CABEÇALHO -->
    <header class="page-header">

        <!-- ETAPAS DO AGENDAMENTO -->
        <div class="progress-container">
            <div class="progress-steps">

                <div class="progress-step completed">
                    <div class="step-number">1</div>
                    <span class="step-label">Serviço</span>
                    <div class="step-line"></div>
                </div>

                <div class="progress-step completed">
                    <div class="step-number">2</div>
                    <span class="step-label">Profissional</span>
                    <div class="step-line"></div>
                </div>

                <div class="progress-step completed">
                    <div class="step-number">3</div>
                    <span class="step-label">Data</span>
                    <div class="step-line"></div>
                </div>

                <div class="progress-step active">
                    <div class="step-number">4</div>
                    <span class="step-label">Horário</span>
                </div>

            </div>
        </div>

        <!-- TÍTULO -->
        <div class="page-heading">
            <h1>Escolha o Horário</h1>
            <p>
                Selecione o horário de preferência para o dia escolhido.
            </p>
        </div>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <!-- RESUMO DO SERVIÇO E PROFISSIONAL -->
        <section class="booking-summary">

            <div class="summary-service">
                <span class="summary-title">Corte Simples</span>
                <span class="summary-description">R$ 35,00 • 30 minutos</span>
            </div>

            <div class="summary-professional">
                <span class="summary-title">Lucas 'Razor' Silva</span>
            </div>

        </section>

        <!-- DATA SELECIONADA -->
        <section class="selected-date">
            <div class="calendar-icon"></div>
            <span>Sexta-feira, 28 de Agosto</span>
        </section>

        <!-- HORÁRIOS DISPONÍVEIS -->
        <section class="schedule-card">

            <div class="time-grid">

                <button class="time-option">09:00</button>
                <button class="time-option">09:30</button>
                <button class="time-option">10:00</button>
                <button class="time-option">10:30</button>

                <button class="time-option unavailable" disabled>11:00</button>
                <button class="time-option">11:30</button>
                <button class="time-option">14:00</button>
                <button class="time-option selected">14:30</button>

                <button class="time-option">15:00</button>
                <button class="time-option">15:30</button>
                <button class="time-option unavailable" disabled>16:00</button>
                <button class="time-option">16:30</button>

                <button class="time-option">17:00</button>
                <button class="time-option">17:30</button>
                <button class="time-option">18:00</button>

            </div>

        </section>

        <!-- NAVEGAÇÃO -->
        <div class="navigation-buttons">

            <a href="escolha-data.php" class="btn btn-back">
                Voltar
            </a>

            <a class="btn btn-next" href="Finalização-de-agendamento.php">
                Confirmar Agendamento
                <span>✓</span>
            </a>

        </div>

    </main>

    <script>
        // Seleção múltipla de horários: cada horário alterna seu próprio estado
        // ao ser clicado, sem desmarcar os demais.
        document.addEventListener('DOMContentLoaded', function () {
            var horarios = document.querySelectorAll('.time-option:not(.unavailable)');

            horarios.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    btn.classList.toggle('selected');
                });
            });
        });
    </script>

</body>
</html>