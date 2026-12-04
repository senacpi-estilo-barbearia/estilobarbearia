<?php
session_start();
require_once __DIR__ . '/../../backend/services/auth_guard.php';
if (!verificarContaSessao('cliente')) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../../backend/models/usuario.php';
require_once __DIR__ . '/../../frontend/includes/navigation/client_navigation.php';

$usuarioModel = new Usuario();
$usuarioId = (int) $_SESSION['usuario']['id'];
$usuario = $usuarioModel->buscarPorId($usuarioId);
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensagem = '';
$tipo = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    if (!is_string($csrf) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
        $mensagem = 'Solicitação inválida. Atualize a página.';
        $tipo = 'erro';
    } elseif (($_POST['acao'] ?? '') === 'encerrar_sessao') {
        session_regenerate_id(true);
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $mensagem = 'Os dados desta sessão foram renovados com segurança.';
        $tipo = 'sucesso';
    } else {
        $senhaAtual = (string) ($_POST['senha_atual'] ?? '');
        $novaSenha = (string) ($_POST['nova_senha'] ?? '');
        $confirmarSenha = (string) ($_POST['confirmar_senha'] ?? '');
        try {
            if ($novaSenha !== $confirmarSenha) {
                throw new InvalidArgumentException('A confirmação da nova senha não corresponde.');
            }
            $usuarioModel->alterarSenha($usuarioId, $senhaAtual, $novaSenha);
            // Senha alterada: regenera o ID da sessão e o token CSRF para invalidar sessões/forms antigos.
            session_regenerate_id(true);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $mensagem = 'Sua senha foi alterada com sucesso.';
            $tipo = 'sucesso';
        } catch (DomainException | InvalidArgumentException $e) {
            $mensagem = $e->getMessage();
            $tipo = 'erro';
        } catch (PDOException $e) {
            $mensagem = 'Não foi possível alterar sua senha.';
            $tipo = 'erro';
        }
    }
}

$nome = (string) ($_SESSION['usuario']['nome'] ?? 'Cliente');
$inicial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($nome, 0, 1));
function seguranca_e(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Segurança | Estilo Barbearia</title>
    <link rel="stylesheet" href="../css/seguranca.css">
    <link rel="stylesheet" href="../css/navigation.css">
    <link rel="stylesheet" href="../css/site-responsive.css">
</head>
<body>
<div class="dashboard">
    <?php renderClientNavigation('seguranca', $nome); ?>
    <main class="main-content">
        <header class="topbar"><span class="breadcrumb">[ SUA CONTA ]</span><div class="user"><div class="avatar-small"><?= seguranca_e($inicial) ?></div><span><?= seguranca_e($nome) ?></span></div></header>
        <section class="page-heading"><h1>Segurança</h1><p>Proteja o acesso à sua conta e mantenha sua senha atualizada.</p></section>
        <?php if ($mensagem): ?><div class="<?= $tipo === 'erro' ? 'error' : 'success' ?>" style="margin-bottom:20px;padding:14px;border:1px solid currentColor;border-radius:8px"><?= seguranca_e($mensagem) ?></div><?php endif; ?>
        <section class="panel">
            <div class="panel-heading"><h2>Alterar senha</h2><p>Informe a senha atual para definir uma nova senha.</p></div>
            <form method="POST">
                <input type="hidden" name="csrf_token" value="<?= seguranca_e($_SESSION['csrf_token']) ?>">
                <div class="password-layout">
                    <div class="password-fields">
                        <div class="field"><label for="senha-atual">Senha atual</label><input id="senha-atual" name="senha_atual" type="password" required autocomplete="current-password"></div>
                        <div class="field-row">
                            <div class="field"><label for="nova-senha">Nova senha</label><input id="nova-senha" name="nova_senha" type="password" minlength="8" required autocomplete="new-password"></div>
                            <div class="field"><label for="confirmar-senha">Confirmar nova senha</label><input id="confirmar-senha" name="confirmar_senha" type="password" minlength="8" required autocomplete="new-password"></div>
                        </div>
                    </div>
                    <div class="password-tips"><h3>Para uma senha mais forte</h3><div class="tip">○ <span>Use pelo menos 8 caracteres</span></div><div class="tip">○ <span>Combine letras e números</span></div><div class="tip">○ <span>Inclua um símbolo especial</span></div></div>
                </div>
                <div class="panel-divider"></div>
                <div class="form-actions"><button class="btn-primary" type="submit">Salvar nova senha</button></div>
            </form>
        </section>
        <section class="panel sessions-panel">
            <div class="panel-heading"><h2>Sessão atual</h2><p>Renove o identificador da sessão após alterações importantes.</p></div>
            <form method="POST"><input type="hidden" name="csrf_token" value="<?= seguranca_e($_SESSION['csrf_token']) ?>"><input type="hidden" name="acao" value="encerrar_sessao"><button class="btn-secondary" type="submit">Renovar sessão</button></form>
        </section>
    </main>
</div>
</body>
</html>
