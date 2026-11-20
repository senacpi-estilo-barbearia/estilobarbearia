<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Criar conta - Estilo Barbearia</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: #080808;
            font-family: 'Instrument Sans', sans-serif;
            color: white;
        }

        .register-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
            background: #080808;
        }

        .register-image {
            width: 32%;
            height: 100vh;
        }

        .register-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .register-content {
            flex: 1;
            max-width: 850px;
            margin: 0 auto;
            padding: 52px 70px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .brand-name,
        .avatar-section label,
        .form-group label {
            color: #E9C664;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }

        h1 {
            font-family: 'Kadwa', serif;
            font-size: 42px;
            text-transform: uppercase;
        }

        .register-tabs {
            display: flex;
            padding: 5px;
            background: #151515;
            border-radius: 999px;
        }

        .register-tabs a {
            flex: 1;
            padding: 12px;
            text-align: center;
            color: #999;
            text-decoration: none;
            font-size: 12px;
        }

        .register-tabs .active {
            background: #E9C664;
            color: #080808;
            border-radius: 999px;
            font-weight: 700;
        }

        .avatar-section {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .avatar-list {
            display: flex;
            gap: 14px;
        }

        .avatar {
            width: 58px;
            height: 58px;
            border-radius: 50%;
            border: 1px solid #444;
            background: #1D1D1D;
            cursor: pointer;
        }

        .avatar.selected {
            border: 3px solid #E9C664;
        }

        .register-form {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 7px;
            flex: 1;
        }

        .form-row {
            display: flex;
            gap: 14px;
        }

        .form-group input {
            width: 100%;
            height: 50px;
            padding: 0 16px;
            background: #1D1D1D;
            border: 1px solid rgba(255, 255, 255, 0.09);
            border-radius: 8px;
            color: white;
            outline: none;
        }

        .form-group input:focus {
            border-color: #E9C664;
        }

        .submit-button {
            width: 100%;
            padding: 14px 22px;
            background: #E9C664;
            border: none;
            border-radius: 8px;
            color: #080808;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
        }

        .submit-button:hover {
            background: #d8b653;
        }

        footer {
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        footer p {
            color: #999;
            font-size: 12px;
            line-height: 18px;
        }

        footer a {
            color: #E9C664;
            text-decoration: none;
        }

        .login-link {
            font-size: 14px;
            font-weight: 700;
        }

        @media (max-width: 900px) {
            .register-image {
                display: none;
            }

            .register-content {
                width: 100%;
                padding: 40px 24px;
            }
        }

        @media (max-width: 500px) {
            .form-row {
                flex-direction: column;
            }

            h1 {
                font-size: 32px;
            }
        }
    </style>
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>

<body>

    <div class="register-container">

        <div class="register-image">
            <img src="../assets/images/main-background.png" alt="Barbearia">
        </div>

        <main class="register-content">

            <header>
                <span class="brand-name">ESTILO BARBEARIA</span>
                <h1>Sua cadeira está reservada</h1>
            </header>

            <nav class="register-tabs">
                <a href="login.php">Entrar</a>
                <a href="cadastro.php" class="active">Criar conta</a>
            </nav>

            <section class="avatar-section">
                <label>ESCOLHA SEU AVATAR</label>

                <div class="avatar-list">
                    <button type="button" class="avatar"></button>
                    <button type="button" class="avatar selected"></button>
                    <button type="button" class="avatar"></button>
                    <button type="button" class="avatar"></button>
                </div>
            </section>

            <form class="register-form">

                <div class="form-group">
                    <label for="name">Nome completo</label>
                    <input type="text" id="name" name="name">
                </div>

                <div class="form-row">

                    <div class="form-group">
                        <label for="phone">Telefone</label>
                        <input type="tel" id="phone" name="phone">
                    </div>

                    <div class="form-group">
                        <label for="birth">Data de nascimento</label>
                        <input type="date" id="birth" name="birth">
                    </div>

                </div>

                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email">
                </div>

                <div class="form-group">
                    <label for="password">Senha</label>
                    <input type="password" id="password" name="password">
                </div>

                <button type="submit" class="submit-button">
                    Criar minha conta
                </button>

            </form>

            <footer>
                <p>
                    Ao continuar, você concorda com os
                    <a href="#">Termos de Uso</a> e
                    <a href="#">Política de Privacidade</a>.
                </p>

                <a href="login.php" class="login-link">Já tem conta? Entrar</a>
            </footer>

        </main>

    </div>

  <script src="../js/main.js" defer></script>
</body>
</html>