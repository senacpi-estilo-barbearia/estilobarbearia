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

$servicoId = (int) ($_SESSION['agendamento']['servico_id'] ?? 0);
$profissionalId = (int) ($_SESSION['agendamento']['profissional_id'] ?? 0);
if ($servicoId <= 0) {
    header('Location: escolha-serviço.php');
    exit;
}
if ($profissionalId <= 0) {
    header('Location: escolha-profissional.php');
    exit;
}

$agendamentoModel = new Agendamento();
$mensagemErro = '';
$servico = false;
$profissional = false;

try {
    $servico = $agendamentoModel->buscarServico($servicoId);
    if (!$servico) {
        header('Location: escolha-serviço.php');
        exit;
    }
    $profissional = $agendamentoModel->buscarProfissional($profissionalId, $servicoId);
    if (!$profissional) {
        header('Location: escolha-profissional.php');
        exit;
    }
} catch (PDOException $e) {
    error_log('Erro ao carregar resumo do agendamento: ' . $e->getMessage());
    $mensagemErro = 'Não foi possível carregar os dados do agendamento.';
}

$hojeObj = new DateTimeImmutable('today');
$hoje = $hojeObj->format('Y-m-d');
$mesMinimo = $hojeObj->format('Y-m');
$mesMaximo = $hojeObj->modify('+3 months')->format('Y-m');

$mesParam = trim((string) ($_GET['mes'] ?? ''));
if ($mesParam === '' && !empty($_SESSION['agendamento']['data'])) {
    $dtSessao = DateTimeImmutable::createFromFormat('Y-m-d', (string) $_SESSION['agendamento']['data']);
    if ($dtSessao) {
        $mesParam = $dtSessao->format('Y-m');
    }
}
$mesBase = DateTimeImmutable::createFromFormat('Y-m-d', ($mesParam !== '' ? $mesParam : $mesMinimo) . '-01');
if (!$mesBase || $mesBase->format('Y-m') < $mesMinimo) {
    $mesBase = DateTimeImmutable::createFromFormat('Y-m-d', $mesMinimo . '-01');
} elseif ($mesBase->format('Y-m') > $mesMaximo) {
    $mesBase = DateTimeImmutable::createFromFormat('Y-m-d', $mesMaximo . '-01');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $dataEscolhida = trim((string) ($_POST['data'] ?? ''));

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $mensagemErro = 'Solicitação inválida. Atualize a página e tente novamente.';
    } else {
        $dt = DateTimeImmutable::createFromFormat('Y-m-d', $dataEscolhida);
        if (!$dt || $dt->format('Y-m-d') !== $dataEscolhida || $dataEscolhida < $hoje || (int) $dt->format('N') > 5) {
            $mensagemErro = 'Escolha uma data útil disponível.';
        } else {
            $dataAnterior = (string) ($_SESSION['agendamento']['data'] ?? '');
            $_SESSION['agendamento']['data'] = $dataEscolhida;
            if ($dataAnterior !== $dataEscolhida) {
                unset($_SESSION['agendamento']['hora']);
            }
            unset($_SESSION['agendamento_id']);
            header('Location: escolha-horario.php');
            exit;
        }
    }
}

$hojeTemHorario = false;
if ($servico && $profissional) {
    try {
        $horariosHoje = $agendamentoModel->horariosDisponiveis($profissionalId, $hoje, (int) $servico['duracao_minutos']);
        foreach ($horariosHoje as $h) {
            if (!empty($h['disponivel'])) {
                $hojeTemHorario = true;
                break;
            }
        }
    } catch (PDOException $e) {
        $hojeTemHorario = false;
    }
}

$mesesPt = [
    1 => 'Janeiro', 'Fevereiro', 'Março', 'Abril', 'Maio', 'Junho',
    'Julho', 'Agosto', 'Setembro', 'Outubro', 'Novembro', 'Dezembro',
];
$tituloMes = $mesesPt[(int) $mesBase->format('n')] . ' ' . $mesBase->format('Y');
$mesAnterior = $mesBase->modify('-1 month')->format('Y-m');
$mesProximo = $mesBase->modify('+1 month')->format('Y-m');
$podeVoltarMes = $mesBase->format('Y-m') > $mesMinimo;
$podeAvancarMes = $mesBase->format('Y-m') < $mesMaximo;

$primeiroDiaSemana = (int) $mesBase->format('w');
$diasNoMes = (int) $mesBase->format('t');
$dataSessao = (string) ($_SESSION['agendamento']['data'] ?? '');

$diasMes = [];
$datasDisponiveisMes = [];
for ($diaNum = 1; $diaNum <= $diasNoMes; $diaNum++) {
    $diaObj = $mesBase->setDate((int) $mesBase->format('Y'), (int) $mesBase->format('m'), $diaNum);
    $dataIso = $diaObj->format('Y-m-d');
    $diaSemana = (int) $diaObj->format('N');
    $disponivel = $diaSemana <= 5 && ($dataIso > $hoje || ($dataIso === $hoje && $hojeTemHorario));
    if ($disponivel) {
        $datasDisponiveisMes[] = $dataIso;
    }
    $diasMes[] = [
        'numero' => $diaNum,
        'iso' => $dataIso,
        'disponivel' => $disponivel,
    ];
}

$dataSelecionada = in_array($dataSessao, $datasDisponiveisMes, true)
    ? $dataSessao
    : ($datasDisponiveisMes[0] ?? '');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha a Data | Estilo Barbearia</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">

    <style>
        /* CONFIGURAÇÕES GERAIS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: #0A0A0A;
            color: #FFFFFF;
            font-family: 'Instrument Sans', sans-serif;
        }

        button {
            font: inherit;
        }

        /* CABEÇALHO E ETAPAS */
        .hero {
            width: 100%;
            padding: 60px 80px 40px;
            background:
                linear-gradient(rgba(10, 10, 10, 0.85), rgba(10, 10, 10, 0.85)),
                url("https://placehold.co/1645x238") center/cover no-repeat;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);

            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }

        .steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 24px;
            flex-wrap: wrap;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .step-number {
            width: 36px;
            height: 36px;
            border: 1px solid #666666;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;

            color: #666666;
            font-family: 'Kadwa', serif;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .step.completed .step-number,
        .step.active .step-number {
            background: #E9C664;
            border-color: #E9C664;
            color: #0A0A0A;
        }

        .step-label {
            color: #666666;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .step.completed .step-label {
            color: #FFFFFF;
        }

        .step.active .step-label {
            color: #E9C664;
        }

        .step-line {
            width: 24px;
            height: 1px;
            background: rgba(255, 255, 255, 0.08);
        }

        .step.completed .step-line,
        .step.active .step-line {
            background: #E9C664;
        }

        .hero-title {
            width: 100%;
            color: #FFFFFF;
            font-family: 'Kadwa', serif;
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            text-align: center;
            text-transform: uppercase;
        }

        .hero-description {
            max-width: 600px;
            color: #999999;
            font-size: 16px;
            text-align: center;
            line-height: 1.5;
        }

        /* CONTEÚDO PRINCIPAL */
        .main-content {
            width: 100%;
            padding: 60px 24px 80px;

            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 40px;
        }

        /* CALENDÁRIO */
        .calendar-card {
            width: 100%;
            max-width: 640px;
            padding: 32px;
            background: #161616;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;

            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* RESUMO DA RESERVA */
        .booking-summary {
            width: 100%;
            padding: 16px 24px;
            background: rgba(233, 198, 100, 0.10);
            border: 1px solid #E9C664;
            border-radius: 100px;

            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 16px;
        }

        .summary-service,
        .summary-professional {
            display: flex;
            flex-direction: column;
            gap: 2px;
            min-width: 0;
        }

        .summary-title {
            color: #E9C664;
            font-family: 'Kadwa', serif;
            font-size: 18px;
            font-weight: 700;
        }

        .summary-description {
            color: #E9C664;
            font-size: 14px;
        }

        /* NAVEGAÇÃO DO MÊS */
        .calendar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .month-title {
            color: #FFFFFF;
            font-family: 'Kadwa', serif;
            font-size: 20px;
            font-weight: 700;
            text-transform: uppercase;
            text-align: center;
        }

        .month-button {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, 0.08);
            border: none;
            border-radius: 8px;
            color: #FFFFFF;
            font-size: 20px;
            cursor: pointer;

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .month-button:first-child {
            color: #999999;
        }

        .month-button:hover {
            background: rgba(233, 198, 100, 0.15);
            color: #E9C664;
        }

        .month-button.disabled {
            opacity: 0.35;
            pointer-events: none;
        }

        .alert-error {
            width: 100%;
            max-width: 640px;
            padding: 14px 20px;
            border: 1px solid #dc3545;
            border-radius: 12px;
            background: rgba(220, 53, 69, 0.14);
            color: #ff8b94;
            text-align: center;
            font-size: 14px;
        }

        /* DIAS DA SEMANA */
        .weekdays,
        .calendar-days {
            display: grid;
            grid-template-columns: repeat(7, minmax(0, 1fr));
            gap: 8px;
        }

        .weekday {
            color: #E9C664;
            font-size: 14px;
            font-weight: 700;
            text-align: center;
        }

        /* DIAS DO CALENDÁRIO */
        .calendar-day {
            width: 100%;
            aspect-ratio: 1;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid transparent;
            border-radius: 12px;

            display: flex;
            justify-content: center;
            align-items: center;

            color: #FFFFFF;
            font-family: 'Kadwa', serif;
            font-size: 16px;
            font-weight: 700;
        }

        .calendar-day.empty {
            background: transparent;
            border-color: transparent;
            pointer-events: none;
        }

        .calendar-day.unavailable {
            background: transparent;
            color: #666666;
            cursor: not-allowed;
        }

        .calendar-day.available {
            cursor: pointer;
            transition: 0.2s;
        }

        .calendar-day.available:hover {
            border-color: #E9C664;
            color: #E9C664;
        }

        .calendar-day.selected {
            background: #E9C664;
            color: #0A0A0A;
            border-color: #E9C664;
        }

        /* BOTÕES DE NAVEGAÇÃO */
        .navigation-buttons {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
        }

        .button {
            min-height: 52px;
            padding: 16px 32px;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            cursor: pointer;
            transition: 0.2s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .button-back {
            background: transparent;
            border: 1px solid rgba(255, 255, 255, 0.08);
            color: #999999;
        }

        .button-back:hover {
            border-color: #E9C664;
            color: #E9C664;
        }

        .button-next {
            padding-left: 48px;
            padding-right: 48px;
            background: #E9C664;
            border: 1px solid #E9C664;
            color: #0A0A0A;

            display: flex;
            align-items: center;
            gap: 8px;
        }

        .button-next:hover {
            background: #F2D681;
        }

        /* RESPONSIVIDADE */
        @media (max-width: 900px) {
            .hero {
                padding: 48px 32px 36px;
            }

            .steps {
                gap: 12px;
            }

            .step {
                gap: 8px;
            }

            .step-line {
                width: 16px;
            }

            .hero-title {
                font-size: 38px;
            }

            .main-content {
                padding-top: 48px;
            }
        }

        @media (max-width: 600px) {
            .hero {
                padding: 36px 20px 30px;
            }

            .steps {
                width: 100%;
                gap: 12px;
            }

            .step {
                flex-direction: column;
                gap: 5px;
            }

            .step-number {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }

            .step-label {
                font-size: 9px;
            }

            .step-line {
                width: 10px;
                margin-bottom: 18px;
            }

            .hero-title {
                font-size: 30px;
            }

            .hero-description {
                font-size: 14px;
            }

            .main-content {
                padding: 32px 16px 48px;
                gap: 28px;
            }

            .calendar-card {
                padding: 20px 14px;
                gap: 20px;
            }

            .booking-summary {
                padding: 14px;
                border-radius: 16px;
                grid-template-columns: 1fr;
                gap: 8px;
            }

            .summary-title {
                font-size: 16px;
            }

            .summary-description {
                font-size: 12px;
            }

            .month-title {
                font-size: 17px;
            }

            .weekdays,
            .calendar-days {
                gap: 5px;
            }

            .weekday {
                font-size: 11px;
            }

            .calendar-day {
                border-radius: 8px;
                font-size: 13px;
            }

            .navigation-buttons {
                gap: 10px;
            }

            .button {
                min-height: 46px;
                padding: 12px 22px;
                font-size: 13px;
            }

            .button-next {
                padding-left: 28px;
                padding-right: 28px;
            }
        }

        @media (max-width: 360px) {
            .step-label {
                font-size: 8px;
            }

            .step-line {
                width: 5px;
            }

            .calendar-card {
                padding: 16px 10px;
            }

            .weekdays,
            .calendar-days {
                gap: 3px;
            }
        }
    </style>
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>

<body>

    <!-- CABEÇALHO -->
    <header class="hero">

        <!-- ETAPAS DA RESERVA -->
        <div class="steps">

            <div class="step completed">
                <div class="step-number">1</div>
                <span class="step-label">Serviço</span>
                <div class="step-line"></div>
            </div>

            <div class="step completed">
                <div class="step-number">2</div>
                <span class="step-label">Profissional</span>
                <div class="step-line"></div>
            </div>

            <div class="step active">
                <div class="step-number">3</div>
                <span class="step-label">Data</span>
                <div class="step-line"></div>
            </div>

            <div class="step">
                <div class="step-number">4</div>
                <span class="step-label">Horário</span>
            </div>

        </div>

        <h1 class="hero-title">Escolha a Data</h1>

        <p class="hero-description">
            Selecione o melhor dia no nosso calendário para o seu atendimento premium.
        </p>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <?php if ($mensagemErro !== ''): ?>
            <div class="alert-error" role="alert"><?= escapar($mensagemErro) ?></div>
        <?php endif; ?>

        <form method="post" action="escolha-data.php?mes=<?= escapar($mesBase->format('Y-m')) ?>" style="width:100%;display:flex;flex-direction:column;align-items:center;gap:40px;">
            <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="data" id="data-selecionada-input" value="<?= escapar($dataSelecionada) ?>">

            <!-- CALENDÁRIO -->
            <section class="calendar-card">

                <?php if ($servico && $profissional): ?>
                    <div class="booking-summary">
                        <div class="summary-service">
                            <span class="summary-title"><?= escapar((string) $servico['nome']) ?></span>
                            <span class="summary-description">R$ <?= number_format((float) $servico['preco'], 2, ',', '.') ?> • <?= (int) $servico['duracao_minutos'] ?> min</span>
                        </div>
                        <div class="summary-professional">
                            <span class="summary-title"><?= escapar((string) $profissional['nome']) ?></span>
                            <span class="summary-description"><?= escapar((string) ($profissional['especialidade'] ?? 'Profissional')) ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- MÊS -->
                <div class="calendar-header">
                    <a
                        class="month-button<?= $podeVoltarMes ? '' : ' disabled' ?>"
                        href="<?= $podeVoltarMes ? '?mes=' . escapar($mesAnterior) : '#' ?>"
                        aria-label="Mês anterior"
                        <?= $podeVoltarMes ? '' : 'aria-disabled="true" tabindex="-1"' ?>
                    >‹</a>

                    <h2 class="month-title"><?= escapar($tituloMes) ?></h2>

                    <a
                        class="month-button<?= $podeAvancarMes ? '' : ' disabled' ?>"
                        href="<?= $podeAvancarMes ? '?mes=' . escapar($mesProximo) : '#' ?>"
                        aria-label="Próximo mês"
                        <?= $podeAvancarMes ? '' : 'aria-disabled="true" tabindex="-1"' ?>
                    >›</a>
                </div>

                <!-- DIAS DA SEMANA -->
                <div class="weekdays">
                    <span class="weekday">Dom</span>
                    <span class="weekday">Seg</span>
                    <span class="weekday">Ter</span>
                    <span class="weekday">Qua</span>
                    <span class="weekday">Qui</span>
                    <span class="weekday">Sex</span>
                    <span class="weekday">Sáb</span>
                </div>

                <!-- DIAS DO MÊS -->
                <div class="calendar-days">
                    <?php for ($i = 0; $i < $primeiroDiaSemana; $i++): ?>
                        <div class="calendar-day empty"></div>
                    <?php endfor; ?>

                    <?php foreach ($diasMes as $diaItem): ?>
                        <?php
                        $selecionado = $diaItem['disponivel'] && $diaItem['iso'] === $dataSelecionada;
                        $classe = $selecionado ? 'selected' : ($diaItem['disponivel'] ? 'available' : 'unavailable');
                        ?>
                        <button
                            type="button"
                            class="calendar-day <?= $classe ?>"
                            <?php if ($diaItem['disponivel']): ?>
                                data-date="<?= escapar($diaItem['iso']) ?>"
                                aria-pressed="<?= $selecionado ? 'true' : 'false' ?>"
                            <?php else: ?>
                                disabled
                            <?php endif; ?>
                        ><?= (int) $diaItem['numero'] ?></button>
                    <?php endforeach; ?>
                </div>

            </section>

            <!-- BOTÕES -->
            <div class="navigation-buttons">
                <a class="button button-back" href="escolha-profissional.php">Voltar</a>
                <button type="submit" class="button button-next"<?= $dataSelecionada === '' ? ' disabled' : '' ?>>
                    Próximo <span>→</span>
                </button>
            </div>
        </form>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var dias = document.querySelectorAll('.calendar-day:not(.empty):not(.unavailable)');
            var input = document.getElementById('data-selecionada-input');
            var btnProximo = document.querySelector('.button-next');

            dias.forEach(function (dia) {
                dia.addEventListener('click', function () {
                    dias.forEach(function (d) {
                        d.classList.remove('selected');
                        d.classList.add('available');
                        d.setAttribute('aria-pressed', 'false');
                    });
                    dia.classList.remove('available');
                    dia.classList.add('selected');
                    dia.setAttribute('aria-pressed', 'true');
                    if (input && dia.dataset.date) {
                        input.value = dia.dataset.date;
                    }
                    if (btnProximo) {
                        btnProximo.disabled = false;
                    }
                });
            });
        });
    </script>

</body>
</html>