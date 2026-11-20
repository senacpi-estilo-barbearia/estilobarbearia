
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Estilo Barbearia | Meu Perfil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="../css/meuPerfil.css">

    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/navegacao.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <script>EstiloNavegacao.menuConta('perfil')</script>


    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <!-- CABEÇALHO -->
        <header class="top-header">

            <span class="section-label">[ SUA CONTA ]</span>

            <div class="user-info">
                <div class="user-avatar-small">R</div>
                <span>Rafael</span>
            </div>

        </header>


        <!-- TÍTULO -->
        <section class="page-title">

            <h1>Meu perfil</h1>

            <p>
                Seu jeito, seus dados. Mantenha as informações da sua conta em dia.
            </p>

        </section>


        <!-- FOTO DE PERFIL -->
        <section class="profile-card">

            <div class="profile-photo">R</div>

            <div class="profile-description">

                <h2>Rafael</h2>

                <p>
                    Sem foto de perfil. Sua inicial aparece no lugar da imagem.
                </p>

            </div>

            <div class="photo-actions">

                <label for="photo-upload" class="photo-button">
                    <span>▧</span>
                    Trocar foto
                </label>

                <input
                    type="file"
                    id="photo-upload"
                    accept="image/*"
                    hidden
                >

                <button class="remove-photo" type="button" disabled>
                    Remover foto
                </button>

            </div>

        </section>


        <!-- DADOS PESSOAIS -->
        <form class="personal-card">

            <div class="card-heading">

                <h2>Dados pessoais</h2>

                <p>
                    Preencha apenas com suas informações. Os campos vazios ainda não foram informados.
                </p>

            </div>


            <!-- PRIMEIRA LINHA -->
            <div class="form-row">

                <div class="form-group">

                    <label for="fullname">Nome completo</label>

                    <input
                        type="text"
                        id="fullname"
                        name="fullname"
                        value="Rafael"
                        placeholder="Digite seu nome completo"
                    >

                    <small>
                        Sobrenome não informado. Complete seu nome, se desejar.
                    </small>

                </div>


                <div class="form-group">

                    <label for="username">Nome de usuário</label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Não informado"
                    >

                    <small>
                        Use letras, números, ponto ou sublinhado, sem espaços.
                    </small>

                </div>

            </div>


            <!-- SEGUNDA LINHA -->
            <div class="form-row">

                <div class="form-group">

                    <label for="email">E-mail</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Adicione seu e-mail"
                    >

                </div>


                <div class="form-group">

                    <label for="phone">Telefone</label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        placeholder="(DDD) + número"
                    >

                </div>

            </div>


            <!-- TERCEIRA LINHA -->
            <div class="form-row last-row">

                <div class="form-group">

                    <label for="birthdate">Data de nascimento</label>

                    <input
                        type="text"
                        id="birthdate"
                        name="birthdate"
                        placeholder="DD/MM/AAAA"
                    >

                </div>


                <div class="form-notice">

                    <span>ⓘ</span>

                    <p>
                        Nome de usuário, contato e nascimento ainda não informados.
                    </p>

                </div>

            </div>


            <div class="form-divider"></div>


            <!-- BOTÕES -->
            <div class="form-actions">

                <button type="submit" class="save-button">
                    Salvar alterações
                </button>

                <button type="reset" class="cancel-button">
                    Cancelar
                </button>

                <span class="form-hint">
                    Revise seus dados antes de salvar.
                </span>

            </div>

        </form>

    </main>

</div>

  <script src="../js/main.js" defer></script>
</body>
</html>
