<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Consulte as políticas da Estilo Barbearia. Para gerenciar uma conta, é necessário entrar.">
    <title>Privacidade e conta | Estilo Barbearia</title>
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
        <?php $menuVisitanteAtivo = 'privacidade'; require __DIR__ . '/../components/menu-visitante.php'; ?>

        <main class="conta-conteudo" id="conteudo">
            <div class="conta-cabecalho">
                <p class="rotulo">[ VOCÊ ESTÁ COMO VISITANTE ]</p>
                <p class="estado-sessao"><span class="icone i-entrar-cinza" style="--tamanho:14px" aria-hidden="true"></span>Não conectado</p>
            </div>

            <div class="titulo-pagina">
                <h1>Privacidade e conta</h1>
                <p class="texto-suave">Conheça nossas políticas. Para gerenciar uma conta, é necessário entrar.</p>
            </div>

            <div class="linha">
                <div class="coluna">
                    <section class="acesso acesso--inicio" style="--altura-min:400px" aria-labelledby="acesso-titulo">
                <span class="emblema"><span class="icone i-engrenagem-media" aria-hidden="true"></span></span>
                <div class="acesso-texto">
                    <h2 id="acesso-titulo">Entre para gerenciar sua conta</h2>
                    <p>Visibilidade do perfil, preferências de dados e solicitações sobre a conta exigem autenticação.</p>
                </div>
                <div class="acoes">
                    <a class="btn-ouro" href="login.php">Entrar na conta</a>
                    <a class="btn" href="cadastro.php">Criar conta</a>
                </div>
            </section>
                    <section class="painel">
                    <h2>Gerenciamento da conta</h2>
                    <p>Para solicitar uma cópia dos dados ou gerenciar a exclusão de uma conta, entre com a conta correspondente. Nenhuma exclusão está disponível como visitante.</p>
                    <p class="nota"><span class="icone i-escudo" aria-hidden="true"></span><span>Nenhuma conta está conectada nesta navegação.</span></p>
                    <button class="btn" type="button" data-abrir-dialogo="acesso-necessario">Solicitar dados ou exclusão</button>
                </section>
                </div>
                <div class="coluna coluna-lateral">
                    <section class="painel">
                        <h2>Documentos</h2>
                        <p style="font-size:13px">Consulta pública, sem precisar entrar.</p>
                        <ul class="documentos" role="list">
                            <li><button class="documento" type="button" data-aviso="O documento será publicado pela equipe da Estilo Barbearia em breve.">Política de privacidade<span class="icone i-seta-diagonal" style="--tamanho:14px" aria-hidden="true"></span></button></li>
                            <li><button class="documento" type="button" data-aviso="O documento será publicado pela equipe da Estilo Barbearia em breve.">Termos de uso<span class="icone i-seta-diagonal" style="--tamanho:14px" aria-hidden="true"></span></button></li>
                        </ul>
                    </section>
                    <section class="painel">
                    <h2>Privacidade para todos</h2>
                    <p>Você pode consultar os documentos da Estilo Barbearia sem criar uma conta ou iniciar uma sessão.</p>
                    <p class="nota"><span class="icone i-escudo" aria-hidden="true"></span><span>Seus direitos e o uso de dados estão descritos na política.</span></p>
                </section>
                </div>
            </div>
        </main>
    </div>

    <div class="dialogo-fundo" id="acesso-necessario" hidden>
        <div class="dialogo" role="dialog" aria-modal="true" aria-labelledby="dialogo-titulo" aria-describedby="dialogo-descricao">
            <div class="cartao-topo">
                <span class="emblema emblema--pequeno"><span class="icone i-cadeado" style="--tamanho:20px" aria-hidden="true"></span></span>
                <button class="fechar" type="button" data-fechar-dialogo aria-label="Fechar"><span class="icone i-fechar" aria-hidden="true"></span></button>
            </div>
            <h2 id="dialogo-titulo">Entre para gerenciar sua conta</h2>
            <p class="texto-suave" id="dialogo-descricao">Você está como visitante. É necessário entrar para acessar os dados e as opções de gerenciamento de uma conta.</p>
            <div class="caixa-info">
                <h3>Nenhuma exclusão foi solicitada</h3>
                <p class="texto-suave">Sem uma conta conectada, não é possível iniciar ou confirmar uma exclusão. Seus documentos de privacidade continuam disponíveis sem login.</p>
            </div>
            <hr class="divisor">
            <div class="acoes">
                <a class="btn-ouro" href="login.php" data-foco-inicial>Entrar na conta</a>
                <button class="btn" type="button" data-fechar-dialogo>Voltar à privacidade</button>
            </div>
            <p class="nota"><span class="icone i-escudo" aria-hidden="true"></span><span>Entre com a conta que deseja gerenciar.</span></p>
        </div>
    </div>
    <script src="../js/conta.js" defer></script>
</body>
</html>
