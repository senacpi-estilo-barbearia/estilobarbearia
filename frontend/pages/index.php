<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Estilo Barbearia — corte, estilo e atitude. Serviços, produtos e agendamento on-line na Rua Augusta, São Paulo.">
    <title>Estilo Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&family=Instrument+Sans:wght@400;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/site.css">
    <link rel="stylesheet" href="../css/home.css">
    <link rel="stylesheet" href="../css/navegacao.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <style>
        .botao-conta {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
            display: inline-block;
            padding: 0.75rem 1.25rem;
            border: 2px solid currentColor;
            border-radius: 999px;
            color: inherit;
            font-weight: 700;
            text-decoration: none;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .botao-conta:hover,
        .botao-conta:focus-visible {
            background-color: currentColor;
            color: #fff;
        }

        @media (max-width: 600px) {
            .botao-conta {
                top: 1rem;
                right: 1rem;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>
<body class="home">
    <script>EstiloNavegacao.topo()</script>

    <main id="conteudo">
        <section class="hero" id="inicio" aria-labelledby="titulo-inicio">
            <a class="botao-conta" href="entrar.php">Entrar / Registrar</a>
            <div class="hero-marca">
                <img src="../assets/logos/logo.png" alt="" width="187" height="187">
                <div>
                    <h1 id="titulo-inicio">Estilo Barbearia</h1>
                    <p class="slogan">Corte, Estilo e Atitude</p>
                </div>
            </div>
            <a class="hero-acao" href="escolha-serviço.php">Fazer Agendamento</a>
        </section>

        <section class="servicos" id="servicos" aria-labelledby="titulo-servicos">
            <div class="servicos-topo">
                <p class="rotulo">[ Serviços &amp; Preços ]</p>
                <h2 id="titulo-servicos">Escolha seu serviço</h2>
                <p>Selecione o corte ou tratamento ideal para o seu estilo de hoje. Atendimento personalizado por profissionais experientes.</p>
            </div>
            <div class="conteiner">
                <ul class="servicos-grade" role="list">
                    <li class="servico">
                        <div>
                            <h3>Corte Simples</h3>
                            <p class="preco">R$ 35,00</p>
                        </div>
                        <p>Corte de cabelo tradicional à máquina ou tesoura, finalizado com lavagem e pomada modeladora.</p>
                        <div class="servico-rodape">
                            <span class="duracao"><img src="../assets/icons/home/relogio.svg" alt="" width="16" height="16">30 minutos</span>
                            <a class="agendar" href="escolha-serviço.php">Agendar<span class="sr-only"> Corte Simples</span></a>
                        </div>
                    </li>
                    <li class="servico">
                        <div>
                            <h3>Barba Completa</h3>
                            <p class="preco">R$ 25,00</p>
                        </div>
                        <p>Barboterapia premium com toalha quente, óleo hidratante, massagem facial e navalha afiada.</p>
                        <div class="servico-rodape">
                            <span class="duracao"><img src="../assets/icons/home/relogio.svg" alt="" width="16" height="16">25 minutos</span>
                            <a class="agendar" href="escolha-serviço.php">Agendar<span class="sr-only"> Barba Completa</span></a>
                        </div>
                    </li>
                    <li class="servico">
                        <div>
                            <h3>Corte + Barba</h3>
                            <p class="preco">R$ 55,00</p>
                        </div>
                        <p>O combo clássico de respeito. Alinhamento de cabelo e barba completo com toalha quente inclusa.</p>
                        <div class="servico-rodape">
                            <span class="duracao"><img src="../assets/icons/home/relogio.svg" alt="" width="16" height="16">50 minutos</span>
                            <a class="agendar" href="escolha-serviço.php">Agendar<span class="sr-only"> Corte + Barba</span></a>
                        </div>
                    </li>
                    <li class="servico">
                        <div>
                            <h3>Combo Imperial</h3>
                            <p class="preco">R$ 65,00</p>
                        </div>
                        <p>Corte premium, barba detalhada e design de sobrancelha para um visual totalmente renovado.</p>
                        <div class="servico-rodape">
                            <span class="duracao"><img src="../assets/icons/home/relogio.svg" alt="" width="16" height="16">60 minutos</span>
                            <a class="agendar" href="escolha-serviço.php">Agendar<span class="sr-only"> Combo Imperial</span></a>
                        </div>
                    </li>
                    <li class="servico">
                        <div>
                            <h3>Corte Infantil</h3>
                            <p class="preco">R$ 30,00</p>
                        </div>
                        <p>Atendimento paciente e especializado para crianças. Estilo garantido com muita descontração.</p>
                        <div class="servico-rodape">
                            <span class="duracao"><img src="../assets/icons/home/relogio.svg" alt="" width="16" height="16">30 minutos</span>
                            <a class="agendar" href="escolha-serviço.php">Agendar<span class="sr-only"> Corte Infantil</span></a>
                        </div>
                    </li>
                    <li class="servico">
                        <div>
                            <h3>Pigmentação</h3>
                            <p class="preco">R$ 45,00</p>
                        </div>
                        <p>Camuflagem de fios brancos e preenchimento de falhas na barba com pigmento importado de longa duração.</p>
                        <div class="servico-rodape">
                            <span class="duracao"><img src="../assets/icons/home/relogio.svg" alt="" width="16" height="16">40 minutos</span>
                            <a class="agendar" href="escolha-serviço.php">Agendar<span class="sr-only"> Pigmentação</span></a>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <section class="como-funciona" aria-labelledby="titulo-como-funciona">
            <h2 class="titulo-espacado" id="titulo-como-funciona">Como Funciona</h2>
            <ol class="passos">
                <li class="passo">
                    <span class="passo-numero" aria-hidden="true">1</span>
                    <h3><span class="sr-only">Passo 1: </span>Escolha o Serviço</h3>
                    <p>Selecione o corte ou serviço que deseja realizar</p>
                </li>
                <li class="passo">
                    <span class="passo-numero" aria-hidden="true">2</span>
                    <h3><span class="sr-only">Passo 2: </span>Selecione Data e Hora</h3>
                    <p>Escolha o dia e horário que melhor se encaixa na sua agenda</p>
                </li>
                <li class="passo">
                    <span class="passo-numero" aria-hidden="true">3</span>
                    <h3><span class="sr-only">Passo 3: </span>Confirme</h3>
                    <p>Informe seus dados e confirme seu agendamento</p>
                </li>
            </ol>
            <a class="btn-destaque" href="escolha-serviço.php">Iniciar agora</a>
        </section>

        <section class="equipe-home" id="barbeiros" aria-labelledby="titulo-barbeiros">
            <div class="titulo-secao">
                <h2 id="titulo-barbeiros">Nossos Barbeiros</h2>
                <p>Mestres da tesoura e da navalha prontos para lhe atender.</p>
            </div>
            <ul class="equipe-grade" role="list">
                <li class="barbeiro">
                    <img src="../assets/images/profissionais/lucas-razor-silva.jpg" alt="Retrato de Lucas 'Razor' Silva" width="248" height="260" loading="lazy">
                    <div>
                        <h3>Lucas 'Razor' Silva</h3>
                        <p>Fundador &amp; Master Barber</p>
                    </div>
                </li>
                <li class="barbeiro">
                    <img src="../assets/images/profissionais/felipe-santos.jpg" alt="Retrato de Felipe Santos" width="248" height="260" loading="lazy">
                    <div>
                        <h3>Felipe Santos</h3>
                        <p>Especialista em Degradê</p>
                    </div>
                </li>
                <li class="barbeiro">
                    <img src="../assets/images/profissionais/rodrigo-lima.jpg" alt="Retrato de Rodrigo Lima" width="248" height="260" loading="lazy">
                    <div>
                        <h3>Rodrigo Lima</h3>
                        <p>Especialista em Barboterapia</p>
                    </div>
                </li>
                <li class="barbeiro">
                    <img src="../assets/images/profissionais/arthur-souza.jpg" alt="Retrato de Arthur Souza" width="248" height="260" loading="lazy">
                    <div>
                        <h3>Arthur Souza</h3>
                        <p>Especialista Visagismo</p>
                    </div>
                </li>
            </ul>
        </section>

        <?php require __DIR__ . '/../components/secao-localizacao.php'; ?>
    </main>

    <a class="whatsapp-flutuante" href="https://web.whatsapp.com/" target="_blank" rel="noopener noreferrer" aria-label="Conversar pelo WhatsApp (abre em nova aba)">
        <img src="../assets/icons/home/whatsapp.png" alt="" width="44" height="44">
    </a>

    <?php require __DIR__ . '/../components/rodape-site.php'; ?>

    <script src="../js/site.js" defer></script>
</body>
</html>
