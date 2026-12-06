<?php
session_start();

if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['tipo'] ?? '') !== 'cliente') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../backend/models/agendamento.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

function formatarDataHoraAgendamento(string $data, string $hora): string
{
    $horaLimpa = substr($hora, 0, 5);
    $dt = DateTimeImmutable::createFromFormat('Y-m-d H:i', "$data $horaLimpa");
    if (!$dt) {
        return trim("$data $horaLimpa");
    }

    $dias = ['Domingo', 'Segunda-feira', 'Terça-feira', 'Quarta-feira', 'Quinta-feira', 'Sexta-feira', 'Sábado'];
    $meses = [
        1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
        'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro',
    ];

    return sprintf(
        '%s, %s de %s às %s',
        $dias[(int) $dt->format('w')],
        $dt->format('d'),
        $meses[(int) $dt->format('n')],
        $dt->format('H:i')
    );
}

$agendamentoModel = new Agendamento();
$mensagemErro = '';
$agendamentoId = null;
$servico = false;
$profissional = false;
$data = '';
$hora = '';
$dadosValidos = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirmar'])) {
    $token = $_POST['csrf_token'] ?? '';
    $rascunho = $_SESSION['agendamento'] ?? [];

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $mensagemErro = 'Solicitação inválida. Atualize a página e tente novamente.';
    } elseif (empty($rascunho['servico_id']) || empty($rascunho['profissional_id']) || empty($rascunho['data']) || empty($rascunho['hora'])) {
        $mensagemErro = 'Dados do agendamento incompletos. Selecione todas as etapas novamente.';
    } else {
        try {
            $usuarioId = (isset($_SESSION['usuario']['id']) && ($_SESSION['usuario']['tipo'] ?? '') === 'cliente')
                ? (int) $_SESSION['usuario']['id']
                : $agendamentoModel->obterUsuarioVisitante();

            $agendamentoId = $agendamentoModel->criar(
                $usuarioId,
                (int) $rascunho['servico_id'],
                (int) $rascunho['profissional_id'],
                (string) $rascunho['data'],
                (string) $rascunho['hora']
            );
            $_SESSION['agendamento_id'] = $agendamentoId;
            unset($_SESSION['agendamento']);
            header('Location: Finalização-de-agendamento.php');
            exit;
        } catch (InvalidArgumentException | RuntimeException $e) {
            $mensagemErro = $e->getMessage();
        } catch (Throwable $e) {
            error_log('Erro ao concluir agendamento: ' . $e->getMessage());
            $mensagemErro = 'Não foi possível concluir o agendamento. Tente novamente.';
        }
    }
}

if (!empty($_SESSION['agendamento_id'])) {
    try {
        $registro = $agendamentoModel->buscarPorId((int) $_SESSION['agendamento_id']);
        if ($registro) {
            $agendamentoId = (int) $registro['id'];
            $servico = [
                'nome' => $registro['servico_nome'],
                'preco' => (float) $registro['servico_preco'],
                'duracao_minutos' => (int) $registro['duracao_minutos'],
            ];
            $profissional = [
                'nome' => $registro['profissional_nome'],
            ];
            $data = (string) $registro['data_agendamento'];
            $hora = substr((string) $registro['hora_agendamento'], 0, 5);
            $dadosValidos = true;
        } else {
            unset($_SESSION['agendamento_id']);
        }
    } catch (Throwable $e) {
        error_log('Erro ao carregar agendamento concluído: ' . $e->getMessage());
        $mensagemErro = 'Não foi possível carregar os dados do agendamento concluído.';
    }
}

if (!$agendamentoId) {
    $rascunho = $_SESSION['agendamento'] ?? [];
    $servicoId = (int) ($rascunho['servico_id'] ?? 0);
    $profissionalId = (int) ($rascunho['profissional_id'] ?? 0);
    $data = trim((string) ($rascunho['data'] ?? ''));
    $hora = trim((string) ($rascunho['hora'] ?? ''));

    if ($servicoId > 0 && $profissionalId > 0 && $data !== '' && $hora !== '') {
        try {
            $servico = $agendamentoModel->buscarServico($servicoId);
            $profissional = $servico
                ? $agendamentoModel->buscarProfissional($profissionalId, $servicoId)
                : false;
            $dadosValidos = (bool) ($servico && $profissional);
        } catch (Throwable $e) {
            error_log('Erro ao carregar prévia do agendamento: ' . $e->getMessage());
            $mensagemErro = 'Não foi possível carregar os dados selecionados.';
        }
    }
}

$clienteLogado = isset($_SESSION['usuario']) && ($_SESSION['usuario']['tipo'] ?? '') === 'cliente';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Finalização de Agendamento</title>
  
  <!-- Fontes do Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;700&family=Kadwa:wght@700&display=swap" rel="stylesheet">

  <style>
    /* 1. Variáveis de Cores e Temas */
    :root {
      --bg-color: #000000;
      --card-bg: #161616;
      --brand-primary: #E9C664;
      --brand-primary-light: rgba(233, 198, 100, 0.10);
      --text-secondary: #999999;
      --text-white: #FFFFFF;
      --button-bg: #131313;
      --button-border: rgba(255, 255, 255, 0.39);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: var(--bg-color);
      color: var(--text-white);
      font-family: 'Instrument Sans', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px;
      position: relative;
    }

    /* Botão de Voltar (Topo Superior Esquerdo) */
    .back-arrow-btn {
      position: absolute;
      top: 40px;
      left: 40px;
      background: transparent;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 8px;
      border-radius: 50%;
      transition: background-color 0.2s ease;
    }

    .back-arrow-btn:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }

    .back-arrow-btn svg {
      width: 32px;
      height: 32px;
      stroke: var(--text-white);
    }

    /* Container Principal */
    .page-container {
      width: 100%;
      max-width: 882px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 34px;
    }

    /* 2. Resumo da Seleção (Badges do Topo) */
    .selection-summary {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 16px;
      width: 100%;
    }

    .badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      gap: 12px;
      padding: 14px 28px;
      background-color: var(--brand-primary-light);
      border-radius: 100px;
      border: 1px solid var(--brand-primary);
      font-size: 14px;
      text-align: center;
    }

    .badge-label {
      color: var(--text-secondary);
      font-weight: 400;
    }

    .badge-value {
      color: var(--brand-primary);
      font-family: 'Kadwa', serif;
      font-size: 18px;
      font-weight: 700;
    }

    .badge-details {
      color: var(--brand-primary);
      font-weight: 400;
    }

    /* 3. Card Principal de Sucesso */
    .success-card {
      width: 100%;
      background-color: var(--card-bg);
      border-radius: 20px;
      padding: 60px 24px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 32px;
    }

    .success-title {
      text-align: center;
      color: var(--text-white);
      font-size: 32px;
      font-family: 'Kadwa', serif;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 4px;
      line-height: 1.3;
    }

    /* Ícone de Check */
    .check-icon {
      width: 48px;
      height: 48px;
      stroke: var(--text-white);
      stroke-width: 2.5;
    }

    /* Badge de Data/Hora */
    .date-badge {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      padding: 14px 24px;
      background-color: var(--brand-primary-light);
      border-radius: 100px;
      border: 1px solid var(--brand-primary);
      color: var(--brand-primary);
      font-family: 'Kadwa', serif;
      font-size: 16px;
      font-weight: 700;
      text-align: center;
    }

    .date-badge .icon-clock {
      width: 18px;
      height: 18px;
      stroke: var(--brand-primary);
      flex-shrink: 0;
    }

    /* Botão de Ação */
    .btn-primary {
      background-color: var(--button-bg);
      color: var(--brand-primary);
      font-family: 'Instrument Sans', sans-serif;
      font-size: 15px;
      font-weight: 700;
      text-transform: uppercase;
      padding: 16px 36px;
      border-radius: 12px;
      border: 1px solid var(--button-border);
      cursor: pointer;
      transition: all 0.2s ease;
      text-decoration: none;
      display: inline-block;
      text-align: center;
    }

    .btn-primary:hover {
      background-color: #222222;
      border-color: var(--brand-primary);
      transform: translateY(-2px);
    }

    /* Responsividade para Telas Maiores */
    @media (min-width: 768px) {
      .success-title {
        font-size: 44px;
      }

      .badge {
        font-size: 15px;
      }
    }
  </style>
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>
<body>

  <!-- Botão Voltar (Seta) -->
  <?php if ($agendamentoId): ?>
    <a class="back-arrow-btn" href="index.php" data-href-cliente="meuPerfil.php" aria-label="Voltar ao início">
  <?php elseif ($dadosValidos): ?>
    <a class="back-arrow-btn" href="escolha-horario.php" aria-label="Voltar">
  <?php else: ?>
    <a class="back-arrow-btn" href="escolha-serviço.php" aria-label="Voltar para escolha do serviço">
  <?php endif; ?>
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <line x1="19" y1="12" x2="5" y2="12"></line>
      <polyline points="12 19 5 12 12 5"></polyline>
    </svg>
  </a>

  <div class="page-container">
    
    <?php if ($mensagemErro !== ''): ?>
    <div style="background:rgba(255,0,0,0.15);border:1px solid #ff4d4d;color:#ff4d4d;padding:12px 16px;border-radius:8px;margin-bottom:16px;text-align:center;" role="alert">
        <?= escapar($mensagemErro) ?>
    </div>
    <?php endif; ?>

    <?php if ($agendamentoId && $dadosValidos): ?>
    <!-- Resumo do agendamento concluído -->
    <div class="selection-summary">
      <div class="badge">
        <span class="badge-label">Serviço</span>
        <span class="badge-value"><?= escapar((string) $servico['nome']) ?></span>
        <span class="badge-details">R$ <?= number_format((float) $servico['preco'], 2, ',', '.') ?> • <?= (int) $servico['duracao_minutos'] ?> min</span>
      </div>

      <div class="badge">
        <span class="badge-label">Profissional</span>
        <span class="badge-value"><?= escapar((string) $profissional['nome']) ?></span>
      </div>
    </div>

    <!-- Card de Confirmação -->
    <div class="success-card">
      <h1 class="success-title">Agendamento<br>concluído</h1>

      <!-- Ícone de Confirmação (Check) -->
      <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="20 6 9 17 4 12"></polyline>
      </svg>

      <!-- Data e Hora -->
      <div class="date-badge">
        <svg class="icon-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <polyline points="12 6 12 12 16 14"></polyline>
        </svg>
        <span><?= escapar(formatarDataHoraAgendamento($data, $hora)) ?></span>
      </div>

      <!-- Botão para Voltar -->
      <?php if ($clienteLogado): ?>
        <a class="btn-primary" href="meusAgendamentos.php">
          Ver meus agendamentos
        </a>
      <?php else: ?>
        <a class="btn-primary" href="index.php" data-href-cliente="meusAgendamentos.php">
          Voltar à página inicial
        </a>
      <?php endif; ?>
    </div>
    <?php elseif ($dadosValidos): ?>
    <!-- Resumo antes de confirmar -->
    <div class="selection-summary">
      <div class="badge">
        <span class="badge-label">Serviço selecionado</span>
        <span class="badge-value"><?= escapar((string) $servico['nome']) ?></span>
        <span class="badge-details">R$ <?= number_format((float) $servico['preco'], 2, ',', '.') ?> • <?= (int) $servico['duracao_minutos'] ?> min</span>
      </div>

      <div class="badge">
        <span class="badge-label">Profissional selecionado</span>
        <span class="badge-value"><?= escapar((string) $profissional['nome']) ?></span>
      </div>
    </div>

    <!-- Card de Confirmação -->
    <div class="success-card">
      <h1 class="success-title">Confirmar<br>agendamento</h1>

      <!-- Ícone de Confirmação (Check) -->
      <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="20 6 9 17 4 12"></polyline>
      </svg>

      <!-- Data e Hora -->
      <div class="date-badge">
        <svg class="icon-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <polyline points="12 6 12 12 16 14"></polyline>
        </svg>
        <span><?= escapar(formatarDataHoraAgendamento($data, $hora)) ?></span>
      </div>

      <!-- Botão para Confirmar -->
      <form method="post" action="Finalização-de-agendamento.php" style="margin:0;">
        <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
        <button class="btn-primary" type="submit" name="confirmar" value="1">Confirmar Agendamento</button>
      </form>
    </div>
    <?php else: ?>
    <!-- Estado sem seleção -->
    <div class="success-card">
      <h1 class="success-title">Nenhum agendamento<br>selecionado</h1>
      <p style="color:var(--text-secondary);text-align:center;max-width:440px;">
        Escolha o serviço, profissional, data e horário antes de finalizar o seu agendamento.
      </p>
      <a class="btn-primary" href="escolha-serviço.php">
        Iniciar agendamento
      </a>
    </div>
    <?php endif; ?>

  </div>

</body>
</html>
