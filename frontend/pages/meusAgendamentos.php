<?php
session_start();
require_once __DIR__ . '/../../backend/services/auth_guard.php';
if (!verificarContaSessao('cliente')) {
    header('Location: login.php');
    exit;
}
require_once __DIR__ . '/../../backend/models/agendamento.php';
require_once __DIR__ . '/../../frontend/includes/navigation/client_navigation.php';
$model = new Agendamento();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}
$mensagem = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $mensagem = 'Solicitação inválida.';
    } elseif (($_POST['acao'] ?? '') === 'cancelar') {
        try {
            $mensagem = $model->cancelar((int) ($_POST['id'] ?? 0), (int) $_SESSION['usuario']['id'])
                ? 'Agendamento cancelado com sucesso.'
                : 'Não foi possível cancelar este agendamento.';
        } catch (PDOException $e) {
            // Não expor detalhes internos do banco ao usuário.
            $mensagem = 'Não foi possível cancelar este agendamento. Tente novamente.';
        } catch (DomainException | InvalidArgumentException $e) {
            $mensagem = $e->getMessage();
        }
    } elseif (($_POST['acao'] ?? '') === 'reagendar') {
        try {
            $mensagem = $model->reagendar(
                (int) ($_POST['id'] ?? 0),
                (int) $_SESSION['usuario']['id'],
                trim((string) ($_POST['nova_data'] ?? '')),
                trim((string) ($_POST['nova_hora'] ?? ''))
            ) ? 'Agendamento reagendado com sucesso.' : 'Não foi possível reagendar este agendamento.';
        } catch (PDOException $e) {
            // Não expor detalhes internos do banco ao usuário.
            $mensagem = 'Não foi possível reagendar este agendamento. Tente novamente.';
        } catch (DomainException | InvalidArgumentException | RuntimeException $e) {
            $mensagem = $e->getMessage();
        }
    }
}
$agendamentos = $model->listarUsuario((int) $_SESSION['usuario']['id']);
$nome = (string) ($_SESSION['usuario']['nome'] ?? 'Cliente');
$inicial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($nome, 0, 1));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Meus Agendamentos | Estilo Barbearia</title>
<link rel="stylesheet" href="../css/meusAgendamentos.css">
<link rel="stylesheet" href="../css/navigation.css">
<link rel="stylesheet" href="../css/site-responsive.css">
</head>
<body>
<div class="dashboard">
<?php renderClientNavigation('agendamentos', (string) $_SESSION['usuario']['nome']); ?>
<main class="content">
<header class="topbar"><span class="breadcrumb">[ SUA CONTA ]</span><div class="user"><div class="avatar"><?= escapar($inicial) ?></div><span><?= escapar($nome) ?></span></div></header>
<section class="page-heading"><h1>Meus agendamentos</h1><p>Seu próximo encontro com o estilo e os atendimentos realizados.</p></section>
<?php if ($mensagem): ?><div class="feedback-message" role="status"><?= escapar($mensagem) ?></div><?php endif; ?>
<div class="main-grid"><section class="next-appointment"><div class="appointment-header"><span>Agendamentos da sua conta</span><a class="new-appointment" href="agendamento.php">Novo agendamento</a></div>
<?php
$proximos = array_values(array_filter($agendamentos, fn($a) => $a['status'] === 'confirmado' && strtotime($a['data_agendamento'].' '.$a['hora_agendamento']) >= time()));
if (!$proximos): ?>
<p class="empty-state">Você não possui próximos agendamentos.</p>
<?php else: foreach ($proximos as $a): $data = new DateTimeImmutable($a['data_agendamento'].' '.$a['hora_agendamento']); ?>
<div class="appointment-card"><div class="date"><span class="month"><?= strtoupper($data->format('M')) ?></span><span class="day"><?= $data->format('d') ?></span><span class="weekday"><?= strtoupper($data->format('l')) ?></span></div><div class="details"><span class="title">PRÓXIMO AGENDAMENTO</span><h2><?= escapar($data->format('d/m/Y')) ?> · <?= escapar(substr($a['hora_agendamento'],0,5)) ?></h2><p><?= escapar($a['servico']) ?> · <?= escapar($a['profissional']) ?></p></div></div>
<div class="actions">
<form method="POST" onsubmit="return confirm('Deseja cancelar este agendamento?')"><input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>"><input type="hidden" name="acao" value="cancelar"><input type="hidden" name="id" value="<?= (int) $a['id'] ?>"><button class="cancel-button" type="submit">Cancelar</button></form>
<form method="POST" class="reschedule-form"><input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>"><input type="hidden" name="acao" value="reagendar"><input type="hidden" name="id" value="<?= (int) $a['id'] ?>"><input type="date" name="nova_data" required min="<?= (new DateTimeImmutable())->format('Y-m-d') ?>"><input type="time" name="nova_hora" required step="1800"><button type="submit">Reagendar</button></form>
</div>
<?php endforeach; endif; ?>
</section><section class="history"><h2>Histórico de atendimentos</h2><div class="history-header"><span>DATA</span><span>SERVIÇO</span><span>PROFISSIONAL</span><span>STATUS</span></div>
<?php foreach ($agendamentos as $a): $data = new DateTimeImmutable($a['data_agendamento'].' '.$a['hora_agendamento']); ?>
<div class="history-item"><span><?= $data->format('d/m/Y') ?></span><span><?= escapar($a['servico']) ?></span><span><?= escapar($a['profissional']) ?></span><span><?= escapar(ucfirst($a['status'])) ?></span></div>
<?php endforeach; if (!$agendamentos): ?><p class="empty-state">Nenhum agendamento encontrado.</p><?php endif; ?>
</section></div></main></div>
</body></html>
