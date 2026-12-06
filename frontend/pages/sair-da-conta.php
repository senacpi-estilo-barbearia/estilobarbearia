<?php
session_start();

require_once __DIR__ . '/../../backend/models/usuario.php';
require_once __DIR__ . '/../../backend/services/image_upload_service.php';

if (!isset($_SESSION['usuario']['id'])) {
    header('Location: login.php');
    exit;
}

$usuarioModel = new Usuario();
$usuarioAtual = $usuarioModel->buscarPorId((int) $_SESSION['usuario']['id']);

if (!$usuarioAtual) {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

$nomeUsuario = trim((string) ($usuarioAtual['nome_completo'] ?? ''));
if ($nomeUsuario === '') {
    $nomeUsuario = trim((string) ($usuarioAtual['nome_usuario'] ?? ''));
}
$primeiraLetra = preg_match('/^./us', $nomeUsuario, $correspondencia) ? $correspondencia[0] : '?';
$nomeEscapado = htmlspecialchars($nomeUsuario, ENT_QUOTES, 'UTF-8');
$inicialEscapada = htmlspecialchars($primeiraLetra, ENT_QUOTES, 'UTF-8');
$fotoPerfil = (new ImageUploadService())->publicUrl((string) ($usuarioAtual['foto_perfil'] ?? ''));
?>
<!DOCTYPE html>
<html lang="pt-BR" data-sessao-real="cliente">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Confirme se deseja encerrar sua sessão.">
    <title>Sair da conta | Estilo Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/conta.css">
    <link rel="stylesheet" href="../css/navegacao.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>
<body>
    <div class="conta">
        <script>EstiloNavegacao.menuConta(null)</script>

        <main class="conta-conteudo" id="conteudo">
            <div class="conta-cabecalho">
                <p class="rotulo">[ SUA CONTA ]</p>
                <p class="estado-sessao"><span class="avatar" aria-hidden="true"><?php if ($fotoPerfil): ?><img src="<?= htmlspecialchars($fotoPerfil, ENT_QUOTES, 'UTF-8') ?>" alt=""><?php else: ?><?= $inicialEscapada ?><?php endif; ?></span><?= $nomeEscapado ?></p>
            </div>

            <div class="titulo-pagina">
                <h1>Sair da conta</h1>
                <p class="texto-suave" style="font-size:16px;line-height:1.5">Confirme se deseja encerrar sua sessão e voltar à página inicial.</p>
            </div>

            <div class="cartao-central">
                <section class="painel" aria-labelledby="sair-titulo">
                    <div class="cartao-topo">
                        <span class="emblema"><span class="icone i-sair-grande" aria-hidden="true"></span></span>
                        <a class="fechar" href="meuPerfil.php" data-voltar aria-label="Fechar e permanecer na conta"><span class="icone i-fechar" aria-hidden="true"></span></a>
                    </div>
                    <div class="acesso-texto">
                        <h2 id="sair-titulo">Já vai, <?= $nomeEscapado ?>?</h2>
                        <p style="line-height:1.5">Ao sair, sua sessão neste dispositivo será encerrada e você voltará à página inicial da Estilo Barbearia.</p>
                    </div>
                    <div class="caixa-info conta-atual">
                        <span class="avatar avatar--grande" aria-hidden="true"><?php if ($fotoPerfil): ?><img src="<?= htmlspecialchars($fotoPerfil, ENT_QUOTES, 'UTF-8') ?>" alt=""><?php else: ?><?= $inicialEscapada ?><?php endif; ?></span>
                        <div>
                            <strong><?= $nomeEscapado ?></strong>
                            <p>Conta conectada neste dispositivo</p>
                        </div>
                    </div>
                    <p style="font-size:14px;line-height:1.5">Sua conta continuará existindo. Para acessar novamente seus agendamentos e configurações, será necessário entrar.</p>
                    <hr class="divisor">
                    <div class="acoes">
                        <a class="btn-ouro" href="meuPerfil.php" data-voltar>Permanecer na conta</a>
                        <a class="btn" href="sessao-encerrada.php" data-sair-demo><span class="icone i-sair-branco" aria-hidden="true"></span>Sair e voltar ao início</a>
                    </div>
                </section>
            </div>
        </main>
    </div>

    <script src="../js/conta.js" defer></script>
</body>
</html>
