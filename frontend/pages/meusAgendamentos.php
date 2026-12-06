<?php

session_start();

require_once __DIR__ . '/../../backend/models/agendamento.php';
require_once __DIR__ . '/../../backend/services/event_dispatcher.php';
require_once __DIR__ . '/../../backend/services/formato_data.php';

if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}
if (($_SESSION['usuario']['tipo'] ?? '') !== 'cliente') {
    header('Location: admin/index.php');
    exit;
}

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

function rotuloStatus(string $status): string
{
    return match ($status) {
        'confirmado' => 'Confirmado',
        'concluido' => 'Concluído',
        'cancelado' => 'Cancelado',
        default => $status,
    };
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$model = new Agendamento();
$idUsuario = (int) $_SESSION['usuario']['id'];
$nomeUsuario = (string) ($_SESSION['usuario']['nome'] ?? 'Cliente');
$inicialUsuario = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($nomeUsuario, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($nomeUsuario, 0, 1));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $_SESSION['agendamento_flash'] = ['tipo' => 'erro', 'texto' => 'Solicitação inválida. Atualize a página.'];
    } elseif (($_POST['acao'] ?? '') === 'cancelar') {
        $agendamentoId = filter_input(INPUT_POST, 'agendamento_id', FILTER_VALIDATE_INT);
        if (!$agendamentoId || $agendamentoId < 1) {
            $_SESSION['agendamento_flash'] = ['tipo' => 'erro', 'texto' => 'Agendamento inválido.'];
        } else {
            try {
                if ($model->cancelar($agendamentoId, $idUsuario)) {
                    try {
                        (new EventDispatcher())->processarPorAgregado('agendamento', $agendamentoId);
                    } catch (Throwable $e) {
                        error_log('Falha ao processar eventos do agendamento ' . $agendamentoId . ': ' . $e->getMessage());
                    }
                    $_SESSION['agendamento_flash'] = ['tipo' => 'sucesso', 'texto' => 'Agendamento cancelado.'];
                } else {
                    $_SESSION['agendamento_flash'] = ['tipo' => 'erro', 'texto' => 'Este agendamento não está mais confirmado.'];
                }
            } catch (Throwable $e) {
                error_log('Falha ao cancelar agendamento ' . $agendamentoId . ': ' . $e->getMessage());
                $_SESSION['agendamento_flash'] = ['tipo' => 'erro', 'texto' => 'Não foi possível cancelar o agendamento. Tente novamente.'];
            }
        }
    }
    header('Location: meusAgendamentos.php');
    exit;
}

$flash = $_SESSION['agendamento_flash'] ?? null;
unset($_SESSION['agendamento_flash']);

$agendamentos = $model->listarUsuario($idUsuario);
$agora = new DateTimeImmutable();
$proximos = [];
$historico = [];

foreach ($agendamentos as $agendamento) {
    $inicio = DateTimeImmutable::createFromFormat(
        '!Y-m-d H:i',
        $agendamento['data_agendamento'] . ' ' . FormatoData::hora((string) $agendamento['hora_agendamento'])
    );
    $futuro = $agendamento['status'] === 'confirmado' && $inicio && $inicio >= $agora;
    if ($futuro) {
        $proximos[] = $agendamento;
    } else {
        $historico[] = $agendamento;
    }
}

usort($proximos, static function (array $a, array $b): int {
    return strcmp(
        $a['data_agendamento'] . $a['hora_agendamento'],
        $b['data_agendamento'] . $b['hora_agendamento']
    );
});

$proximo = $proximos[0] ?? null;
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
        <div class="avatar-small" aria-hidden="true"><?= escapar($inicialUsuario) ?></div>
        <span><?= escapar($nomeUsuario) ?></span>
      </div>
    </header>

    <section class="page-heading">
      <h1>Meus agendamentos</h1>
      <p>Seu próximo encontro com o estilo e os atendimentos que já fizeram parte da sua rotina.</p>
    </section>

    <?php if ($flash): ?>
      <div class="flash flash--<?= $flash['tipo'] === 'sucesso' ? 'sucesso' : 'erro' ?>" role="status">
        <?= escapar((string) $flash['texto']) ?>
      </div>
    <?php endif; ?>

    <div class="summary">
      <p>
        <?php if ($proximos): ?>
          Você tem <?= count($proximos) ?> agendamento<?= count($proximos) === 1 ? '' : 's' ?> futuro<?= count($proximos) === 1 ? '' : 's' ?>.
        <?php else: ?>
          Nenhum agendamento futuro no momento.
        <?php endif; ?>
      </p>
      <a class="btn-outline" href="agendamento.php">Novo agendamento</a>
    </div>

    <?php if ($proximo): ?>
      <section class="panel" aria-labelledby="proximo-titulo">
        <h2 id="proximo-titulo">Próximo agendamento</h2>

        <div class="appointment-card">
          <div class="date-box" aria-hidden="true">
            <span class="month"><?= escapar(FormatoData::mesAbreviado((string) $proximo['data_agendamento'])) ?></span>
            <span class="day"><?= escapar(FormatoData::dia((string) $proximo['data_agendamento'])) ?></span>
            <span class="weekday"><?= escapar(FormatoData::diaSemana((string) $proximo['data_agendamento'])) ?></span>
          </div>

          <div class="appointment-details">
            <span class="label">
              <?= escapar(FormatoData::hora((string) $proximo['hora_agendamento'])) ?>
              · <?= (int) $proximo['duracao_minutos'] ?> MIN
            </span>
            <h2><?= escapar((string) $proximo['servico']) ?></h2>
            <p>com <?= escapar((string) $proximo['profissional']) ?> · <?= escapar(FormatoData::dataBr((string) $proximo['data_agendamento'])) ?></p>
          </div>

          <div class="appointment-actions">
            <form method="post" action="meusAgendamentos.php">
              <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
              <input type="hidden" name="acao" value="cancelar">
              <input type="hidden" name="agendamento_id" value="<?= (int) $proximo['id'] ?>">
              <button type="submit" class="btn-secondary">Cancelar</button>
            </form>
            <a class="btn-gold" href="agendamento.php">Novo agendamento</a>
          </div>
        </div>
      </section>
    <?php endif; ?>

    <?php if (count($proximos) > 1): ?>
      <section class="panel" aria-labelledby="outros-titulo">
        <h2 id="outros-titulo">Outros agendamentos futuros</h2>

        <div class="table-scroll">
          <table class="history-table">
            <thead>
              <tr>
                <th scope="col">DATA</th>
                <th scope="col">SERVIÇO</th>
                <th scope="col">PROFISSIONAL</th>
                <th scope="col">AÇÃO</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (array_slice($proximos, 1) as $agendamento): ?>
                <tr>
                  <td class="date">
                    <?= escapar(FormatoData::dataCurta((string) $agendamento['data_agendamento'])) ?>
                    <span class="muted"><?= escapar(FormatoData::hora((string) $agendamento['hora_agendamento'])) ?></span>
                  </td>
                  <td><?= escapar((string) $agendamento['servico']) ?></td>
                  <td class="muted"><?= escapar((string) $agendamento['profissional']) ?></td>
                  <td>
                    <form method="post" action="meusAgendamentos.php">
                      <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
                      <input type="hidden" name="acao" value="cancelar">
                      <input type="hidden" name="agendamento_id" value="<?= (int) $agendamento['id'] ?>">
                      <button type="submit" class="btn-secondary">Cancelar</button>
                    </form>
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
              <th scope="col">SITUAÇÃO</th>
            </tr>
          </thead>
          <tbody>
            <?php if (!$historico): ?>
              <tr>
                <td colspan="4" class="vazio">Nenhum atendimento realizado ainda.</td>
              </tr>
            <?php else: ?>
              <?php foreach ($historico as $agendamento): ?>
                <tr>
                  <td class="date">
                    <?= escapar(FormatoData::dataCurta((string) $agendamento['data_agendamento'])) ?>
                    <span class="muted"><?= escapar(substr((string) $agendamento['data_agendamento'], 0, 4)) ?></span>
                  </td>
                  <td><?= escapar((string) $agendamento['servico']) ?></td>
                  <td class="muted"><?= escapar((string) $agendamento['profissional']) ?></td>
                  <td>
                    <span class="status status--<?= escapar((string) $agendamento['status']) ?>">
                      <?= escapar(rotuloStatus((string) $agendamento['status'])) ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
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
