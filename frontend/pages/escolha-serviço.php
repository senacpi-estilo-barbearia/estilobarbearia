<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha o Serviço | Estilo Barbearia</title>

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

        /* ETAPAS DO AGENDAMENTO */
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

        .steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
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
            align-items: center;
            justify-content: center;

            color: #666666;
            font-family: 'Kadwa', serif;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
        }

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

        .step.active .step-label {
            color: #FFFFFF;
        }

        .step-divider {
            width: 24px;
            height: 1px;
            background-color: rgba(255, 255, 255, 0.08);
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

        .services-container {
            width: 100%;
            max-width: 1280px;

            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .services-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        /* CARDS DE SERVIÇOS */
        .service-card {
            min-width: 0;
            padding: 28px;
            background-color: #161616;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;

            display: flex;
            flex-direction: column;
            gap: 20px;
            transition: border-color 0.2s ease;
        }

        .service-card.selected {
            border-color: #E9C664;
        }

        .service-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .service-name {
            color: #FFFFFF;
            font-family: 'Kadwa', serif;
            font-size: 22px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .service-radio {
            width: 22px;
            height: 22px;
            border: 1px solid #666666;
            border-radius: 50%;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .service-card.selected .service-radio {
            border-color: #E9C664;
        }

        .service-card.selected .service-radio::after {
            content: "";
            width: 12px;
            height: 12px;
            background-color: #E9C664;
            border-radius: 50%;
        }

        .service-price {
            color: #E9C664;
            font-family: 'Kadwa', serif;
            font-size: 26px;
            font-weight: 700;
        }

        .service-description {
            min-height: 63px;
            color: #999999;
            font-size: 14px;
            font-weight: 400;
            line-height: 21px;
        }

        .service-divider {
            width: 100%;
            height: 1px;
            background-color: rgba(255, 255, 255, 0.08);
        }

        /* RODAPÉ DOS CARDS */
        .service-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .service-duration {
            padding: 6px 10px;
            background-color: rgba(233, 198, 100, 0.10);
            border-radius: 6px;

            display: flex;
            align-items: center;
            gap: 8px;

            color: #E9C664;
            font-size: 12px;
            white-space: nowrap;
        }

        .clock-icon {
            width: 14px;
            height: 14px;
            border: 1.5px solid #E9C664;
            border-radius: 50%;
            position: relative;
            flex-shrink: 0;
        }

        .clock-icon::before {
            content: "";
            position: absolute;
            width: 1px;
            height: 4px;
            background-color: #E9C664;
            left: 5px;
            top: 2px;
        }

        .clock-icon::after {
            content: "";
            position: absolute;
            width: 3px;
            height: 1px;
            background-color: #E9C664;
            left: 5px;
            top: 5px;
            transform: rotate(30deg);
        }

        .service-status {
            color: #999999;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            text-align: right;
        }

        .service-card.selected .service-status {
            color: #E9C664;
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
            transition: background-color 0.2s ease;
        }

        .btn-next:hover {
            background-color: #D6B451;
        }

        .btn-back:hover {
            border-color: #E9C664;
            color: #E9C664;
        }

        /* RESPONSIVIDADE */
        @media (max-width: 1100px) {
            .steps {
                gap: 20px;
            }

            .services-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .booking-header {
                padding: 40px 20px 30px;
            }

            .steps {
                gap: 14px;
            }

            .step {
                gap: 8px;
            }

            .step-divider {
                display: none;
            }

            .step-label {
                font-size: 11px;
            }

            .step-number {
                width: 30px;
                height: 30px;
                font-size: 12px;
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

            .services-row {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .service-card {
                padding: 22px;
            }

            .service-description {
                min-height: auto;
            }
        }

        @media (max-width: 400px) {
            .steps {
                gap: 10px;
            }

            .step-label {
                font-size: 10px;
            }

            .header-title {
                font-size: 28px;
            }

            .service-name {
                font-size: 19px;
            }

            .service-footer {
                flex-wrap: wrap;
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

            <div class="step active">
                <div class="step-number">1</div>
                <span class="step-label">Serviço</span>
                <div class="step-divider"></div>
            </div>

            <div class="step">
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

        <h1 class="header-title">Escolha o Serviço</h1>

        <p class="header-description">
            Selecione o corte ou tratamento ideal para o seu atendimento premium.
        </p>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <section class="services-container">

            <!-- PRIMEIRA LINHA -->
            <div class="services-row">

                <article class="service-card selected">

                    <div class="service-top">
                        <h2 class="service-name">Corte Simples</h2>
                        <div class="service-radio"></div>
                    </div>

                    <p class="service-price">R$ 35,00</p>

                    <p class="service-description">
                        Corte de cabelo tradicional à máquina ou tesoura, finalizado com lavagem e pomada modeladora.
                    </p>

                    <div class="service-divider"></div>

                    <div class="service-footer">
                        <span class="service-duration">
                            <span class="clock-icon"></span>
                            30 minutos
                        </span>

                        <span class="service-status">Selecionado</span>
                    </div>

                </article>

                <article class="service-card">

                    <div class="service-top">
                        <h2 class="service-name">Barba Completa</h2>
                        <div class="service-radio"></div>
                    </div>

                    <p class="service-price">R$ 25,00</p>

                    <p class="service-description">
                        Barboterapia premium com toalha quente, óleo hidratante, massagem facial e navalha afiada.
                    </p>

                    <div class="service-divider"></div>

                    <div class="service-footer">
                        <span class="service-duration">
                            <span class="clock-icon"></span>
                            25 minutos
                        </span>

                        <span class="service-status">Selecionar</span>
                    </div>

                </article>

                <article class="service-card">

                    <div class="service-top">
                        <h2 class="service-name">Corte + Barba</h2>
                        <div class="service-radio"></div>
                    </div>

                    <p class="service-price">R$ 55,00</p>

                    <p class="service-description">
                        O combo clássico de respeito. Alinhamento de cabelo e barba completo com toalha quente inclusa.
                    </p>

                    <div class="service-divider"></div>

                    <div class="service-footer">
                        <span class="service-duration">
                            <span class="clock-icon"></span>
                            50 minutos
                        </span>

                        <span class="service-status">Selecionar</span>
                    </div>

                </article>

            </div>

            <!-- SEGUNDA LINHA -->
            <div class="services-row">

                <article class="service-card">

                    <div class="service-top">
                        <h2 class="service-name">Combo Imperial</h2>
                        <div class="service-radio"></div>
                    </div>

                    <p class="service-price">R$ 65,00</p>

                    <p class="service-description">
                        Corte premium, barba detalhada e design de sobrancelha para um visual totalmente renovado.
                    </p>

                    <div class="service-divider"></div>

                    <div class="service-footer">
                        <span class="service-duration">
                            <span class="clock-icon"></span>
                            60 minutos
                        </span>

                        <span class="service-status">Selecionar</span>
                    </div>

                </article>

                <article class="service-card">

                    <div class="service-top">
                        <h2 class="service-name">Corte Infantil</h2>
                        <div class="service-radio"></div>
                    </div>

                    <p class="service-price">R$ 30,00</p>

                    <p class="service-description">
                        Atendimento paciente e especializado para crianças. Estilo garantido com muita descontração.
                    </p>

                    <div class="service-divider"></div>

                    <div class="service-footer">
                        <span class="service-duration">
                            <span class="clock-icon"></span>
                            30 minutos
                        </span>

                        <span class="service-status">Selecionar</span>
                    </div>

                </article>

                <article class="service-card">

                    <div class="service-top">
                        <h2 class="service-name">Pigmentação</h2>
                        <div class="service-radio"></div>
                    </div>

                    <p class="service-price">R$ 45,00</p>

                    <p class="service-description">
                        Camuflagem de fios brancos e preenchimento de falhas na barba com pigmento importado de longa duração.
                    </p>

                    <div class="service-divider"></div>

                    <div class="service-footer">
                        <span class="service-duration">
                            <span class="clock-icon"></span>
                            40 minutos
                        </span>

                        <span class="service-status">Selecionar</span>
                    </div>

                </article>

            </div>

        </section>

        <!-- BOTÕES -->
        <div class="navigation-buttons">

            <a href="index.php" data-href-cliente="rotine.php" class="btn-back">Voltar</a>

            <a href="escolha-profissional.php" class="btn-next">PRÓXIMO →</a>

        </div>

    </main>

    <script>
        // Seleção múltipla de serviços: cada card alterna seu próprio estado
        // ao ser clicado, sem desmarcar os demais. Assim é possível escolher
        // todos os serviços da página (corte, barba, combos, infantil, etc.).
        document.addEventListener('DOMContentLoaded', function () {
            var cards = document.querySelectorAll('.service-card');

            cards.forEach(function (card) {
                card.addEventListener('click', function () {
                    var selecionado = card.classList.toggle('selected');
                    var status = card.querySelector('.service-status');
                    if (status) {
                        status.textContent = selecionado ? 'Selecionado' : 'Selecionar';
                    }
                });
            });
        });
    </script>

</body>
</html>