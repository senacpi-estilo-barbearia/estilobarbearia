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
    } elseif (($_POST['acao'] ?? '') === 'preferencias') {
        $dados = [
            'perfil_publico' => isset($_POST['perfil_publico']),
            'ranking_publico' => isset($_POST['ranking_publico']),
            'recomendacoes' => isset($_POST['recomendacoes']),
            'dados_uso' => isset($_POST['dados_uso'])
        ];
        try {
            $usuarioModel->salvarPreferencias($usuarioId, $dados);
            $mensagem = 'Preferências de privacidade atualizadas.';
            $tipo = 'sucesso';
        } catch (PDOException $e) {
            $mensagem = 'Não foi possível salvar suas preferências.';
            $tipo = 'erro';
        }
    } elseif (($_POST['acao'] ?? '') === 'exportar') {
        $dados = $usuarioModel->dadosParaExportacao($usuarioId);
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="dados-estilo-barbearia-' . $usuarioId . '.json"');
        echo json_encode($dados, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    } elseif (($_POST['acao'] ?? '') === 'excluir') {
        try {
            $senha = (string) ($_POST['senha_confirmacao'] ?? '');
            $usuarioModel->desativarConta($usuarioId, $senha);
            $_SESSION = [];
            // Invalida também o cookie de sessão no navegador.
            if (ini_get('session.use_cookies')) {
                $params = session_get_cookie_params();
                setcookie(
                    session_name(),
                    '',
                    time() - 42000,
                    $params['path'],
                    $params['domain'],
                    $params['secure'],
                    $params['httponly']
                );
            }
            session_destroy();
            header('Location: login.php?conta=desativada');
            exit;
        } catch (DomainException $e) {
            $mensagem = $e->getMessage();
            $tipo = 'erro';
        } catch (PDOException $e) {
            $mensagem = 'Não foi possível desativar a conta.';
            $tipo = 'erro';
        }
    }
}

$preferencias = $usuarioModel->preferencias($usuarioId);
$nome = (string) ($_SESSION['usuario']['nome'] ?? 'Cliente');
$inicial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($nome, 0, 1));
function privacidade_e(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Privacidade e conta | Estilo Barbearia</title>
    <link rel="stylesheet" href="../css/privacidadeConta.css">
    <link rel="stylesheet" href="../css/navigation.css">
    <link rel="stylesheet" href="../css/site-responsive.css">
</head>
<body>
<div class="dashboard">
    <?php renderClientNavigation('privacidade', $nome); ?>
    <main class="content">
        <header class="topbar"><span class="breadcrumb">[ SUA CONTA ]</span><div class="user"><div class="avatar"><?= privacidade_e($inicial) ?></div><span><?= privacidade_e($nome) ?></span></div></header>
        <section class="page-heading"><h1>Privacidade e conta</h1><p>Controle preferências, seus dados e o acesso à conta.</p></section>
        <?php if ($mensagem): ?><div style="margin-bottom:20px;padding:14px;border:1px solid <?= $tipo === 'erro' ? '#dc3545' : '#2ea043' ?>;border-radius:8px"><?= privacidade_e($mensagem) ?></div><?php endif; ?>
        <div class="main-grid">
            <section class="left-column">
                <form class="panel" method="POST">
                    <input type="hidden" name="csrf_token" value="<?= privacidade_e($_SESSION['csrf_token']) ?>">
                    <input type="hidden" name="acao" value="preferencias">
                    <h2>Visibilidade e uso de dados</h2>
                    <?php
                    $campos = [
                        'perfil_publico' => ['Perfil público', 'Permitir que suas informações de perfil sejam usadas em recursos públicos.'],
                        'ranking_publico' => ['Aparecer no ranking', 'Exibir sua identificação em classificações futuras.'],
                        'recomendacoes' => ['Personalizar recomendações', 'Usar suas preferências para sugerir serviços e produtos.'],
                        'dados_uso' => ['Compartilhar dados opcionais', 'Permitir dados agregados para melhorar a experiência.']
                    ];
                    foreach ($campos as $chave => $campo): ?>
                        <div class="setting"><div><h3><?= privacidade_e($campo[0]) ?></h3><p><?= privacidade_e($campo[1]) ?></p></div><label class="switch"><input type="checkbox" name="<?= $chave ?>" <?= !empty($preferencias[$chave]) ? 'checked' : '' ?>><span></span></label></div>
                    <?php endforeach; ?>
                    <div class="actions"><button class="save-button" type="submit">Salvar preferências</button></div>
                </form>
            </section>
            <aside class="right-column">
                <div class="panel"><h2>Seus dados</h2><p>Baixe uma cópia dos dados associados à sua conta.</p><form method="POST"><input type="hidden" name="csrf_token" value="<?= privacidade_e($_SESSION['csrf_token']) ?>"><input type="hidden" name="acao" value="exportar"><button class="secondary-button" type="submit">⇩ Baixar meus dados</button></form></div>
                <div class="panel danger-zone"><h2>Excluir minha conta</h2><p>A conta será desativada e você precisará redefinir seu acesso com o suporte.</p><form method="POST" onsubmit="return confirm('Deseja desativar esta conta?')"><input type="hidden" name="csrf_token" value="<?= privacidade_e($_SESSION['csrf_token']) ?>"><input type="hidden" name="acao" value="excluir"><input type="password" name="senha_confirmacao" placeholder="Confirme sua senha" required><button class="secondary-button" type="submit">Desativar minha conta</button></form></div>
            </aside>
        </div>
    </main>
</div>
</body>
</html>
