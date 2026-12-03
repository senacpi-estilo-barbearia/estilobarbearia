<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Entre na sua conta para escolher uma foto de perfil.">
    <title>Alterar foto | Estilo Barbearia</title>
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
                <h1>Alterar foto</h1>
                <p class="texto-suave">A foto faz parte do seu perfil. Acesse sua conta para personalizá-la.</p>
            </div>

            <section class="acesso acesso--centro" style="--altura-min:440px" aria-labelledby="acesso-titulo">
                <span class="emblema emblema--redondo"><span class="icone i-camera-grande" aria-hidden="true"></span></span>
                <div class="acesso-texto">
                    <h2 id="acesso-titulo">Entre para cuidar da sua foto</h2>
                    <p>O envio e a edição de imagens estão disponíveis apenas para quem está conectado. Entre na sua conta para escolher uma foto de perfil.</p>
                </div>
                <div class="acoes">
                    <a class="btn-ouro" href="login.php">Entrar na conta</a>
                    <a class="btn" href="cadastro.php">Criar conta</a>
                </div>
            </section>

            <section class="painel">
                    <h2>Uma imagem com a sua cara</h2>
                    <p>Depois de entrar, você poderá selecionar uma imagem, ajustar o enquadramento e salvar no seu perfil. Nenhum arquivo pode ser enviado como visitante.</p>
                    <p class="nota"><span class="icone i-escudo" aria-hidden="true"></span><span>Nenhuma foto de perfil é exibida sem uma conta conectada.</span></p>
                    <div class="acoes">
                        <a class="btn" href="visitante-meu-perfil.php" data-voltar><span class="icone i-voltar" style="--tamanho:20px" aria-hidden="true"></span>Voltar ao perfil</a>
                        <a class="btn" href="escolha-serviço.php">Explorar serviços</a>
                    </div>
                </section>
        </main>
    </div>

    <script src="../js/conta.js" defer></script>
</body>
</html>
