<?php
require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/pedido.php';

$model = new Pedido();
$errors = [];
$statusPermitidos = Pedido::STATUS;
$transicoes = [
    'pendente' => ['em_preparacao' => 'Iniciar preparação', 'cancelado' => 'Cancelar pedido'],
    'em_preparacao' => ['pronto_retirada' => 'Marcar pronto para retirada', 'cancelado' => 'Cancelar pedido'],
    'pronto_retirada' => ['concluido' => 'Marcar como concluído']
];

$inicio = trim((string) ($_GET['inicio'] ?? ''));
$fim = trim((string) ($_GET['fim'] ?? ''));
$statusFiltro = trim((string) ($_GET['status'] ?? ''));
$validarData = static function (string $valor): bool {
    $data = DateTimeImmutable::createFromFormat('!Y-m-d', $valor);
    return $data !== false && $data->format('Y-m-d') === $valor;
};

if ($inicio !== '' && !$validarData($inicio)) {
    $errors[] = 'A data inicial é inválida.';
    $inicio = '';
}
if ($fim !== '' && !$validarData($fim)) {
    $errors[] = 'A data final é inválida.';
    $fim = '';
}
if ($inicio !== '' && $fim !== '' && $inicio > $fim) {
    $errors[] = 'A data inicial não pode ser posterior à data final.';
    $inicio = '';
    $fim = '';
}
if ($statusFiltro !== '' && !isset($statusPermitidos[$statusFiltro])) {
    $errors[] = 'O status selecionado é inválido.';
    $statusFiltro = '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = filter_input(INPUT_POST, 'pedido_id', FILTER_VALIDATE_INT);
    $novoStatus = (string) ($_POST['status'] ?? '');
    $confirmarPagamento = (($_POST['acao'] ?? '') === 'confirmar_pagamento');
    if (!admin_csrf_valid()) {
        admin_flash('error', 'Solicitação inválida. Atualize a página e tente novamente.');
    } elseif ($confirmarPagamento && $id && $id > 0) {
        try {
            if ($model->confirmarPagamento($id)) {
                admin_flash('success', 'Pagamento confirmado na retirada.');
            } else {
                admin_flash('error', 'O pedido precisa estar concluído e ainda não pago.');
            }
        } catch (PDOException $e) {
            admin_flash('error', 'Não foi possível confirmar o pagamento.');
        }
    } elseif (!$id || $id < 1 || !isset($statusPermitidos[$novoStatus])) {
        admin_flash('error', 'Pedido ou status inválido.');
    } else {
        try {
            if ($model->atualizarStatus($id, $novoStatus)) {
                admin_flash('success', 'Status do pedido atualizado.');
            } else {
                admin_flash('error', 'Esta transição de status não é permitida.');
            }
        } catch (PDOException $e) {
            admin_flash('error', 'Não foi possível atualizar o pedido. Tente novamente.');
        }
    }
    header('Location: pedidos.php');
    exit;
}

$pedidoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$pedido = false;
$itensPedido = [];
$pedidos = [];
$erroBanco = false;
try {
    if ($pedidoId !== null && $pedidoId !== false && $pedidoId > 0) {
        $pedido = $model->buscarAdmin($pedidoId);
        if ($pedido) {
            $itensPedido = $model->listarItens($pedidoId);
        } else {
            $errors[] = 'Pedido não encontrado.';
        }
    } elseif ($pedidoId !== null) {
        $errors[] = 'Identificador de pedido inválido.';
    }
    $pedidos = $model->listarAdmin(
        $inicio !== '' ? $inicio : null,
        $fim !== '' ? $fim : null,
        $statusFiltro !== '' ? $statusFiltro : null
    );
} catch (PDOException $e) {
    $erroBanco = true;
}

$flash = admin_take_flash();
admin_render_header('Pedidos', 'pedidos', 'Consulte pedidos, filtre resultados e acompanhe o fluxo de retirada.');
?>
<?php if (!empty($flash['message'])): ?>
    <div class="admin-message <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= admin_e($flash['message']) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
    <div class="admin-message error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= admin_e($error) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>
<?php if ($erroBanco): ?>
    <div class="admin-message error" role="alert">Não foi possível carregar os pedidos. Tente novamente mais tarde.</div>
<?php endif; ?>

<section class="admin-card">
    <h2>Filtrar pedidos</h2>
    <form method="GET" action="pedidos.php" class="admin-form-grid">
        <div class="admin-field">
            <label for="inicio">Criados a partir de</label>
            <input id="inicio" name="inicio" type="date" value="<?= admin_e($inicio) ?>">
        </div>
        <div class="admin-field">
            <label for="fim">Criados até</label>
            <input id="fim" name="fim" type="date" value="<?= admin_e($fim) ?>">
        </div>
        <div class="admin-field">
            <label for="status">Status do pedido</label>
            <select id="status" name="status">
                <option value="">Todos</option>
                <?php foreach ($statusPermitidos as $key => $label): ?>
                    <option value="<?= admin_e($key) ?>" <?= $statusFiltro === $key ? 'selected' : '' ?>><?= admin_e($label) ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="admin-form-actions">
            <button class="admin-button" type="submit">Aplicar filtros</button>
            <a class="admin-button secondary" href="pedidos.php">Limpar</a>
        </div>
    </form>
</section>

<?php if ($pedido): ?>
    <?php $proximosStatus = $transicoes[$pedido['status']] ?? []; ?>
    <section class="admin-card">
        <h2>Pedido #<?= (int) $pedido['id'] ?></h2>
        <p><strong>Cliente:</strong> <?= admin_e($pedido['nome_completo']) ?> · <?= admin_e($pedido['email']) ?></p>
        <p><strong>Criado:</strong> <?= admin_e((new DateTimeImmutable($pedido['criado_em']))->format('d/m/Y H:i')) ?></p>
        <p><strong>Status:</strong> <?= admin_e($statusPermitidos[$pedido['status']] ?? $pedido['status']) ?></p>
        <p><strong>Pagamento:</strong>
            <?= $pedido['status_pagamento'] === 'pago'
                ? 'Pago na retirada'
                : 'Pendente — pagamento presencial na retirada' ?>
        </p>
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead><tr><th>Produto (no pedido)</th><th>Preço unitário</th><th>Quantidade</th><th>Subtotal</th></tr></thead>
                <tbody>
                <?php foreach ($itensPedido as $item): ?>
                    <tr>
                        <td><?= admin_e($item['nome_produto']) ?></td>
                        <td>R$ <?= number_format((float) $item['preco_unitario'], 2, ',', '.') ?></td>
                        <td><?= (int) $item['quantidade'] ?></td>
                        <td>R$ <?= number_format((float) $item['subtotal'], 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr><th colspan="3">Total do pedido</th><th>R$ <?= number_format((float) $pedido['total'], 2, ',', '.') ?></th></tr>
                </tbody>
            </table>
        </div>
        <?php if ($proximosStatus): ?>
            <form method="POST" action="pedidos.php" class="admin-form-actions">
                <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="pedido_id" value="<?= (int) $pedido['id'] ?>">
                <div class="admin-field">
                    <label for="novo_status">Atualizar status</label>
                    <select id="novo_status" name="status" required>
                        <?php foreach ($proximosStatus as $key => $label): ?>
                            <option value="<?= admin_e($key) ?>"><?= admin_e($label) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="admin-button" type="submit">Atualizar pedido</button>
            </form>
        <?php endif; ?>
        <?php if ($pedido['status'] === 'concluido' && $pedido['status_pagamento'] !== 'pago'): ?>
            <form method="POST" action="pedidos.php" class="admin-form-actions">
                <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                <input type="hidden" name="pedido_id" value="<?= (int) $pedido['id'] ?>">
                <input type="hidden" name="acao" value="confirmar_pagamento">
                <button class="admin-button" type="submit">Confirmar pagamento recebido na retirada</button>
            </form>
        <?php endif; ?>
    </section>
<?php endif; ?>

<section class="admin-card">
    <h2>Pedidos encontrados</h2>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Pedido</th><th>Cliente</th><th>Criado em</th><th>Total</th><th>Status</th><th>Pagamento</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($pedidos as $itemPedido): ?>
                <tr>
                    <td>#<?= (int) $itemPedido['id'] ?></td>
                    <td><?= admin_e($itemPedido['nome_completo']) ?></td>
                    <td><?= admin_e((new DateTimeImmutable($itemPedido['criado_em']))->format('d/m/Y H:i')) ?></td>
                    <td>R$ <?= number_format((float) $itemPedido['total'], 2, ',', '.') ?></td>
                    <td><?= admin_e($statusPermitidos[$itemPedido['status']] ?? $itemPedido['status']) ?></td>
                    <td><?= $itemPedido['status_pagamento'] === 'pago' ? 'Pago na retirada' : 'Na retirada' ?></td>
                    <td><a class="admin-button secondary" href="pedidos.php?id=<?= (int) $itemPedido['id'] ?>">Detalhes</a></td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$pedidos && !$erroBanco): ?><tr><td class="admin-empty" colspan="7">Nenhum pedido encontrado.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_render_footer(); ?>
