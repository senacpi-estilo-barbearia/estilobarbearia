<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/services/event_dispatcher.php';

$model = new Agendamento();
$hoje = new DateTimeImmutable('today');
$data = trim((string) ($_GET['data'] ?? $hoje->format('Y-m-d')));
$dataValida = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
$erro = '';
if (!$dataValida || $dataValida->format('Y-m-d') !== $data) {
    $data = $hoje->format('Y-m-d');
    $erro = 'A data selecionada é inválida.';
}

$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $agendamentoId = filter_input(INPUT_POST, 'agendamento_id', FILTER_VALIDATE_INT);
    if (!barbeiro_csrf_valido()) {
        $mensagem = 'Solicitação inválida. Atualize a página e tente novamente.';
    } elseif (!$agendamentoId || $agendamentoId < 1) {
        $mensagem = 'Agendamento inválido.';
    } elseif ($model->cancelarPorProfissional($agendamentoId, $barbeiroId)) {
        try {
            (new EventDispatcher())->processarPorAgregado('agendamento', $agendamentoId);
        } catch (Throwable $e) {
            error_log('Falha ao processar eventos do agendamento ' . $agendamentoId . ': ' . $e->getMessage());
        }
        $_SESSION['barbeiro_flash'] = 'Horário cancelado.';
        $dataPost = trim((string) ($_POST['data'] ?? $data));
        header('Location: agenda.php?data=' . rawurlencode($dataPost));
        exit;
    } else {
        $mensagem = 'Não foi possível cancelar este horário. Ele pode já ter sido atualizado.';
    }
}

if (isset($_SESSION['barbeiro_flash'])) {
    $mensagem = (string) $_SESSION['barbeiro_flash'];
    unset($_SESSION['barbeiro_flash']);
}

$agendamentos = $model->listarPorProfissionalEData($barbeiroId, $data);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Minha agenda | Estilo Barbearia</title>
    <link rel="stylesheet" href="../../css/barbeiro-agenda.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
</head>
<body class="barbeiro-app">
    <header class="barbeiro-header">
        <a class="barbeiro-marca" href="agenda.php"><strong>ESTILO BARBEARIA</strong><span>AGENDA PROFISSIONAL</span></a>
        <div class="barbeiro-conta"><span><?= barbeiro_e($barbeiroNome) ?></span><a href="../logout.php">Sair</a></div>
    </header>
    <main class="barbeiro-main">
        <div class="barbeiro-titulo"><div><p class="barbeiro-label">AGENDA</p><h1>Meus horários</h1><p>Consulte os atendimentos marcados com você.</p></div></div>
        <?php if ($mensagem !== ''): ?><p class="barbeiro-alerta" role="status"><?= barbeiro_e($mensagem) ?></p><?php endif; ?>
        <?php if ($erro !== ''): ?><p class="barbeiro-alerta erro" role="alert"><?= barbeiro_e($erro) ?></p><?php endif; ?>
        <section class="barbeiro-card" aria-labelledby="data-titulo">
            <form class="barbeiro-filtro" method="GET" action="agenda.php">
                <label id="data-titulo" for="data">Data dos agendamentos</label>
                <input id="data" name="data" type="date" value="<?= barbeiro_e($data) ?>">
                <button type="submit">Ver agenda</button>
            </form>
            <p class="barbeiro-data"><?= barbeiro_e($dataValida && $dataValida->format('Y-m-d') === $data ? $dataValida->format('d/m/Y') : $hoje->format('d/m/Y')) ?> · <?= count($agendamentos) ?> horário(s) marcado(s)</p>
            <?php if ($agendamentos): ?>
                <ul class="barbeiro-lista">
                    <?php foreach ($agendamentos as $agendamento): ?>
                        <li class="barbeiro-horario">
                            <time datetime="<?= barbeiro_e($data . 'T' . substr((string) $agendamento['hora_agendamento'], 0, 5)) ?>"><?= barbeiro_e(substr((string) $agendamento['hora_agendamento'], 0, 5)) ?></time>
                            <div class="barbeiro-detalhes"><strong><?= barbeiro_e($agendamento['cliente']) ?></strong><span><?= barbeiro_e($agendamento['servico']) ?> · <?= (int) $agendamento['duracao_minutos'] ?> min</span></div>
                            <form method="POST" action="agenda.php?data=<?= rawurlencode($data) ?>">
                                <input type="hidden" name="csrf_token" value="<?= barbeiro_e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="agendamento_id" value="<?= (int) $agendamento['id'] ?>">
                                <input type="hidden" name="data" value="<?= barbeiro_e($data) ?>">
                                <button class="barbeiro-cancelar" type="submit">Cancelar horário</button>
                            </form>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p class="barbeiro-vazio">Não há horários confirmados para esta data.</p>
            <?php endif; ?>
        </section>
    </main>
</body>
</html>
