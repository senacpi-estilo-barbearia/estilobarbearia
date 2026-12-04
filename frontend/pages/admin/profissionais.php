<?php

require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/profissional.php';
require_once __DIR__ . '/../../../backend/models/servico.php';

$profissionalModel = new Profissional();
$servicoModel = new Servico();
$servicos = $servicoModel->listarTodos();
$errors = [];
$form = ['nome' => '', 'especialidade' => ''];
$selectedServices = [];
$expediente = [];
$editId = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);

if ($editId) {
    $profissional = $profissionalModel->buscar($editId);
    if (!$profissional) {
        admin_flash('error', 'Profissional não encontrado.');
        header('Location: profissionais.php');
        exit;
    }
    $form = $profissional;
    $selectedServices = $profissional['servico_ids']
        ? array_map('intval', explode(',', $profissional['servico_ids']))
        : [];
    $expediente = $profissionalModel->listarExpediente($editId);
} elseif (!$expediente) {
    foreach ([1, 2, 3, 4, 5] as $dia) {
        $expediente[$dia] = [['id' => 0, 'hora_inicio' => '09:00', 'hora_fim' => '19:00']];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_valid()) {
        admin_flash('error', 'Solicitação inválida. Atualize a página e tente novamente.');
        header('Location: profissionais.php');
        exit;
    }

    $acao = (string) ($_POST['acao'] ?? '');
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($acao === 'status' && $id) {
        $ativo = (string) ($_POST['ativo'] ?? '') === '1';
        try {
            if ($profissionalModel->alterarAtivo($id, $ativo)) {
                admin_flash('success', $ativo ? 'Profissional ativado.' : 'Profissional inativado.');
            } else {
                admin_flash('error', 'Não foi possível atualizar o profissional.');
            }
        } catch (PDOException $e) {
            admin_flash('error', 'Não foi possível atualizar o profissional.');
        }
        header('Location: profissionais.php');
        exit;
    }

    // Somente a ação de salvar altera o cadastro; qualquer outro valor é rejeitado.
    if ($acao !== 'salvar') {
        admin_flash('error', 'Ação inválida.');
        header('Location: profissionais.php');
        exit;
    }

    $form = [
        'nome' => trim((string) ($_POST['nome'] ?? '')),
        'especialidade' => trim((string) ($_POST['especialidade'] ?? ''))
    ];
    $selectedServices = array_values(array_unique(array_filter(
        array_map('intval', (array) ($_POST['servico_ids'] ?? [])),
        static fn (int $serviceId): bool => $serviceId > 0
    )));
    $expediente = [];
    foreach ((array) ($_POST['periodos'] ?? []) as $diaTexto => $periodos) {
        $dia = (int) $diaTexto;
        foreach ((array) $periodos as $periodo) {
            if (!is_array($periodo)) {
                continue;
            }
            $expediente[$dia][] = [
                'id' => (int) ($periodo['id'] ?? 0),
                'hora_inicio' => trim((string) ($periodo['inicio'] ?? '')),
                'hora_fim' => trim((string) ($periodo['fim'] ?? ''))
            ];
        }
    }
    $editId = $id ?: null;
    $serviceIds = array_map(static fn (array $service): int => (int) $service['id'], $servicos);

    $nomeTamanho = function_exists('mb_strlen') ? mb_strlen($form['nome'], 'UTF-8') : strlen($form['nome']);
    $especialidadeTamanho = function_exists('mb_strlen') ? mb_strlen($form['especialidade'], 'UTF-8') : strlen($form['especialidade']);
    if ($form['nome'] === '' || $nomeTamanho > 150) {
        $errors[] = 'Informe um nome com até 150 caracteres.';
    }
    if ($especialidadeTamanho > 150) {
        $errors[] = 'A especialidade deve ter até 150 caracteres.';
    }
    if (!$selectedServices) {
        $errors[] = 'Associe pelo menos um serviço ao profissional.';
    } elseif (array_diff($selectedServices, $serviceIds)) {
        $errors[] = 'A seleção contém um serviço inválido.';
    }
    if (!$expediente) {
        $errors[] = 'Selecione pelo menos um dia de expediente.';
    } else {
        foreach ($expediente as $dia => $periodos) {
            usort($periodos, static fn (array $a, array $b): int => strcmp($a['hora_inicio'], $b['hora_inicio']));
            for ($i = 0; $i < count($periodos); $i++) {
                $inicio = $periodos[$i]['hora_inicio'];
                $fim = $periodos[$i]['hora_fim'];
                if (
                    !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $inicio) ||
                    !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $fim) ||
                    strtotime("1970-01-01 $inicio") >= strtotime("1970-01-01 $fim")
                ) {
                    $errors[] = 'Informe horários válidos de início e fim.';
                    break;
                }
                for ($j = $i + 1; $j < count($periodos); $j++) {
                    if (
                        strtotime("1970-01-01 {$inicio}") < strtotime("1970-01-01 {$periodos[$j]['hora_fim']}") &&
                        strtotime("1970-01-01 {$periodos[$j]['hora_inicio']}") < strtotime("1970-01-01 {$fim}")
                    ) {
                        $errors[] = 'Os períodos de expediente não podem se sobrepor.';
                        break 2;
                    }
                }
            }
        }
    }

    if (!$errors) {
        try {
            $profissionalModel->salvar($form, $selectedServices, $expediente, $editId);
            admin_flash('success', $editId ? 'Profissional atualizado.' : 'Profissional cadastrado.');
            header('Location: profissionais.php');
            exit;
        } catch (PDOException $e) {
            $errors[] = 'Não foi possível salvar. Verifique se já existe um profissional com esse nome.';
        } catch (DomainException $e) {
            $errors[] = $e->getMessage();
        } catch (InvalidArgumentException | RuntimeException $e) {
            $errors[] = $e->getMessage();
        }
    }
}

$profissionais = $profissionalModel->listarTodos();
$flash = admin_take_flash();
admin_render_header('Profissionais', 'profissionais', 'Gerencie a equipe e os serviços que cada profissional realiza.');
?>
<?php if (!empty($flash['message'])): ?>
    <div class="admin-message <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= admin_e($flash['message']) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
    <div class="admin-message error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= admin_e($error) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<section class="admin-card">
    <h2><?= $editId ? 'Editar profissional' : 'Novo profissional' ?></h2>
    <form method="POST" action="profissionais.php<?= $editId ? '?editar=' . (int) $editId : '' ?>">
        <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="acao" value="salvar">
        <input type="hidden" name="id" value="<?= (int) ($editId ?? 0) ?>">
        <div class="admin-form-grid">
            <div class="admin-field">
                <label for="nome">Nome</label>
                <input id="nome" name="nome" maxlength="150" required value="<?= admin_e($form['nome']) ?>">
            </div>
            <div class="admin-field">
                <label for="especialidade">Especialidade</label>
                <input id="especialidade" name="especialidade" maxlength="150" value="<?= admin_e($form['especialidade'] ?? '') ?>">
            </div>
            <fieldset class="admin-field full">
                <legend>Serviços realizados</legend>
                <div class="admin-checklist">
                    <?php foreach ($servicos as $servico): ?>
                        <label>
                            <input type="checkbox" name="servico_ids[]" value="<?= (int) $servico['id'] ?>" <?= in_array((int) $servico['id'], $selectedServices, true) ? 'checked' : '' ?>>
                            <?= admin_e($servico['nome']) ?><?= (int) $servico['ativo'] ? '' : ' (inativo)' ?>
                        </label>
                    <?php endforeach; ?>
                    <?php if (!$servicos): ?><span class="admin-note">Cadastre um serviço antes de associá-lo.</span><?php endif; ?>
                </div>
            </fieldset>
            <fieldset class="admin-field full">
                <legend>Expediente semanal</legend>
                <?php
                $nomesDias = [1 => 'Segunda-feira', 2 => 'Terça-feira', 3 => 'Quarta-feira', 4 => 'Quinta-feira', 5 => 'Sexta-feira', 6 => 'Sábado', 7 => 'Domingo'];
                ?>
                <div class="expediente-grid">
                    <?php foreach ($nomesDias as $dia => $nomeDia): ?>
                        <?php
                        $periodosDia = $expediente[$dia] ?? [];
                        ?>
                        <div class="expediente-dia">
                            <strong><?= admin_e($nomeDia) ?></strong>
                            <div class="periodos-list" data-dia="<?= $dia ?>" data-next-index="<?= count($periodosDia) ?>">
                                <?php foreach ($periodosDia as $indicePeriodo => $periodo): ?>
                                    <div class="periodo-row">
                                        <input type="hidden" name="periodos[<?= $dia ?>][<?= $indicePeriodo ?>][id]" value="<?= (int) $periodo['id'] ?>">
                                        <input type="time" name="periodos[<?= $dia ?>][<?= $indicePeriodo ?>][inicio]" value="<?= admin_e($periodo['hora_inicio']) ?>" aria-label="Início de <?= admin_e($nomeDia) ?>">
                                        <span>até</span>
                                        <input type="time" name="periodos[<?= $dia ?>][<?= $indicePeriodo ?>][fim]" value="<?= admin_e($periodo['hora_fim']) ?>" aria-label="Fim de <?= admin_e($nomeDia) ?>">
                                        <button type="button" class="periodo-remover danger" aria-label="Remover período">Remover</button>
                                    </div>
                                <?php endforeach; ?>
                                <?php if (!$periodosDia): ?><span class="admin-note">Sem expediente neste dia.</span><?php endif; ?>
                            </div>
                            <button type="button" class="admin-button secondary periodo-adicionar" data-dia="<?= $dia ?>">Adicionar período</button>
                        </div>
                    <?php endforeach; ?>
                </div>
            </fieldset>
        </div>
        <div class="admin-form-actions">
            <button class="admin-button" type="submit" <?= !$servicos ? 'disabled' : '' ?>><?= $editId ? 'Salvar alterações' : 'Cadastrar profissional' ?></button>
            <?php if ($editId): ?><a class="admin-button secondary" href="profissionais.php">Cancelar</a><?php endif; ?>
        </div>
    </form>
</section>

<section class="admin-card">
    <h2>Equipe cadastrada</h2>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Profissional</th><th>Especialidade</th><th>Serviços</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($profissionais as $profissional): ?>
                <tr>
                    <td><strong><?= admin_e($profissional['nome']) ?></strong></td>
                    <td><?= admin_e($profissional['especialidade'] ?: 'Não informada') ?></td>
                    <td><?= admin_e($profissional['servicos'] ?: 'Nenhum serviço associado') ?></td>
                    <td><span class="admin-badge <?= (int) $profissional['ativo'] ? '' : 'inactive' ?>"><?= (int) $profissional['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                    <td>
                        <div class="admin-actions">
                            <a class="admin-button secondary" href="profissionais.php?editar=<?= (int) $profissional['id'] ?>">Editar</a>
                            <form class="admin-inline-form" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="acao" value="status">
                                <input type="hidden" name="id" value="<?= (int) $profissional['id'] ?>">
                                <input type="hidden" name="ativo" value="<?= (int) $profissional['ativo'] ? '0' : '1' ?>">
                                <button class="<?= (int) $profissional['ativo'] ? 'danger' : '' ?>" type="submit"><?= (int) $profissional['ativo'] ? 'Inativar' : 'Ativar' ?></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$profissionais): ?><tr><td class="admin-empty" colspan="5">Nenhum profissional cadastrado.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<script>
document.querySelectorAll('.periodo-adicionar').forEach(function (botao) {
    botao.addEventListener('click', function () {
        var dia = botao.dataset.dia;
        var lista = botao.previousElementSibling;
        var indice = parseInt(lista.dataset.nextIndex || '0', 10);
        lista.dataset.nextIndex = String(indice + 1);
        var linha = document.createElement('div');
        linha.className = 'periodo-row';
        linha.innerHTML =
            '<input type="hidden" name="periodos[' + dia + '][' + indice + '][id]" value="0">' +
            '<input type="time" name="periodos[' + dia + '][' + indice + '][inicio]" value="09:00" required>' +
            '<span>até</span>' +
            '<input type="time" name="periodos[' + dia + '][' + indice + '][fim]" value="12:00" required>' +
            '<button type="button" class="periodo-remover danger">Remover</button>';
        var vazio = lista.querySelector('.admin-note');
        if (vazio) vazio.remove();
        lista.appendChild(linha);
    });
});
document.addEventListener('click', function (evento) {
    if (evento.target.classList.contains('periodo-remover')) {
        evento.target.closest('.periodo-row').remove();
    }
});
</script>
<?php admin_render_footer(); ?>
