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
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensagem = '';
$tipo = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    if (!is_string($csrf) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
        $mensagem = 'Solicitação inválida.';
        $tipo = 'erro';
    } else {
        try {
            if (($_POST['acao'] ?? '') === 'excluir') {
                $enderecoId = (int) ($_POST['endereco_id'] ?? 0);
                if ($enderecoId < 1 || !$usuarioModel->excluirEndereco($usuarioId, $enderecoId)) {
                    throw new InvalidArgumentException('Endereço não encontrado.');
                }
                $mensagem = 'Endereço removido.';
                $tipo = 'sucesso';
            } else {
                $dados = [
                    'apelido' => trim((string) ($_POST['apelido'] ?? '')),
                    'cep' => preg_replace('/\D/', '', (string) ($_POST['cep'] ?? '')),
                    'logradouro' => trim((string) ($_POST['logradouro'] ?? '')),
                    'numero' => trim((string) ($_POST['numero'] ?? '')),
                    'complemento' => trim((string) ($_POST['complemento'] ?? '')),
                    'bairro' => trim((string) ($_POST['bairro'] ?? '')),
                    'cidade' => trim((string) ($_POST['cidade'] ?? '')),
                    'uf' => trim((string) ($_POST['uf'] ?? '')),
                    'principal' => isset($_POST['principal'])
                ];
                if (
                    $dados['apelido'] === '' ||
                    !preg_match('/^\d{8}$/', $dados['cep']) ||
                    $dados['logradouro'] === '' ||
                    $dados['numero'] === '' ||
                    $dados['bairro'] === '' ||
                    $dados['cidade'] === '' ||
                    !preg_match('/^[A-Za-z]{2}$/', $dados['uf'])
                ) {
                    throw new InvalidArgumentException('Preencha todos os dados do endereço corretamente.');
                }
                $usuarioModel->salvarEndereco(
                    $usuarioId,
                    $dados,
                    (int) ($_POST['endereco_id'] ?? 0) ?: null
                );
                $mensagem = 'Endereço salvo.';
                $tipo = 'sucesso';
            }
        } catch (InvalidArgumentException | PDOException $e) {
            $mensagem = $e instanceof InvalidArgumentException
                ? $e->getMessage()
                : 'Não foi possível salvar o endereço.';
            $tipo = 'erro';
        }
    }
}

$enderecos = $usuarioModel->listarEnderecos($usuarioId);
$nome = (string) ($_SESSION['usuario']['nome'] ?? 'Cliente');
function endereco_e(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Endereços | Estilo Barbearia</title>
    <link rel="stylesheet" href="../css/meuPerfil.css">
    <link rel="stylesheet" href="../css/navigation.css">
    <link rel="stylesheet" href="../css/site-responsive.css">
    <style>
        .address-grid{display:grid;grid-template-columns:1fr 1fr;gap:16px}.address-card,.address-form{background:#161616;border:1px solid rgba(255,255,255,.09);border-radius:12px;padding:22px}.address-card strong{color:#e9c664}.address-card p{color:#aaa}.address-form input{width:100%;padding:12px;background:#101010;border:1px solid rgba(255,255,255,.12);border-radius:8px;color:#fff}.address-form label{display:block;color:#e9c664;font-size:12px;font-weight:700;margin:12px 0 6px}.address-actions{display:flex;gap:10px;margin-top:16px}.address-actions button,.address-actions a{padding:10px 14px;border-radius:8px;border:0;text-decoration:none;cursor:pointer}.address-primary{background:#e9c664;color:#111}.address-danger{background:#dc3545;color:#fff}@media(max-width:800px){.address-grid{grid-template-columns:1fr}}
    </style>
</head>
<body>
<div class="dashboard">
    <?php renderClientNavigation('enderecos', $nome); ?>
    <main class="main-content">
        <header class="top-header"><span class="section-label">[ SUA CONTA ]</span><div class="user-info"><span><?= endereco_e($nome) ?></span></div></header>
        <section class="page-title"><h1>Endereços</h1><p>Cadastre os locais que podem ser utilizados pela sua conta.</p></section>
        <?php if ($mensagem): ?><div style="margin-bottom:20px;padding:14px;border:1px solid <?= $tipo === 'erro' ? '#dc3545' : '#2ea043' ?>;border-radius:8px"><?= endereco_e($mensagem) ?></div><?php endif; ?>
        <div class="address-grid">
            <form class="address-form" method="POST">
                <input type="hidden" name="csrf_token" value="<?= endereco_e($_SESSION['csrf_token']) ?>">
                <h2>Novo endereço</h2>
                <label>Apelido<input name="apelido" maxlength="50" placeholder="Casa" required></label>
                <label>CEP<input name="cep" maxlength="9" placeholder="00000-000" required></label>
                <label>Logradouro<input name="logradouro" maxlength="150" required></label>
                <label>Número<input name="numero" maxlength="20" required></label>
                <label>Complemento<input name="complemento" maxlength="100"></label>
                <label>Bairro<input name="bairro" maxlength="100" required></label>
                <label>Cidade<input name="cidade" maxlength="100" required></label>
                <label>UF<input name="uf" maxlength="2" placeholder="SP" required></label>
                <label><input type="checkbox" name="principal"> Definir como principal</label>
                <div class="address-actions"><button class="address-primary" type="submit">Salvar endereço</button></div>
            </form>
            <section>
                <?php foreach ($enderecos as $endereco): ?>
                    <article class="address-card" style="margin-bottom:12px">
                        <strong><?= endereco_e($endereco['apelido']) ?><?= !empty($endereco['principal']) ? ' · Principal' : '' ?></strong>
                        <p><?= endereco_e($endereco['logradouro']) ?>, <?= endereco_e($endereco['numero']) ?><?= $endereco['complemento'] ? ' - ' . endereco_e($endereco['complemento']) : '' ?><br><?= endereco_e($endereco['bairro']) ?> · <?= endereco_e($endereco['cidade']) ?>/<?= endereco_e($endereco['uf']) ?> · CEP <?= endereco_e($endereco['cep']) ?></p>
                        <form method="POST" onsubmit="return confirm('Remover este endereço?')">
                            <input type="hidden" name="csrf_token" value="<?= endereco_e($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="acao" value="excluir">
                            <input type="hidden" name="endereco_id" value="<?= (int) $endereco['id'] ?>">
                            <button class="address-danger" type="submit">Remover</button>
                        </form>
                    </article>
                <?php endforeach; ?>
                <?php if (!$enderecos): ?><div class="address-card"><p>Nenhum endereço cadastrado.</p></div><?php endif; ?>
            </section>
        </div>
    </main>
</div>
</body>
</html>
