<?php
session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['tipo'] ?? '') !== 'cliente') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../backend/models/carrinho.php';
require_once __DIR__ . '/../../backend/services/image_upload_service.php';

function carrinho_e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$usuarioId = (int) $_SESSION['usuario']['id'];
$carrinhoModel = new Carrinho();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['csrf_token'] ?? '';
    $acao = (string) ($_POST['acao'] ?? '');
    $produtoId = filter_input(INPUT_POST, 'produto_id', FILTER_VALIDATE_INT);
    if (!is_string($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        $_SESSION['cart_flash'] = ['type' => 'error', 'text' => 'Solicitação inválida. Atualize a página e tente novamente.'];
    } elseif ($acao === 'limpar') {
        try {
            $carrinhoModel->limpar($usuarioId);
            $_SESSION['cart_flash'] = ['type' => 'success', 'text' => 'Carrinho esvaziado.'];
        } catch (PDOException $e) {
            $_SESSION['cart_flash'] = ['type' => 'error', 'text' => 'Não foi possível atualizar o carrinho. Tente novamente.'];
        }
    } elseif ($produtoId && $produtoId > 0) {
        try {
            if ($acao === 'adicionar') {
                $carrinhoModel->adicionar($usuarioId, $produtoId);
                $_SESSION['cart_flash'] = ['type' => 'success', 'text' => 'Produto adicionado ao carrinho.'];
            } elseif ($acao === 'diminuir') {
                $carrinhoModel->diminuir($usuarioId, $produtoId);
                $_SESSION['cart_flash'] = ['type' => 'success', 'text' => 'Quantidade atualizada.'];
            } elseif ($acao === 'remover') {
                $carrinhoModel->remover($usuarioId, $produtoId);
                $_SESSION['cart_flash'] = ['type' => 'success', 'text' => 'Produto removido do carrinho.'];
            } else {
                throw new InvalidArgumentException('Ação inválida.');
            }
        } catch (DomainException | InvalidArgumentException $e) {
            $_SESSION['cart_flash'] = ['type' => 'error', 'text' => $e->getMessage()];
        } catch (PDOException $e) {
            $_SESSION['cart_flash'] = ['type' => 'error', 'text' => 'Não foi possível atualizar o carrinho. Tente novamente.'];
        }
    } else {
        $_SESSION['cart_flash'] = ['type' => 'error', 'text' => 'Produto inválido.'];
    }

    header('Location: carrinho.php');
    exit;
}

$erro = false;
try {
    $itens = $carrinhoModel->listar($usuarioId);
} catch (PDOException $e) {
    $itens = [];
    $erro = true;
}

$mensagem = $_SESSION['cart_flash'] ?? null;
unset($_SESSION['cart_flash']);
$imagemService = new ImageUploadService();
$totalCentavos = 0;
$totalUnidades = 0;
$temIndisponiveis = false;
foreach ($itens as $item) {
    if ((int) ($item['ativo'] ?? 0) !== 1) {
        $temIndisponiveis = true;
        continue;
    }
    $precoPartes = explode('.', (string) $item['preco'], 2);
    $precoCentavos = ((int) $precoPartes[0] * 100) + (int) str_pad($precoPartes[1] ?? '0', 2, '0');
    $totalCentavos += $precoCentavos * (int) $item['quantidade'];
    $totalUnidades += (int) $item['quantidade'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrinho | Estilo Barbearia</title>
    <link rel="stylesheet" href="../css/carrinhoCompras.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
</head>
<body>
<div class="dashboard">
    <header class="topbar">
        <a class="brand" href="loja.php"><h1>ESTILO BARBEARIA</h1><span>PREMIUM BARBER SHOP</span></a>
        <nav class="menu" aria-label="Navegação da loja">
            <a href="rotine.php">Minha rotina</a>
            <a href="loja.php">Loja</a>
            <a class="active" href="carrinho.php" aria-current="page">Carrinho (<?= (int) $totalUnidades ?>)</a>
            <a href="meusPedidos.php">Meus pedidos</a>
        </nav>
        <div class="user"><span><?= carrinho_e((string) ($_SESSION['usuario']['nome'] ?? 'Cliente')) ?></span></div>
    </header>
    <main class="content">
        <section class="page-heading">
            <span>[ Sua seleção ]</span>
            <h1>Carrinho de compras</h1>
            <p>Seu carrinho fica salvo na sua conta. Os valores são recalculados antes da finalização.</p>
        </section>
        <?php if ($mensagem && is_array($mensagem)): ?>
            <div class="cart-message <?= ($mensagem['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= carrinho_e((string) ($mensagem['text'] ?? '')) ?></div>
        <?php endif; ?>
        <?php if ($erro): ?>
            <div class="cart-message error" role="alert">Não foi possível carregar o carrinho. Tente novamente mais tarde.</div>
        <?php elseif (!$itens): ?>
            <section class="cart-empty">
                <h2>Seu carrinho está vazio</h2>
                <p>Explore os produtos disponíveis e adicione sua seleção.</p>
                <a class="checkout-button cart-link-button" href="loja.php">Ir para a loja</a>
            </section>
        <?php else: ?>
            <div class="main-grid">
                <section class="cart-items" aria-label="Itens do carrinho">
                    <?php foreach ($itens as $item): ?>
                        <?php
                        $produtoAtivo = (int) ($item['ativo'] ?? 0) === 1;
                        $produtoId = (int) $item['produto_id'];
                        $quantidade = (int) $item['quantidade'];
                        $imagem = (string) ($item['imagem'] ?? '');
                        $imagemUrl = filter_var($imagem, FILTER_VALIDATE_URL) !== false
                            && strtolower((string) parse_url($imagem, PHP_URL_SCHEME)) === 'https'
                            ? $imagem
                            : $imagemService->publicUrl($imagem);
                        $precoCentavos = 0;
                        if ($produtoAtivo) {
                            $precoPartes = explode('.', (string) $item['preco'], 2);
                            $precoCentavos = ((int) $precoPartes[0] * 100) + (int) str_pad($precoPartes[1] ?? '0', 2, '0');
                        }
                        ?>
                        <article class="cart-item <?= $produtoAtivo ? '' : 'unavailable' ?>">
                            <?php if ($imagemUrl && $produtoAtivo): ?>
                                <img src="<?= carrinho_e($imagemUrl) ?>" alt="" loading="lazy">
                            <?php else: ?>
                                <div class="cart-image-placeholder" aria-hidden="true">EB</div>
                            <?php endif; ?>
                            <div class="details">
                                <h2><?= carrinho_e((string) ($item['nome'] ?? 'Produto indisponível')) ?></h2>
                                <?php if ($produtoAtivo): ?>
                                    <p>Disponível · retirada presencial</p>
                                    <span class="line-subtotal">Subtotal: R$ <?= number_format(($precoCentavos * $quantidade) / 100, 2, ',', '.') ?></span>
                                <?php else: ?>
                                    <p class="unavailable-label">Produto indisponível. Remova-o para continuar.</p>
                                <?php endif; ?>
                            </div>
                            <?php if ($produtoAtivo): ?>
                                <form class="quantity" method="POST" action="carrinho.php" aria-label="Quantidade de <?= carrinho_e((string) $item['nome']) ?>">
                                    <input type="hidden" name="csrf_token" value="<?= carrinho_e($_SESSION['csrf_token']) ?>">
                                    <input type="hidden" name="produto_id" value="<?= $produtoId ?>">
                                    <button name="acao" value="diminuir" type="submit" aria-label="Diminuir quantidade">−</button>
                                    <span><?= $quantidade ?></span>
                                    <button name="acao" value="adicionar" type="submit" aria-label="Aumentar quantidade">+</button>
                                </form>
                                <span class="price">R$ <?= number_format($precoCentavos / 100, 2, ',', '.') ?></span>
                            <?php endif; ?>
                            <form method="POST" action="carrinho.php">
                                <input type="hidden" name="csrf_token" value="<?= carrinho_e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="acao" value="remover">
                                <input type="hidden" name="produto_id" value="<?= $produtoId ?>">
                                <button class="remove-item" type="submit">Remover</button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </section>
                <aside class="summary">
                    <h2>Resumo</h2>
                    <div class="totals">
                        <div><span>Itens disponíveis</span><span><?= (int) $totalUnidades ?></span></div>
                        <div><span>Retirada</span><span>Na barbearia</span></div>
                    </div>
                    <hr>
                    <div class="total"><span>Subtotal geral</span><span class="total-price">R$ <?= number_format($totalCentavos / 100, 2, ',', '.') ?></span></div>
                    <?php if ($temIndisponiveis): ?>
                        <p class="note error-text">Remova os produtos indisponíveis antes de finalizar.</p>
                    <?php elseif ($totalUnidades > 0): ?>
                        <a class="checkout-button cart-link-button" href="checkout.php">Revisar pedido</a>
                    <?php endif; ?>
                    <a class="continue-link" href="loja.php">Continuar comprando</a>
                    <form method="POST" action="carrinho.php">
                        <input type="hidden" name="csrf_token" value="<?= carrinho_e($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="acao" value="limpar">
                        <button class="clear-cart" type="submit">Esvaziar carrinho</button>
                    </form>
                    <p class="note">Sem entrega ou pagamento on-line nesta etapa.</p>
                </aside>
            </div>
        <?php endif; ?>
    </main>
</div>
</body>
</html>
