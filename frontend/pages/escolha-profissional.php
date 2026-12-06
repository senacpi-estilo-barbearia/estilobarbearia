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

function fotoProfissionalUrl(array $profissional): string
{
    $fotoBanco = trim((string) ($profissional['foto'] ?? ''));
    if ($fotoBanco !== '') {
        $arquivo = basename($fotoBanco);
        if (is_file(__DIR__ . '/../assets/images/profissionais/' . $arquivo)) {
            return '../assets/images/profissionais/' . $arquivo;
        }
    }

    $mapa = [
        "Lucas 'Razor' Silva" => 'lucas-razor-silva.jpg',
        'Felipe Santos' => 'felipe-santos.jpg',
        'Rodrigo Lima' => 'rodrigo-lima.jpg',
        'Arthur Souza' => 'arthur-souza.jpg',
    ];
    $nome = (string) ($profissional['nome'] ?? '');
    $arquivo = $mapa[$nome] ?? 'lucas-razor-silva.jpg';
    return '../assets/images/profissionais/' . $arquivo;
}

$servicoId = (int) ($_SESSION['agendamento']['servico_id'] ?? 0);
if ($servicoId <= 0) {
    header('Location: escolha-serviço.php');
    exit;
}

$agendamentoModel = new Agendamento();
$mensagemErro = '';
$servico = false;
$profissionais = [];

try {
    $servico = $agendamentoModel->buscarServico($servicoId);
    if (!$servico) {
        header('Location: escolha-serviço.php');
        exit;
    }
    $profissionais = $agendamentoModel->listarProfissionais($servicoId);
} catch (PDOException $e) {
    error_log('Erro ao carregar profissionais: ' . $e->getMessage());
    $mensagemErro = 'Não foi possível carregar os profissionais no momento.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $profissionalId = (int) ($_POST['profissional_id'] ?? 0);

    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $mensagemErro = 'Solicitação inválida. Atualize a página e tente novamente.';
    } else {
        try {
            $profissionalValido = $profissionalId > 0
                ? $agendamentoModel->buscarProfissional($profissionalId, $servicoId)
                : false;
            if ($profissionalValido) {
                $profAnterior = (int) ($_SESSION['agendamento']['profissional_id'] ?? 0);
                $_SESSION['agendamento']['profissional_id'] = $profissionalId;
                if ($profAnterior !== $profissionalId) {
                    unset($_SESSION['agendamento']['hora']);
                }
                unset($_SESSION['agendamento_id']);
                header('Location: escolha-data.php');
                exit;
            }
            $mensagemErro = 'Selecione um profissional válido para continuar.';
        } catch (PDOException $e) {
            error_log('Erro ao selecionar profissional: ' . $e->getMessage());
            $mensagemErro = 'Não foi possível registrar o profissional. Tente novamente.';
        }
    }
}

$profissionalSelecionadoId = (int) ($_SESSION['agendamento']['profissional_id'] ?? 0);
$idsProfissionais = array_map(static fn(array $p): int => (int) $p['id'], $profissionais);
if (!in_array($profissionalSelecionadoId, $idsProfissionais, true)) {
    $profissionalSelecionadoId = $idsProfissionais[0] ?? 0;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escolha o Profissional | Estilo Barbearia</title>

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

        /* CABEÇALHO */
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

        /* ETAPAS DO AGENDAMENTO */
        .steps {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 40px;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .step-number {
            width: 36px;
            height: 36px;
            flex-shrink: 0;
            border: 1px solid #666666;
            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            color: #666666;
            font-family: 'Kadwa', serif;
            font-size: 14px;
            font-weight: 700;
        }

        .step.completed .step-number,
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

        .step.completed .step-label {
            color: #E9C664;
        }

        .step.active .step-label {
            color: #FFFFFF;
        }

        .step-divider {
            width: 24px;
            height: 1px;
            background-color: rgba(255, 255, 255, 0.08);
        }

        .step.completed .step-divider {
            background-color: #E9C664;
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
            line-height: 1.5;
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

        .content-container {
            width: 100%;
            max-width: 1280px;

            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 40px;
        }

        /* SERVIÇO SELECIONADO */
        .selected-service {
            max-width: 100%;
            padding: 16px 24px;
            background-color: rgba(233, 198, 100, 0.10);
            border: 1px solid #E9C664;
            border-radius: 100px;

            display: flex;
            align-items: center;
            justify-content: center;
            flex-wrap: wrap;
            gap: 16px;
        }

        .selected-label {
            color: #999999;
            font-size: 14px;
        }

        .selected-name {
            color: #E9C664;
            font-family: 'Kadwa', serif;
            font-size: 18px;
            font-weight: 700;
        }

        .selected-details {
            color: #E9C664;
            font-size: 14px;
        }

        /* LISTA DE PROFISSIONAIS */
        .professionals-grid {
            width: 100%;

            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 24px;
        }

        /* CARD DO PROFISSIONAL */
        .professional-card {
            min-width: 0;
            padding: 16px;
            background-color: #161616;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            cursor: pointer;

            display: flex;
            flex-direction: column;
            gap: 16px;

            transition: border-color 0.2s ease;
        }

        .alert-error {
            width: 100%;
            padding: 14px 20px;
            border: 1px solid #dc3545;
            border-radius: 12px;
            background: rgba(220, 53, 69, 0.14);
            color: #ff8b94;
            text-align: center;
            font-size: 14px;
        }

        .professional-card.selected {
            border-color: #E9C664;
        }

        .professional-image {
            width: 100%;
            height: 260px;
            display: block;
            object-fit: cover;
            object-position: center;
            border-radius: 12px;
            background-color: #222222;
        }

        .professional-info {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 4px;
        }

        .professional-name {
            width: 100%;
            color: #FFFFFF;
            font-family: 'Kadwa', serif;
            font-size: 18px;
            font-weight: 700;
            line-height: 1.4;
        }

        .professional-role {
            width: 100%;
            color: #E9C664;
            font-size: 14px;
            line-height: 1.5;
        }

        .card-divider {
            width: 100%;
            height: 1px;
            background-color: rgba(255, 255, 255, 0.08);
        }

        /* SELEÇÃO */
        .professional-footer {
            width: 100%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .selection-status {
            color: #999999;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
        }

        .professional-card.selected .selection-status {
            color: #E9C664;
        }

        .selection-radio {
            width: 22px;
            height: 22px;
            flex-shrink: 0;
            border: 1px solid #666666;
            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .professional-card.selected .selection-radio {
            border-color: #E9C664;
        }

        .professional-card.selected .selection-radio::after {
            content: "";
            width: 12px;
            height: 12px;
            background-color: #E9C664;
            border-radius: 50%;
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
            transition: 0.2s ease;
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
        }

        .btn-back:hover {
            color: #E9C664;
            border-color: #E9C664;
        }

        .btn-next:hover {
            background-color: #D6B451;
            border-color: #D6B451;
        }

        /* RESPONSIVIDADE */
        @media (max-width: 1100px) {
            .professionals-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                max-width: 700px;
            }

            .professional-image {
                height: 280px;
            }

            .steps {
                gap: 20px;
            }
        }

        @media (max-width: 700px) {
            .booking-header {
                padding: 40px 20px 30px;
            }

            .steps {
                gap: 12px;
                flex-wrap: wrap;
            }

            .step {
                gap: 8px;
            }

            .step-divider {
                display: none;
            }

            .step-number {
                width: 30px;
                height: 30px;
                font-size: 12px;
            }

            .step-label {
                font-size: 11px;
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

            .content-container {
                gap: 30px;
            }

            .selected-service {
                width: 100%;
                border-radius: 16px;
                padding: 16px;
                gap: 8px;
            }

            .selected-label,
            .selected-name,
            .selected-details {
                width: 100%;
                text-align: center;
            }

            .professionals-grid {
                grid-template-columns: 1fr;
                max-width: 380px;
                gap: 18px;
            }

            .professional-image {
                height: 300px;
            }
        }

        @media (max-width: 400px) {
            .header-title {
                font-size: 28px;
            }

            .steps {
                gap: 10px;
            }

            .step-label {
                font-size: 10px;
            }

            .professional-image {
                height: 250px;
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

            <div class="step completed">
                <div class="step-number">1</div>
                <span class="step-label">Serviço</span>
                <div class="step-divider"></div>
            </div>

            <div class="step active">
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

        <h1 class="header-title">Escolha o Profissional</h1>

        <p class="header-description">
            Selecione o barbeiro de sua preferência para cuidar do seu estilo.
        </p>

    </header>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <div class="content-container">

            <?php if ($servico): ?>
                <div class="selected-service">
                    <span class="selected-label">Serviço selecionado</span>
                    <span class="selected-name"><?= escapar((string) $servico['nome']) ?></span>
                    <span class="selected-details">R$ <?= number_format((float) $servico['preco'], 2, ',', '.') ?> • <?= (int) $servico['duracao_minutos'] ?> minutos</span>
                </div>
            <?php endif; ?>

            <?php if ($mensagemErro !== ''): ?>
                <div class="alert-error" role="alert"><?= escapar($mensagemErro) ?></div>
            <?php endif; ?>

            <form method="post" action="escolha-profissional.php" style="width:100%;display:flex;flex-direction:column;align-items:center;gap:40px;">
                <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="profissional_id" id="profissional-id-input" value="<?= (int) $profissionalSelecionadoId ?>">

                <!-- PROFISSIONAIS -->
                <section class="professionals-grid" role="radiogroup" aria-label="Profissionais disponíveis">
                    <?php if (!$profissionais): ?>
                        <p style="grid-column:1/-1;text-align:center;color:#999999;">Nenhum profissional disponível para este serviço.</p>
                    <?php else: ?>
                        <?php foreach ($profissionais as $prof): ?>
                            <?php $selecionado = (int) $prof['id'] === $profissionalSelecionadoId; ?>
                            <article
                                class="professional-card<?= $selecionado ? ' selected' : '' ?>"
                                data-profissional-id="<?= (int) $prof['id'] ?>"
                                role="radio"
                                aria-checked="<?= $selecionado ? 'true' : 'false' ?>"
                                tabindex="0"
                            >
                                <img
                                    class="professional-image"
                                    src="<?= escapar(fotoProfissionalUrl($prof)) ?>"
                                    alt="Foto de <?= escapar((string) $prof['nome']) ?>"
                                >

                                <div class="professional-info">
                                    <h2 class="professional-name"><?= escapar((string) $prof['nome']) ?></h2>
                                    <p class="professional-role"><?= escapar((string) ($prof['especialidade'] ?? 'Barbeiro')) ?></p>
                                </div>

                                <div class="card-divider"></div>

                                <div class="professional-footer">
                                    <span class="selection-status"><?= $selecionado ? 'Selecionado' : 'Selecionar' ?></span>
                                    <div class="selection-radio"></div>
                                </div>
                            </article>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </section>

                <!-- BOTÕES -->
                <div class="navigation-buttons">
                    <a href="escolha-serviço.php" class="btn-back">Voltar</a>
                    <button type="submit" class="btn-next"<?= !$profissionais ? ' disabled' : '' ?>>PRÓXIMO →</button>
                </div>
            </form>

        </div>

    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var cards = document.querySelectorAll('.professional-card');
            var input = document.getElementById('profissional-id-input');

            function selecionarCard(alvo) {
                cards.forEach(function (card) {
                    var ativo = card === alvo;
                    card.classList.toggle('selected', ativo);
                    card.setAttribute('aria-checked', ativo ? 'true' : 'false');
                    var status = card.querySelector('.selection-status');
                    if (status) {
                        status.textContent = ativo ? 'Selecionado' : 'Selecionar';
                    }
                });
                if (input && alvo.dataset.profissionalId) {
                    input.value = alvo.dataset.profissionalId;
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