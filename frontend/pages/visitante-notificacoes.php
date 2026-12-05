<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Entre na sua conta para escolher como receber avisos.">
    <title>Notificações | Estilo Barbearia</title>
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
        <?php $menuVisitanteAtivo = 'notificacoes'; require __DIR__ . '/../components/menu-visitante.php'; ?>

        <main class="conta-conteudo" id="conteudo">
            <div class="conta-cabecalho">
                <p class="rotulo">[ VOCÊ ESTÁ COMO VISITANTE ]</p>
                <p class="estado-sessao"><span class="icone i-entrar-cinza" style="--tamanho:14px" aria-hidden="true"></span>Não conectado</p>
            </div>

            <div class="titulo-pagina">
                <h1>Notificações</h1>
                <p class="texto-suave">Entre para escolher o que quer receber e por onde prefere conversar com a gente.</p>
            </div>

            <section class="acesso acesso--inicio" style="--altura-min:340px" aria-labelledby="acesso-titulo">
                <span class="emblema"><span class="icone i-sino-medio" aria-hidden="true"></span></span>
                <div class="acesso-texto">
                    <h2 id="acesso-titulo">Suas preferências ficam na sua conta</h2>
                    <p>Como visitante, você não pode consultar ou alterar canais de notificação. Entre para gerenciar seus avisos por e-mail e WhatsApp.</p>
                </div>
                <div class="acoes">
                    <a class="btn-ouro" href="login.php">Entrar na conta</a>
                    <a class="btn" href="cadastro.php">Criar conta</a>
                </div>
            </section>

            <section class="painel">
                <h2>Você escolhe como receber</h2>
                <p>Após entrar, você poderá configurar os avisos associados à sua conta.</p>
                <ul class="lista-avisos" role="list">
                    <li class="aviso">
                        <span class="icone i-calendario-dourado destaque-ouro" style="--tamanho:20px" aria-hidden="true"></span>
                        <div>
                            <h3>Agendamentos</h3>
                            <p>Lembretes e alterações de horário dos seus atendimentos.</p>
                        </div>
                    </li>
                    <li class="aviso">
                        <span class="icone i-sino-dourado destaque-ouro" style="--tamanho:20px" aria-hidden="true"></span>
                        <div>
                            <h3>Novidades da Estilo</h3>
                            <p>Ofertas e lançamentos são opcionais. Você decide se quer receber.</p>
                        </div>
                    </li>
                </ul>
                <p class="nota"><span class="icone i-escudo" aria-hidden="true"></span><span>Nenhuma preferência de conta pode ser salva nesta visita.</span></p>
            </section>
        </main>
    </div>

    <script src="../js/conta.js" defer></script>
</body>
</html>
