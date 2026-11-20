<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Conheça a Estilo Barbearia e entre na sua conta para acompanhar sua rotina.">
    <title>Minha rotina | Estilo Barbearia</title>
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
        <?php $menuVisitanteAtivo = 'minha-rotina'; require __DIR__ . '/../components/menu-visitante.php'; ?>

        <main class="conta-conteudo" id="conteudo">
            <div class="conta-cabecalho">
                <p class="rotulo">[ VOCÊ ESTÁ COMO VISITANTE ]</p>
                <p class="estado-sessao"><span class="icone i-entrar-cinza" style="--tamanho:14px" aria-hidden="true"></span>Não conectado</p>
            </div>

            <div class="titulo-pagina">
                <h1>Seu estilo em dia</h1>
                <p class="texto-suave">Conheça a Estilo Barbearia. Seu próximo visual começa por aqui.</p>
            </div>

            <div class="grade-3">
                <section class="painel">
                    <p class="rotulo">SUA ROTINA</p>
                    <h2>Tudo em um só lugar</h2>
                    <p>Entre para acompanhar seus horários e acessar seu perfil.</p>
                    <a class="btn" href="login.php">Entrar na conta</a>
                </section>
                <section class="painel">
                    <p class="rotulo">SERVIÇOS</p>
                    <h2>Encontre seu estilo</h2>
                    <p>Conheça nossos cortes, cuidados com a barba e profissionais.</p>
                    <a class="btn" href="escolha-serviço.php">Explorar serviços</a>
                </section>
                <section class="painel">
                    <p class="rotulo">CLUBE DO BARBEIRO</p>
                    <h2>Conheça os planos</h2>
                    <p>Descubra as opções do clube e escolha o que combina com você.</p>
                    <a class="btn" href="index.php#planos">Ver planos</a>
                </section>
            </div>

            <div class="linha">
                <section class="painel">
                    <h2>Seu espaço na Estilo</h2>
                    <p>Agendamentos e informações pessoais ficam protegidos. Entre ou crie uma conta para cuidar da sua rotina.</p>
                    <ul class="vantagens" role="list">
                        <li class="vantagem"><span class="icone i-escudo-dourado destaque-ouro" style="--tamanho:20px" aria-hidden="true"></span>Acompanhe seus horários</li>
                        <li class="vantagem"><span class="icone i-escudo-dourado destaque-ouro" style="--tamanho:20px" aria-hidden="true"></span>Gerencie seus dados</li>
                    </ul>
                    <div class="acoes">
                        <a class="btn-ouro" href="login.php">Entrar na conta</a>
                        <a class="link-ouro" href="cadastro.php">Criar conta →</a>
                    </div>
                </section>
                <section class="painel">
                    <h2>Conheça nossos profissionais</h2>
                    <ul class="profissionais" role="list">
                        <li class="profissional">
                            <img src="../assets/images/profissionais/lucas-rotina.jpg" alt="Lucas, profissional da Estilo Barbearia" width="150" height="150" loading="lazy">
                            <strong>Lucas</strong>
                            <a href="escolha-profissional.php">Ver profissional →</a>
                        </li>
                        <li class="profissional">
                            <img src="../assets/images/profissionais/felipe-rotina.jpg" alt="Felipe, profissional da Estilo Barbearia" width="150" height="150" loading="lazy">
                            <strong>Felipe</strong>
                            <a href="escolha-profissional.php">Ver profissional →</a>
                        </li>
                        <li class="profissional">
                            <img src="../assets/images/profissionais/rodrigo-rotina.jpg" alt="Rodrigo, profissional da Estilo Barbearia" width="150" height="150" loading="lazy">
                            <strong>Rodrigo</strong>
                            <a href="escolha-profissional.php">Ver profissional →</a>
                        </li>
                    </ul>
                </section>
            </div>
        </main>
    </div>

    <script src="../js/conta.js" defer></script>
</body>
</html>
