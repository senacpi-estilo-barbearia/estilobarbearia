<?php

session_start();

require_once __DIR__ . '/../../backend/models/usuario.php';
require_once __DIR__ . '/../../backend/models/agendamento.php';
require_once __DIR__ . '/../../backend/services/image_upload_service.php';

// Verificar autenticação
if (!isset($_SESSION['usuario'])) {
    header('Location: login.php');
    exit;
}

// Esta página é destinada aos clientes
if ($_SESSION['usuario']['tipo'] !== 'cliente') {
    header('Location: admin/index.php');
    exit;
}

$usuarioModel = new Usuario();
$imageService = new ImageUploadService();

$idUsuario = (int) $_SESSION['usuario']['id'];

// Buscar dados reais do usuário
$usuario = $usuarioModel->buscarPorId($idUsuario);

if (!$usuario) {
    $_SESSION = [];
    session_destroy();

    header('Location: login.php');
    exit;
}

// Token CSRF
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$mensagem = '';
$tipoMensagem = '';

// Função para proteger a saída HTML
function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

function formatarDataPerfil(string $data): string
{
    $dt = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
    return $dt ? $dt->format('d/m/Y') : $data;
}

function formatarHoraPerfil(string $hora): string
{
    return substr($hora, 0, 5);
}

function rotuloStatusPerfil(string $status): string
{
    $rotulos = [
        'confirmado' => 'Confirmado',
        'concluido' => 'Concluído',
        'cancelado' => 'Cancelado',
    ];

    return $rotulos[$status] ?? ucfirst($status);
}

function classeStatusPerfil(string $status): string
{
    return in_array($status, ['confirmado', 'concluido', 'cancelado'], true)
        ? $status
        : 'pendente';
}

// Processar atualização do perfil
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $token = $_POST['csrf_token'] ?? '';

    if (
        !is_string($token) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {

        $mensagem = 'Solicitação inválida. Atualize a página.';
        $tipoMensagem = 'erro';

    } elseif (($_POST['acao'] ?? '') === 'atualizar_foto') {
        $novaFoto = null;
        try {
            $novaFoto = $imageService->upload($_FILES['foto_perfil'] ?? null, 'perfis');
            if ($novaFoto === null) {
                throw new RuntimeException('Selecione uma imagem para enviar.');
            }
            $fotoAnterior = (string) ($usuario['foto_perfil'] ?? '');
            $usuarioModel->atualizarFotoPerfil($idUsuario, $novaFoto);
            $usuario = $usuarioModel->buscarPorId($idUsuario);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

            $avisoLimpeza = '';
            if ($fotoAnterior !== '' && $fotoAnterior !== $novaFoto && $imageService->publicUrl($fotoAnterior)) {
                try {
                    $imageService->delete($fotoAnterior);
                } catch (RuntimeException $e) {
                    $avisoLimpeza = ' A imagem anterior não pôde ser removida.';
                }
            }
            $mensagem = 'Foto de perfil atualizada.' . $avisoLimpeza;
            $tipoMensagem = 'sucesso';
        } catch (PDOException $e) {
            if ($novaFoto !== null) {
                $imageService->delete($novaFoto);
            }
            $mensagem = 'Não foi possível salvar a foto de perfil. Tente novamente.';
            $tipoMensagem = 'erro';
        } catch (InvalidArgumentException | RuntimeException $e) {
            if ($novaFoto !== null) {
                $imageService->delete($novaFoto);
            }
            $mensagem = $e->getMessage();
            $tipoMensagem = 'erro';
        }
    } elseif (($_POST['acao'] ?? '') === 'remover_foto') {
        $fotoAnterior = (string) ($usuario['foto_perfil'] ?? '');
        try {
            $usuarioModel->atualizarFotoPerfil($idUsuario, null);
            $usuario = $usuarioModel->buscarPorId($idUsuario);
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
            $mensagem = 'Foto de perfil removida.';
            $tipoMensagem = 'sucesso';
            if ($fotoAnterior !== '' && $imageService->publicUrl($fotoAnterior)) {
                try {
                    $imageService->delete($fotoAnterior);
                } catch (RuntimeException $e) {
                    $mensagem .= ' O arquivo antigo não pôde ser removido.';
                }
            }
        } catch (PDOException $e) {
            $mensagem = 'Não foi possível remover a foto de perfil. Tente novamente.';
            $tipoMensagem = 'erro';
        }
    } else {

        $dados = [
            'nome_completo' => trim($_POST['nome_completo'] ?? ''),
            'nome_usuario' => trim($_POST['nome_usuario'] ?? ''),
            'email' => strtolower(trim($_POST['email'] ?? '')),
            'telefone' => trim($_POST['telefone'] ?? ''),
            'data_nascimento' => trim($_POST['data_nascimento'] ?? '')
        ];

        // Validar nome
        if ($dados['nome_completo'] === '') {

            $mensagem = 'Informe seu nome completo.';

        // Validar e-mail
        } elseif (!filter_var($dados['email'], FILTER_VALIDATE_EMAIL)) {

            $mensagem = 'Informe um e-mail válido.';

        // Validar nome de usuário
        } elseif (
            $dados['nome_usuario'] !== '' &&
            !preg_match('/^[a-zA-Z0-9._]+$/', $dados['nome_usuario'])
        ) {

            $mensagem = 'Nome de usuário inválido.';

        // Validar data
        } elseif ($dados['data_nascimento'] !== '' && (
            !DateTime::createFromFormat(
                '!Y-m-d',
                $dados['data_nascimento']
            ) ||
            DateTime::createFromFormat(
                '!Y-m-d',
                $dados['data_nascimento']
            )->format('Y-m-d') !== $dados['data_nascimento']
        )) {

            $mensagem = 'Informe uma data de nascimento válida.';

        } else {

            // Verificar se o e-mail pertence a outro usuário
            $emailExistente = $usuarioModel->buscarPorEmail(
                $dados['email']
            );

            if (
                $emailExistente &&
                (int) $emailExistente['id'] !== $idUsuario
            ) {

                $mensagem = 'Este e-mail já está sendo utilizado por outra conta.';

            } else {

                try {

                    $usuarioModel->atualizarPerfil(
                        $idUsuario,
                        $dados
                    );

                    // Atualizar dados da sessão
                    $_SESSION['usuario']['nome'] = $dados['nome_completo'];
                    $_SESSION['usuario']['email'] = $dados['email'];

                    // Atualizar dados exibidos
                    $usuario = $usuarioModel->buscarPorId($idUsuario);

                    // Renovar token
                    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                    $mensagem = 'Seus dados foram atualizados com sucesso!';
                    $tipoMensagem = 'sucesso';

                } catch (PDOException $e) {

                    $mensagem = 'Não foi possível atualizar seus dados. Verifique se o nome de usuário já está sendo utilizado.';
                    $tipoMensagem = 'erro';

                }

            }
        }

        if ($mensagem !== '' && $tipoMensagem === '') {
            $tipoMensagem = 'erro';
        }

    }
}

// Dados para exibição
$nome = $usuario['nome_completo'];
$nomeUsuario = $usuario['nome_usuario'] ?? '';
$email = $usuario['email'];
$telefone = $usuario['telefone'] ?? '';
$nascimento = $usuario['data_nascimento'] ?? '';

$inicial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($nome, 0, 1));
$fotoPerfil = $imageService->publicUrl((string) ($usuario['foto_perfil'] ?? ''));

// Próximo agendamento do cliente
$proximoAgendamento = null;
$erroAgendamentos = '';

try {
    $agendamentoModel = new Agendamento();
    $proximos = $agendamentoModel->listarProximos($idUsuario);
    $proximoAgendamento = $proximos[0] ?? null;
} catch (PDOException $e) {
    error_log('Erro ao carregar próximo agendamento do cliente: ' . $e->getMessage());
    $erroAgendamentos = 'Não foi possível carregar seu próximo agendamento agora.';
}

?>
<!DOCTYPE html>
<html lang="pt-BR" data-sessao-real="cliente">
<head>
    <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Estilo Barbearia | Meu Perfil</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="../css/meuPerfil.css">

    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/navegacao.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
    <style>
        .profile-message {
            padding: 14px 18px;
            border-radius: 8px;
            font-size: 14px;
        }
        .profile-message.sucesso {
            background: rgba(46, 160, 67, 0.15);
            border: 1px solid #2ea043;
            color: #7ee787;
        }
        .profile-message.erro {
            background: rgba(220, 53, 69, 0.15);
            border: 1px solid #dc3545;
            color: #ff8b94;
        }
    </style>
</head>

<body>

<div class="dashboard">

    <!-- SIDEBAR -->
    <script>EstiloNavegacao.menuConta('perfil')</script>


    <!-- CONTEÚDO PRINCIPAL -->
    <main class="main-content">

        <!-- CABEÇALHO -->
        <header class="top-header">

            <span class="section-label">[ SUA CONTA ]</span>

            <div class="user-info">
                <div class="user-avatar-small"><?= escapar($inicial) ?></div>
                <span><?= escapar($nome) ?></span>
            </div>

        </header>

        <?php if ($mensagem !== ''): ?>
            <div class="profile-message <?= escapar($tipoMensagem) ?>" role="alert">
                <?= escapar($mensagem) ?>
            </div>
        <?php endif; ?>

        <!-- TÍTULO -->
        <section class="page-title">

            <h1>Meu perfil</h1>

            <p>
                Seu jeito, seus dados. Mantenha as informações da sua conta em dia.
            </p>

        </section>


        <!-- PRÓXIMO AGENDAMENTO -->
        <section class="next-appointment" aria-labelledby="proximo-agendamento-titulo">

            <div class="next-appointment-heading">
                <div>
                    <span class="section-label">[ PRÓXIMO AGENDAMENTO ]</span>
                    <h2 id="proximo-agendamento-titulo">Seu próximo horário</h2>
                </div>

                <a class="next-appointment-link" href="meusAgendamentos.php">
                    Ver meus agendamentos
                </a>
            </div>

            <?php if ($proximoAgendamento): ?>
                <?php
                    $dataProximo = DateTimeImmutable::createFromFormat('!Y-m-d', (string) $proximoAgendamento['data_agendamento']);
                    $mesesCurtos = ['JAN', 'FEV', 'MAR', 'ABR', 'MAI', 'JUN', 'JUL', 'AGO', 'SET', 'OUT', 'NOV', 'DEZ'];
                    $diasCurtos = ['DOM', 'SEG', 'TER', 'QUA', 'QUI', 'SEX', 'SÁB'];
                ?>

                <div class="next-appointment-card">
                    <div class="next-appointment-date" aria-hidden="true">
                        <?php if ($dataProximo): ?>
                            <span class="month"><?= escapar($mesesCurtos[(int) $dataProximo->format('n') - 1]) ?></span>
                            <strong><?= escapar($dataProximo->format('d')) ?></strong>
                            <span class="weekday"><?= escapar($diasCurtos[(int) $dataProximo->format('w')]) ?></span>
                        <?php else: ?>
                            <strong>--</strong>
                        <?php endif; ?>
                    </div>

                    <div class="next-appointment-info">
                        <span class="next-appointment-time">
                            <?= escapar(formatarDataPerfil((string) $proximoAgendamento['data_agendamento'])) ?>
                            · <?= escapar(formatarHoraPerfil((string) $proximoAgendamento['hora_agendamento'])) ?>
                        </span>

                        <h3><?= escapar((string) $proximoAgendamento['servico']) ?></h3>

                        <p>
                            com <?= escapar((string) $proximoAgendamento['profissional']) ?>
                            · <?= (int) $proximoAgendamento['duracao_minutos'] ?> min
                            · R$ <?= number_format((float) $proximoAgendamento['preco'], 2, ',', '.') ?>
                        </p>
                    </div>

                    <span class="next-appointment-status status-<?= escapar(classeStatusPerfil((string) $proximoAgendamento['status'])) ?>">
                        <?= escapar(rotuloStatusPerfil((string) $proximoAgendamento['status'])) ?>
                    </span>
                </div>
            <?php elseif ($erroAgendamentos !== ''): ?>
                <p class="next-appointment-empty" role="alert"><?= escapar($erroAgendamentos) ?></p>
            <?php else: ?>
                <p class="next-appointment-empty">
                    Você ainda não tem agendamentos futuros.
                    <a href="escolha-serviço.php">Agende seu próximo horário</a>.
                </p>
            <?php endif; ?>

        </section>


        <!-- FOTO DE PERFIL -->
        <section class="profile-card">

            <div class="profile-photo"><?= escapar($inicial) ?></div>

            <div class="profile-description">

                <h2><?= escapar($nome) ?></h2>

                <p>
                    <?= $fotoPerfil ? 'Sua foto de perfil está atualizada.' : 'Sem foto de perfil. Sua inicial aparece no lugar da imagem.' ?>
                </p>

            </div>

            <div class="photo-actions">

                <button
                    type="button"
                    class="photo-button"
                    disabled
                    title="Funcionalidade ainda não implementada"
                >
                    <span>▧</span>
                    Trocar foto
                </button>

                <button class="remove-photo" type="button" disabled>
                    Remover foto
                </button>

            </div>

        </section>


        <!-- DADOS PESSOAIS -->
        <form class="personal-card" method="POST" action="meuPerfil.php">

            <input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">

            <div class="card-heading">

                <h2>Dados pessoais</h2>

                <p>
                    Atualize suas informações pessoais.
                </p>

            </div>


            <!-- PRIMEIRA LINHA -->
            <div class="form-row">

                <div class="form-group">

                    <label for="fullname">Nome completo</label>

                    <input
                        type="text"
                        id="fullname"
                        name="nome_completo"
                        value="<?= escapar($nome) ?>"
                        placeholder="Digite seu nome completo"
                        maxlength="150"
                        autocomplete="name"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="username">Nome de usuário</label>

                    <input
                        type="text"
                        id="username"
                        name="nome_usuario"
                        value="<?= escapar($nomeUsuario) ?>"
                        placeholder="Não informado"
                        maxlength="50"
                    >

                    <small>
                        Use letras, números, ponto ou sublinhado, sem espaços.
                    </small>

                </div>

            </div>


            <!-- SEGUNDA LINHA -->
            <div class="form-row">

                <div class="form-group">

                    <label for="email">E-mail</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="<?= escapar($email) ?>"
                        placeholder="Adicione seu e-mail"
                        maxlength="191"
                        autocomplete="email"
                        required
                    >

                </div>


                <div class="form-group">

                    <label for="phone">Telefone</label>

                    <input
                        type="tel"
                        id="phone"
                        name="telefone"
                        value="<?= escapar($telefone) ?>"
                        placeholder="(DDD) + número"
                        maxlength="20"
                        autocomplete="tel"
                    >

                </div>

            </div>


            <!-- TERCEIRA LINHA -->
            <div class="form-row last-row">

                <div class="form-group">

                    <label for="birthdate">Data de nascimento</label>

                    <input
                        type="date"
                        id="birthdate"
                        name="data_nascimento"
                        value="<?= escapar($nascimento) ?>"
                        autocomplete="bday"
                    >

                </div>


                <div class="form-notice">

                    <span>ⓘ</span>

                    <p>
                        Suas informações são utilizadas para personalizar sua experiência na Estilo Barbearia.
                    </p>

                </div>

            </div>


            <div class="form-divider"></div>


            <!-- BOTÕES -->
            <div class="form-actions">

                <button type="submit" class="save-button">
                    Salvar alterações
                </button>

                <button type="reset" class="cancel-button">
                    Cancelar
                </button>

                <span class="form-hint">
                    Revise seus dados antes de salvar.
                </span>

            </div>

        </form>

    </main>

</div>

  <script src="../js/main.js" defer></script>
</body>
</html>
