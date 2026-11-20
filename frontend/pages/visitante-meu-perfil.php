<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Entre na sua conta para acessar seus dados pessoais.">
    <title>Meu perfil | Estilo Barbearia</title>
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
        <?php $menuVisitanteAtivo = 'meu-perfil'; require __DIR__ . '/../components/menu-visitante.php'; ?>

        <main class="conta-conteudo" id="conteudo">
            <div class="conta-cabecalho">
                <p class="rotulo">[ VOCÊ ESTÁ COMO VISITANTE ]</p>
                <p class="estado-sessao"><span class="icone i-entrar-cinza" style="--tamanho:14px" aria-hidden="true"></span>Não conectado</p>
            </div>

            <div class="titulo-pagina">
                <h1>Meu perfil</h1>
                <p class="texto-suave">Seu jeito, seus dados. Entre para acessar as informações da sua conta.</p>
            </div>

            <section class="acesso acesso--centro" style="--altura-min:420px" aria-labelledby="acesso-titulo">
                <span class="emblema emblema--redondo"><span class="icone i-perfil-grande" aria-hidden="true"></span></span>
                <div class="acesso-texto">
                    <h2 id="acesso-titulo">Seu perfil começa com uma conta</h2>
                    <p>Você está navegando como visitante. Para ver ou editar seus dados pessoais e sua foto, entre na sua conta ou crie uma nova.</p>
                </div>
                <div class="acoes">
                    <a class="btn-ouro" href="login.php">Entrar na conta</a>
                    <a class="btn" href="cadastro.php">Criar conta</a>
                </div>
            </section>

            <div class="linha">
                <section class="painel">
                    <h2>Seus dados, protegidos</h2>
                    <p>Nome, contatos e informações do perfil só ficam disponíveis depois que você entra. Nenhum dado de conta é exibido nesta visita.</p>
                    <p class="nota"><span class="icone i-escudo" aria-hidden="true"></span><span>O acesso ao perfil exige autenticação.</span></p>
                    <a class="link-ouro" href="visitante-alterar-foto.php">Alterar foto →</a>
                </section>
                <section class="painel coluna-lateral">
                    <h2>Explore sem conta</h2>
                    <p>Conheça os serviços e os profissionais da Estilo antes de entrar.</p>
                    <a class="btn" href="index.php">Conhecer a barbearia</a>
                </section>
            </div>
        </main>
    </div>

    <script src="../js/conta.js" defer></script>
</body>
</html>
