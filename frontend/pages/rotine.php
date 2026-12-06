<?php

session_start();

require_once __DIR__ . '/../../backend/models/agendamento.php';
require_once __DIR__ . '/../../backend/models/profissional.php';
require_once __DIR__ . '/../../backend/models/produto.php';
require_once __DIR__ . '/../../backend/models/notificacao.php';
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

$idUsuario = (int) $_SESSION['usuario']['id'];
$nomeUsuario = (string) ($_SESSION['usuario']['nome'] ?? 'Cliente');
$primeiroNome = explode(' ', trim($nomeUsuario))[0] ?: 'Cliente';

$agendamentoModel = new Agendamento();
$profissionalModel = new Profissional();
$produtoModel = new Produto();
$notificacaoModel = new Notificacao();

$agendamentos = $agendamentoModel->listarUsuario($idUsuario);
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
$historicoRecente = array_slice($historico, 0, 3);

$contagemServicos = [];
$ultimoPorServico = [];
foreach ($agendamentos as $agendamento) {
    if ($agendamento['status'] === 'cancelado') {
        continue;
    }
    $servico = (string) $agendamento['servico'];
    $contagemServicos[$servico] = ($contagemServicos[$servico] ?? 0) + 1;
    if (!isset($ultimoPorServico[$servico])) {
        $ultimoPorServico[$servico] = $agendamento;
    }
}
arsort($contagemServicos);
$nomeFavorito = $contagemServicos ? array_key_first($contagemServicos) : null;
$favorito = $nomeFavorito !== null ? $ultimoPorServico[$nomeFavorito] : null;

$naoLidas = $notificacaoModel->contarNaoLidas($idUsuario);
$ultimasNotificacoes = $notificacaoModel->listarPorUsuario($idUsuario, 1);
$ultimaNotificacao = $ultimasNotificacoes[0] ?? null;

$profissionais = array_values(array_filter(
    $profissionalModel->listarTodos(),
    static fn (array $profissional): bool => (int) $profissional['ativo'] === 1
));
$profissionais = array_slice($profissionais, 0, 3);

$produtos = array_slice($produtoModel->listarAtivos(), 0, 3);

$mapaFotos = [
    "Lucas 'Razor' Silva" => 'lucas-razor-silva.jpg',
    'Felipe Santos' => 'felipe-santos.jpg',
    'Rodrigo Lima' => 'rodrigo-lima.jpg',
    'Arthur Souza' => 'arthur-souza.jpg',
];
?>
<!DOCTYPE html>
<html lang="pt-BR" data-sessao-real="cliente">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estilo Barbearia | Minha Rotina</title>
    <link rel="stylesheet" href="../css/rotine.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/navegacao.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>
<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <script>EstiloNavegacao.menuConta('rotina')</script>

    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <header class="page-header">

            <div>
                <span class="greeting">[ OLÁ, <?= escapar(function_exists('mb_strtoupper') ? mb_strtoupper($primeiroNome, 'UTF-8') : strtoupper($primeiroNome)) ?> ]</span>
                <h1>Seu estilo em dia</h1>
            </div>

            <button class="schedule-button" type="button" data-href="agendamento.php">
                Fazer Agendamento
            </button>

        </header>

        <!-- CARDS PRINCIPAIS -->
        <section class="stats-grid">

            <article class="info-card">

                <span class="card-label">PRÓXIMO AGENDAMENTO</span>

                <?php if ($proximo): ?>
                    <h2>
                        <?= escapar(ucfirst(FormatoData::diaSemana((string) $proximo['data_agendamento']))) ?>,
                        <?= escapar(FormatoData::dia((string) $proximo['data_agendamento'])) ?>
                        <?= escapar(ucfirst(FormatoData::mesAbreviado((string) $proximo['data_agendamento']))) ?>
                        · <?= escapar(FormatoData::hora((string) $proximo['hora_agendamento'])) ?>
                    </h2>

                    <p><?= escapar((string) $proximo['servico']) ?> · <?= escapar((string) $proximo['profissional']) ?></p>

                    <button class="card-button" type="button" data-href="meusAgendamentos.php">
                        Ver detalhes
                    </button>
                <?php else: ?>
                    <h2>Nenhum agendamento</h2>
                    <p>Escolha um serviço e reserve seu próximo horário.</p>

                    <button class="card-button" type="button" data-href="agendamento.php">
                        Agendar agora
                    </button>
                <?php endif; ?>

            </article>

            <article class="info-card">

                <span class="card-label">SERVIÇO FAVORITO</span>

                <?php if ($favorito): ?>
                    <h2><?= escapar((string) $favorito['servico']) ?></h2>
                    <p>
                        Último em <?= escapar(FormatoData::dataCurta((string) $favorito['data_agendamento'])) ?>
                        · <?= (int) $favorito['duracao_minutos'] ?> min
                    </p>

                    <button class="card-button" type="button" data-href="agendamento.php">
                        Agendar novamente
                    </button>
                <?php else: ?>
                    <h2>Ainda não definido</h2>
                    <p>Seu serviço favorito aparece aqui depois do primeiro atendimento.</p>

                    <button class="card-button" type="button" data-href="agendamento.php">
                        Agendar agora
                    </button>
                <?php endif; ?>

            </article>

            <article class="info-card">

                <span class="card-label">AVISOS DA BARBEARIA</span>

                <h2>
                    <?= $naoLidas === 0
                        ? 'Tudo em dia'
                        : ($naoLidas === 1 ? '1 não lida' : $naoLidas . ' não lidas') ?>
                </h2>

                <p>
                    <?= $ultimaNotificacao
                        ? escapar((string) $ultimaNotificacao['titulo'])
                        : 'Nenhuma notificação por enquanto.' ?>
                </p>

                <button class="card-button" type="button" data-href="notificacao.php">
                    Ver notificações
                </button>

            </article>

        </section>

        <!-- HISTÓRICO E PROFISSIONAIS -->
        <section class="content-grid">

            <article class="info-card history-card">

                <h3>Histórico recente</h3>

                <?php if (!$historicoRecente): ?>
                    <p class="empty-state">Nenhum atendimento realizado ainda.</p>
                <?php else: ?>
                    <?php foreach ($historicoRecente as $item): ?>
                        <div class="history-item">
                            <span>
                                <?= escapar(function_exists('mb_strtoupper') ? mb_strtoupper(FormatoData::dataCurta((string) $item['data_agendamento']), 'UTF-8') : strtoupper(FormatoData::dataCurta((string) $item['data_agendamento']))) ?>
                                · <?= escapar((string) $item['servico']) ?>
                                · <?= escapar((string) $item['profissional']) ?>
                            </span>
                            <span class="appointment-status <?= escapar((string) $item['status']) ?>">
                                <?= escapar(match ($item['status']) {
                                    'concluido' => 'concluído',
                                    'cancelado' => 'cancelado',
                                    default => 'confirmado',
                                }) ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </article>

            <article class="info-card professionals-card">

                <h3>Profissionais para você</h3>

                <?php if (!$profissionais): ?>
                    <p class="empty-state">Nenhum profissional ativo no momento.</p>
                <?php else: ?>
                    <div class="professionals-grid">

                        <?php foreach ($profissionais as $profissional): ?>
                            <?php
                            $nomeProfissional = (string) $profissional['nome'];
                            $arquivoFoto = trim((string) ($profissional['foto'] ?? ''));
                            if ($arquivoFoto === '' || !is_file(__DIR__ . '/../assets/images/profissionais/' . basename($arquivoFoto))) {
                                $arquivoFoto = $mapaFotos[$nomeProfissional] ?? 'lucas-razor-silva.jpg';
                            }
                            ?>
                            <div class="professional">
                                <img src="../assets/images/profissionais/<?= escapar(basename($arquivoFoto)) ?>"
                                     alt="<?= escapar($nomeProfissional) ?>, profissional da Estilo Barbearia"
                                     loading="lazy">
                                <strong><?= escapar($nomeProfissional) ?></strong>
                                <span><?= escapar((string) ($profissional['especialidade'] ?? 'Barbeiro')) ?></span>
                                <a class="professional-action" href="agendamento.php">Agendar</a>
                            </div>
                        <?php endforeach; ?>

                    </div>
                <?php endif; ?>

            </article>

        </section>

        <!-- RECOMENDAÇÕES -->
        <section class="info-card recommendations">

            <h3>Recomendado para manter o visual</h3>

            <?php if (!$produtos): ?>
                <p class="empty-state">Nenhum produto ativo na loja no momento.</p>
            <?php else: ?>
                <div class="recommendations-grid">

                    <?php foreach ($produtos as $produto): ?>
                        <div class="recommendation-item">
                            <?= escapar((string) $produto['nome']) ?>
                            <span>R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></span>
                        </div>
                    <?php endforeach; ?>

                </div>

                <p class="pickup-note">Produtos disponíveis para retirada na barbearia.</p>
            <?php endif; ?>

        </section>

    </main>

</div>

  <script src="../js/main.js" defer></script>
</body>
</html>
