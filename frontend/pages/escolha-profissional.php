<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha o Profissional | Estilo Barbearia</title>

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
            background-color: #0A0A0A;
            color: #FFFFFF;
            font-family: 'Instrument Sans', sans-serif;
        }

        /* CABEÇALHO */
        .booking-header {
            width: 100%;
            padding: 60px 30px 40px;
            background:
                linear-gradient(rgba(10, 10, 10, 0.85), rgba(10, 10, 10, 0.85)),
                url("https://placehold.co/1645x238");
            background-position: center;
            background-size: cover;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);

            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        /* ETAPAS DO AGENDAMENTO */
        .steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .step-number {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border: 1px solid #666666;
            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #666666;
            font-family: 'Kadwa', serif;
            font-size: 14px;
            font-weight: 700;
        }

        .step.completed .step-number,
        .step.active .step-number {
            background-color: #E9C664;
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
            color: #E9C664;
        }

        .step.active .step-label {
            color: #FFFFFF;
        }

        .step-divider {
            width: 24px;
            height: 1px;
            background-color: rgba(255, 255, 255, 0.08);
        }

        .step.completed .step-divider {
            background-color: #E9C664;
        }

        /* TÍTULO */
        .header-title {
            color: #FFFFFF;
            font-family: 'Kadwa', serif;
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            text-align: center;
            text-transform: uppercase;
        }

        .header-description {
            max-width: 680px;
            color: #999999;
            font-size: 16px;
            font-weight: 400;
            text-align: center;
            line-height: 1.5;
        }

        /* CONTEÚDO PRINCIPAL */
        .main-content {
            width: 100%;
            padding: 60px 30px 80px;

            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 40px;
        }

        .content-container {
            width: 100%;
            max-width: 1280px;

            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 40px;
        }

        /* SERVIÇO SELECIONADO */
        .selected-service {
            max-width: 100%;
            padding: 16px 24px;
            background-color: rgba(233, 198, 100, 0.10);
            border: 1px solid #E9C664;
            border-radius: 100px;

            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .selected-label {
            color: #999999;
            font-size: 14px;
        }

        .selected-name {
            color: #E9C664;
            font-family: 'Kadwa', serif;
            font-size: 18px;
            font-weight: 700;
        }

        .selected-details {
            color: #E9C664;
            font-size: 14px;
        }

        /* LISTA DE PROFISSIONAIS */
        .professionals-grid {
            width: 100%;

            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
        }

        /* CARD DO PROFISSIONAL */
        .professional-card {
            min-width: 0;
            padding: 16px;
            background-color: #161616;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;

            display: flex;
            flex-direction: column;
            gap: 16px;

            transition: border-color 0.2s ease;
        }

        .professional-card.selected {
            border-color: #E9C664;
        }

        .professional-image {
            width: 100%;
            height: 260px;
            display: block;
            object-fit: cover;
            object-position: center;
            border-radius: 12px;
            background-color: #222222;
        }

        .professional-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }

        .professional-name {
            width: 100%;
            color: #FFFFFF;
            font-family: 'Kadwa', serif;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.4;
        }

        .professional-role {
            width: 100%;
            color: #E9C664;
            font-size: 14px;
            line-height: 1.5;
        }

        .card-divider {
            width: 100%;
            height: 1px;
            background-color: rgba(255, 255, 255, 0.08);
        }

        /* SELEÇÃO */
        .professional-footer {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .selection-status {
            color: #999999;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .professional-card.selected .selection-status {
            color: #E9C664;
        }

        .selection-radio {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
            border: 1px solid #666666;
            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .professional-card.selected .selection-radio {
            border-color: #E9C664;
        }

        .professional-card.selected .selection-radio::after {
            content: "";
            width: 12px;
            height: 12px;
            background-color: #E9C664;
            border-radius: 50%;
        }

        /* BOTÕES DE NAVEGAÇÃO */
        .navigation-buttons {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
        }

        .btn-back,
        .btn-next {
            min-height: 52px;
            padding: 16px 32px;
            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-family: 'Instrument Sans', sans-serif;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            transition: 0.2s ease;
        }

        .btn-back {
            color: #999999;
            background-color: transparent;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .btn-next {
            width: 196px;
            background-color: #E9C664;
            border: 1px solid #E9C664;
            color: #0A0A0A;
        }

        .btn-back:hover {
            color: #E9C664;
            border-color: #E9C664;
        }

        .btn-next:hover {
            background-color: #D6B451;
            border-color: #D6B451;
        }

        /* RESPONSIVIDADE */
        @media (max-width: 1100px) {
            .professionals-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                max-width: 700px;
            }

            .professional-image {
                height: 280px;
            }

            .steps {
                gap: 20px;
            }
        }

        @media (max-width: 700px) {
            .booking-header {
                padding: 40px 20px 30px;
            }

            .steps {
                gap: 12px;
                flex-wrap: wrap;
            }

            .step {
                gap: 8px;
            }

            .step-divider {
                display: none;
            }

            .step-number {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }

            .step-label {
                font-size: 11px;
            }

            .header-title {
                font-size: 34px;
            }

            .header-description {
                font-size: 14px;
            }

            .main-content {
                padding: 35px 20px 50px;
                gap: 30px;
            }

            .content-container {
                gap: 30px;
            }

            .selected-service {
                width: 100%;
                border-radius: 16px;
                padding: 16px;
                gap: 8px;
            }

            .selected-label,
            .selected-name,
            .selected-details {
                width: 100%;
                text-align: center;
            }

            .professionals-grid {
                grid-template-columns: 1fr;
                max-width: 380px;
                gap: 18px;
            }

            .professional-image {
                height: 300px;
            }
        }

        @media (max-width: 400px) {
            .header-title {
                font-size: 28px;
            }

            .steps {
                gap: 10px;
            }

            .step-label {
                font-size: 10px;
            }

            .professional-image {
                height: 250px;
            }

            .btn-back,
            .btn-next {
                padding: 14px 18px;
                font-size: 14px;
            }

            .btn-next {
                width: auto;
                flex: 1;
            }
        }
    </style>
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>

<body>

    <!-- CABEÇALHO E ETAPAS -->
    <header class="booking-header">

        <div class="steps">

            <div class="step completed">
                <div class="step-number">1</div>
                <span class="step-label">Serviço</span>
                <div class="step-divider"></div>
            </div>

            <div class="step active">
                <div class="step-number">2</div>
                <span class="step-label">Profissional</span>
                <div class="step-divider"></div>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <span class="step-label">Data</span>
                <div class="step-divider"></div>
            </div>

            <div class="step">
                <div class="step-number">4</div>
                <span class="step-label">Horário</span>
            </div>

        </div>

        <h1 class="header-title">Escolha o Profissional</h1>

        <p class="header-description">
            Selecione o barbeiro de sua preferência para cuidar do seu estilo.
        </p>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <div class="content-container">

            <!-- SERVIÇO SELECIONADO -->
            <section class="selected-service">

                <span class="selected-label">Serviço selecionado</span>

                <span class="selected-name">Corte Simples</span>

                <span class="selected-details">
                    R$ 35,00 &nbsp; • &nbsp; 30 minutos
                </span>

            </section>

            <!-- PROFISSIONAIS -->
            <section class="professionals-grid">

                <!-- LUCAS -->
                <article class="professional-card selected">

                    <img
                        class="professional-image"
                        src="../assets/images/profissionais/lucas-razor-silva.jpg"
                        alt="Foto de Lucas Silva"
                    >

                    <div class="professional-info">
                        <h2 class="professional-name">
                            Lucas 'Razor' Silva
                        </h2>

                        <p class="professional-role">
                            Fundador & Master Barber
                        </p>
                    </div>

                    <div class="card-divider"></div>

                    <div class="professional-footer">
                        <span class="selection-status">Selecionado</span>
                        <div class="selection-radio"></div>
                    </div>

                </article>

                <!-- FELIPE -->
                <article class="professional-card">

                    <img
                        class="professional-image"
                        src="../assets/images/profissionais/felipe-santos.jpg"
                        alt="Foto de Felipe Santos"
                    >

                    <div class="professional-info">
                        <h2 class="professional-name">
                            Felipe Santos
                        </h2>

                        <p class="professional-role">
                            Especialista em Degradê
                        </p>
                    </div>

                    <div class="card-divider"></div>

                    <div class="professional-footer">
                        <span class="selection-status">Selecionar</span>
                        <div class="selection-radio"></div>
                    </div>

                </article>

                <!-- RODRIGO -->
                <article class="professional-card">

                    <img
                        class="professional-image"
                        src="../assets/images/profissionais/rodrigo-lima.jpg"
                        alt="Foto de Rodrigo Lima"
                    >

                    <div class="professional-info">
                        <h2 class="professional-name">
                            Rodrigo Lima
                        </h2>

                        <p class="professional-role">
                            Especialista em Barboterapia
                        </p>
                    </div>

                    <div class="card-divider"></div>

                    <div class="professional-footer">
                        <span class="selection-status">Selecionar</span>
                        <div class="selection-radio"></div>
                    </div>

                </article>

                <!-- ARTHUR -->
                <article class="professional-card">

                    <img
                        class="professional-image"
                        src="../assets/images/profissionais/arthur-souza.jpg"
                        alt="Foto de Arthur Souza"
                    >

                    <div class="professional-info">
                        <h2 class="professional-name">
                            Arthur Souza
                        </h2>

                        <p class="professional-role">
                            Especialista Visagismo
                        </p>
                    </div>

                    <div class="card-divider"></div>

                    <div class="professional-footer">
                        <span class="selection-status">Selecionar</span>
                        <div class="selection-radio"></div>
                    </div>

                </article>

            </section>

            <!-- BOTÕES -->
            <div class="navigation-buttons">

                <a href="escolha-serviço.php" class="btn-back">Voltar</a>

                <a href="escolha-data.php" class="btn-next">PRÓXIMO →</a>

            </div>

        </div>

    </main>

    <script>
        // Seleção múltipla de profissionais: cada card alterna seu próprio estado
        // ao ser clicado, sem desmarcar os demais.
        document.addEventListener('DOMContentLoaded', function () {
            var cards = document.querySelectorAll('.professional-card');

            cards.forEach(function (card) {
                card.addEventListener('click', function () {
                    var selecionado = card.classList.toggle('selected');
                    var status = card.querySelector('.selection-status');
                    if (status) {
                        status.textContent = selecionado ? 'Selecionado' : 'Selecionar';
                    }
                });
            });
        });
    </script>

</body>
</html>