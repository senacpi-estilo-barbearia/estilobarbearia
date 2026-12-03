<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Início do cliente logado: pontos de fidelidade, recompensas e cortes do mês na Estilo Barbearia.">
    <title>Início | Estilo Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;700;900&family=Instrument+Sans:wght@400;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/site.css">
    <link rel="stylesheet" href="../css/home.css">
    <link rel="stylesheet" href="../css/inicio-logado.css">
    <link rel="stylesheet" href="../css/navegacao.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>
<!-- Referência: Figma › wireframe › "estilo-barbearia-logado-usuario-comum" (335:7346) -->
<body class="inicio-logado">
    <script>EstiloNavegacao.topo()</script>

    <main id="conteudo">
        <section class="resumo" aria-labelledby="titulo-ola">
            <div class="conteiner-logado">
                <div class="boas-vindas">
                    <h1 id="titulo-ola">Olá, Rafael!</h1>
                    <p>Membro Gold desde Março 2025 • Você está no caminho certo para sua próxima recompensa</p>
                </div>

                <div class="indicadores-logado">
                    <article class="indicador-cartao">
                        <div class="indicador-topo">
                            <h2>Pontos acumulados</h2>
                            <img src="../assets/icons/logado/estrela-card.svg" alt="" width="20" height="20">
                        </div>
                        <p>1.250 pts</p>
                    </article>
                    <article class="indicador-cartao">
                        <div class="indicador-topo">
                            <h2>Cortes este mês</h2>
                            <img src="../assets/icons/logado/tesoura.svg" alt="" width="20" height="20">
                        </div>
                        <p>2 de 4 restantes</p>
                    </article>
                </div>

                <div class="progresso-resgate">
                    <div class="progresso-rotulos">
                        <div>
                            <h2>Próximo Resgate: Combo Premium Grátis</h2>
                            <p>Faltam apenas 750 pontos para o seu próximo grande prêmio</p>
                        </div>
                        <p class="progresso-valor"><strong>1.250</strong> / 2.000 pts</p>
                    </div>
                    <div class="progresso-trilha" role="progressbar" aria-label="Pontos para o próximo resgate" aria-valuemin="0" aria-valuemax="2000" aria-valuenow="1250">
                        <span style="width: 62.5%"></span>
                    </div>
                </div>
            </div>
        </section>

        <section class="ganhe-pontos" aria-labelledby="titulo-pontos">
            <div class="titulo-secao">
                <p class="rotulo">Fidelidade Estilo</p>
                <h2 id="titulo-pontos">Ganhe pontos a cada corte</h2>
                <p>Realize qualquer um dos nossos serviços e acumule pontos que podem ser trocados por cortes gratuitos.</p>
            </div>
            <ul class="pontos-grade" role="list">
                <li class="servico-pontos"><h3>Corte Simples</h3><div class="servico-preco"><strong>R$ 35,00</strong><span>+35 PTS</span></div><p><img src="../assets/icons/logado/estrela-servico.svg" alt="" width="16" height="16">Acumule pontos ao realizar este serviço</p></li>
                <li class="servico-pontos"><h3>Corte + Barba</h3><div class="servico-preco"><strong>R$ 55,00</strong><span>+55 PTS</span></div><p><img src="../assets/icons/logado/estrela-servico.svg" alt="" width="16" height="16">Acumule pontos ao realizar este serviço</p></li>
                <li class="servico-pontos"><h3>Corte Degradê</h3><div class="servico-preco"><strong>R$ 45,00</strong><span>+45 PTS</span></div><p><img src="../assets/icons/logado/estrela-servico.svg" alt="" width="16" height="16">Acumule pontos ao realizar este serviço</p></li>
                <li class="servico-pontos"><h3>Corte + Sobrancelha</h3><div class="servico-preco"><strong>R$ 50,00</strong><span>+50 PTS</span></div><p><img src="../assets/icons/logado/estrela-servico.svg" alt="" width="16" height="16">Acumule pontos ao realizar este serviço</p></li>
                <li class="servico-pontos"><h3>Barba Completa</h3><div class="servico-preco"><strong>R$ 30,00</strong><span>+30 PTS</span></div><p><img src="../assets/icons/logado/estrela-servico.svg" alt="" width="16" height="16">Acumule pontos ao realizar este serviço</p></li>
                <li class="servico-pontos"><h3>Corte Infantil</h3><div class="servico-preco"><strong>R$ 25,00</strong><span>+25 PTS</span></div><p><img src="../assets/icons/logado/estrela-servico.svg" alt="" width="16" height="16">Acumule pontos ao realizar este serviço</p></li>
                <li class="servico-pontos"><h3>Combo Premium</h3><div class="servico-preco"><strong>R$ 80,00</strong><span>+80 PTS</span></div><p><img src="../assets/icons/logado/estrela-servico.svg" alt="" width="16" height="16">Acumule pontos ao realizar este serviço</p></li>
                <li class="servico-pontos"><h3>Hidratação Capilar</h3><div class="servico-preco"><strong>R$ 40,00</strong><span>+40 PTS</span></div><p><img src="../assets/icons/logado/estrela-servico.svg" alt="" width="16" height="16">Acumule pontos ao realizar este serviço</p></li>
            </ul>
        </section>

        <section class="recompensas" id="recompensas" aria-labelledby="titulo-recompensas">
            <div class="titulo-secao">
                <p class="rotulo">Seus Prêmios</p>
                <h2 id="titulo-recompensas">Resgate suas recompensas</h2>
                <p>Utilize seus pontos acumulados para garantir serviços gratuitos para cuidar do seu visual.</p>
            </div>
            <div class="recompensas-grupo">
                <h3 class="grupo-titulo"><img src="../assets/icons/logado/tesoura.svg" alt="" width="20" height="20">Cortes Gratuitos</h3>
                <ul class="recompensas-grade" role="list">
                    <li class="recompensa">
                        <img class="recompensa-foto" src="../assets/images/logado/recompensa-corte-simples.jpg" alt="Barbeiro finalizando um corte simples com máquina" width="417" height="160" loading="lazy">
                        <div class="recompensa-conteudo">
                            <p class="recompensa-tipo">Serviço</p>
                            <h4>Corte Simples Grátis</h4>
                            <p class="recompensa-pontos"><strong>500</strong> pts</p>
                            <button class="resgatar-button" type="button">Resgatar recompensa</button>
                        </div>
                    </li>
                    <li class="recompensa">
                        <img class="recompensa-foto" src="../assets/images/logado/recompensa-corte-barba.jpg" alt="Barbeiro modelando o cabelo de um cliente" width="417" height="160" loading="lazy">
                        <div class="recompensa-conteudo">
                            <p class="recompensa-tipo">Serviço</p>
                            <h4>Corte + Barba Grátis</h4>
                            <p class="recompensa-pontos"><strong>800</strong> pts</p>
                            <button class="resgatar-button" type="button">Resgatar recompensa</button>
                        </div>
                    </li>
                    <li class="recompensa">
                        <img class="recompensa-foto" src="../assets/images/logado/recompensa-combo-premium.jpg" alt="Barbeiro fazendo acabamento com tesoura" width="417" height="160" loading="lazy">
                        <div class="recompensa-conteudo">
                            <p class="recompensa-tipo">Serviço</p>
                            <h4>Combo Premium Grátis</h4>
                            <p class="recompensa-pontos"><strong>1200</strong> pts</p>
                            <button class="resgatar-button" type="button">Resgatar recompensa</button>
                        </div>
                    </li>
                </ul>
            </div>
        </section>

        <section class="cortes-mes" aria-labelledby="titulo-cortes">
            <div class="titulo-secao">
                <p class="rotulo">Acompanhamento</p>
                <h2 id="titulo-cortes">Seus cortes este mês</h2>
                <p>Confira o histórico de serviços realizados no ciclo atual do seu plano e veja quantos cortes você ainda possui disponíveis.</p>
            </div>
            <div class="cortes-grade">
                <div class="cortes-historico">
                    <table>
                        <caption class="sr-only">Serviços realizados no ciclo atual</caption>
                        <thead>
                            <tr><th scope="col">Data</th><th scope="col">Serviço Realizado</th><th scope="col">Pontos Ganhos</th></tr>
                        </thead>
                        <tbody>
                            <tr><td><time datetime="2026-09-05">05/09/2026</time></td><td class="col-servico">Corte Degradê</td><td class="col-pontos">+45 pts</td></tr>
                            <tr><td><time datetime="2026-09-18">18/09/2026</time></td><td class="col-servico">Corte + Barba</td><td class="col-pontos">+55 pts</td></tr>
                        </tbody>
                    </table>
                    <p class="cortes-aviso"><img src="../assets/icons/logado/info.svg" alt="" width="18" height="18">Você ainda possui 2 cortes restantes para utilizar até 30/09/2026.</p>
                </div>
                <div class="cortes-uso">
                    <div class="anel" role="img" aria-label="2 de 4 cortes usados">
                        <img class="anel-fundo" src="../assets/icons/logado/anel-fundo.svg" alt="" width="140" height="140">
                        <img class="anel-progresso" src="../assets/icons/logado/anel-progresso.svg" alt="" width="70" height="140">
                        <div class="anel-rotulo"><strong>2 / 4</strong><span>Cortes usados</span></div>
                    </div>
                    <div class="plano-status">
                        <strong>Plano Prata Mensal</strong>
                        <span>Renova automaticamente em 12 dias</span>
                    </div>
                </div>
            </div>
        </section>

        <?php require __DIR__ . '/../components/secao-localizacao.php'; ?>
    </main>

    <a class="whatsapp-flutuante" href="https://web.whatsapp.com/" target="_blank" rel="noopener noreferrer" aria-label="Conversar pelo WhatsApp (abre em nova aba)">
        <img src="../assets/icons/home/whatsapp.png" alt="" width="44" height="44">
    </a>

    <?php require __DIR__ . '/../components/rodape-site.php'; ?>

    <script src="../js/site.js" defer></script>
    <script src="../js/main.js" defer></script>
</body>
</html>
