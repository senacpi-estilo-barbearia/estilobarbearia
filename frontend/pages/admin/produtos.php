<?php

require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/produto.php';

$model = new Produto();
$errors = [];
$form = ['nome' => '', 'preco' => ''];
$editId = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);

if ($editId) {
    $produto = $model->buscar($editId);
    if (!$produto) {
        admin_flash('error', 'Produto não encontrado.');
        header('Location: produtos.php');
        exit;
    }
    $form = $produto;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_valid()) {
        admin_flash('error', 'Solicitação inválida. Atualize a página e tente novamente.');
        header('Location: produtos.php');
        exit;
    }

    $acao = (string) ($_POST['acao'] ?? '');
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($acao === 'status' && $id) {
        $ativo = (string) ($_POST['ativo'] ?? '') === '1';
        if ($model->alterarAtivo($id, $ativo)) {
            admin_flash('success', $ativo ? 'Produto ativado.' : 'Produto inativado.');
        } else {
            admin_flash('error', 'Não foi possível atualizar o produto.');
        }
        header('Location: produtos.php');
        exit;
    }

    $form = [
        'nome' => trim((string) ($_POST['nome'] ?? '')),
        'preco' => trim((string) ($_POST['preco'] ?? ''))
    ];
    $editId = $id ?: null;
    $preco = filter_var($form['preco'], FILTER_VALIDATE_FLOAT);

    if ($form['nome'] === '' || strlen($form['nome']) > 150) {
        $errors[] = 'Informe um nome com até 150 caracteres.';
    }
    if ($preco === false || $preco < 0) {
        $errors[] = 'Informe um preço válido, maior ou igual a zero.';
    }

    if (!$errors) {
        try {
            if ($editId) {
                $model->atualizar($editId, $form['nome'], $preco);
            } else {
                $model->criar($form['nome'], $preco);
            }
            admin_flash('success', $editId ? 'Produto atualizado.' : 'Produto cadastrado.');
            header('Location: produtos.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Não foi possível salvar. Verifique se já existe um produto com esse nome.';
        }
    }
}

$produtos = $model->listarTodos();
$flash = admin_take_flash();
admin_render_header('Produtos', 'produtos', 'Cadastre os produtos disponíveis para compra e retirada no local.');
?>
<?php if (!empty($flash['message'])): ?>
    <div class="admin-message <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= admin_e($flash['message']) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
    <div class="admin-message error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= admin_e($error) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<section class="admin-card">
    <h2><?= $editId ? 'Editar produto' : 'Novo produto' ?></h2>
    <form method="POST" action="produtos.php<?= $editId ? '?editar=' . (int) $editId : '' ?>">
        <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="acao" value="salvar">
        <input type="hidden" name="id" value="<?= (int) ($editId ?? 0) ?>">
        <div class="admin-form-grid">
            <div class="admin-field">
                <label for="nome">Nome do produto</label>
                <input id="nome" name="nome" maxlength="150" required value="<?= admin_e($form['nome']) ?>">
            </div>
            <div class="admin-field">
                <label for="preco">Preço (R$)</label>
                <input id="preco" name="preco" type="number" min="0" step="0.01" required value="<?= admin_e($form['preco']) ?>">
            </div>
        </div>
        <p class="admin-note">Os produtos são retirados presencialmente na barbearia. Não há entrega.</p>
        <div class="admin-form-actions">
            <button class="admin-button" type="submit"><?= $editId ? 'Salvar alterações' : 'Cadastrar produto' ?></button>
            <?php if ($editId): ?><a class="admin-button secondary" href="produtos.php">Cancelar</a><?php endif; ?>
        </div>
    </form>
</section>

<section class="admin-card">
    <h2>Produtos cadastrados</h2>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Produto</th><th>Preço</th><th>Retirada</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($produtos as $produto): ?>
                <tr>
                    <td><strong><?= admin_e($produto['nome']) ?></strong></td>
                    <td>R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></td>
                    <td>Na barbearia</td>
                    <td><span class="admin-badge <?= (int) $produto['ativo'] ? '' : 'inactive' ?>"><?= (int) $produto['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                    <td>
                        <div class="admin-actions">
                            <a class="admin-button secondary" href="produtos.php?editar=<?= (int) $produto['id'] ?>">Editar</a>
                            <form class="admin-inline-form" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="acao" value="status">
                                <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
                                <input type="hidden" name="ativo" value="<?= (int) $produto['ativo'] ? '0' : '1' ?>">
                                <button class="<?= (int) $produto['ativo'] ? 'danger' : '' ?>" type="submit"><?= (int) $produto['ativo'] ? 'Inativar' : 'Ativar' ?></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$produtos): ?><tr><td class="admin-empty" colspan="5">Nenhum produto cadastrado.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_render_footer(); ?>
