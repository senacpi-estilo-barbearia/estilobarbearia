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
$status = trim((string) ($_GET['status'] ?? ''));
$erros = [];

$dataObj = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
if (!$dataObj || $dataObj->format('Y-m-d') !== $data) {
    $erros[] = 'A data selecionada é inválida.';
    $data = (new DateTimeImmutable('today'))->format('Y-m-d');
    $dataObj = new DateTimeImmutable($data);
}

if (!array_key_exists($status, $statusPermitidos)) {
    $erros[] = 'O status selecionado é inválido.';
    $status = '';
}

$profissionalId = null;
$profissionalIdParam = $_GET['profissional_id'] ?? null;
if ($profissionalIdParam !== null && $profissionalIdParam !== '') {
    $profissionalId = filter_var($profissionalIdParam, FILTER_VALIDATE_INT);
    if ($profissionalId === false || $profissionalId < 1) {
        $erros[] = 'O profissional selecionado é inválido.';
        $profissionalId = null;
    }
}

$profissionalSelecionado = null;
if ($profissionalId !== null) {
    foreach ($profissionais as $profissional) {
        if ((int) $profissional['id'] === (int) $profissionalId) {
            $profissionalSelecionado = $profissional;
            break;
        }
    }

    if (!$profissionalSelecionado) {
        $erros[] = 'O profissional selecionado não foi encontrado.';
        $profissionalId = null;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = (string) ($_POST['acao'] ?? '');
    $agendamentoId = filter_var($_POST['agendamento_id'] ?? null, FILTER_VALIDATE_INT);
    $profissionalPost = filter_var($_POST['profissional_id'] ?? null, FILTER_VALIDATE_INT);
    $dataPost = trim((string) ($_POST['data'] ?? $data));
    $statusPost = trim((string) ($_POST['status'] ?? $status));
    $acoesPermitidas = [
        'cancelar' => 'cancelado',
        'concluir' => 'concluido',
    ];

    $dataPostObj = DateTimeImmutable::createFromFormat('!Y-m-d', $dataPost);
    if (!$dataPostObj || $dataPostObj->format('Y-m-d') !== $dataPost) {
        $dataPost = $data;
    }
    if (!array_key_exists($statusPost, $statusPermitidos)) {
        $statusPost = '';
    }

    if (!admin_csrf_valid()) {
        admin_flash('error', 'Solicitação inválida. Atualize a página e tente novamente.');
    } elseif (!isset($acoesPermitidas[$acao]) || !$agendamentoId || $agendamentoId < 1 || !$profissionalPost || $profissionalPost < 1) {
        admin_flash('error', 'Agendamento ou ação inválida.');
    } else {
        $agendamento = $agendamentoModel->buscarPorId($agendamentoId);
        if (!$agendamento || (int) $agendamento['profissional_id'] !== (int) $profissionalPost) {
            admin_flash('error', 'O agendamento não pertence ao profissional selecionado.');
        } else {
            try {
                if ($agendamentoModel->atualizarStatusAdmin($agendamentoId, $acoesPermitidas[$acao])) {
                    try {
                        (new EventDispatcher())->processarPorAgregado('agendamento', $agendamentoId);
                    } catch (Throwable $e) {
                        error_log('Falha ao processar eventos do agendamento ' . $agendamentoId . ': ' . $e->getMessage());
                    }
                    admin_flash(
                        'success',
                        $acao === 'cancelar' ? 'Agendamento cancelado.' : 'Agendamento concluído.'
                    );
                } else {
                    admin_flash('error', 'Não foi possível atualizar o agendamento. Ele pode já ter sido alterado ou ainda não pode ser concluído.');
                }
            } catch (Throwable $e) {
                admin_flash('error', 'Não foi possível atualizar o agendamento. Tente novamente.');
            }
        }
    }

    $query = http_build_query([
        'profissional_id' => $profissionalPost ?: '',
        'data' => $dataPost,
        'status' => $statusPost,
    ]);
    header('Location: agenda-profissional.php?' . $query);
    exit;
}

$agendamentos = [];
$todos = [];
$contagem = [
    'confirmado' => 0,
    'concluido' => 0,
    'cancelado' => 0,
];
if ($profissionalSelecionado) {
    $todos = $agendamentoModel->listarParaAdmin([
        'data' => $data,
        'profissional_id' => $profissionalId,
    ]);

    foreach ($todos as $item) {
        if (isset($contagem[$item['status']])) {
            $contagem[$item['status']]++;
        }
    }

    $agendamentos = $status === ''
        ? $todos
        : array_values(array_filter(
            $todos,
            static fn(array $item): bool => $item['status'] === $status
        ));

    usort(
        $agendamentos,
        static fn(array $a, array $b): int => strcmp((string) $a['hora_agendamento'], (string) $b['hora_agendamento'])
    );
}

$dataFormatada = $dataObj->format('d/m/Y');
$dataAnterior = $dataObj->modify('-1 day')->format('Y-m-d');
$dataProxima = $dataObj->modify('+1 day')->format('Y-m-d');
$hoje = (new DateTimeImmutable('today'))->format('Y-m-d');
$agora = new DateTimeImmutable('now');

$flash = admin_take_flash();
admin_render_header('Agenda por profissional', 'agenda-profissional', 'Consulte e gerencie a agenda de cada profissional, com os serviços escolhidos e os horários do dia.');
?>
<?php if (!empty($flash['message'])): ?><div class="admin-message <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= admin_e($flash['message']) ?></div><?php endif; ?>
<?php if ($erros): ?><div class="admin-message error" role="alert"><ul><?php foreach ($erros as $erro): ?><li><?= admin_e($erro) ?></li><?php endforeach; ?></ul></div><?php endif; ?>

<section class="admin-card">
    <h2>Selecionar agenda</h2>
    <form method="GET" action="agenda-profissional.php" class="admin-form-grid">
        <div class="admin-field">
            <label for="profissional_id">Profissional</label>
            <select id="profissional_id" name="profissional_id" required>
                <option value="">Selecione um profissional</option>
                <?php foreach ($profissionais as $profissional): ?>
                    <option value="<?= (int) $profissional['id'] ?>" <?= (int) $profissionalId === (int) $profissional['id'] ? 'selected' : '' ?>><?= admin_e($profissional['nome']) ?><?= (int) $profissional['ativo'] === 1 ? '' : ' (inativo)' ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="admin-field"><label for="data">Data</label><input id="data" name="data" type="date" value="<?= admin_e($data) ?>" required></div>
        <div class="admin-field"><label for="status">Status</label><select id="status" name="status"><?php foreach ($statusPermitidos as $valor => $rotulo): ?><option value="<?= admin_e($valor) ?>" <?= $status === $valor ? 'selected' : '' ?>><?= admin_e($rotulo) ?></option><?php endforeach; ?></select></div>
        <div class="admin-form-actions"><button class="admin-button" type="submit">Aplicar filtros</button><a class="admin-button secondary" href="agenda-profissional.php">Limpar</a></div>
    </form>
</section>

<?php if (!$profissionalSelecionado): ?>
    <section class="admin-card">
        <h2>Escolha um profissional</h2>
        <p class="admin-note">Selecione um profissional para consultar e gerenciar a agenda do dia.</p>
        <div class="admin-table-wrap"><table class="admin-table">
            <thead><tr><th>Profissional</th><th>Especialidade</th><th>Status</th><th>Ação</th></tr></thead>
            <tbody>
            <?php foreach ($profissionais as $profissional): ?>
                <tr>
                    <td><strong><?= admin_e($profissional['nome']) ?></strong></td>
                    <td><?= admin_e($profissional['especialidade'] ?: '—') ?></td>
                    <td><span class="admin-badge <?= (int) $profissional['ativo'] === 1 ? '' : 'inactive' ?>"><?= (int) $profissional['ativo'] === 1 ? 'Ativo' : 'Inativo' ?></span></td>
                    <td><a class="admin-button secondary" href="agenda-profissional.php?<?= admin_e(http_build_query(['profissional_id' => (int) $profissional['id'], 'data' => $data, 'status' => $status])) ?>" aria-label="Gerenciar agenda de <?= admin_e($profissional['nome']) ?>">Gerenciar agenda</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$profissionais): ?><tr><td class="admin-empty" colspan="4">Nenhum profissional cadastrado.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </section>
<?php else: ?>
    <section class="section-heading">
        <div>
            <h2>Resumo do dia</h2>
            <p>Agenda de <?= admin_e($profissionalSelecionado['nome']) ?> em <?= admin_e($dataFormatada) ?>.</p>
        </div>
    </section>

    <section class="summary-grid" aria-label="Resumo da agenda do profissional">
        <article class="summary-card">
            <div class="summary-card-top"><span class="summary-icon">▣</span><span class="summary-status">Dia</span></div>
            <p class="summary-label">Agendamentos</p>
            <strong class="summary-value"><?= count($todos) ?></strong>
            <span class="summary-description">Total do dia, independente do filtro</span>
        </article>
        <article class="summary-card">
            <div class="summary-card-top"><span class="summary-icon">✓</span><span class="summary-status">Em aberto</span></div>
            <p class="summary-label">Confirmados</p>
            <strong class="summary-value"><?= (int) $contagem['confirmado'] ?></strong>
            <span class="summary-description">Horários confirmados no dia</span>
        </article>
        <article class="summary-card">
            <div class="summary-card-top"><span class="summary-icon">✓</span><span class="summary-status">Finalizados</span></div>
            <p class="summary-label">Concluídos</p>
            <strong class="summary-value"><?= (int) $contagem['concluido'] ?></strong>
            <span class="summary-description">Atendimentos concluídos no dia</span>
        </article>
        <article class="summary-card">
            <div class="summary-card-top"><span class="summary-icon">×</span><span class="summary-status">Desmarcados</span></div>
            <p class="summary-label">Cancelados</p>
            <strong class="summary-value"><?= (int) $contagem['cancelado'] ?></strong>
            <span class="summary-description">Horários cancelados no dia</span>
        </article>
    </section>

    <section class="admin-card">
        <h2>Agenda de <?= admin_e($profissionalSelecionado['nome']) ?> · <?= admin_e($dataFormatada) ?></h2>
        <p class="admin-note">Especialidade: <?= admin_e($profissionalSelecionado['especialidade'] ?: 'Não informada') ?> · <?= (int) $profissionalSelecionado['ativo'] === 1 ? 'Profissional ativo' : 'Profissional inativo' ?></p>

        <div class="admin-toolbar">
            <a class="admin-button secondary" href="agenda-profissional.php?<?= admin_e(http_build_query(['profissional_id' => (int) $profissionalSelecionado['id'], 'data' => $dataAnterior, 'status' => $status])) ?>">← Dia anterior</a>
            <a class="admin-button secondary" href="agenda-profissional.php?<?= admin_e(http_build_query(['profissional_id' => (int) $profissionalSelecionado['id'], 'data' => $hoje, 'status' => $status])) ?>">Hoje</a>
            <a class="admin-button secondary" href="agenda-profissional.php?<?= admin_e(http_build_query(['profissional_id' => (int) $profissionalSelecionado['id'], 'data' => $dataProxima, 'status' => $status])) ?>">Próximo dia →</a>
        </div>

        <div class="admin-table-wrap"><table class="admin-table">
            <thead><tr><th>Horário</th><th>Cliente</th><th>Serviço</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($agendamentos as $item): ?>
                <?php
                $horario = substr((string) $item['hora_agendamento'], 0, 5);
                $dataItem = (string) $item['data_agendamento'];
                $dataHoraItem = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $dataItem . ' ' . $item['hora_agendamento']);
                $podeConcluir = $item['status'] === 'confirmado' && $dataHoraItem && $dataHoraItem <= $agora;
                ?>
                <tr>
                    <td><time datetime="<?= admin_e($dataItem . 'T' . $horario) ?>"><?= admin_e($horario) ?></time></td>
                    <td><strong><?= admin_e($item['cliente']) ?></strong></td>
                    <td><?= admin_e($item['servico']) ?><br><span class="admin-note"><?= (int) $item['duracao_minutos'] ?> min</span></td>
                    <td><span class="admin-badge <?= admin_e($item['status']) ?>"><?= admin_e($statusPermitidos[$item['status']] ?? $item['status']) ?></span></td>
                    <td>
                        <?php if ($item['status'] === 'confirmado'): ?>
                            <div class="admin-actions">
                                <form method="POST" action="agenda-profissional.php" class="admin-inline-form">
                                    <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="acao" value="cancelar">
                                    <input type="hidden" name="agendamento_id" value="<?= (int) $item['id'] ?>">
                                    <input type="hidden" name="profissional_id" value="<?= (int) $profissionalSelecionado['id'] ?>">
                                    <input type="hidden" name="data" value="<?= admin_e($data) ?>">
                                    <input type="hidden" name="status" value="<?= admin_e($status) ?>">
                                    <button class="admin-button secondary" type="submit" aria-label="Cancelar agendamento de <?= admin_e($item['cliente']) ?> às <?= admin_e($horario) ?>">Cancelar</button>
                                </form>
                                <?php if ($podeConcluir): ?>
                                    <form method="POST" action="agenda-profissional.php" class="admin-inline-form">
                                        <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                                        <input type="hidden" name="acao" value="concluir">
                                        <input type="hidden" name="agendamento_id" value="<?= (int) $item['id'] ?>">
                                        <input type="hidden" name="profissional_id" value="<?= (int) $profissionalSelecionado['id'] ?>">
                                        <input type="hidden" name="data" value="<?= admin_e($data) ?>">
                                        <input type="hidden" name="status" value="<?= admin_e($status) ?>">
                                        <button class="admin-button" type="submit" aria-label="Concluir agendamento de <?= admin_e($item['cliente']) ?> às <?= admin_e($horario) ?>">Concluir</button>
                                    </form>
                                <?php endif; ?>
                            </div>
                        <?php else: ?>
                            —
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$agendamentos): ?><tr><td class="admin-empty" colspan="5">Nenhum agendamento encontrado para os filtros selecionados.</td></tr><?php endif; ?>
            </tbody>
        </table></div>
    </section>
<?php endif; ?>
<?php admin_render_footer(); ?>
