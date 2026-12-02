<?php

session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['tipo'] ?? '') !== 'cliente') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../backend/models/agendamento.php';
require_once __DIR__ . '/../../backend/models/profissional.php';
require_once __DIR__ . '/../../backend/models/produto.php';

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

$usuarioId = (int) $_SESSION['usuario']['id'];
$nome = (string) $_SESSION['usuario']['nome'];

$agendamentos = (new Agendamento())->listarUsuario($usuarioId);
$agora = new DateTimeImmutable();
$proximos = array_values(array_filter(
    $agendamentos,
    static fn (array $agendamento): bool =>
        $agendamento['status'] === 'confirmado' &&
        new DateTimeImmutable($agendamento['data_agendamento'] . ' ' . $agendamento['hora_agendamento']) >= $agora
));
usort($proximos, static fn (array $a, array $b): int =>
    strcmp($a['data_agendamento'] . ' ' . $a['hora_agendamento'], $b['data_agendamento'] . ' ' . $b['hora_agendamento'])
);
$proximo = $proximos[0] ?? null;

$historico = array_values(array_filter(
    $agendamentos,
    static fn (array $agendamento): bool =>
        new DateTimeImmutable($agendamento['data_agendamento'] . ' ' . $agendamento['hora_agendamento']) <= $agora
));
$historicoRecente = array_slice($historico, 0, 3);
$ultimoAtendimento = null;
foreach ($historico as $atendimento) {
    if ($atendimento['status'] === 'concluido') {
        $ultimoAtendimento = $atendimento;
        break;
    }
}

$profissionais = array_values(array_filter(
    (new Profissional())->listarTodos(),
    static fn (array $profissional): bool => (int) $profissional['ativo'] === 1
));
$produtos = array_values(array_filter(
    (new Produto())->listarTodos(),
    static fn (array $produto): bool => (int) $produto['ativo'] === 1
));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Minha rotina | Estilo Barbearia</title>
    <link rel="stylesheet" href="../css/rotine.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <div class="brand">
            <div class="brand-icon">✂</div>
            <div class="brand-name">ESTILO<br>BARBEARIA</div>
        </div>

        <nav class="navigation" aria-label="Navegação da conta">
            <a href="rotine.php" class="nav-item active" aria-current="page"><span>▦</span>Minha rotina</a>
            <a href="meuPerfil.php" class="nav-item"><span>♙</span>Meu perfil</a>
            <a href="meusAgendamentos.php" class="nav-item"><span>▣</span>Meus agendamentos</a>
            <a href="loja.php" class="nav-item"><span>▤</span>Loja</a>
            <a href="meusPedidos.php" class="nav-item"><span>▤</span>Meus pedidos</a>
            <span class="nav-item disabled" aria-disabled="true" title="Funcionalidade ainda não implementada"><span>⌖</span>Endereços</span>
            <a href="meu-plano.html" class="nav-item"><span>▱</span>Meu plano</a>
            <a href="pontuacao.html" class="nav-item"><span>♜</span>Pontuação</a>
            <a href="seguranca.html" class="nav-item"><span>♧</span>Segurança</a>
            <a href="notificacao.html" class="nav-item"><span>♧</span>Notificações</a>
            <a href="privacidadeConta.html" class="nav-item"><span>▧</span>Privacidade e conta</a>
        </nav>

        <div class="sidebar-footer">
            <a href="index.html" class="footer-button">↩ Voltar ao início</a>
            <a href="logout.php" class="footer-button logout">⇥ Sair da conta</a>
        </div>
    </aside>

    <main class="main-content">
        <header class="page-header">
            <div>
                <span class="greeting">[ OLÁ, <?= escapar($nome) ?> ]</span>
                <h1>Sua rotina</h1>
            </div>
            <a class="schedule-button" href="agendamento.php">Fazer agendamento</a>
        </header>

        <section class="stats-grid" aria-label="Resumo da sua rotina">
            <article class="info-card">
                <span class="card-label">PRÓXIMO AGENDAMENTO</span>
                <?php if ($proximo): ?>
                    <?php $dataProximo = new DateTimeImmutable($proximo['data_agendamento'] . ' ' . $proximo['hora_agendamento']); ?>
                    <h2><?= escapar($dataProximo->format('d/m/Y')) ?> · <?= escapar($dataProximo->format('H:i')) ?></h2>
                    <p><?= escapar($proximo['servico']) ?> · <?= escapar($proximo['profissional']) ?></p>
                    <a class="card-button" href="meusAgendamentos.php">Ver agendamentos</a>
                <?php else: ?>
                    <h2>Nenhum horário marcado</h2>
                    <p>Escolha um serviço e reserve seu próximo atendimento.</p>
                    <a class="card-button" href="agendamento.php">Agendar agora</a>
                <?php endif; ?>
            </article>

            <article class="info-card">
                <span class="card-label">ÚLTIMO ATENDIMENTO CONCLUÍDO</span>
                <?php if ($ultimoAtendimento): ?>
                    <?php $dataUltimo = new DateTimeImmutable($ultimoAtendimento['data_agendamento'] . ' ' . $ultimoAtendimento['hora_agendamento']); ?>
                    <h2><?= escapar($ultimoAtendimento['servico']) ?></h2>
                    <p><?= escapar($dataUltimo->format('d/m/Y')) ?> · <?= escapar($ultimoAtendimento['profissional']) ?></p>
                    <a class="card-button" href="meusAgendamentos.php">Ver histórico</a>
                <?php else: ?>
                    <h2>Seu histórico começa aqui</h2>
                    <p>Atendimentos concluídos aparecerão nesta área.</p>
                    <a class="card-button" href="agendamento.php">Agendar atendimento</a>
                <?php endif; ?>
            </article>

            <article class="info-card">
                <span class="card-label">AGENDAMENTOS FUTUROS</span>
                <h2><?= count($proximos) ?> <?= count($proximos) === 1 ? 'horário' : 'horários' ?></h2>
                <p>Consulte seus próximos atendimentos e o histórico completo.</p>
                <a class="card-button" href="meusAgendamentos.php">Meus agendamentos</a>
            </article>
        </section>

        <section class="content-grid">
            <article class="info-card history-card">
                <h3>Histórico recente</h3>
                <?php if ($historicoRecente): ?>
                    <?php foreach ($historicoRecente as $atendimento): ?>
                        <?php $dataHistorico = new DateTimeImmutable($atendimento['data_agendamento'] . ' ' . $atendimento['hora_agendamento']); ?>
                        <div class="history-item">
                            <span><?= escapar($dataHistorico->format('d/m')) ?> · <?= escapar($atendimento['servico']) ?> · <?= escapar($atendimento['profissional']) ?></span>
                            <span class="appointment-status <?= escapar($atendimento['status']) ?>"><?= escapar(ucfirst($atendimento['status'])) ?></span>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="empty-state">Seus atendimentos anteriores aparecerão aqui.</p>
                <?php endif; ?>
                <a class="text-link" href="meusAgendamentos.php">Ver todos os agendamentos</a>
            </article>

            <article class="info-card professionals-card">
                <h3>Profissionais da barbearia</h3>
                <?php if ($profissionais): ?>
                    <div class="professionals-grid">
                        <?php foreach ($profissionais as $profissional): ?>
                            <div class="professional">
                                <div class="professional-avatar" aria-hidden="true"><?= escapar(function_exists('mb_substr') ? mb_strtoupper(mb_substr($profissional['nome'], 0, 1, 'UTF-8'), 'UTF-8') : strtoupper(substr($profissional['nome'], 0, 1))) ?></div>
                                <strong><?= escapar($profissional['nome']) ?></strong>
                                <span><?= escapar($profissional['especialidade'] ?: 'Profissional') ?></span>
                                <a class="professional-action" href="agendamento.php">Agendar</a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <p class="empty-state">Nenhum profissional disponível no momento.</p>
                <?php endif; ?>
            </article>
        </section>

        <section class="info-card recommendations">
            <h3>Produtos disponíveis para retirada</h3>
            <?php if ($produtos): ?>
                <div class="recommendations-grid">
                    <?php foreach ($produtos as $produto): ?>
                        <div class="recommendation-item">
                            <strong><?= escapar($produto['nome']) ?></strong>
                            <span>R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>
                <p class="pickup-note">Retirada presencial na barbearia. Não há entrega.</p>
                <a class="text-link" href="loja.php">Ver todos os produtos</a>
            <?php else: ?>
                <p class="empty-state">Os produtos disponíveis serão exibidos aqui.</p>
            <?php endif; ?>
        </section>
    </main>
</div>
</body>
</html>
