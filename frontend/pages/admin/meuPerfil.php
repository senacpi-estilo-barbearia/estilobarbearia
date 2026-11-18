<?php

session_start();

require_once __DIR__ . '/../../../backend/models/usuario.php';

// Somente administradores autenticados podem acessar esta página.
if (!isset($_SESSION['usuario']) || !is_array($_SESSION['usuario'])) {
    header('Location: ../login.php');
    exit;
}

if (($_SESSION['usuario']['tipo'] ?? '') !== 'admin') {
    header('Location: ../meuPerfil.php');
    exit;
}

$usuarioModel = new Usuario();
$idUsuario = (int) ($_SESSION['usuario']['id'] ?? 0);
$usuario = $usuarioModel->buscarPorId($idUsuario);

// Confirma também o tipo de conta diretamente no banco.
if (!$usuario || ($usuario['tipo'] ?? '') !== 'admin') {
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }

    session_destroy();
    header('Location: ../login.php');
    exit;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensagem = '';
$tipoMensagem = '';

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $mensagem = 'Solicitação inválida. Atualize a página e tente novamente.';
        $tipoMensagem = 'erro';
    } else {
        $dados = [
            'nome_completo' => trim((string) ($_POST['nome_completo'] ?? '')),
            'nome_usuario' => trim((string) ($_POST['nome_usuario'] ?? '')),
            'email' => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'telefone' => trim((string) ($_POST['telefone'] ?? '')),
            'data_nascimento' => trim((string) ($_POST['data_nascimento'] ?? ''))
        ];

        if ($dados['nome_completo'] === '') {
            $mensagem = 'Informe seu nome completo.';
        } elseif (mb_strlen($dados['nome_completo'], 'UTF-8') > 150) {
            $mensagem = 'O nome completo deve ter no máximo 150 caracteres.';
        } elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {
            $mensagem = 'Informe um e-mail válido.';
        } elseif (strlen($dados['email']) > 191) {
            $mensagem = 'O e-mail deve ter no máximo 191 caracteres.';
        } elseif ($dados['nome_usuario'] !== '' && !preg_match('/^[a-zA-Z0-9._]+$/', $dados['nome_usuario'])) {
            $mensagem = 'Nome de usuário inválido. Use apenas letras, números, ponto ou sublinhado.';
        } elseif (strlen($dados['nome_usuario']) > 50) {
            $mensagem = 'O nome de usuário deve ter no máximo 50 caracteres.';
        } elseif (strlen($dados['telefone']) > 20) {
            $mensagem = 'O telefone deve ter no máximo 20 caracteres.';
        } elseif ($dados['data_nascimento'] !== '' && (
            !DateTime::createFromFormat('!Y-m-d', $dados['data_nascimento']) ||
            DateTime::createFromFormat('!Y-m-d', $dados['data_nascimento'])->format('Y-m-d') !== $dados['data_nascimento']
        )) {
            $mensagem = 'Informe uma data de nascimento válida.';
        } else {
            $emailExistente = $usuarioModel->buscarPorEmail($dados['email']);

            if ($emailExistente && (int) $emailExistente['id'] !== $idUsuario) {
                $mensagem = 'Este e-mail já está sendo utilizado por outra conta.';
            } else {
                try {
                    $usuarioModel->atualizarPerfil($idUsuario, $dados);

                    // Atualiza os dados usados pelo cabeçalho e pelo painel.
                    $_SESSION['usuario']['nome'] = $dados['nome_completo'];
                    $_SESSION['usuario']['email'] = $dados['email'];

                    $usuario = $usuarioModel->buscarPorId($idUsuario);
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                    $mensagem = 'Seus dados administrativos foram atualizados com sucesso!';
                    $tipoMensagem = 'sucesso';
                } catch (PDOException $e) {
                    // Não expõe detalhes internos do banco ao navegador.
                    $mensagem = 'Não foi possível atualizar seus dados. Verifique se o nome de usuário já está sendo utilizado.';
                    $tipoMensagem = 'erro';
                }
            }
        }

        if ($mensagem !== '' && $tipoMensagem === '') {
            $tipoMensagem = 'erro';
        }
    }
}

$nome = (string) ($usuario['nome_completo'] ?? 'Administrador');
$nomeUsuario = (string) ($usuario['nome_usuario'] ?? '');
$email = (string) ($usuario['email'] ?? '');
$telefone = (string) ($usuario['telefone'] ?? '');
$nascimento = (string) ($usuario['data_nascimento'] ?? '');

$inicial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($nome, 0, 1));

?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Meu Perfil | Painel Administrativo - Estilo Barbearia</title>

    <link rel="stylesheet" href="../../css/meuPerfil.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">

    <style>
        .sidebar-section-label {
            margin: -12px 0 -20px;
            color: #696969;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
        }

        .profile-message {
            padding: 14px 18px;
            border-radius: 8px;
            font-size: 14px;
        }

        .profile-message.sucesso {
            background: rgba(46, 160, 67, 0.15);
            border: 1px solid #2ea043;
            color: #7ee787;
        }

        .profile-message.erro {
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid #dc3545;
            color: #ff8b94;
        }

        .admin-role {
            display: inline-flex;
            align-items: center;
            margin-top: 5px;
            padding: 5px 10px;
            border: 1px solid rgba(233, 198, 100, .3);
            border-radius: 20px;
            background: rgba(233, 198, 100, .10);
            color: #E9C664;
            font-size: 12px;
        }
    </style>
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <a href="index.php" class="brand" style="text-decoration:none;">
            <div class="brand-icon">✂</div>
            <div class="brand-name">ESTILO<br>BARBEARIA</div>
        </a>

        <span class="sidebar-section-label">PAINEL</span>
        <nav class="navigation" aria-label="Navegação administrativa">
            <a href="index.php" class="nav-item"><span>▦</span>Visão geral</a>
            <span class="nav-item" style="opacity:.55;cursor:not-allowed;"><span>▣</span>Agendamentos</span>
            <span class="nav-item" style="opacity:.55;cursor:not-allowed;"><span>♙</span>Clientes</span>
            <span class="nav-item" style="opacity:.55;cursor:not-allowed;"><span>✂</span>Serviços</span>
            <span class="nav-item" style="opacity:.55;cursor:not-allowed;"><span>▤</span>Produtos</span>
            <span class="nav-item" style="opacity:.55;cursor:not-allowed;"><span>♧</span>Profissionais</span>
        </nav>

        <span class="sidebar-section-label">CONTA</span>
        <nav class="navigation" aria-label="Configurações da conta">
            <a href="meuPerfil.php" class="nav-item active" aria-current="page"><span>♙</span>Meu perfil</a>
        </nav>

        <div class="sidebar-footer">
            <a href="../index.html" class="footer-button">↩ Voltar ao site</a>
            <a href="../logout.php" class="footer-button logout">⇥ Sair da conta</a>
        </div>
    </aside>

    <main class="main-content">
        <header class="top-header">
            <span class="section-label">[ ÁREA ADMINISTRATIVA ]</span>
            <div class="user-info">
                <div class="user-avatar-small"><?= escapar($inicial) ?></div>
                <span><?= escapar($nome) ?> · Administrador</span>
            </div>
        </header>

        <section class="page-title">
            <h1>Meu perfil</h1>
            <p>Gerencie suas informações de administrador da Estilo Barbearia.</p>
        </section>

        <?php if ($mensagem !== ''): ?>
            <div class="profile-message <?= escapar($tipoMensagem) ?>" role="alert" aria-live="polite">
                <?= escapar($mensagem) ?>
            </div>
        <?php endif; ?>

        <section class="profile-card">
            <div class="profile-photo"><?= escapar($inicial) ?></div>
            <div class="profile-description">
                <h2><?= escapar($nome) ?></h2>
                <p><?= escapar($email) ?></p>
                <span class="admin-role">Administrador</span>
            </div>
            <div class="photo-actions">
                <button type="button" class="photo-button" disabled title="Funcionalidade ainda não implementada">
                    <span>▧</span>Trocar foto
                </button>
                <button type="button" class="remove-photo" disabled>Remover foto</button>
            </div>
        </section>

        <form class="personal-card" method="POST" action="meuPerfil.php">
            <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">

            <div class="card-heading">
                <h2>Dados pessoais</h2>
                <p>Atualize as informações vinculadas à sua conta administrativa.</p>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="fullname">Nome completo</label>
                    <input type="text" id="fullname" name="nome_completo" value="<?= escapar($nome) ?>" placeholder="Digite seu nome completo" maxlength="150" autocomplete="name" required>
                </div>
                <div class="form-group">
                    <label for="username">Nome de usuário</label>
                    <input type="text" id="username" name="nome_usuario" value="<?= escapar($nomeUsuario) ?>" placeholder="Escolha seu nome de usuário" maxlength="50">
                    <small>Use letras, números, ponto ou sublinhado, sem espaços.</small>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="email">E-mail</label>
                    <input type="email" id="email" name="email" value="<?= escapar($email) ?>" placeholder="Seu e-mail" maxlength="191" autocomplete="email" required>
                </div>
                <div class="form-group">
                    <label for="phone">Telefone</label>
                    <input type="tel" id="phone" name="telefone" value="<?= escapar($telefone) ?>" placeholder="(DDD) + número" maxlength="20" autocomplete="tel">
                </div>
            </div>

            <div class="form-row last-row">
                <div class="form-group">
                    <label for="birthdate">Data de nascimento</label>
                    <input type="date" id="birthdate" name="data_nascimento" value="<?= escapar($nascimento) ?>" autocomplete="bday">
                </div>
                <div class="form-notice">
                    <span>ⓘ</span>
                    <p>Essas informações identificam sua conta administrativa. Seu nível de acesso não pode ser alterado por este formulário.</p>
                </div>
            </div>

            <div class="form-divider"></div>
            <div class="form-actions">
                <button type="submit" class="save-button">Salvar alterações</button>
                <button type="reset" class="cancel-button">Cancelar</button>
                <span class="form-hint">Revise seus dados antes de salvar.</span>
            </div>
        </form>
    </main>
</div>
</body>
</html>
