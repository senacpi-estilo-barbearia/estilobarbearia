<?php

require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/agendamento.php';

$model = new Agendamento();
$validStatuses = ['confirmado', 'cancelado', 'concluido'];
$filterStatus = (string) ($_GET['status'] ?? '');
$filterDate = trim((string) ($_GET['data'] ?? ''));
if (!in_array($filterStatus, $validStatuses, true)) {
    $filterStatus = '';
}
if ($filterDate !== '') {
    $parsedDate = DateTime::createFromFormat('!Y-m-d', $filterDate);
    if (!$parsedDate || $parsedDate->format('Y-m-d') !== $filterDate) {
        $filterDate = '';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_valid()) {
        admin_flash('error', 'Solicitação inválida. Atualize a página e tente novamente.');
    } else {
        $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
        $status = (string) ($_POST['status'] ?? '');
        $acao = (string) ($_POST['acao'] ?? '');
        if ($acao === 'reagendar' && $id) {
            try {
                $ok = $model->reagendarAdmin(
                    $id,
                    trim((string) ($_POST['nova_data'] ?? '')),
                    trim((string) ($_POST['nova_hora'] ?? '')),
                    (int) ($_SESSION['usuario']['id'] ?? 0)
                );
                admin_flash($ok ? 'success' : 'error', $ok ? 'Agendamento reagendado.' : 'Não foi possível reagendar. Verifique a disponibilidade.');
            } catch (DomainException | InvalidArgumentException | RuntimeException $e) {
                admin_flash('error', $e->getMessage());
            }
        } elseif (!$id || !in_array($status, ['cancelado', 'concluido'], true)) {
            admin_flash('error', 'Ação ou agendamento inválido.');
        } elseif ($model->atualizarStatusAdmin($id, $status, (int) ($_SESSION['usuario']['id'] ?? 0))) {
            admin_flash('success', $status === 'cancelado' ? 'Agendamento cancelado.' : 'Atendimento marcado como concluído.');
        } else {
            admin_flash('error', $status === 'concluido'
                ? 'Não foi possível concluir. O agendamento pode ser futuro ou já ter sido atualizado.'
                : 'Não foi possível cancelar este agendamento.');
        }
    }
    $query = http_build_query(array_filter([
        'status' => $filterStatus,
        'data' => $filterDate
    ]));
    header('Location: agendamentos.php' . ($query ? '?' . $query : ''));
    exit;
}

$agendamentos = $model->listarParaAdmin([
    'status' => $filterStatus,
    'data' => $filterDate
]);
$flash = admin_take_flash();
admin_render_header('Agendamentos', 'agendamentos', 'Consulte a agenda e atualize o status dos atendimentos.');
?>
<?php if (!empty($flash['message'])): ?>
    <div class="admin-message <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= admin_e($flash['message']) ?></div>
<?php endif; ?>

<section class="admin-card">
    <form class="admin-toolbar" method="GET">
        <div class="admin-field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">Todos</option>
                <option value="confirmado" <?= $filterStatus === 'confirmado' ? 'selected' : '' ?>>Confirmados</option>
                <option value="cancelado" <?= $filterStatus === 'cancelado' ? 'selected' : '' ?>>Cancelados</option>
                <option value="concluido" <?= $filterStatus === 'concluido' ? 'selected' : '' ?>>Concluídos</option>
            </select>
        </div>
        <div class="admin-field">
            <label for="data">Data</label>
            <input id="data" name="data" type="date" value="<?= admin_e($filterDate) ?>">
        </div>
        <button class="admin-button" type="submit">Filtrar</button>
        <a class="admin-button secondary" href="agendamentos.php">Limpar</a>
    </form>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Data e horário</th><th>Cliente</th><th>Serviço</th><th>Profissional</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($agendamentos as $agendamento): ?>
                <?php
                $instante = new DateTimeImmutable($agendamento['data_agendamento'] . ' ' . $agendamento['hora_agendamento']);
                $status = (string) $agendamento['status'];
                $passado = $instante <= new DateTimeImmutable();
                ?>
                <tr>
                    <td><strong><?= $instante->format('d/m/Y') ?></strong><br><?= $instante->format('H:i') ?></td>
                    <td><?= admin_e($agendamento['cliente']) ?><br><?= admin_e($agendamento['telefone'] ?: 'Sem telefone') ?></td>
                    <td><?= admin_e($agendamento['servico']) ?><br>R$ <?= number_format((float) $agendamento['preco'], 2, ',', '.') ?></td>
                    <td><?= admin_e($agendamento['profissional']) ?></td>
                    <td><span class="admin-badge <?= admin_e($status) ?>"><?= admin_e(ucfirst($status)) ?></span></td>
                    <td>
                        <?php if ($status === 'confirmado'): ?>
                            <div class="admin-actions">
                                <?php if ($passado): ?>
                                    <form class="admin-inline-form" method="POST">
                                        <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="id" value="<?= (int) $agendamento['id'] ?>">
                                        <input type="hidden" name="status" value="concluido">
                                        <button type="submit">Concluir</button>
                                    </form>
                                <?php endif; ?>
                                <form class="admin-inline-form" method="POST" onsubmit="return confirm('Deseja cancelar este agendamento?')">
                                    <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $agendamento['id'] ?>">
                                    <input type="hidden" name="status" value="cancelado">
                                    <button class="danger" type="submit">Cancelar</button>
                                </form>
                                <form class="admin-inline-form" method="POST">
                                    <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="id" value="<?= (int) $agendamento['id'] ?>">
                                    <input type="hidden" name="acao" value="reagendar">
                                    <input type="date" name="nova_data" required>
                                    <input type="time" name="nova_hora" required step="1800">
                                    <button type="submit">Reagendar</button>
                                </form>
                            </div>
                        <?php else: ?>
                            <span class="admin-note">Sem ações disponíveis</span>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$agendamentos): ?><tr><td class="admin-empty" colspan="6">Nenhum agendamento encontrado para os filtros selecionados.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_render_footer(); ?>
