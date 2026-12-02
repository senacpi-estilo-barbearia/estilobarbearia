<?php
session_start();
if (!isset($_SESSION['usuario']) || ($_SESSION['usuario']['tipo'] ?? '') !== 'cliente') {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../backend/models/produto.php';
require_once __DIR__ . '/../../backend/models/carrinho.php';
require_once __DIR__ . '/../../backend/services/image_upload_service.php';

function loja_e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$erro = false;
try {
    $produtos = (new Produto())->listarAtivos();
    $quantidadeCarrinho = (new Carrinho())->quantidadeTotal((int) $_SESSION['usuario']['id']);
} catch (PDOException $e) {
    $produtos = [];
    $quantidadeCarrinho = 0;
    $erro = true;
}

$mensagem = $_SESSION['cart_flash'] ?? null;
unset($_SESSION['cart_flash']);
$imagemService = new ImageUploadService();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loja | Estilo Barbearia</title>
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
            <a class="active" href="loja.php" aria-current="page">Loja</a>
            <a href="rotine.php">Minha rotina</a>
            <a href="carrinho.php">Carrinho (<?= (int) $quantidadeCarrinho ?>)</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>
    <main class="shop-content">
        <div class="shop-heading">
            <span class="eyebrow">ESTILO BARBEARIA · PRODUTOS</span>
            <h1>Loja</h1>
            <p>Consulte os produtos disponíveis. A retirada é presencial na barbearia; não há entrega ou pagamento on-line nesta etapa.</p>
        </div>
        <?php if ($mensagem && is_array($mensagem)): ?>
            <div class="shop-message <?= ($mensagem['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= loja_e((string) ($mensagem['text'] ?? '')) ?></div>
        <?php endif; ?>
        <?php if ($erro): ?>
            <div class="shop-message error" role="alert">Não foi possível carregar os produtos no momento. Tente novamente mais tarde.</div>
        <?php elseif (!$produtos): ?>
            <div class="shop-empty">Nenhum produto disponível no momento.</div>
        <?php else: ?>
            <section class="product-grid" aria-label="Produtos ativos">
                <?php foreach ($produtos as $produto): ?>
                    <?php
                    $imagem = (string) ($produto['imagem'] ?? '');
                    $imagemUrl = filter_var($imagem, FILTER_VALIDATE_URL) !== false
                        && strtolower((string) parse_url($imagem, PHP_URL_SCHEME)) === 'https'
                        ? $imagem
                        : $imagemService->publicUrl($imagem);
                    ?>
                    <article class="product-card">
                        <a class="product-image" href="produto.php?id=<?= (int) $produto['id'] ?>" aria-label="Ver detalhes de <?= loja_e((string) $produto['nome']) ?>">
                            <?php if ($imagemUrl): ?>
                                <img src="<?= loja_e($imagemUrl) ?>" alt="<?= loja_e((string) $produto['nome']) ?>" loading="lazy">
                            <?php else: ?>
                                <span class="image-placeholder" aria-hidden="true">ESTILO</span>
                            <?php endif; ?>
                        </a>
                        <div class="product-body">
                            <span class="availability">Disponível para retirada</span>
                            <h2><a href="produto.php?id=<?= (int) $produto['id'] ?>"><?= loja_e((string) $produto['nome']) ?></a></h2>
                            <p><?= loja_e((string) (($produto['descricao'] ?? '') ?: 'Consulte os detalhes deste produto.')) ?></p>
                            <div class="product-bottom">
                                <strong>R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></strong>
                                <a class="text-button" href="produto.php?id=<?= (int) $produto['id'] ?>">Ver detalhes</a>
                            </div>
                            <form method="POST" action="carrinho.php">
                                <input type="hidden" name="csrf_token" value="<?= loja_e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="acao" value="adicionar">
                                <input type="hidden" name="produto_id" value="<?= (int) $produto['id'] ?>">
                                <button class="primary-button" type="submit">Adicionar ao carrinho</button>
                            </form>
                        </div>
                    </article>
                <?php endforeach; ?>
            </section>
        <?php endif; ?>
    </main>
    <footer class="shop-footer">Estilo Barbearia · Retirada presencial</footer>
</div>
</body>
</html>
