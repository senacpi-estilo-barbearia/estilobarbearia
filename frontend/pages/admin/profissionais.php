<?php

require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/profissional.php';
require_once __DIR__ . '/../../../backend/models/servico.php';

$profissionalModel = new Profissional();
$servicoModel = new Servico();
$servicos = $servicoModel->listarTodos();
$errors = [];
$form = ['nome' => '', 'especialidade' => ''];
$selectedServices = [];
$editId = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);

if ($editId) {
    $profissional = $profissionalModel->buscar($editId);
    if (!$profissional) {
        admin_flash('error', 'Profissional não encontrado.');
        header('Location: profissionais.php');
        exit;
    }
    $form = $profissional;
    $selectedServices = $profissional['servico_ids']
        ? array_map('intval', explode(',', $profissional['servico_ids']))
        : [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_valid()) {
        admin_flash('error', 'Solicitação inválida. Atualize a página e tente novamente.');
        header('Location: profissionais.php');
        exit;
    }

    $acao = (string) ($_POST['acao'] ?? '');
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($acao === 'status' && $id) {
        $ativo = (string) ($_POST['ativo'] ?? '') === '1';
        if ($profissionalModel->alterarAtivo($id, $ativo)) {
            admin_flash('success', $ativo ? 'Profissional ativado.' : 'Profissional inativado.');
        } else {
            admin_flash('error', 'Não foi possível atualizar o profissional.');
        }
        header('Location: profissionais.php');
        exit;
    }

    $form = [
        'nome' => trim((string) ($_POST['nome'] ?? '')),
        'especialidade' => trim((string) ($_POST['especialidade'] ?? ''))
    ];
    $selectedServices = array_values(array_unique(array_filter(
        array_map('intval', (array) ($_POST['servico_ids'] ?? [])),
        static fn (int $serviceId): bool => $serviceId > 0
    )));
    $editId = $id ?: null;
    $serviceIds = array_map(static fn (array $service): int => (int) $service['id'], $servicos);

    if ($form['nome'] === '' || strlen($form['nome']) > 150) {
        $errors[] = 'Informe um nome com até 150 caracteres.';
    }
    if (strlen($form['especialidade']) > 150) {
        $errors[] = 'A especialidade deve ter até 150 caracteres.';
    }
    if (!$selectedServices) {
        $errors[] = 'Associe pelo menos um serviço ao profissional.';
    } elseif (array_diff($selectedServices, $serviceIds)) {
        $errors[] = 'A seleção contém um serviço inválido.';
    }

    if (!$errors) {
        try {
            $profissionalModel->salvar($form, $selectedServices, $editId);
            admin_flash('success', $editId ? 'Profissional atualizado.' : 'Profissional cadastrado.');
            header('Location: profissionais.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Não foi possível salvar. Verifique se já existe um profissional com esse nome.';
        }
    }
}

$profissionais = $profissionalModel->listarTodos();
$flash = admin_take_flash();
admin_render_header('Profissionais', 'profissionais', 'Gerencie a equipe e os serviços que cada profissional realiza.');
?>
<?php if (!empty($flash['message'])): ?>
    <div class="admin-message <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= admin_e($flash['message']) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
    <div class="admin-message error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= admin_e($error) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<section class="admin-card">
    <h2><?= $editId ? 'Editar profissional' : 'Novo profissional' ?></h2>
    <form method="POST" action="profissionais.php<?= $editId ? '?editar=' . (int) $editId : '' ?>">
        <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="acao" value="salvar">
        <input type="hidden" name="id" value="<?= (int) ($editId ?? 0) ?>">
        <div class="admin-form-grid">
            <div class="admin-field">
                <label for="nome">Nome</label>
                <input id="nome" name="nome" maxlength="150" required value="<?= admin_e($form['nome']) ?>">
            </div>
            <div class="admin-field">
                <label for="especialidade">Especialidade</label>
                <input id="especialidade" name="especialidade" maxlength="150" value="<?= admin_e($form['especialidade'] ?? '') ?>">
            </div>
            <fieldset class="admin-field full">
                <legend>Serviços realizados</legend>
                <div class="admin-checklist">
                    <?php foreach ($servicos as $servico): ?>
                        <label>
                            <input type="checkbox" name="servico_ids[]" value="<?= (int) $servico['id'] ?>" <?= in_array((int) $servico['id'], $selectedServices, true) ? 'checked' : '' ?>>
                            <?= admin_e($servico['nome']) ?><?= (int) $servico['ativo'] ? '' : ' (inativo)' ?>
                        </label>
                    <?php endforeach; ?>
                    <?php if (!$servicos): ?><span class="admin-note">Cadastre um serviço antes de associá-lo.</span><?php endif; ?>
                </div>
            </fieldset>
        </div>
        <div class="admin-form-actions">
            <button class="admin-button" type="submit" <?= !$servicos ? 'disabled' : '' ?>><?= $editId ? 'Salvar alterações' : 'Cadastrar profissional' ?></button>
            <?php if ($editId): ?><a class="admin-button secondary" href="profissionais.php">Cancelar</a><?php endif; ?>
        </div>
    </form>
</section>

<section class="admin-card">
    <h2>Equipe cadastrada</h2>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Profissional</th><th>Especialidade</th><th>Serviços</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($profissionais as $profissional): ?>
                <tr>
                    <td><strong><?= admin_e($profissional['nome']) ?></strong></td>
                    <td><?= admin_e($profissional['especialidade'] ?: 'Não informada') ?></td>
                    <td><?= admin_e($profissional['servicos'] ?: 'Nenhum serviço associado') ?></td>
                    <td><span class="admin-badge <?= (int) $profissional['ativo'] ? '' : 'inactive' ?>"><?= (int) $profissional['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                    <td>
                        <div class="admin-actions">
                            <a class="admin-button secondary" href="profissionais.php?editar=<?= (int) $profissional['id'] ?>">Editar</a>
                            <form class="admin-inline-form" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="acao" value="status">
                                <input type="hidden" name="id" value="<?= (int) $profissional['id'] ?>">
                                <input type="hidden" name="ativo" value="<?= (int) $profissional['ativo'] ? '0' : '1' ?>">
                                <button class="<?= (int) $profissional['ativo'] ? 'danger' : '' ?>" type="submit"><?= (int) $profissional['ativo'] ? 'Inativar' : 'Ativar' ?></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$profissionais): ?><tr><td class="admin-empty" colspan="5">Nenhum profissional cadastrado.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_render_footer(); ?>
