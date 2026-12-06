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

$agendamentoModel = new Agendamento();
$mensagemErro = '';
$servicos = [];

try {
    $servicos = $agendamentoModel->listarServicos();
} catch (PDOException $e) {
    error_log('Erro ao listar serviços: ' . $e->getMessage());
    $mensagemErro = 'Não foi possível carregar os serviços no momento.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $servicoId = (int) ($_POST['servico_id'] ?? 0);

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $mensagemErro = 'Solicitação inválida. Atualize a página e tente novamente.';
    } else {
        try {
            $servicoValido = $servicoId > 0 ? $agendamentoModel->buscarServico($servicoId) : false;
            if ($servicoValido) {
                $servicoAnterior = (int) ($_SESSION['agendamento']['servico_id'] ?? 0);
                $_SESSION['agendamento']['servico_id'] = $servicoId;
                if ($servicoAnterior !== $servicoId) {
                    unset(
                        $_SESSION['agendamento']['profissional_id'],
                        $_SESSION['agendamento']['data'],
                        $_SESSION['agendamento']['hora']
                    );
                }
                unset($_SESSION['agendamento_id']);
                header('Location: escolha-profissional.php');
                exit;
            }
            $mensagemErro = 'Selecione um serviço válido para continuar.';
        } catch (PDOException $e) {
            error_log('Erro ao selecionar serviço: ' . $e->getMessage());
            $mensagemErro = 'Não foi possível registrar o serviço. Tente novamente.';
        }
    }
}

$servicoSelecionadoId = (int) ($_SESSION['agendamento']['servico_id'] ?? 0);
$idsServicos = array_map(static fn(array $s): int => (int) $s['id'], $servicos);
if (!in_array($servicoSelecionadoId, $idsServicos, true)) {
    $servicoSelecionadoId = $idsServicos[0] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha o Serviço | Estilo Barbearia</title>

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
            background-color: #0A0A0A;
            color: #FFFFFF;
            font-family: 'Instrument Sans', sans-serif;
        }

        /* ETAPAS DO AGENDAMENTO */
        .booking-header {
            width: 100%;
            padding: 60px 30px 40px;
            background:
                linear-gradient(rgba(10, 10, 10, 0.85), rgba(10, 10, 10, 0.85)),
                url("https://placehold.co/1645x238");
            background-position: center;
            background-size: cover;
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
            gap: 40px;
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
            align-items: center;
            justify-content: center;

            color: #666666;
            font-family: 'Kadwa', serif;
            font-size: 14px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .step.active .step-number {
            background-color: #E9C664;
            border-color: #E9C664;
            color: #0A0A0A;
        }

        .step-label {
            color: #666666;
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .step.active .step-label {
            color: #FFFFFF;
        }

        .step-divider {
            width: 24px;
            height: 1px;
            background-color: rgba(255, 255, 255, 0.08);
        }

        /* TÍTULO */
        .header-title {
            color: #FFFFFF;
            font-family: 'Kadwa', serif;
            font-size: 48px;
            font-weight: 700;
            line-height: 1.2;
            text-align: center;
            text-transform: uppercase;
        }

        .header-description {
            max-width: 680px;
            color: #999999;
            font-size: 16px;
            font-weight: 400;
            text-align: center;
        }

        /* CONTEÚDO PRINCIPAL */
        .main-content {
            width: 100%;
            padding: 60px 30px 80px;

            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 40px;
        }

        .services-container {
            width: 100%;
            max-width: 1280px;

            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .services-row {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 24px;
        }

        /* CARDS DE SERVIÇOS */
        .service-card {
            min-width: 0;
            padding: 28px;
            background-color: #161616;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 12px;
            cursor: pointer;

            display: flex;
            flex-direction: column;
            gap: 20px;
            transition: border-color 0.2s ease;
        }

        .alert-error {
            width: 100%;
            max-width: 1280px;
            padding: 14px 20px;
            border: 1px solid #dc3545;
            border-radius: 12px;
            background: rgba(220, 53, 69, 0.14);
            color: #ff8b94;
            text-align: center;
            font-size: 14px;
        }

        .service-card.selected {
            border-color: #E9C664;
        }

        .service-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .service-name {
            color: #FFFFFF;
            font-family: 'Kadwa', serif;
            font-size: 22px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .service-radio {
            width: 22px;
            height: 22px;
            border: 1px solid #666666;
            border-radius: 50%;
            flex-shrink: 0;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .service-card.selected .service-radio {
            border-color: #E9C664;
        }

        .service-card.selected .service-radio::after {
            content: "";
            width: 12px;
            height: 12px;
            background-color: #E9C664;
            border-radius: 50%;
        }

        .service-price {
            color: #E9C664;
            font-family: 'Kadwa', serif;
            font-size: 26px;
            font-weight: 700;
        }

        .service-description {
            min-height: 63px;
            color: #999999;
            font-size: 14px;
            font-weight: 400;
            line-height: 21px;
        }

        .service-divider {
            width: 100%;
            height: 1px;
            background-color: rgba(255, 255, 255, 0.08);
        }

        /* RODAPÉ DOS CARDS */
        .service-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .service-duration {
            padding: 6px 10px;
            background-color: rgba(233, 198, 100, 0.10);
            border-radius: 6px;

            display: flex;
            align-items: center;
            gap: 8px;

            color: #E9C664;
            font-size: 12px;
            white-space: nowrap;
        }

        .clock-icon {
            width: 14px;
            height: 14px;
            border: 1.5px solid #E9C664;
            border-radius: 50%;
            position: relative;
            flex-shrink: 0;
        }

        .clock-icon::before {
            content: "";
            position: absolute;
            width: 1px;
            height: 4px;
            background-color: #E9C664;
            left: 5px;
            top: 2px;
        }

        .clock-icon::after {
            content: "";
            position: absolute;
            width: 3px;
            height: 1px;
            background-color: #E9C664;
            left: 5px;
            top: 5px;
            transform: rotate(30deg);
        }

        .service-status {
            color: #999999;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            text-align: right;
        }

        .service-card.selected .service-status {
            color: #E9C664;
        }

        /* BOTÕES DE NAVEGAÇÃO */
        .navigation-buttons {
            width: 100%;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
        }

        .btn-back,
        .btn-next {
            min-height: 52px;
            padding: 16px 32px;
            border-radius: 12px;

            display: flex;
            align-items: center;
            justify-content: center;

            font-family: 'Instrument Sans', sans-serif;
            font-size: 16px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-back {
            color: #999999;
            background-color: transparent;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .btn-next {
            width: 196px;
            background-color: #E9C664;
            border: 1px solid #E9C664;
            color: #0A0A0A;
            transition: background-color 0.2s ease;
        }

        .btn-next:hover {
            background-color: #D6B451;
        }

        .btn-back:hover {
            border-color: #E9C664;
            color: #E9C664;
        }

        /* RESPONSIVIDADE */
        @media (max-width: 1100px) {
            .steps {
                gap: 20px;
            }

            .services-row {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .booking-header {
                padding: 40px 20px 30px;
            }

            .steps {
                gap: 14px;
            }

            .step {
                gap: 8px;
            }

            .step-divider {
                display: none;
            }

            .step-label {
                font-size: 11px;
            }

            .step-number {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }

            .header-title {
                font-size: 34px;
            }

            .header-description {
                font-size: 14px;
            }

            .main-content {
                padding: 35px 20px 50px;
                gap: 30px;
            }

            .services-row {
                grid-template-columns: 1fr;
                gap: 16px;
            }

            .service-card {
                padding: 22px;
            }

            .service-description {
                min-height: auto;
            }
        }

        @media (max-width: 400px) {
            .steps {
                gap: 10px;
            }

            .step-label {
                font-size: 10px;
            }

            .header-title {
                font-size: 28px;
            }

            .service-name {
                font-size: 19px;
            }

            .service-footer {
                flex-wrap: wrap;
            }

            .btn-back,
            .btn-next {
                padding: 14px 18px;
                font-size: 14px;
            }

            .btn-next {
                width: auto;
                flex: 1;
            }
        }
    </style>
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>

<body>

    <!-- CABEÇALHO E ETAPAS -->
    <header class="booking-header">

        <div class="steps">

            <div class="step active">
                <div class="step-number">1</div>
                <span class="step-label">Serviço</span>
                <div class="step-divider"></div>
            </div>

            <div class="step">
                <div class="step-number">2</div>
                <span class="step-label">Profissional</span>
                <div class="step-divider"></div>
            </div>

            <div class="step">
                <div class="step-number">3</div>
                <span class="step-label">Data</span>
                <div class="step-divider"></div>
            </div>

            <div class="step">
                <div class="step-number">4</div>
                <span class="step-label">Horário</span>
            </div>

        </div>

        <h1 class="header-title">Escolha o Serviço</h1>

        <p class="header-description">
            Selecione o corte ou tratamento ideal para o seu atendimento premium.
        </p>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <?php if ($mensagemErro !== ''): ?>
            <div class="alert-error" role="alert"><?= escapar($mensagemErro) ?></div>
        <?php endif; ?>

        <form method="post" action="escolha-serviço.php" style="width:100%;display:flex;flex-direction:column;align-items:center;gap:40px;">
            <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
            <input type="hidden" name="servico_id" id="servico-id-input" value="<?= (int) $servicoSelecionadoId ?>">

            <section class="services-container" role="radiogroup" aria-label="Serviços disponíveis">
                <?php if (!$servicos): ?>
                    <p style="text-align:center;color:#999999;">Nenhum serviço ativo disponível no momento.</p>
                <?php else: ?>
                    <?php foreach (array_chunk($servicos, 3) as $linha): ?>
                        <div class="services-row">
                            <?php foreach ($linha as $servico): ?>
                                <?php $selecionado = (int) $servico['id'] === $servicoSelecionadoId; ?>
                                <article
                                    class="service-card<?= $selecionado ? ' selected' : '' ?>"
                                    data-servico-id="<?= (int) $servico['id'] ?>"
                                    role="radio"
                                    aria-checked="<?= $selecionado ? 'true' : 'false' ?>"
                                    tabindex="0"
                                >
                                    <div class="service-top">
                                        <h2 class="service-name"><?= escapar((string) $servico['nome']) ?></h2>
                                        <div class="service-radio"></div>
                                    </div>

                                    <p class="service-price">R$ <?= number_format((float) $servico['preco'], 2, ',', '.') ?></p>

                                    <p class="service-description">
                                        <?= escapar((string) ($servico['descricao'] ?? '')) ?>
                                    </p>

                                    <div class="service-divider"></div>

                                    <div class="service-footer">
                                        <span class="service-duration">
                                            <span class="clock-icon"></span>
                                            <?= (int) $servico['duracao_minutos'] ?> minutos
                                        </span>

                                        <span class="service-status"><?= $selecionado ? 'Selecionado' : 'Selecionar' ?></span>
                                    </div>
                                </article>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </section>

            <!-- BOTÕES -->
            <div class="navigation-buttons">
                <a href="index.php" data-href-cliente="meuPerfil.php" class="btn-back">Voltar</a>
                <button type="submit" class="btn-next"<?= !$servicos ? ' disabled' : '' ?>>PRÓXIMO →</button>
            </div>
        </form>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var cards = document.querySelectorAll('.service-card');
            var input = document.getElementById('servico-id-input');

            function selecionarCard(alvo) {
                cards.forEach(function (card) {
                    var ativo = card === alvo;
                    card.classList.toggle('selected', ativo);
                    card.setAttribute('aria-checked', ativo ? 'true' : 'false');
                    var status = card.querySelector('.service-status');
                    if (status) {
                        status.textContent = ativo ? 'Selecionado' : 'Selecionar';
                    }
                });
                if (input && alvo.dataset.servicoId) {
                    input.value = alvo.dataset.servicoId;
                }
            }

            cards.forEach(function (card) {
                card.addEventListener('click', function () {
                    selecionarCard(card);
                });
                card.addEventListener('keydown', function (e) {
                    if (e.key === 'Enter' || e.key === ' ') {
                        e.preventDefault();
                        selecionarCard(card);
                    }
                });
            });
        });
    </script>

</body>
</html>
