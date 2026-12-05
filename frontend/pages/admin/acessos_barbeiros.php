<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/profissional.php';

$profissionalModel = new Profissional();
$usuarioModel = $adminModel;
$mensagemErro = '';
$flash = admin_take_flash();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $profissionalId = filter_input(INPUT_POST, 'profissional_id', FILTER_VALIDATE_INT);
    $emailEnviado = $_POST['email'] ?? '';
    $senhaEnviada = $_POST['senha'] ?? '';
    $email = is_string($emailEnviado) ? strtolower(trim($emailEnviado)) : '';
    $senha = is_string($senhaEnviada) ? $senhaEnviada : '';

    if (!admin_csrf_valid()) {
        $mensagemErro = 'Solicitação inválida. Atualize a página e tente novamente.';
    } elseif (!$profissionalId || $profissionalId < 1) {
        $mensagemErro = 'Selecione um profissional válido.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $mensagemErro = 'Informe um e-mail válido.';
    } elseif (strlen($senha) < 8) {
        $mensagemErro = 'A senha inicial deve ter pelo menos 8 caracteres.';
    } else {
        try {
            $usuarioModel->criarAcessoBarbeiro($profissionalId, $email, $senha);
            admin_flash('success', 'Acesso do barbeiro criado. Entregue as credenciais ao profissional de forma segura.');
            header('Location: acessos_barbeiros.php');
            exit;
        } catch (InvalidArgumentException $e) {
            $mensagemErro = $e->getMessage();
        } catch (PDOException $e) {
            $mensagemErro = 'Não foi possível criar o acesso. O e-mail pode já estar em uso.';
        }
    }
}

$profissionais = $profissionalModel->listarAcessosBarbeiros();
admin_render_header('Acessos dos barbeiros', 'acessos_barbeiros', 'Crie logins individuais com acesso limitado à agenda de cada profissional.');
?>
<?php if (!empty($flash['message'])): ?><div class="admin-message <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= admin_e($flash['message']) ?></div><?php endif; ?>
<?php if ($mensagemErro !== ''): ?><div class="admin-message error" role="alert"><?= admin_e($mensagemErro) ?></div><?php endif; ?>
<section class="admin-card">
    <h2>Profissionais e acessos</h2>
    <p>O barbeiro usará o login principal do sistema. A senha inicial deve ser compartilhada diretamente com ele.</p>
    <div class="admin-table-wrap"><table class="admin-table">
        <thead><tr><th>Profissional</th><th>E-mail de acesso</th><th>Ação</th></tr></thead>
        <tbody>
        <?php foreach ($profissionais as $profissional): ?>
            <tr>
                <td><strong><?= admin_e($profissional['nome']) ?></strong><br><?= admin_e($profissional['especialidade'] ?? '') ?></td>
                <?php if (!empty($profissional['usuario_id'])): ?>
                    <td><?= admin_e($profissional['email']) ?></td><td><span class="admin-badge">Acesso criado</span></td>
                <?php else: ?>
                    <td colspan="2">
                        <form method="POST" action="acessos_barbeiros.php" class="admin-form-grid">
                            <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                            <input type="hidden" name="profissional_id" value="<?= (int) $profissional['id'] ?>">
                            <div class="admin-field"><label for="email-<?= (int) $profissional['id'] ?>">E-mail de login</label><input id="email-<?= (int) $profissional['id'] ?>" name="email" type="email" autocomplete="off" required></div>
                            <div class="admin-field"><label for="senha-<?= (int) $profissional['id'] ?>">Senha inicial</label><input id="senha-<?= (int) $profissional['id'] ?>" name="senha" type="password" minlength="8" autocomplete="new-password" required></div>
                            <div class="admin-form-actions"><button class="admin-button" type="submit">Criar acesso</button></div>
                        </form>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        <?php if (!$profissionais): ?><tr><td class="admin-empty" colspan="3">Cadastre profissionais antes de criar acessos.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</section>
<?php admin_render_footer(); ?>
