<?php

require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/produto.php';
require_once __DIR__ . '/../../../backend/services/image_upload_service.php';

$model = new Produto();
$imageService = new ImageUploadService();
$errors = [];
$form = ['nome' => '', 'preco' => '', 'descricao' => '', 'imagem' => ''];
$editId = filter_input(INPUT_GET, 'editar', FILTER_VALIDATE_INT);

if ($editId && $editId > 0 && $editId <= 4294967295) {
    $produto = $model->buscar($editId);
    if (!$produto) {
        admin_flash('error', 'Produto não encontrado.');
        header('Location: produtos.php');
        exit;
    }
    $form = $produto;
    $form['imagem'] = filter_var((string) ($produto['imagem'] ?? ''), FILTER_VALIDATE_URL) !== false
        && strtolower((string) parse_url((string) $produto['imagem'], PHP_URL_SCHEME)) === 'https'
        ? (string) $produto['imagem']
        : '';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!admin_csrf_valid()) {
        admin_flash('error', 'Solicitação inválida. Atualize a página e tente novamente.');
        header('Location: produtos.php');
        exit;
    }

    $acao = (string) ($_POST['acao'] ?? '');
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
    if ($acao === 'status' && $id) {
        $ativo = (string) ($_POST['ativo'] ?? '') === '1';
        try {
            if ($model->alterarAtivo($id, $ativo)) {
                admin_flash('success', $ativo ? 'Produto ativado.' : 'Produto inativado.');
            } else {
                admin_flash('error', 'Não foi possível atualizar o produto.');
            }
        } catch (PDOException $e) {
            admin_flash('error', 'Não foi possível atualizar o produto.');
        }
        header('Location: produtos.php');
        exit;
    }

    // Somente a ação de salvar altera o cadastro; qualquer outro valor é rejeitado.
    if ($acao !== 'salvar') {
        admin_flash('error', 'Ação inválida.');
        header('Location: produtos.php');
        exit;
    }

    $form = [
        'nome' => trim((string) ($_POST['nome'] ?? '')),
        'preco' => trim((string) ($_POST['preco'] ?? '')),
        'descricao' => trim((string) ($_POST['descricao'] ?? '')),
        'imagem' => trim((string) ($_POST['imagem'] ?? ''))
    ];
    $editId = $id ?: null;
    $preco = filter_var($form['preco'], FILTER_VALIDATE_FLOAT);

    $nomeTamanho = function_exists('mb_strlen') ? mb_strlen($form['nome'], 'UTF-8') : strlen($form['nome']);
    if ($form['nome'] === '' || $nomeTamanho > 150) {
        $errors[] = 'Informe um nome com até 150 caracteres.';
    }
    if ($preco === false || !is_finite($preco) || $preco < 0 || $preco > 99999999.99) {
        $errors[] = 'Informe um preço válido, maior ou igual a zero.';
    }
    $descricaoTamanho = function_exists('mb_strlen')
        ? mb_strlen($form['descricao'], 'UTF-8')
        : strlen($form['descricao']);
    if ($descricaoTamanho > 5000) {
        $errors[] = 'A descrição deve ter até 5.000 caracteres.';
    }
    if (strlen($form['imagem']) > 500 || ($form['imagem'] !== '' && (
        filter_var($form['imagem'], FILTER_VALIDATE_URL) === false
        || strtolower((string) parse_url($form['imagem'], PHP_URL_SCHEME)) !== 'https'
    ))) {
        $errors[] = 'Informe uma URL HTTPS válida para a imagem (até 500 caracteres).';
    }

    if (!$errors) {
        $imagemEnviada = null;
        try {
            $produtoAtual = $editId ? $model->buscar($editId) : false;
            if ($editId && !$produtoAtual) {
                throw new RuntimeException('Produto não encontrado.');
            }

            $imagemEnviada = $imageService->upload($_FILES['imagem_arquivo'] ?? null, 'produtos');
            if ($imagemEnviada !== null) {
                $imagem = $imagemEnviada;
            } elseif ($form['imagem'] !== '') {
                $imagem = $form['imagem'];
            } elseif (!empty($_POST['remover_imagem'])) {
                $imagem = null;
            } else {
                $imagem = $produtoAtual['imagem'] ?? null;
            }

            if ($editId) {
                $model->atualizar(
                    $editId,
                    $form['nome'],
                    $preco,
                    $form['descricao'] !== '' ? $form['descricao'] : null,
                    $imagem
                );
            } else {
                $model->criar(
                    $form['nome'],
                    $preco,
                    $form['descricao'] !== '' ? $form['descricao'] : null,
                    $imagem
                );
            }

            $avisoLimpeza = '';
            if (
                $produtoAtual
                && ($produtoAtual['imagem'] ?? null) !== $imagem
                && preg_match('~^uploads/(?:perfis|produtos)/[a-f0-9]{32}\.(?:jpg|png|webp)$~', (string) $produtoAtual['imagem'])
            ) {
                try {
                    $imageService->delete((string) $produtoAtual['imagem']);
                } catch (RuntimeException $e) {
                    $avisoLimpeza = ' A imagem anterior não pôde ser removida.';
                }
            }

            admin_flash('success', ($editId ? 'Produto atualizado.' : 'Produto cadastrado.') . $avisoLimpeza);
            header('Location: produtos.php');
            exit;
        } catch (PDOException $e) {
            if ($imagemEnviada !== null) {
                $imageService->delete($imagemEnviada);
            }
            $errors[] = 'Não foi possível salvar. Verifique se já existe um produto com esse nome.';
        } catch (RuntimeException | InvalidArgumentException $e) {
            if ($imagemEnviada !== null) {
                $imageService->delete($imagemEnviada);
            }
            $errors[] = $e->getMessage();
        }
    }
}

$imagemAtual = isset($produto['imagem']) ? (string) $produto['imagem'] : '';
$imagemAtualUrl = filter_var($imagemAtual, FILTER_VALIDATE_URL) !== false
    && strtolower((string) parse_url($imagemAtual, PHP_URL_SCHEME)) === 'https'
    ? $imagemAtual
    : $imageService->publicUrl($imagemAtual);
$produtos = $model->listarTodos();
$flash = admin_take_flash();
admin_render_header('Produtos', 'produtos', 'Cadastre os produtos disponíveis para compra e retirada no local.');
?>
<?php if (!empty($flash['message'])): ?>
    <div class="admin-message <?= ($flash['type'] ?? '') === 'error' ? 'error' : '' ?>" role="status"><?= admin_e($flash['message']) ?></div>
<?php endif; ?>
<?php if ($errors): ?>
    <div class="admin-message error" role="alert"><ul><?php foreach ($errors as $error): ?><li><?= admin_e($error) ?></li><?php endforeach; ?></ul></div>
<?php endif; ?>

<section class="admin-card">
    <h2><?= $editId ? 'Editar produto' : 'Novo produto' ?></h2>
    <form method="POST" enctype="multipart/form-data" action="produtos.php<?= $editId ? '?editar=' . (int) $editId : '' ?>">
        <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
        <input type="hidden" name="acao" value="salvar">
        <input type="hidden" name="id" value="<?= (int) ($editId ?? 0) ?>">
        <div class="admin-form-grid">
            <div class="admin-field">
                <label for="nome">Nome do produto</label>
                <input id="nome" name="nome" maxlength="150" required value="<?= admin_e($form['nome']) ?>">
            </div>
            <div class="admin-field">
                <label for="preco">Preço (R$)</label>
                <input id="preco" name="preco" type="number" min="0" step="0.01" required value="<?= admin_e($form['preco']) ?>">
            </div>
            <div class="admin-field">
                <label for="descricao">Descrição</label>
                <textarea id="descricao" name="descricao" maxlength="5000" rows="4"><?= admin_e($form['descricao']) ?></textarea>
            </div>
            <div class="admin-field">
                <label for="imagem_arquivo">Enviar imagem do produto</label>
                <input id="imagem_arquivo" name="imagem_arquivo" type="file" accept="image/jpeg,image/png,image/webp">
            </div>
        </div>
        <?php if ($imagemAtualUrl): ?>
            <p class="admin-note">Imagem atual: <a href="<?= admin_e($imagemAtualUrl) ?>" target="_blank" rel="noopener noreferrer">visualizar</a></p>
        <?php endif; ?>
        <div class="admin-field">
            <label for="imagem">Ou informar URL HTTPS</label>
            <input id="imagem" name="imagem" type="url" maxlength="500" value="<?= admin_e($form['imagem']) ?>" placeholder="https://exemplo.com/imagem.jpg">
        </div>
        <?php if ($imagemAtual): ?>
            <label class="admin-check-label"><input type="checkbox" name="remover_imagem" value="1"> Remover imagem atual</label>
        <?php endif; ?>
        <p class="admin-note">Os produtos são retirados presencialmente na barbearia. Não há entrega.</p>
        <div class="admin-form-actions">
            <button class="admin-button" type="submit"><?= $editId ? 'Salvar alterações' : 'Cadastrar produto' ?></button>
            <?php if ($editId): ?><a class="admin-button secondary" href="produtos.php">Cancelar</a><?php endif; ?>
        </div>
    </form>
</section>

<section class="admin-card">
    <h2>Produtos cadastrados</h2>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead><tr><th>Produto</th><th>Preço</th><th>Retirada</th><th>Status</th><th>Ações</th></tr></thead>
            <tbody>
            <?php foreach ($produtos as $produto): ?>
                <tr>
                    <td><strong><?= admin_e($produto['nome']) ?></strong></td>
                    <td>R$ <?= number_format((float) $produto['preco'], 2, ',', '.') ?></td>
                    <td>Na barbearia</td>
                    <td><span class="admin-badge <?= (int) $produto['ativo'] ? '' : 'inactive' ?>"><?= (int) $produto['ativo'] ? 'Ativo' : 'Inativo' ?></span></td>
                    <td>
                        <div class="admin-actions">
                            <a class="admin-button secondary" href="produtos.php?editar=<?= (int) $produto['id'] ?>">Editar</a>
                            <form class="admin-inline-form" method="POST">
                                <input type="hidden" name="csrf_token" value="<?= admin_e($_SESSION['csrf_token']) ?>">
                                <input type="hidden" name="acao" value="status">
                                <input type="hidden" name="id" value="<?= (int) $produto['id'] ?>">
                                <input type="hidden" name="ativo" value="<?= (int) $produto['ativo'] ? '0' : '1' ?>">
                                <button class="<?= (int) $produto['ativo'] ? 'danger' : '' ?>" type="submit"><?= (int) $produto['ativo'] ? 'Inativar' : 'Ativar' ?></button>
                            </form>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$produtos): ?><tr><td class="admin-empty" colspan="5">Nenhum produto cadastrado.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</section>
<?php admin_render_footer(); ?>
