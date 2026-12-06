<?php

session_start();

require_once __DIR__ . '/../../backend/models/notificacao.php';
require_once __DIR__ . '/../../backend/models/usuario.php';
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

function rotuloNotificacao(string $tipo): string
{
    return match ($tipo) {
        'agendamento_confirmado' => 'Agendamento',
        'agendamento_cancelado' => 'Cancelamento',
        'agendamento_concluido' => 'Atendimento',
        default => 'Aviso',
    };
}

function linkSeguro(?string $link): ?string
{
    if ($link === null || $link === '') {
        return null;
    }
    return preg_match('/^[a-z0-9_-]+\.php$/i', $link) ? $link : null;
}

function formatarQuando(string $dataHora): string
{
    $objeto = DateTimeImmutable::createFromFormat('Y-m-d H:i:s', $dataHora);
    return $objeto ? $objeto->format('d/m/Y H:i') : $dataHora;
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$model = new Notificacao();
$usuarioModel = new Usuario();
$idUsuario = (int) $_SESSION['usuario']['id'];
$nomeUsuario = (string) ($_SESSION['usuario']['nome'] ?? 'Cliente');
$inicialUsuario = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($nomeUsuario, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($nomeUsuario, 0, 1));

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $_SESSION['notificacao_flash'] = ['tipo' => 'erro', 'texto' => 'Solicitação inválida. Atualize a página.'];
        header('Location: notificacao.php');
        exit;
    }

    $acao = (string) ($_POST['acao'] ?? '');
    try {
        if ($acao === 'salvar_preferencias') {
            $dados = $_POST['preferencias'] ?? [];
            $model->salvarPreferencias($idUsuario, is_array($dados) ? $dados : []);
            $_SESSION['notificacao_flash'] = ['tipo' => 'sucesso', 'texto' => 'Preferências de notificação atualizadas.'];
        } elseif ($acao === 'marcar_lida') {
            $notificacaoId = filter_input(INPUT_POST, 'notificacao_id', FILTER_VALIDATE_INT);
            if ($notificacaoId && $model->marcarLida($notificacaoId, $idUsuario)) {
                $_SESSION['notificacao_flash'] = ['tipo' => 'sucesso', 'texto' => 'Notificação marcada como lida.'];
            }
        } elseif ($acao === 'marcar_todas') {
            $total = $model->marcarTodasLidas($idUsuario);
            $_SESSION['notificacao_flash'] = [
                'tipo' => 'sucesso',
                'texto' => $total === 1
                    ? '1 notificação marcada como lida.'
                    : $total . ' notificações marcadas como lidas.',
            ];
        }
    } catch (Throwable $e) {
        error_log('Falha ao atualizar notificações do usuário ' . $idUsuario . ': ' . $e->getMessage());
        $_SESSION['notificacao_flash'] = ['tipo' => 'erro', 'texto' => 'Não foi possível atualizar as notificações. Tente novamente.'];
    }

    header('Location: notificacao.php');
    exit;
}

$flash = $_SESSION['notificacao_flash'] ?? null;
unset($_SESSION['notificacao_flash']);

$notificacoes = $model->listarPorUsuario($idUsuario);
$naoLidas = $model->contarNaoLidas($idUsuario);
$preferencias = $model->obterPreferencias($idUsuario);
$usuario = $usuarioModel->buscarPorId($idUsuario);
$email = trim((string) ($usuario['email'] ?? ''));
$telefone = trim((string) ($usuario['telefone'] ?? ''));
$tiposPreferencia = [
    'lembretes_agendamento' => [
        'titulo' => 'Lembretes de agendamento',
        'descricao' => 'Um lembrete para não perder seu horário.',
    ],
    'alteracoes_agendamento' => [
        'titulo' => 'Alterações de agendamento',
        'descricao' => 'Reagendamentos, cancelamentos e atualizações do seu atendimento.',
    ],
    'novidades_promocionais' => [
        'titulo' => 'Novidades promocionais',
        'descricao' => 'Ofertas, lançamentos e campanhas da Estilo Barbearia.',
    ],
];
?>
<!DOCTYPE html>
<html lang="pt-BR" data-sessao-real="cliente">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notificações | Estilo Barbearia</title>
    <link rel="stylesheet" href="../css/notificacao.css">
    <link href="https://fonts.googleapis.com/css2?family=Kadwa:wght@400;700&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/navegacao.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>
<body>

<div class="dashboard">

    <script>EstiloNavegacao.menuConta('notificacoes')</script>

    <main class="main-content">

        <header class="topbar">
            <span class="breadcrumb">[ SUA CONTA ]</span>

            <div class="user">
                <div class="avatar" aria-hidden="true"><?= escapar($inicialUsuario) ?></div>
                <span><?= escapar($nomeUsuario) ?></span>
            </div>
        </header>

        <section class="page-heading">
            <h1>Notificações</h1>
            <p>Escolha o que quer receber e por onde prefere conversar com a gente.</p>
        </section>

        <?php if ($flash): ?>
            <div class="flash flash--<?= $flash['tipo'] === 'sucesso' ? 'sucesso' : 'erro' ?>" role="status">
                <?= escapar((string) $flash['texto']) ?>
            </div>
        <?php endif; ?>

        <div class="info-box">
            <span class="info-icon" aria-hidden="true">ⓘ</span>
            <?php if ($email === '' && $telefone === ''): ?>
                <p>
                    E-mail e telefone ainda não informados. As notificações da sua conta aparecem
                    nesta página; adicione seus contatos em <a href="meuPerfil.php">Meu perfil</a>.
                </p>
            <?php else: ?>
                <p>
                    Notificações da sua conta aparecem nesta página.
                    <?php if ($email !== ''): ?>E-mail: <?= escapar($email) ?>.<?php endif; ?>
                    <?php if ($telefone !== ''): ?>WhatsApp: <?= escapar($telefone) ?>.<?php endif; ?>
                </p>
            <?php endif; ?>
        </div>

        <section class="settings-card" aria-labelledby="notificacoes-titulo">

            <div class="card-heading">
                <h2 id="notificacoes-titulo">Suas notificações</h2>
                <p>
                    <?= $naoLidas === 0
                        ? 'Nenhuma notificação não lida.'
                        : ($naoLidas === 1 ? '1 notificação não lida.' : $naoLidas . ' notificações não lidas.') ?>
                </p>
            </div>

            <div class="notifications-list">
                <?php if (!$notificacoes): ?>
                    <p class="notifications-empty">
                        Nenhuma notificação ainda. Avisos de agendamento aparecerão aqui.
                    </p>
                <?php else: ?>
                    <?php foreach ($notificacoes as $notificacao): ?>
                        <?php $link = linkSeguro($notificacao['link'] ?? null); ?>
                        <article class="notification-entry<?= (int) $notificacao['lida'] === 1 ? ' is-read' : '' ?>">
                            <div class="notification-entry-info">
                                <span class="notification-tag"><?= escapar(rotuloNotificacao((string) $notificacao['tipo'])) ?></span>
                                <h3><?= escapar((string) $notificacao['titulo']) ?></h3>
                                <p><?= escapar((string) $notificacao['mensagem']) ?></p>
                                <time datetime="<?= escapar((string) $notificacao['criada_em']) ?>">
                                    <?= escapar(formatarQuando((string) $notificacao['criada_em'])) ?>
                                </time>
                                <?php if ($link !== null): ?>
                                    <a class="notification-link" href="<?= escapar($link) ?>">Ver detalhes</a>
                                <?php endif; ?>
                            </div>

                            <?php if ((int) $notificacao['lida'] === 0): ?>
                                <form method="post" action="notificacao.php" class="notification-action">
                                    <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="acao" value="marcar_lida">
                                    <input type="hidden" name="notificacao_id" value="<?= (int) $notificacao['id'] ?>">
                                    <button type="submit" class="mark-read">Marcar como lida</button>
                                </form>
                            <?php endif; ?>
                        </article>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <?php if ($naoLidas > 0): ?>
                <div class="card-footer">
                    <form method="post" action="notificacao.php">
                        <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="acao" value="marcar_todas">
                        <button type="submit" class="cancel-button">Marcar todas como lidas</button>
                    </form>
                </div>
            <?php endif; ?>

        </section>

        <section class="settings-card">

            <div class="card-heading">
                <h2>Suas preferências</h2>
                <p>
                    Ative ou desative cada canal. As preferências ficam salvas na sua conta;
                    o envio por e-mail e WhatsApp será ativado quando a integração existir.
                    Novidades promocionais são opcionais.
                </p>
            </div>

            <form method="post" action="notificacao.php">
                <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="acao" value="salvar_preferencias">

                <div class="table-header" aria-hidden="true">
                    <span>TIPO DE NOTIFICAÇÃO</span>
                    <span>E-mail</span>
                    <span>WhatsApp</span>
                </div>

                <div class="notification-list">

                    <?php foreach ($tiposPreferencia as $tipo => $dadosTipo): ?>
                        <div class="notification-row">
                            <div class="notification-info">
                                <h3><?= escapar($dadosTipo['titulo']) ?></h3>
                                <p><?= escapar($dadosTipo['descricao']) ?></p>
                            </div>
                            <div class="switch-column">
                                <label class="switch">
                                    <input type="checkbox"
                                           name="preferencias[<?= escapar($tipo) ?>][email]"
                                           value="1"
                                           aria-label="<?= escapar($dadosTipo['titulo'] . ' por e-mail') ?>"
                                           <?= $preferencias[$tipo]['email'] ? 'checked' : '' ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                            <div class="switch-column">
                                <label class="switch">
                                    <input type="checkbox"
                                           name="preferencias[<?= escapar($tipo) ?>][whatsapp]"
                                           value="1"
                                           aria-label="<?= escapar($dadosTipo['titulo'] . ' por WhatsApp') ?>"
                                           <?= $preferencias[$tipo]['whatsapp'] ? 'checked' : '' ?>>
                                    <span class="slider"></span>
                                </label>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>

                <div class="card-footer">
                    <button class="save-button" type="submit">Salvar preferências</button>
                    <button class="cancel-button" type="reset">Cancelar</button>
                </div>
            </form>

        </section>

    </main>

</div>

  <script src="../js/main.js" defer></script>
</body>
</html>
