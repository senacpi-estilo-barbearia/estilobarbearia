<?php
session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['tipo'] ?? '') !== 'cliente') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../backend/models/pedido.php';

function pedidos_e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$usuarioId = (int) $_SESSION['usuario']['id'];
$pedidoId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$pedido = false;
$pedidos = [];
$itens = [];
$erro = false;
$naoEncontrado = false;
try {
    $model = new Pedido();
    if ($pedidoId !== null) {
        if ($pedidoId === false || $pedidoId < 1) {
            $naoEncontrado = true;
        } else {
            $pedido = $model->buscarDoUsuario($pedidoId, $usuarioId);
            if (!$pedido) {
                $naoEncontrado = true;
            } else {
                $itens = $model->listarItens($pedidoId);
            }
        }
    } else {
        $pedidos = $model->listarDoUsuario($usuarioId);
    }
} catch (PDOException $e) {
    $erro = true;
}

$mensagem = $_SESSION['order_flash'] ?? '';
unset($_SESSION['order_flash']);
$nome = (string) ($_SESSION['usuario']['nome'] ?? 'Cliente');
$inicial = function_exists('mb_substr')
    ? mb_strtoupper(mb_substr($nome, 0, 1, 'UTF-8'), 'UTF-8')
    : strtoupper(substr($nome, 0, 1));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Meus pedidos | Estilo Barbearia</title>
    <link rel="stylesheet" href="../css/meusPedidos.css">
    <link href="https://fonts.googleapis.com/css2?family=Kadwa:wght@400;700&family=Instrument+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="dashboard">
    <aside class="sidebar">
        <div class="brand"><div class="brand-icon">✂</div><div>ESTILO<br>BARBEARIA</div></div>
        <nav class="menu" aria-label="Navegação da conta">
            <a href="rotine.php">◷ <span>Minha rotina</span></a>
            <a href="meuPerfil.php">♙ <span>Meu perfil</span></a>
            <a href="meusAgendamentos.php">▣ <span>Meus agendamentos</span></a>
            <a href="loja.php">▤ <span>Loja</span></a>
            <a class="active" href="meusPedidos.php" aria-current="page">▤ <span>Meus pedidos</span></a>
        </nav>
        <div class="sidebar-footer">
            <a class="home-button" href="index.html">⌂ <span>Voltar ao início</span></a>
            <a class="logout-button" href="logout.php">⇥ <span>Sair da conta</span></a>
        </div>
    </aside>
    <main class="content">
        <header class="topbar">
            <span class="breadcrumb">[ SUA CONTA ]</span>
            <div class="user"><div class="avatar"><?= pedidos_e($inicial) ?></div><span><?= pedidos_e($nome) ?></span></div>
        </header>
        <section class="page-heading">
            <h1>Meus pedidos</h1>
            <p>Consulte seus pedidos e acompanhe o andamento da retirada.</p>
        </section>
        <?php if ($mensagem !== ''): ?><div class="order-notice" role="status"><?= pedidos_e((string) $mensagem) ?></div><?php endif; ?>
        <?php if ($erro): ?>
            <div class="order-notice error" role="alert">Não foi possível carregar seus pedidos. Tente novamente.</div>
        <?php elseif ($naoEncontrado): ?>
            <div class="order-notice error" role="status">Pedido não encontrado.</div>
            <a class="shop-button" href="meusPedidos.php">Voltar aos meus pedidos</a>
        <?php elseif ($pedido): ?>
            <section class="order-detail">
                <div class="order-detail-heading">
                    <div><span class="order-label">PEDIDO</span><h2>#<?= (int) $pedido['id'] ?></h2></div>
                    <span class="order-status status-<?= pedidos_e($pedido['status']) ?>"><?= pedidos_e(Pedido::STATUS[$pedido['status']] ?? $pedido['status']) ?></span>
                </div>
                <p class="order-meta">Criado em <?= pedidos_e((new DateTimeImmutable($pedido['criado_em']))->format('d/m/Y H:i')) ?> · Atualizado em <?= pedidos_e((new DateTimeImmutable($pedido['atualizado_em']))->format('d/m/Y H:i')) ?></p>
                <div class="order-lines">
                    <?php foreach ($itens as $item): ?>
                        <article class="order-line">
                            <div><strong><?= pedidos_e((string) $item['nome_produto']) ?></strong><span><?= (int) $item['quantidade'] ?> × R$ <?= number_format((float) $item['preco_unitario'], 2, ',', '.') ?></span></div>
                            <strong>R$ <?= number_format((float) $item['subtotal'], 2, ',', '.') ?></strong>
                        </article>
                    <?php endforeach; ?>
                </div>
                <div class="order-total"><span>Total</span><strong>R$ <?= number_format((float) $pedido['total'], 2, ',', '.') ?></strong></div>
                <p class="payment-note">Pagamento: pendente. Nenhum pagamento on-line foi processado.</p>
                <a class="back-orders" href="meusPedidos.php">← Voltar aos meus pedidos</a>
            </section>
        <?php elseif (!$pedidos): ?>
            <section class="no-orders">
                <div class="message">
                    <h2>Você ainda não tem pedidos</h2>
                    <p>Seus pedidos aparecerão aqui após a confirmação no carrinho.</p>
                </div>
                <a class="shop-button" href="loja.php">Ir para a loja</a>
            </section>
        <?php else: ?>
            <section class="orders-list" aria-label="Lista de pedidos">
                <?php foreach ($pedidos as $itemPedido): ?>
                    <a class="order-card" href="meusPedidos.php?id=<?= (int) $itemPedido['id'] ?>">
                        <span class="order-number">Pedido #<?= (int) $itemPedido['id'] ?></span>
                        <span><?= pedidos_e((new DateTimeImmutable($itemPedido['criado_em']))->format('d/m/Y H:i')) ?></span>
                        <span class="order-status status-<?= pedidos_e($itemPedido['status']) ?>"><?= pedidos_e(Pedido::STATUS[$itemPedido['status']] ?? $itemPedido['status']) ?></span>
                        <strong>R$ <?= number_format((float) $itemPedido['total'], 2, ',', '.') ?></strong>
                        <span class="order-view">Ver detalhes →</span>
                    </a>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
