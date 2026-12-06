<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/agendamento.php';
require_once __DIR__ . '/../../../backend/models/profissional.php';
require_once __DIR__ . '/../../../backend/services/event_dispatcher.php';

$agendamentoModel = new Agendamento();
$profissionalModel = new Profissional();
$profissionais = $profissionalModel->listarTodos();
$statusPermitidos = [
    '' => 'Todos os status',
    'confirmado' => 'Confirmados',
    'cancelado' => 'Cancelados',
    'concluido' => 'Concluídos',
];
$data = trim((string) ($_GET['data'] ?? (new DateTimeImmutable('today'))->format('Y-m-d')));
$status = trim((string) ($_GET['status'] ?? 'confirmado'));
$profissionalId = filter_input(INPUT_GET, 'profissional_id', FILTER_VALIDATE_INT);
$erros = [];
$dataObj = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
if (!$dataObj || $dataObj->format('Y-m-d') !== $data) {
    $erros[] = 'A data selecionada é inválida.';
    $data = (new DateTimeImmutable('today'))->format('Y-m-d');
}
if (!array_key_exists($status, $statusPermitidos)) {
    $erros[] = 'O status selecionado é inválido.';
    $status = 'confirmado';
}
$idsProfissionais = array_map(static fn(array $p): int => (int) $p['id'], $profissionais);
if ($profissionalId !== null && $profissionalId !== false && !in_array($profissionalId, $idsProfissionais, true)) {
    $erros[] = 'O profissional selecionado não foi encontrado.';
    $profissionalId = null;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'agendamento_id', FILTER_VALIDATE_INT);
    if (!admin_csrf_valid()) {
        admin_flash('error', 'Solicitação inválida. Atualize a página e tente novamente.');
    } elseif (!$id || $id < 1) {
        admin_flash('error', 'Agendamento inválido.');
    } else {
        try {
            if ($agendamentoModel->atualizarStatusAdmin($id, 'cancelado')) {
                try {
                    (new EventDispatcher())->processarPorAgregado('agendamento', $id);
                } catch (Throwable $e) {
                    error_log('Falha ao processar eventos do agendamento ' . $id . ': ' . $e->getMessage());
                }
                admin_flash('success', 'Agendamento cancelado.');
            } else {
                admin_flash('error', 'O agendamento não está mais confirmado.');
            }
        } catch (Throwable $e) {
            admin_flash('error', 'Não foi possível cancelar o agendamento. Tente novamente.');
        }
    }
    $query = http_build_query(['data' => $data, 'status' => $status, 'profissional_id' => $profissionalId ?: '']);
    header('Location: agenda.php?' . $query);
    exit;
}

$filtros = ['data' => $data];
if ($status !== '') {
    $filtros['status'] = $status;
}
if ($profissionalId) {
    $filtros['profissional_id'] = $profissionalId;
}
$agendamentos = $agendamentoModel->listarParaAdmin($filtros);
$flash = admin_take_flash();
admin_render_header('Agenda', 'agenda', 'Consulte os horários de todos os profissionais e gerencie os agendamentos.');
?>
<?php if (!empty($flash['message'])): ?><div class="admin-message <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= admin_e($flash['message']) ?></div><?php endif; ?>
<?php if ($erros): ?><div class="admin-message error" role="alert"><ul><?php foreach ($erros as $erro): ?><li><?= admin_e($erro) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
<section class="admin-card">
    <h2>Filtrar agenda</h2>
    <form method="GET" action="agenda.php" class="admin-form-grid">
        <div class="admin-field"><label for="data">Data</label><input id="data" name="data" type="date" value="<?= admin_e($data) ?>" required></div>
        <div class="admin-field"><label for="profissional_id">Barbeiro</label><select id="profissional_id" name="profissional_id"><option value="">Todos os barbeiros</option><?php foreach ($profissionais as $profissional): ?><option value="<?= (int) $profissional['id'] ?>" <?= (int) $profissionalId === (int) $profissional['id'] ? 'selected' : '' ?>><?= admin_e($profissional['nome']) ?></option><?php endforeach; ?></select></div>
        <div class="admin-field"><label for="status">Status</label><select id="status" name="status"><?php foreach ($statusPermitidos as $valor => $rotulo): ?><option value="<?= admin_e($valor) ?>" <?= $status === $valor ? 'selected' : '' ?>><?= admin_e($rotulo) ?></option><?php endforeach; ?></select></div>
        <div class="admin-form-actions"><button class="admin-button" type="submit">Aplicar filtros</button><a class="admin-button secondary" href="agenda.php">Limpar</a></div>
    </form>
</section>
<section class="admin-card">
    <h2>Agendamentos de <?= admin_e((new DateTimeImmutable($data))->format('d/m/Y')) ?></h2>
    <div class="admin-table-wrap"><table class="admin-table">
        <thead><tr><th>Horário</th><th>Cliente</th><th>Serviço</th><th>Barbeiro</th><th>Status</th><th>Ações</th></tr></thead>
        <tbody>
        <?php foreach ($agendamentos as $item): ?>
            <tr>
                <td><?= admin_e(substr((string) $item['hora_agendamento'], 0, 5)) ?></td>
                <td><strong><?= admin_e($item['cliente']) ?></strong></td>
                <td><?= admin_e($item['servico']) ?></td>
                <td><?= admin_e($item['profissional']) ?></td>
                <td><span class="admin-badge <?= admin_e($item['status']) ?>"><?= admin_e($statusPermitidos[$item['status']] ?? $item['status']) ?></span></td>
                <td><?php if ($item['status'] === 'confirmado'): ?><form method="POST" action="agenda.php?<?= admin_e(http_build_query(['data' => $data, 'status' => $status, 'profissional_id' => $profissionalId ?: ''])) ?>"><input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>"><input type="hidden" name="agendamento_id" value="<?= (int) $item['id'] ?>"><button class="admin-button secondary" type="submit">Cancelar</button></form><?php else: ?>—<?php endif; ?></td>
            </tr>
        <?php endforeach; ?>
        <?php if (!$agendamentos): ?><tr><td class="admin-empty" colspan="6">Nenhum agendamento encontrado para os filtros selecionados.</td></tr><?php endif; ?>
        </tbody>
    </table></div>
</section>
<?php admin_render_footer(); ?>
