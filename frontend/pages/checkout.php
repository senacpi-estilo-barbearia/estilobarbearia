<?php
require_once __DIR__ . '/../../backend/services/sessao.php';
iniciar_sessao();
require_once __DIR__ . '/../../backend/services/entrada.php';
normalizar_entrada();
if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['tipo'] ?? '') !== 'cliente') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../backend/models/carrinho.php';
require_once __DIR__ . '/../../backend/models/pedido.php';

function checkout_e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
if (empty($_SESSION['checkout_idempotencia'])) {
    $_SESSION['checkout_idempotencia'] = bin2hex(random_bytes(32));
}

$usuarioId = (int) $_SESSION['usuario']['id'];
$mensagem = '';
$sucesso = '';
$erro = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $csrf = $_POST['csrf_token'] ?? '';
    $chave = $_POST['chave_idempotencia'] ?? '';
    if (!is_string($csrf) || !hash_equals($_SESSION['csrf_token'], $csrf)) {
        $mensagem = 'Solicitação inválida. Atualize a página e tente novamente.';
    } elseif (($_POST['confirmar'] ?? '') !== '1') {
        $mensagem = 'Confirme a revisão dos itens para criar o pedido.';
    } elseif (!is_string($chave) || !hash_equals($_SESSION['checkout_idempotencia'], $chave)) {
        $mensagem = 'Esta confirmação expirou. Revise o carrinho novamente.';
    } else {
        try {
            $pedidoId = (new Pedido())->criarDoCarrinho($usuarioId, $chave);
            $_SESSION['checkout_idempotencia'] = bin2hex(random_bytes(32));
            $sucesso = 'Pedido nº ' . $pedidoId . ' criado. O pagamento não foi processado; a retirada é presencial.';
        } catch (DomainException | InvalidArgumentException $e) {
            $mensagem = $e->getMessage();
        } catch (PDOException $e) {
            $mensagem = 'Não foi possível criar o pedido. Tente novamente.';
        } catch (RuntimeException $e) {
            $mensagem = $e->getMessage();
        }
    }
}

try {
    $itens = (new Carrinho())->listar($usuarioId);
} catch (PDOException $e) {
    $itens = [];
    $erro = true;
}

$totalCentavos = 0;
$totalUnidades = 0;
$temIndisponiveis = false;
foreach ($itens as $item) {
    if ((int) ($item['ativo'] ?? 0) !== 1) {
        $temIndisponiveis = true;
        continue;
    }
    $partes = explode('.', (string) $item['preco'], 2);
    $precoCentavos = ((int) $partes[0] * 100) + (int) str_pad($partes[1] ?? '0', 2, '0');
    $quantidade = (int) $item['quantidade'];
    $totalCentavos += $precoCentavos * $quantidade;
    $totalUnidades += $quantidade;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revisar pedido | Estilo Barbearia</title>
    <link rel="stylesheet" href="../css/loja.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="shop-shell">
    <header class="shop-header">
        <a class="shop-brand" href="rotine.php">ESTILO<br>BARBEARIA</a>
        <nav aria-label="Navegação da loja">
            <a href="index.php">Loja</a>
            <a href="checkout.php">Carrinho</a>
            <a href="meuPerfil.php">Meus pedidos</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>
    <main class="shop-content">
        <div class="shop-heading">
            <span class="eyebrow">CONFIRMAÇÃO</span>
            <h1>Revise seu pedido</h1>
            <p>Confira produtos, quantidades e valores. O total será recalculado no servidor antes da gravação.</p>
        </div>
        <?php if ($mensagem !== ''): ?>
            <div class="shop-message error" role="alert"><?= checkout_e($mensagem) ?></div>
        <?php endif; ?>
        <?php if ($sucesso !== ''): ?>
            <div class="shop-message" role="status"><?= checkout_e($sucesso) ?></div>
        <?php endif; ?>
        <?php if ($erro): ?>
            <div class="shop-message error" role="alert">Não foi possível consultar seu carrinho. Tente novamente.</div>
        <?php elseif (!$itens): ?>
            <div class="shop-empty">Seu carrinho está vazio. <a class="text-button" href="index.php">Voltar à loja</a></div>
        <?php elseif ($temIndisponiveis): ?>
            <div class="shop-message error" role="alert">Há produtos indisponíveis. Remova-os do carrinho antes de continuar.</div>
            <a class="primary-button button-link" href="checkout.php">Voltar ao carrinho</a>
        <?php else: ?>
            <section class="checkout-review">
                <div class="checkout-lines">
                    <?php foreach ($itens as $item): ?>
                        <?php
                        $partes = explode('.', (string) $item['preco'], 2);
                        $precoCentavos = ((int) $partes[0] * 100) + (int) str_pad($partes[1] ?? '0', 2, '0');
                        $quantidade = (int) $item['quantidade'];
                        ?>
                        <article class="checkout-line">
                            <div>
                                <strong><?= checkout_e((string) $item['nome']) ?></strong>
                                <span><?= $quantidade ?> × R$ <?= number_format($precoCentavos / 100, 2, ',', '.') ?></span>
                            </div>
                            <strong>R$ <?= number_format(($precoCentavos * $quantidade) / 100, 2, ',', '.') ?></strong>
                        </article>
                    <?php endforeach; ?>
                </div>
                <aside class="checkout-summary">
                    <h2>Resumo do pedido</h2>
                    <p><span>Quantidade de itens</span><strong><?= (int) $totalUnidades ?></strong></p>
                    <p class="summary-total"><span>Total</span><strong>R$ <?= number_format($totalCentavos / 100, 2, ',', '.') ?></strong></p>
                    <p class="pickup-copy">Retirada presencial na barbearia. Pagamento não é processado pelo sistema nesta etapa.</p>
                    <form method="POST" action="checkout.php">
                        <input type="hidden" name="csrf_token" value="<?= checkout_e($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="chave_idempotencia" value="<?= checkout_e($_SESSION['checkout_idempotencia']) ?>">
                        <label class="checkout-confirm"><input type="checkbox" name="confirmar" value="1" required> Confirmo os produtos e quantidades acima.</label>
                        <button class="primary-button" type="submit">Criar pedido</button>
                    </form>
                    <a class="text-button" href="checkout.php">Voltar e alterar o carrinho</a>
                </aside>
            </section>
        <?php endif; ?>
    </main>
    <footer class="shop-footer">Estilo Barbearia · Pagamento não integrado</footer>
</div>
</body>
</html>
