<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <meta name="description" content="Acesso restrito ao painel administrativo da Estilo Barbearia.">
    <title>Entrar | Painel Estilo Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/conta.css">
    <link rel="stylesheet" href="../../css/admin-painel.css">
    <link rel="stylesheet" href="../../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../../js/animacoes.js"></script>
</head>
<body class="admin">
    <div class="login-admin">
        <section class="login-apresentacao" aria-label="Estilo Barbearia — área do administrador">
            <a class="marca" href="../index.php" aria-label="Estilo Barbearia — início">
                <span class="marca-emblema"><span class="icone i-admin-tesoura" style="--tamanho:20px" aria-hidden="true"></span></span>
                <span class="marca-nome">ESTILO<br>BARBEARIA</span>
            </a>
            <div class="chamada">
                <p class="rotulo-area">[ ÁREA DO ADMINISTRADOR ]</p>
                <h1>O estilo é seu.<br>A gestão também.</h1>
                <p class="descricao">Sua agenda, seus profissionais e o ritmo da barbearia. Tudo em um só lugar.</p>
                <hr>
                <p class="lema">ESTILO NA CADEIRA.<br>CONTROLE NA GESTÃO.</p>
            </div>
            <p class="assinatura">ESTILO BARBEARIA&nbsp;&nbsp;/&nbsp;&nbsp;PAINEL ADMINISTRATIVO</p>
        </section>

        <main class="login-acesso" id="conteudo">
            <a class="voltar-site" href="../index.php"><span aria-hidden="true">←</span>&nbsp;Voltar para o site</a>

            <form class="login-formulario" id="form-login-admin" action="agendamentos.php" novalidate>
                <span class="restrito">ACESSO RESTRITO</span>
                <h2>Bem-vindo de volta</h2>
                <p>Entre com sua conta de administrador para gerenciar a Estilo Barbearia.</p>

                <div class="campo">
                    <label for="email-admin">E-MAIL CORPORATIVO</label>
                    <div class="entrada entrada--icone">
                        <img class="icone-campo" src="../../assets/icons/admin/email.svg" alt="" width="19" height="19">
                        <input id="email-admin" name="email" type="email" placeholder="seuemail@estilobarbearia.com.br" autocomplete="username" required aria-describedby="erro-email">
                    </div>
                    <p class="erro-campo" id="erro-email" aria-live="polite"></p>
                </div>

                <div class="campo">
                    <label for="senha-admin">SENHA</label>
                    <div class="entrada entrada--acao">
                        <input id="senha-admin" name="senha" type="password" placeholder="Digite sua senha" autocomplete="current-password" required minlength="6" aria-describedby="erro-senha">
                        <button class="mostrar-senha" type="button" aria-label="Mostrar senha" aria-pressed="false" aria-controls="senha-admin">
                            <img src="../../assets/icons/admin/olho-fechado.svg" alt="" width="19" height="19">
                        </button>
                    </div>
                    <p class="erro-campo" id="erro-senha" aria-live="polite"></p>
                </div>

                <div class="login-opcoes">
                    <label class="lembrar"><input type="checkbox" name="manter"> Manter conectado</label>
                    <a class="esqueci" href="#" data-aviso="A recuperação de senha estará disponível quando a autenticação for conectada. Fale com o responsável pela barbearia.">Esqueci minha senha</a>
                </div>

                <div class="login-enviar">
                    <button class="btn-admin" type="submit">Entrar no painel&nbsp;&nbsp;→</button>
                    <span>Somente usuários autorizados</span>
                </div>
                <p class="status-login" role="status"></p>

                <div class="precisa-acesso">
                    <strong>Precisa de acesso?</strong>
                    <p>Solicite uma conta ao responsável pela barbearia.</p>
                </div>
            </form>

            <p class="rodape-login">Seus dados protegidos. Sua gestão no controle.</p>
        </main>
    </div>

    <script src="../../js/conta.js" defer></script>
    <script src="../../js/admin.js" defer></script>
</body>
</html>
