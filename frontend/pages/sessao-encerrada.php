<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Sua sessão foi encerrada. Entre novamente para acessar sua conta.">
    <title>Sessão encerrada | Estilo Barbearia</title>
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
        <?php $menuVisitanteAtivo = null; require __DIR__ . '/../components/menu-visitante.php'; ?>

        <main class="conta-conteudo" id="conteudo">
            <div class="conta-cabecalho">
                <p class="rotulo">[ VOCÊ ESTÁ COMO VISITANTE ]</p>
                <p class="estado-sessao"><span class="icone i-entrar-cinza" style="--tamanho:14px" aria-hidden="true"></span>Não conectado</p>
            </div>

            <div class="titulo-pagina">
                <h1>Sessão encerrada</h1>
                <p class="texto-suave">Você está navegando sem uma conta conectada neste dispositivo.</p>
            </div>

            <div class="cartao-central">
                <section class="painel" aria-labelledby="sessao-titulo">
                    <span class="emblema"><span class="icone i-check" style="--tamanho:24px" aria-hidden="true"></span></span>
                    <div class="acesso-texto">
                        <h2 id="sessao-titulo">Até o próximo encontro.</h2>
                        <p>Sua sessão foi encerrada. Para acessar novamente seu perfil, agendamentos e configurações, entre na sua conta.</p>
                    </div>
                    <div class="caixa-info">
                        <h3>Nenhuma conta conectada</h3>
                        <p>Suas informações pessoais não são exibidas nesta navegação.</p>
                    </div>
                    <p>Você pode continuar conhecendo os serviços, os profissionais e os produtos da Estilo Barbearia sem entrar.</p>
                    <hr class="divisor">
                    <div class="acoes">
                        <a class="btn-ouro" href="login.php">Entrar novamente</a>
                        <a class="btn" href="index.php"><span class="icone i-voltar" style="--tamanho:20px" aria-hidden="true"></span>Voltar ao início</a>
                    </div>
                    <p class="nota"><span class="icone i-perfil-pequeno" style="--tamanho:20px" aria-hidden="true"></span><span>Ainda não tem uma conta? <a href="cadastro.php">Criar conta →</a></span></p>
                </section>
            </div>
        </main>
    </div>

    <script src="../js/conta.js" defer></script>
</body>
</html>
