<?php
session_start();
require_once __DIR__ . '/../../backend/services/auth_guard.php';
if (!verificarContaSessao('cliente')) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../backend/models/produto.php';
require_once __DIR__ . '/../../backend/services/image_upload_service.php';

function produto_e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$produto = false;
$erro = false;
if ($id && $id > 0) {
    try {
        $produto = (new Produto())->buscarAtivo($id);
    } catch (PDOException $e) {
        $erro = true;
    }
}
$imagem = $produto ? (string) ($produto['imagem'] ?? '') : '';
$imagemUrl = filter_var($imagem, FILTER_VALIDATE_URL) !== false
    && strtolower((string) parse_url($imagem, PHP_URL_SCHEME)) === 'https'
    ? $imagem
    : (new ImageUploadService())->publicUrl($imagem);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $produto ? produto_e((string) $produto['nome']) . ' | Loja' : 'Produto indisponível | Loja' ?> | Estilo Barbearia</title>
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
            <a href="loja.php">Loja</a>
            <a href="rotine.php">Minha rotina</a>
            <a href="carrinho.php">Carrinho</a>
            <a href="logout.php">Sair</a>
        </nav>
    </header>
    <main class="shop-content">
        <?php if ($erro): ?>
            <div class="shop-message error" role="alert">Não foi possível carregar os detalhes do produto. Tente novamente mais tarde.</div>
        <?php elseif (!$produto): ?>
            <div class="shop-empty" role="status">Este produto não está disponível.</div>
        <?php else: ?>
            <a class="back-link" href="loja.php">← Voltar à loja</a>
            <article class="product-detail">
                <div class="detail-image">
                    <?php if ($imagemUrl): ?>
                        <img src="<?= produto_e($imagemUrl) ?>" alt="<?= produto_e((string) $produto['nome']) ?>">
                    <?php else: ?>
                        <span class="image-placeholder" aria-hidden="true">ESTILO</span>
                    <?php endif; ?>
                </div>
                <div class="detail-copy">
                    <span class="availability">Disponível para retirada</span>
                    <h1><?= produto_e((string) $produto['nome']) ?></h1>
                    <p class="detail-description"><?= nl2br(produto_e((string) (($produto['descricao'] ?? '') ?: 'Descrição não informada.'))) ?></p>
                    <strong class="detail-price">R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></strong>
                    <p class="pickup-copy">Retirada presencial na barbearia. Não há entrega.</p>
                    <form method="POST" action="carrinho.php">
                        <input type="hidden" name="csrf_token" value="<?= produto_e($_SESSION['csrf_token']) ?>">
                        <input type="hidden" name="acao" value="adicionar">
                        <input type="hidden" name="produto_id" value="<?= (int) $produto['id'] ?>">
                        <button class="primary-button" type="submit">Adicionar ao carrinho</button>
                    </form>
                </div>
            </article>
        <?php endif; ?>
    </main>
    <footer class="shop-footer">Estilo Barbearia · Retirada presencial</footer>
</div>
</body>
</html>
