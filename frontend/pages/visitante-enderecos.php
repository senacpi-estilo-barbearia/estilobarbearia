<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Os endereços de entrega ficam protegidos na sua conta.">
    <title>Endereços | Estilo Barbearia</title>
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
        <?php $menuVisitanteAtivo = 'enderecos'; require __DIR__ . '/../components/menu-visitante.php'; ?>

        <main class="conta-conteudo" id="conteudo">
            <div class="conta-cabecalho">
                <p class="rotulo">[ VOCÊ ESTÁ COMO VISITANTE ]</p>
                <p class="estado-sessao"><span class="icone i-entrar-cinza" style="--tamanho:14px" aria-hidden="true"></span>Não conectado</p>
            </div>

            <div class="titulo-pagina">
                <h1>Endereços</h1>
                <p class="texto-suave">Seus endereços ficam protegidos na sua conta.</p>
            </div>

            <div class="linha">
                <div class="coluna coluna-estreita">
                    <section class="painel">
                        <h2 class="titulo-menor">Informações pessoais</h2>
                        <p>Para sua segurança, endereços não são exibidos durante a navegação como visitante.</p>
                    </section>
                    <p class="nota"><span class="icone i-escudo" aria-hidden="true"></span><span>Seu endereço não aparece no perfil público nem no ranking.</span></p>
                </div>
                <section class="acesso acesso--centro" style="--altura-min:460px" aria-labelledby="acesso-titulo">
                <span class="emblema emblema--redondo"><span class="icone i-pino-grande" aria-hidden="true"></span></span>
                <div class="acesso-texto">
                    <h2 id="acesso-titulo">Entre para acessar seus endereços</h2>
                    <p>Consulte, cadastre ou atualize endereços somente depois de entrar na conta. Nenhum endereço pode ser salvo como visitante.</p>
                </div>
                <div class="acoes">
                    <a class="btn-ouro" href="login.php">Entrar na conta</a>
                    <a class="btn" href="cadastro.php">Criar conta</a>
                </div>
            </section>
            </div>

            <section class="painel">
                    <h2>Você pode continuar explorando</h2>
                    <p>Conheça os serviços e os profissionais da Estilo Barbearia sem acessar os dados da sua conta.</p>
                    <a class="btn" href="index.php">Conhecer a barbearia</a>
                </section>
        </main>
    </div>

    <script src="../js/conta.js" defer></script>
</body>
</html>
