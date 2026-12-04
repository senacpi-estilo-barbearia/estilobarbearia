<?php

require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/profissional.php';

$model = new Profissional();
$errors = [];
$editFolgaId = filter_input(INPUT_GET, 'editar_folga', FILTER_VALIDATE_INT) ?: null;
$editBloqueioId = filter_input(INPUT_GET, 'editar_bloqueio', FILTER_VALIDATE_INT) ?: null;
$profissionais = $model->listarTodos();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_valid()) {
        admin_flash('error', 'Solicitação inválida. Atualize a página e tente novamente.');
    } else {
        $acao = (string) ($_POST['acao'] ?? '');
        try {
            if ($acao === 'salvar_folga') {
                $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: null;
                $model->salvarFolga([
                    'profissional_id' => (int) ($_POST['profissional_id'] ?? 0),
                    'data_inicio' => trim((string) ($_POST['data_inicio'] ?? '')),
                    'data_fim' => trim((string) ($_POST['data_fim'] ?? '')),
                    'motivo' => trim((string) ($_POST['motivo'] ?? ''))
                ], $id);
                admin_flash('success', $id ? 'Folga atualizada.' : 'Folga cadastrada.');
            } elseif ($acao === 'excluir_folga') {
                $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
                $ok = $id ? $model->excluirFolga($id) : false;
                admin_flash($ok ? 'success' : 'error', $ok ? 'Folga removida.' : 'Não foi possível remover a folga.');
            } elseif ($acao === 'salvar_bloqueio') {
                $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: null;
                $model->salvarBloqueio([
                    'profissional_id' => (int) ($_POST['profissional_id'] ?? 0),
                    'data_agendamento' => trim((string) ($_POST['data_agendamento'] ?? '')),
                    'hora_inicio' => trim((string) ($_POST['hora_inicio'] ?? '')),
                    'hora_fim' => trim((string) ($_POST['hora_fim'] ?? '')),
                    'motivo' => trim((string) ($_POST['motivo'] ?? ''))
                ], $id);
                admin_flash('success', $id ? 'Bloqueio atualizado.' : 'Bloqueio cadastrado.');
            } elseif ($acao === 'excluir_bloqueio') {
                $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
                $ok = $id ? $model->excluirBloqueio($id) : false;
                admin_flash($ok ? 'success' : 'error', $ok ? 'Bloqueio removido.' : 'Não foi possível remover o bloqueio.');
            }
        } catch (DomainException | InvalidArgumentException | PDOException $e) {
            if ($acao === 'salvar_folga') {
                $_SESSION['agenda_profissional_folga_form'] = [
                    'id' => filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: null,
                    'profissional_id' => (int) ($_POST['profissional_id'] ?? 0),
                    'data_inicio' => trim((string) ($_POST['data_inicio'] ?? '')),
                    'data_fim' => trim((string) ($_POST['data_fim'] ?? '')),
                    'motivo' => trim((string) ($_POST['motivo'] ?? ''))
                ];
            } elseif ($acao === 'salvar_bloqueio') {
                $_SESSION['agenda_profissional_bloqueio_form'] = [
                    'id' => filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT) ?: null,
                    'profissional_id' => (int) ($_POST['profissional_id'] ?? 0),
                    'data_agendamento' => trim((string) ($_POST['data_agendamento'] ?? '')),
                    'hora_inicio' => trim((string) ($_POST['hora_inicio'] ?? '')),
                    'hora_fim' => trim((string) ($_POST['hora_fim'] ?? '')),
                    'motivo' => trim((string) ($_POST['motivo'] ?? ''))
                ];
            }
            admin_flash('error', $e->getMessage());
        }
    }
    header('Location: agenda_profissional.php');
    exit;
}

$folgas = $model->listarFolgas();
$bloqueios = $model->listarBloqueios();
$folgaEdicao = null;
$bloqueioEdicao = null;
foreach ($folgas as $folga) {
    if ($editFolgaId && (int) $folga['id'] === $editFolgaId) {
        $folgaEdicao = $folga;
        break;
    }
}
foreach ($bloqueios as $bloqueio) {
    if ($editBloqueioId && (int) $bloqueio['id'] === $editBloqueioId) {
        $bloqueioEdicao = $bloqueio;
        break;
    }
}
$folgaFormulario = $_SESSION['agenda_profissional_folga_form'] ?? null;
if (is_array($folgaFormulario)) {
    $folgaEdicao = $folgaFormulario;
    unset($_SESSION['agenda_profissional_folga_form']);
}
$bloqueioFormulario = $_SESSION['agenda_profissional_bloqueio_form'] ?? null;
if (is_array($bloqueioFormulario)) {
    $bloqueioEdicao = $bloqueioFormulario;
    unset($_SESSION['agenda_profissional_bloqueio_form']);
}
$flash = admin_take_flash();
admin_render_header('Agenda profissional', 'agenda_profissional', 'Gerencie períodos de folga e bloqueios específicos.');
?>
<?php if (!empty($flash['message'])): ?>
    <div class="admin-message <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= admin_e($flash['message']) ?></div>
<?php endif; ?>

<section class="admin-card">
    <h2><?= $folgaEdicao ? 'Editar folga' : 'Cadastrar folga' ?></h2>
    <form method="POST" class="admin-form-grid">
        <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="acao" value="salvar_folga">
        <input type="hidden" name="id" value="<?= (int) ($folgaEdicao['id'] ?? 0) ?>">
        <div class="admin-field">
            <label for="folga_profissional">Profissional</label>
            <select id="folga_profissional" name="profissional_id" required>
                <option value="">Selecione</option>
                <?php foreach ($profissionais as $profissional): ?>
                    <option value="<?= (int) $profissional['id'] ?>" <?= (int) (($folgaEdicao['profissional_id'] ?? 0)) === (int) $profissional['id'] ? 'selected' : '' ?>><?= admin_e($profissional['nome']) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="admin-field"><label for="folga_inicio">Data inicial</label><input id="folga_inicio" type="date" name="data_inicio" required value="<?= admin_e($folgaEdicao['data_inicio'] ?? '') ?>"></div>
        <div class="admin-field"><label for="folga_fim">Data final</label><input id="folga_fim" type="date" name="data_fim" required value="<?= admin_e($folgaEdicao['data_fim'] ?? '') ?>"></div>
        <div class="admin-field full"><label for="folga_motivo">Observação</label><textarea id="folga_motivo" name="motivo" maxlength="255"><?= admin_e($folgaEdicao['motivo'] ?? '') ?></textarea></div>
        <div class="admin-form-actions full"><button class="admin-button" type="submit"><?= $folgaEdicao ? 'Salvar folga' : 'Cadastrar folga' ?></button></div>
    </form>
    <div class="admin-table-wrap">
        <table class="admin-table"><thead><tr><th>Profissional</th><th>Período</th><th>Observação</th><th>Ações</th></tr></thead><tbody>
        <?php foreach ($folgas as $folga): ?>
            <tr><td><?= admin_e($folga['profissional']) ?></td><td><?= admin_e($folga['data_inicio']) ?> até <?= admin_e($folga['data_fim']) ?></td><td><?= admin_e($folga['motivo'] ?: '-') ?></td><td>
                <div class="admin-actions"><a class="admin-button secondary" href="agenda_profissional.php?editar_folga=<?= (int) $folga['id'] ?>">Editar</a>
                    <form method="POST" class="admin-inline-form"><input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>"><input type="hidden" name="acao" value="excluir_folga"><input type="hidden" name="id" value="<?= (int) $folga['id'] ?>"><button type="submit" class="danger">Remover</button></form>
                </div>
            </td></tr>
        <?php endforeach; ?>
        <?php if (!$folgas): ?><tr><td class="admin-empty" colspan="4">Nenhuma folga cadastrada.</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</section>

<section class="admin-card">
    <h2><?= $bloqueioEdicao ? 'Editar bloqueio' : 'Cadastrar bloqueio' ?></h2>
    <form method="POST" class="admin-form-grid">
        <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="acao" value="salvar_bloqueio">
        <input type="hidden" name="id" value="<?= (int) ($bloqueioEdicao['id'] ?? 0) ?>">
        <div class="admin-field"><label for="bloqueio_profissional">Profissional</label><select id="bloqueio_profissional" name="profissional_id" required><option value="">Selecione</option><?php foreach ($profissionais as $profissional): ?><option value="<?= (int) $profissional['id'] ?>" <?= (int) (($bloqueioEdicao['profissional_id'] ?? 0)) === (int) $profissional['id'] ? 'selected' : '' ?>><?= admin_e($profissional['nome']) ?></option><?php endforeach; ?></select></div>
        <div class="admin-field"><label for="bloqueio_data">Data</label><input id="bloqueio_data" type="date" name="data_agendamento" required value="<?= admin_e($bloqueioEdicao['data_agendamento'] ?? '') ?>"></div>
        <div class="admin-field"><label for="bloqueio_inicio">Início</label><input id="bloqueio_inicio" type="time" name="hora_inicio" required value="<?= admin_e(substr((string) ($bloqueioEdicao['hora_inicio'] ?? ''), 0, 5)) ?>"></div>
        <div class="admin-field"><label for="bloqueio_fim">Fim</label><input id="bloqueio_fim" type="time" name="hora_fim" required value="<?= admin_e(substr((string) ($bloqueioEdicao['hora_fim'] ?? ''), 0, 5)) ?>"></div>
        <div class="admin-field full"><label for="bloqueio_motivo">Observação</label><textarea id="bloqueio_motivo" name="motivo" maxlength="255"><?= admin_e($bloqueioEdicao['motivo'] ?? '') ?></textarea></div>
        <div class="admin-form-actions full"><button class="admin-button" type="submit"><?= $bloqueioEdicao ? 'Salvar bloqueio' : 'Cadastrar bloqueio' ?></button></div>
    </form>
    <div class="admin-table-wrap">
        <table class="admin-table"><thead><tr><th>Profissional</th><th>Data e horário</th><th>Observação</th><th>Ações</th></tr></thead><tbody>
        <?php foreach ($bloqueios as $bloqueio): ?>
            <tr><td><?= admin_e($bloqueio['profissional']) ?></td><td><?= admin_e($bloqueio['data_agendamento']) ?> · <?= admin_e(substr($bloqueio['hora_inicio'], 0, 5)) ?>–<?= admin_e(substr($bloqueio['hora_fim'], 0, 5)) ?></td><td><?= admin_e($bloqueio['motivo'] ?: '-') ?></td><td><div class="admin-actions"><a class="admin-button secondary" href="agenda_profissional.php?editar_bloqueio=<?= (int) $bloqueio['id'] ?>">Editar</a><form method="POST" class="admin-inline-form"><input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>"><input type="hidden" name="acao" value="excluir_bloqueio"><input type="hidden" name="id" value="<?= (int) $bloqueio['id'] ?>"><button type="submit" class="danger">Remover</button></form></div></td></tr>
        <?php endforeach; ?>
        <?php if (!$bloqueios): ?><tr><td class="admin-empty" colspan="4">Nenhum bloqueio cadastrado.</td></tr><?php endif; ?>
        </tbody></table>
    </div>
</section>
<?php admin_render_footer(); ?>
