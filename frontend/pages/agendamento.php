<?php
session_start();

require_once __DIR__ . '/../../backend/config/agendamento.config.php';
require_once __DIR__ . '/../../backend/services/auth_guard.php';
require_once __DIR__ . '/../../backend/models/agendamento.php';

if (!verificarContaSessao('cliente')) {
    header('Location: login.php');
    exit;
}

$model = new Agendamento();

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

if (!isset($_SESSION['agendamento_draft'])) {
    $_SESSION['agendamento_draft'] = [];
}
$draft = &$_SESSION['agendamento_draft'];
$mensagem = '';
$step = (int) ($_GET['etapa'] ?? 1);
$concluido = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $mensagem = 'Solicitação inválida. Atualize a página.';
    } else {
        $acao = $_POST['acao'] ?? '';
        if ($acao === 'servico') {
            $ids = array_values(array_unique(array_filter(
                array_map('intval', (array) ($_POST['servico_ids'] ?? [])),
                static fn (int $id): bool => $id > 0
            )));
            $servicosSelecionados = $model->buscarServicos($ids);
            if (count($servicosSelecionados) === count($ids) && $ids) {
                $draft['servico_ids'] = array_map(
                    static fn (array $servico): int => (int) $servico['id'],
                    $servicosSelecionados
                );
                $step = 2;
            } else {
                $mensagem = 'Selecione pelo menos um serviço válido.';
            }
        } elseif ($acao === 'profissional') {
            $id = (int) ($_POST['profissional_id'] ?? 0);
            if (
                isset($draft['servico_ids']) &&
                $model->buscarProfissional($id, $draft['servico_ids'])
            ) {
                $draft['profissional_id'] = $id;
                $step = 3;
            } else {
                $mensagem = 'Selecione um profissional válido.';
            }
        } elseif ($acao === 'data') {
            $data = trim((string) ($_POST['data'] ?? ''));
            $dia = DateTime::createFromFormat('Y-m-d', $data);
            if ($dia && $dia->format('Y-m-d') === $data) {
                $draft['data'] = $data;
                $step = 4;
            } else {
                $mensagem = 'Escolha uma data disponível.';
            }
        } elseif ($acao === 'confirmar') {
            $hora = trim((string) ($_POST['hora'] ?? ''));
            if (!isset($draft['servico_ids'], $draft['profissional_id'], $draft['data'])) {
                $mensagem = 'Complete todas as etapas do agendamento.';
            } else {
                try {
                    $id = $model->criar(
                        (int) $_SESSION['usuario']['id'],
                        $draft['servico_ids'],
                        (int) $draft['profissional_id'],
                        $draft['data'],
                        $hora
                    );
                    $concluido = true;
                    $_SESSION['ultimo_agendamento_id'] = $id;
                    $_SESSION['agendamento_draft'] = [];
                    $draft = [];
                } catch (PDOException $e) {
                    error_log('Falha ao criar agendamento: ' . $e->getMessage());
                    $mensagem = 'Não foi possível confirmar o agendamento. Tente novamente.';
                } catch (InvalidArgumentException | RuntimeException $e) {
                    $mensagem = $e->getMessage();
                }
            }
        }
    }
}

$servicos = $model->listarServicos();
$profissionais = isset($draft['servico_ids'])
    ? $model->listarProfissionais($draft['servico_ids'])
    : $model->listarProfissionais();
$servicosSelecionados = isset($draft['servico_ids'])
    ? $model->buscarServicos($draft['servico_ids'])
    : [];
$profissional = isset($draft['profissional_id'], $draft['servico_ids'])
    ? $model->buscarProfissional((int) $draft['profissional_id'], $draft['servico_ids'])
    : null;
$step = max(1, min(4, $step));
if ($step >= 2 && !$servicosSelecionados) {
    $step = 1;
} elseif ($step >= 3 && !$profissional) {
    $step = 2;
} elseif ($step >= 4 && empty($draft['data'])) {
    $step = 3;
}
$datas = [];
for ($i = 0; $i <= AGENDAMENTO_HORIZONTE_DIAS; $i++) {
    $dia = new DateTimeImmutable("+$i days");
    if ($dia->format('Y-m-d') >= (new DateTimeImmutable())->format('Y-m-d')) {
        $datas[] = $dia->format('Y-m-d');
    }
}
$horarios = [];
if (isset($draft['profissional_id'], $draft['data'], $draft['servico_ids'])) {
    $duracaoTotal = array_sum(array_map(
        static fn (array $servico): int => (int) $servico['duracao_minutos'],
        $servicosSelecionados
    ));
    $horarios = $model->horariosDisponiveis(
        (int) $draft['profissional_id'],
        $draft['data'],
        $duracaoTotal
    );
}

$formData = [
    'domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Novo agendamento | Estilo Barbearia</title>
<link rel="stylesheet" href="../css/site-responsive.css">
<link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
<style>
:root{--bg:#0a0a0a;--card:#161616;--gold:#e9c664;--gray:#999;--border:rgba(255,255,255,.09)}
*{box-sizing:border-box}body{margin:0;background:var(--bg);color:#fff;font-family:'Instrument Sans',sans-serif}.wrap{max-width:1100px;margin:auto;padding:50px 24px}.steps{display:flex;justify-content:center;gap:18px;margin-bottom:24px}.step{color:#777;font-size:13px;font-weight:700}.step.active{color:var(--gold)}h1{text-align:center;font-family:'Kadwa',serif;text-transform:uppercase}.summary,.alert{max-width:700px;margin:0 auto 24px;padding:14px 20px;border:1px solid var(--gold);border-radius:12px;color:var(--gold);text-align:center}.alert{border-color:#dc3545;color:#ff8b94}.grid{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}.card{padding:22px;background:var(--card);border:1px solid var(--border);border-radius:12px}.card h2{font-family:'Kadwa',serif;font-size:20px}.card strong{color:var(--gold);font-size:22px}.card p{color:var(--gray);line-height:1.5}.card button,.btn{width:100%;margin-top:12px;padding:13px;border:0;border-radius:8px;background:var(--gold);color:#111;font-weight:700;cursor:pointer}.card button:hover,.btn:hover{background:#d6b451}.dates,.times{display:grid;grid-template-columns:repeat(5,1fr);gap:10px}.dates form button,.times form button{padding:14px 8px;background:var(--card);border:1px solid var(--border);border-radius:8px;color:#fff;cursor:pointer}.dates form button:hover,.times form button:not([disabled]):hover{border-color:var(--gold);color:var(--gold)}.times form button[disabled]{opacity:.35;cursor:not-allowed}.nav{display:flex;justify-content:center;gap:12px;margin-top:30px}.nav a{color:var(--gray);text-decoration:none;padding:13px 20px;border:1px solid var(--border);border-radius:8px}.success{text-align:center;padding:80px 20px}.success h1{font-size:42px}.success a{display:inline-block;margin-top:20px;padding:14px 24px;border-radius:8px;background:var(--gold);color:#111;text-decoration:none;font-weight:700}@media(max-width:700px){.grid{grid-template-columns:1fr}.dates{grid-template-columns:repeat(3,1fr)}.times{grid-template-columns:repeat(3,1fr)}.steps{flex-wrap:wrap}}
</style>
</head>
<body>
<main class="wrap">
<?php if ($concluido): ?>
<section class="success">
<h1>Agendamento concluído</h1>
<p>Seu horário foi confirmado com sucesso.</p>
<a href="meusAgendamentos.php">Ver meus agendamentos</a>
</section>
<?php else: ?>
<div class="steps">
<span class="step <?= $step === 1 ? 'active' : '' ?>">1 Serviço</span>
<span class="step <?= $step === 2 ? 'active' : '' ?>">2 Profissional</span>
<span class="step <?= $step === 3 ? 'active' : '' ?>">3 Data</span>
<span class="step <?= $step === 4 ? 'active' : '' ?>">4 Horário</span>
</div>
<h1><?= $step === 1 ? 'Escolha o serviço' : ($step === 2 ? 'Escolha o profissional' : ($step === 3 ? 'Escolha a data' : 'Escolha o horário')) ?></h1>
<?php if ($mensagem): ?><div class="alert"><?= escapar($mensagem) ?></div><?php endif; ?>

<?php if ($step === 1): ?>
<form method="POST">
<input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>">
<input type="hidden" name="acao" value="servico">
<div class="grid">
<?php foreach ($servicos as $item): ?>
<article class="card">
<h2><?= escapar($item['nome']) ?></h2><strong>R$ <?= number_format((float) $item['preco'], 2, ',', '.') ?></strong>
<p><?= escapar($item['descricao']) ?></p><p><?= (int) $item['duracao_minutos'] ?> minutos</p>
<label><input type="checkbox" name="servico_ids[]" value="<?= (int) $item['id'] ?>" <?= isset($draft['servico_ids']) && in_array((int) $item['id'], $draft['servico_ids'], true) ? 'checked' : '' ?>> Selecionar</label>
</article>
<?php endforeach; ?>
</div>
<div class="nav"><button class="btn" type="submit">Continuar</button></div>
</form>
<?php elseif ($step === 2): ?>
<div class="summary"><?= escapar(implode(' + ', array_column($servicosSelecionados, 'nome'))) ?> · R$ <?= number_format(array_sum(array_map(static fn (array $s): float => (float) $s['preco'], $servicosSelecionados)), 2, ',', '.') ?> · <?= (int) array_sum(array_column($servicosSelecionados, 'duracao_minutos')) ?> min</div>
<div class="grid">
<?php foreach ($profissionais as $item): ?>
<article class="card"><h2><?= escapar($item['nome']) ?></h2><p><?= escapar($item['especialidade']) ?></p><form method="POST"><input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>"><input type="hidden" name="acao" value="profissional"><input type="hidden" name="profissional_id" value="<?= (int) $item['id'] ?>"><button>Selecionar</button></form></article>
<?php endforeach; ?>
</div>
<?php elseif ($step === 3): ?>
<div class="summary"><?= escapar(implode(' + ', array_column($servicosSelecionados, 'nome'))) ?> · <?= escapar($profissional['nome']) ?></div>
<div class="dates">
<?php foreach ($datas as $data): $dia = new DateTimeImmutable($data); ?>
<form method="POST"><input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>"><input type="hidden" name="acao" value="data"><input type="hidden" name="data" value="<?= escapar($data) ?>"><button><?= $dia->format('d/m') ?><br><small><?= $formData[(int) $dia->format('w')] ?></small></button></form>
<?php endforeach; ?>
</div>
<?php elseif ($step === 4): ?>
<div class="summary"><?= escapar(implode(' + ', array_column($servicosSelecionados, 'nome'))) ?> · <?= escapar($profissional['nome']) ?> · <?= (new DateTimeImmutable($draft['data']))->format('d/m/Y') ?></div>
<div class="times">
<?php foreach ($horarios as $item): ?>
<form method="POST"><input type="hidden" name="csrf_token" value="<?= escapar($_SESSION['csrf_token']) ?>"><input type="hidden" name="acao" value="confirmar"><input type="hidden" name="hora" value="<?= escapar($item['hora']) ?>"><button <?= $item['disponivel'] ? '' : 'disabled' ?>><?= escapar($item['hora']) ?></button></form>
<?php endforeach; ?>
</div>
<?php endif; ?>
<div class="nav"><a href="meusAgendamentos.php">Cancelar</a><?php if ($step > 1): ?><a href="?etapa=<?= $step - 1 ?>">Voltar</a><?php endif; ?></div>
<?php endif; ?>
</main>
</body>
</html>
