<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Entre na sua conta para consultar seus horários e o histórico de atendimentos.">
    <title>Meus agendamentos | Estilo Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/conta.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>
<body>
    <div class="conta">
        <?php $menuVisitanteAtivo = 'meus-agendamentos'; require __DIR__ . '/../components/menu-visitante.php'; ?>

        <main class="conta-conteudo" id="conteudo">
            <div class="conta-cabecalho">
                <p class="rotulo">[ VOCÊ ESTÁ COMO VISITANTE ]</p>
                <p class="estado-sessao"><span class="icone i-entrar-cinza" style="--tamanho:14px" aria-hidden="true"></span>Não conectado</p>
            </div>

            <div class="titulo-pagina">
                <h1>Meus agendamentos</h1>
                <p class="texto-suave">Acesse sua conta para consultar seus horários e o histórico de atendimentos.</p>
            </div>

            <div class="conta-cabecalho">
                <p class="texto-suave">Quer conhecer os serviços antes de entrar?</p>
                <a class="btn" href="escolha-serviço.php">Explorar serviços</a>
            </div>

            <section class="acesso acesso--centro" style="--altura-min:390px" aria-labelledby="acesso-titulo">
                <span class="emblema emblema--redondo"><span class="icone i-calendario-grande" aria-hidden="true"></span></span>
                <div class="acesso-texto">
                    <h2 id="acesso-titulo">Entre para ver seus agendamentos</h2>
                    <p>Seus próximos horários e atendimentos anteriores são privados. Entre na conta usada no agendamento para consultar os detalhes.</p>
                </div>
                <div class="acoes">
                    <a class="btn-ouro" href="login.php">Entrar na conta</a>
                    <a class="btn" href="cadastro.php">Criar conta</a>
                </div>
            </section>

            <div class="linha">
                <section class="painel">
                    <h2>Seu próximo encontro com o estilo</h2>
                    <p>Explore os serviços e conheça nossos profissionais sem precisar acessar uma conta.</p>
                    <a class="btn-ouro" href="escolha-serviço.php">Ver serviços</a>
                </section>
                <section class="painel coluna-lateral">
                    <h2>Já tem um horário?</h2>
                    <p>Entre para consultar, reagendar ou cancelar. Se precisar de ajuda para acessar sua conta, fale com a barbearia.</p>
                    <p class="nota"><span class="icone i-escudo" aria-hidden="true"></span><span>Nenhum horário ou histórico é exibido para visitantes.</span></p>
                </section>
            </div>
        </main>
    </div>

    <script src="../js/conta.js" defer></script>
</body>
</html>
