<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/fidelidade.php';

$model = new Fidelidade();
$mensagem = '';
$tipo = '';
$planos = $model->listarPlanos();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_valid()) {
        admin_flash('error', 'Solicitação inválida.');
    } elseif (($_POST['acao'] ?? '') === 'plano') {
        try {
            $model->alterarPlano((int) ($_POST['usuario_id'] ?? 0), (int) ($_POST['plano_id'] ?? 0));
            admin_flash('success', 'Plano do cliente atualizado.');
        } catch (Throwable $e) {
            admin_flash('error', $e->getMessage());
        }
    } elseif (($_POST['acao'] ?? '') === 'resgate') {
        try {
            if ($model->atualizarResgate((int) ($_POST['resgate_id'] ?? 0), (string) ($_POST['status'] ?? ''))) {
                admin_flash('success', 'Resgate atualizado.');
            } else {
                admin_flash('error', 'O resgate não está mais pendente.');
            }
        } catch (Throwable $e) {
            admin_flash('error', $e->getMessage());
        }
    }
    header('Location: fidelidade.php');
    exit;
}

$clientes = (new Usuario())->listarClientes();
$clientePlanos = [];
foreach ($clientes as $cliente) {
    $clientePlanos[] = [
        'cliente' => $cliente,
        'plano' => $model->planoDoUsuario((int) $cliente['id']),
        'saldo' => $model->saldo((int) $cliente['id'])
    ];
}
$resgates = $model->listarTodosResgates();
$flash = admin_take_flash();
admin_render_header('Fidelidade', 'fidelidade', 'Gerencie planos, pontos e solicitações de benefício.');
?>
<?php if (!empty($flash['message'])): ?><div class="admin-message <?= $flash['type'] === 'error' ? 'error' : '' ?>"><?= admin_e($flash['message']) ?></div><?php endif; ?>
<section class="admin-card">
    <h2>Planos disponíveis</h2>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Plano</th><th>Cortes/mês</th><th>Pontos</th><th>Desconto</th><th>Barba grátis</th></tr></thead><tbody>
        <?php foreach ($planos as $plano): ?><tr><td><strong><?= admin_e($plano['nome']) ?></strong></td><td><?= admin_e($plano['cortes_mensais']) ?></td><td><?= (int) $plano['multiplicador_pontos'] ?>x</td><td><?= (int) $plano['desconto_produtos'] ?>%</td><td><?= admin_e($plano['barba_gratis_mensais']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
</section>
<section class="admin-card">
    <h2>Clientes e planos</h2>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Cliente</th><th>Plano</th><th>Saldo</th><th>Alterar plano</th></tr></thead><tbody>
        <?php foreach ($clientePlanos as $item): ?>
            <tr>
                <td><?= admin_e($item['cliente']['nome_completo']) ?><br><?= admin_e($item['cliente']['email']) ?></td>
                <td><?= admin_e($item['plano']['nome'] ?? 'Bronze') ?></td>
                <td><?= (int) $item['saldo'] ?> pts</td>
                <td><form method="POST" class="admin-actions"><input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>"><input type="hidden" name="acao" value="plano"><input type="hidden" name="usuario_id" value="<?= (int) $item['cliente']['id'] ?>"><select name="plano_id"><?php foreach ($planos as $plano): ?><option value="<?= (int) $plano['id'] ?>" <?= (int) $plano['id'] === (int) ($item['plano']['id'] ?? 0) ? 'selected' : '' ?>><?= admin_e($plano['nome']) ?></option><?php endforeach; ?></select><button type="submit">Salvar</button></form></td>
            </tr>
        <?php endforeach; ?>
    </tbody></table></div>
</section>
<section class="admin-card">
    <h2>Solicitações de benefício</h2>
    <div class="admin-table-wrap"><table class="admin-table"><thead><tr><th>Cliente</th><th>Plano</th><th>Pontos</th><th>Status</th><th>Ação</th></tr></thead><tbody>
        <?php foreach ($resgates as $resgate): ?>
            <tr><td><?= admin_e($resgate['nome_completo']) ?></td><td><?= admin_e($resgate['plano_nome']) ?></td><td><?= (int) $resgate['pontos_utilizados'] ?></td><td><?= admin_e($resgate['status']) ?></td><td><?php if ($resgate['status'] === 'pendente'): ?><form method="POST" class="admin-actions"><input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>"><input type="hidden" name="acao" value="resgate"><input type="hidden" name="resgate_id" value="<?= (int) $resgate['id'] ?>"><select name="status"><option value="confirmado">Confirmar</option><option value="cancelado">Cancelar</option></select><button type="submit">Atualizar</button></form><?php else: ?>—<?php endif; ?></td></tr>
        <?php endforeach; ?>
        <?php if (!$resgates): ?><tr><td colspan="5" class="admin-empty">Nenhuma solicitação.</td></tr><?php endif; ?>
    </tbody></table></div>
</section>
<?php admin_render_footer(); ?>
