<?php

session_start();

if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['tipo'] ?? '') !== 'cliente') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../backend/models/agendamento.php';

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

function formatarDataAgendamento(string $data): string
{
    $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
    return $dt ? $dt->format('d/m/Y') : $data;
}

function formatarDataLongaAgendamento(string $data): string
{
    $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
    if (!$dt) {
        return $data;
    }

    $dias = ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'];
    $meses = [
        1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
        'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro',
    ];

    return sprintf(
        '%s, %s de %s',
        $dias[(int) $dt->format('w')],
        $dt->format('d'),
        $meses[(int) $dt->format('n')]
    );
}

function formatarHoraAgendamento(string $hora): string
{
    return substr($hora, 0, 5);
}

function rotuloStatusAgendamento(string $status): string
{
    $rotulos = [
        'confirmado' => 'Confirmado',
        'concluido' => 'Concluído',
        'cancelado' => 'Cancelado',
    ];

    return $rotulos[$status] ?? ucfirst($status);
}

function classeStatusAgendamento(string $status): string
{
    return in_array($status, ['confirmado', 'concluido', 'cancelado'], true)
        ? $status
        : 'pendente';
}

function descreverAgendamento(array $agendamento): string
{
    return sprintf(
        '%s em %s às %s',
        (string) ($agendamento['servico'] ?? 'serviço'),
        formatarDataAgendamento((string) ($agendamento['data_agendamento'] ?? '')),
        formatarHoraAgendamento((string) ($agendamento['hora_agendamento'] ?? ''))
    );
}

/**
 * Formulário de cancelamento usado no card do próximo agendamento e na tabela de futuros.
 * A confirmação é tratada por js/main.js a partir de data-confirmar.
 */
function renderizarCancelamento(array $agendamento, string $csrfToken): string
{
    $descricao = descreverAgendamento($agendamento);

    return '<form class="form-cancelar-agendamento" method="POST" action="meusAgendamentos.php"'
        . ' data-confirmar="' . escapar('Cancelar o agendamento de ' . $descricao . '?') . '">'
        . '<input type="hidden" name="csrf_token" value="' . escapar($csrfToken) . '">'
        . '<input type="hidden" name="acao" value="cancelar">'
        . '<input type="hidden" name="agendamento_id" value="' . (int) ($agendamento['id'] ?? 0) . '">'
        . '<button class="btn-cancelar" type="submit"'
        . ' aria-label="' . escapar('Cancelar agendamento de ' . $descricao) . '"'
        . ' title="Cancelar agendamento">'
        . '<svg class="icone-cancelar" width="20" height="20" viewBox="0 0 24 24" fill="none"'
        . ' stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"'
        . ' aria-hidden="true" focusable="false">'
        . '<path d="M3 6h18"/><path d="M8 6V4h8v2"/><path d="M19 6l-1 14H6L5 6"/>'
        . '<path d="M10 11v6"/><path d="M14 11v6"/>'
        . '</svg>'
        . '</button>'
        . '</form>';
}

$usuario = $_SESSION['usuario'];
$idUsuario = (int) ($usuario['id'] ?? 0);
$nome = (string) ($usuario['nome'] ?? 'Cliente');
$inicial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($nome, 0, 1));

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$agendamentoModel = new Agendamento();
$mensagemErro = '';
$mensagemSucesso = '';
$proximos = [];
$historico = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $acao = (string) ($_POST['acao'] ?? '');
    $agendamentoId = filter_input(INPUT_POST, 'agendamento_id', FILTER_VALIDATE_INT);

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $mensagemErro = 'Solicitação inválida. Atualize a página e tente novamente.';
    } elseif ($acao !== 'cancelar') {
        $mensagemErro = 'Ação não reconhecida. Atualize a página e tente novamente.';
    } elseif (!$agendamentoId || $agendamentoId < 1) {
        $mensagemErro = 'Agendamento inválido.';
    } elseif ($agendamentoModel->cancelar($agendamentoId, $idUsuario)) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        $_SESSION['agendamentos_flash'] = 'Agendamento cancelado com sucesso.';
        header('Location: meusAgendamentos.php');
        exit;
    } else {
        $mensagemErro = 'Não foi possível cancelar este agendamento. Ele pode já ter passado ou ter sido atualizado.';
    }
}

if (isset($_SESSION['agendamentos_flash'])) {
    $mensagemSucesso = (string) $_SESSION['agendamentos_flash'];
    unset($_SESSION['agendamentos_flash']);
}

try {
    $proximos = $agendamentoModel->listarProximos($idUsuario);
    $historico = $agendamentoModel->listarHistorico($idUsuario);
} catch (PDOException $e) {
    error_log('Erro ao carregar agendamentos do cliente: ' . $e->getMessage());
    $mensagemErro = 'Não foi possível carregar seus agendamentos no momento. Tente novamente mais tarde.';
}

$proximo = $proximos[0] ?? null;
$outrosProximos = array_slice($proximos, 1);

?>
<!DOCTYPE html>
<html lang="pt-BR" data-sessao-real="cliente">
<head>
  <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Meus Agendamentos | Estilo Barbearia</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/meusAgendamentos.css">
    <link rel="stylesheet" href="../css/navegacao.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>

<body>

<div class="dashboard">

  <script>EstiloNavegacao.menuConta('agendamentos')</script>

  <main class="main-content">

    <header class="topbar">
      <span class="breadcrumb">[ SUA CONTA ]</span>
      <div class="user">
        <div class="avatar-small" aria-hidden="true"><?= escapar($inicial) ?></div>
        <span><?= escapar($nome) ?></span>
      </div>
    </header>

    <section class="page-heading">
      <h1>Meus agendamentos</h1>
      <p>Seu próximo encontro com o estilo e os atendimentos que já fizeram parte da sua rotina.</p>
    </section>

    <?php if ($mensagemSucesso !== ''): ?>
      <div class="alert alert-sucesso" role="status"><?= escapar($mensagemSucesso) ?></div>
    <?php endif; ?>

    <?php if ($mensagemErro !== ''): ?>
      <div class="alert" role="alert"><?= escapar($mensagemErro) ?></div>
    <?php endif; ?>

    <div class="summary">
      <p>
        <?php if ($proximo): ?>
          Seu próximo agendamento é em
          <?= escapar(formatarDataAgendamento((string) $proximo['data_agendamento'])) ?>
          às <?= escapar(formatarHoraAgendamento((string) $proximo['hora_agendamento'])) ?>.
        <?php else: ?>
          Nenhum agendamento futuro no momento.
        <?php endif; ?>
      </p>
      <a class="btn-outline" href="escolha-serviço.php">Novo agendamento</a>
    </div>

    <?php if ($proximo): ?>
      <section class="panel" aria-labelledby="proximo-titulo">
        <h2 id="proximo-titulo">Próximo agendamento</h2>

        <?php
          $dataProximo = DateTimeImmutable::createFromFormat('!Y-m-d', (string) $proximo['data_agendamento']);
          $mesesCurtos = ['JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ'];
          $diasCurtos = ['DOM', 'SEG', 'TER', 'QUA', 'QUI', 'SEX', 'SÁB'];
        ?>

        <div class="appointment-card">
          <div class="date-box">
            <?php if ($dataProximo): ?>
              <span class="month"><?= escapar($mesesCurtos[(int) $dataProximo->format('n') - 1]) ?></span>
              <span class="day"><?= escapar($dataProximo->format('d')) ?></span>
              <span class="weekday"><?= escapar($diasCurtos[(int) $dataProximo->format('w')]) ?></span>
            <?php else: ?>
              <span class="day">--</span>
            <?php endif; ?>
          </div>

          <div class="appointment-details">
            <span class="label">
              <?= escapar(formatarDataLongaAgendamento((string) $proximo['data_agendamento'])) ?>
              · <?= escapar(formatarHoraAgendamento((string) $proximo['hora_agendamento'])) ?>
            </span>
            <h2><?= escapar((string) $proximo['servico']) ?></h2>
            <p>
              com <?= escapar((string) $proximo['profissional']) ?>
              · <?= (int) $proximo['duracao_minutos'] ?> min
              · R$ <?= number_format((float) $proximo['preco'], 2, ',', '.') ?>
            </p>
            <span class="status-pill status-<?= escapar(classeStatusAgendamento((string) $proximo['status'])) ?>">
              <?= escapar(rotuloStatusAgendamento((string) $proximo['status'])) ?>
            </span>
          </div>

          <div class="appointment-actions">
            <?= renderizarCancelamento($proximo, (string) $_SESSION['csrf_token']) ?>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <?php if ($outrosProximos): ?>
      <section class="panel" aria-labelledby="proximos-titulo">
        <h2 id="proximos-titulo">Outros agendamentos futuros</h2>

        <div class="table-scroll">
          <table class="history-table history-table--acoes">
            <thead>
              <tr>
                <th scope="col">DATA</th>
                <th scope="col">SERVIÇO</th>
                <th scope="col">PROFISSIONAL</th>
                <th scope="col">STATUS</th>
                <th scope="col">AÇÕES</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($outrosProximos as $agendamento): ?>
                <tr>
                  <td class="date">
                    <?= escapar(formatarDataAgendamento((string) $agendamento['data_agendamento'])) ?>
                    <span class="muted"><?= escapar(formatarHoraAgendamento((string) $agendamento['hora_agendamento'])) ?></span>
                  </td>
                  <td><?= escapar((string) $agendamento['servico']) ?></td>
                  <td class="muted"><?= escapar((string) $agendamento['profissional']) ?></td>
                  <td>
                    <span class="status-pill status-<?= escapar(classeStatusAgendamento((string) $agendamento['status'])) ?>">
                      <?= escapar(rotuloStatusAgendamento((string) $agendamento['status'])) ?>
                    </span>
                  </td>
                  <td class="acoes">
                    <?= renderizarCancelamento($agendamento, (string) $_SESSION['csrf_token']) ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </section>
    <?php endif; ?>

    <section class="panel history" aria-labelledby="historico-titulo">
      <h2 id="historico-titulo">Histórico de atendimentos</h2>

      <div class="table-scroll">
        <table class="history-table">
          <thead>
            <tr>
              <th scope="col">DATA</th>
              <th scope="col">SERVIÇO</th>
              <th scope="col">PROFISSIONAL</th>
              <th scope="col">STATUS</th>
            </tr>
          </thead>
          <tbody>
            <?php if ($historico): ?>
              <?php foreach ($historico as $agendamento): ?>
                <tr>
                  <td class="date">
                    <?= escapar(formatarDataAgendamento((string) $agendamento['data_agendamento'])) ?>
                    <span class="muted"><?= escapar(formatarHoraAgendamento((string) $agendamento['hora_agendamento'])) ?></span>
                  </td>
                  <td><?= escapar((string) $agendamento['servico']) ?></td>
                  <td class="muted"><?= escapar((string) $agendamento['profissional']) ?></td>
                  <td>
                    <span class="status-pill status-<?= escapar(classeStatusAgendamento((string) $agendamento['status'])) ?>">
                      <?= escapar(rotuloStatusAgendamento((string) $agendamento['status'])) ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr>
                <td colspan="4" class="vazio">Nenhum atendimento realizado ainda.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </section>

  </main>
</div>

  <script src="../js/main.js" defer></script>
</body>
</html>
