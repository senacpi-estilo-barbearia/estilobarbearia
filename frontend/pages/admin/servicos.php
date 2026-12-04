<?php

require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/servico.php';

$model = new Servico();
$errors = [];
$form = [
    'nome' => '',
    'descricao' => '',
    'preco' => '',
    'duracao_minutos' => ''
];
$editId = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);

if ($editId) {
    $servico = $model->buscar($editId);
    if (!$servico) {
        admin_flash('error', 'Serviço não encontrado.');
        header('Location: servicos.php');
        exit;
    }
    $form = $servico;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_valid()) {
        admin_flash('error', 'Solicitação inválida. Atualize a página e tente novamente.');
        header('Location: servicos.php');
        exit;
    }

    $acao = (string) ($_POST['acao'] ?? '');
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($acao === 'status' && $id) {
        $ativo = (string) ($_POST['ativo'] ?? '') === '1';
        if ($model->alterarAtivo($id, $ativo)) {
            admin_flash('success', $ativo ? 'Serviço ativado.' : 'Serviço inativado.');
        } else {
            admin_flash('error', 'Não foi possível atualizar o serviço.');
        }
        header('Location: servicos.php');
        exit;
    }

    $form = [
        'nome' => trim((string) ($_POST['nome'] ?? '')),
        'descricao' => trim((string) ($_POST['descricao'] ?? '')),
        'preco' => trim((string) ($_POST['preco'] ?? '')),
        'duracao_minutos' => trim((string) ($_POST['duracao_minutos'] ?? ''))
    ];
    $editId = $id ?: null;
    $preco = filter_var($form['preco'], FILTER_VALIDATE_FLOAT);
    $duracao = filter_var($form['duracao_minutos'], FILTER_VALIDATE_INT);

    if ($form['nome'] === '' || strlen($form['nome']) > 100) {
        $errors[] = 'Informe um nome com até 100 caracteres.';
    }
    if ($preco === false || $preco < 0 || $preco > 99999999.99) {
        $errors[] = 'Informe um preço válido, entre 0 e 99.999.999,99.';
    }
    if ($duracao === false || $duracao < 1 || $duracao > 480) {
        $errors[] = 'A duração deve estar entre 1 e 480 minutos.';
    }
    if (is_array(filter_input(INPUT_POST, 'id', FILTER_DEFAULT, FILTER_REQUIRE_ARRAY))) {
        $errors[] = 'Serviço inválido.';
    } elseif ($editId && !$model->buscar($editId)) {
        $errors[] = 'Serviço não encontrado.';
    }

    if (!$errors) {
        try {
            $dados = [
                'nome' => $form['nome'],
                'descricao' => $form['descricao'],
                'preco' => $preco,
                'duracao_minutos' => $duracao
            ];
            if ($editId) {
                $model->atualizar($editId, $dados);
            } else {
                $model->criar($dados);
            }
            admin_flash('success', $editId ? 'Serviço atualizado.' : 'Serviço cadastrado.');
            header('Location: servicos.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Não foi possível salvar. Verifique se já existe um serviço com esse nome.';
        }
    }
}

$servicos = $model->listarTodos();
$flash = admin_take_flash();
admin_render_header('Serviços', 'servicos', 'Cadastre e mantenha os serviços oferecidos pela barbearia.');
?>
<?php if (!empty($flash['message'])): ?>
    <div class="admin-message <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= admin_e($flash['message']) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
    <div class="admin-message error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= admin_e($error) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<section class="admin-card">
    <h2><?= $editId ? 'Editar serviço' : 'Novo serviço' ?></h2>
    <form method="POST" action="servicos.php<?= $editId ? '?editar=' . (int) $editId : '' ?>">
        <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="acao" value="salvar">
        <input type="hidden" name="id" value="<?= (int) ($editId ?? 0) ?>">
        <div class="admin-form-grid">
            <div class="admin-field">
                <label for="nome">Nome</label>
                <input id="nome" name="nome" maxlength="100" required value="<?= admin_e($form['nome']) ?>">
            </div>
            <div class="admin-field">
                <label for="preco">Preço (R$)</label>
                <input id="preco" name="preco" type="number" min="0" step="0.01" required value="<?= admin_e($form['preco']) ?>">
            </div>
            <div class="admin-field">
                <label for="duracao_minutos">Duração (minutos)</label>
                <input id="duracao_minutos" name="duracao_minutos" type="number" min="1" max="480" step="1" required value="<?= admin_e($form['duracao_minutos']) ?>">
            </div>
            <div class="admin-field full">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao"><?= admin_e($form['descricao']) ?></textarea>
            </div>
        </div>
        <div class="admin-form-actions">
            <button class="admin-button" type="submit"><?= $editId ? 'Salvar alterações' : 'Cadastrar serviço' ?></button>
            <?php if ($editId): ?><a class="admin-button secondary" href="servicos.php">Cancelar</a><?php endif; ?>
        </div>
    </form>
</section>

<section class="admin-card">
    <h2>Serviços cadastrados</h2>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Serviço</th><th>Preço</th><th>Duração</th><th>Profissionais</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($servicos as $servico): ?>
                <tr>
                    <td><strong><?= admin_e($servico['nome']) ?></strong><br><?= admin_e($servico['descricao'] ?? '') ?></td>
                    <td>R$ <?= number_format((float) $servico['preco'], 2, ',', '.') ?></td>
                    <td><?= (int) $servico['duracao_minutos'] ?> min</td>
                    <td><?= (int) $servico['total_profissionais'] ?></td>
                    <td><span class="admin-badge <?= (int) $servico['ativo'] ? '' : 'inactive' ?>"><?= (int) $servico['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                    <td>
                        <div class="admin-actions">
                            <a class="admin-button secondary" href="servicos.php?editar=<?= (int) $servico['id'] ?>">Editar</a>
                            <form class="admin-inline-form" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="acao" value="status">
                                <input type="hidden" name="id" value="<?= (int) $servico['id'] ?>">
                                <input type="hidden" name="ativo" value="<?= (int) $servico['ativo'] ? '0' : '1' ?>">
                                <button class="<?= (int) $servico['ativo'] ? 'danger' : '' ?>" type="submit"><?= (int) $servico['ativo'] ? 'Inativar' : 'Ativar' ?></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$servicos): ?><tr><td class="admin-empty" colspan="6">Nenhum serviço cadastrado.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_render_footer(); ?>
