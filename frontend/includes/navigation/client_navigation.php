<?php

function renderClientNavigation(string $activePage, ?string $nome = null): void
{
    // Normaliza entrada: nunca deixar null vazar para string; nome vazio cai no rótulo padrão.
    $nome = trim((string) $nome);
    if ($nome === '') {
        $nome = 'Cliente';
    }
    $links = [
        'rotine' => ['rotine.php', '▦', 'Minha rotina'],
        'perfil' => ['meuPerfil.php', '♙', 'Meu perfil'],
        'agendamentos' => ['meusAgendamentos.php', '▣', 'Meus agendamentos'],
        'loja' => ['loja.php', '▤', 'Loja'],
        'carrinho' => ['carrinho.php', '▤', 'Carrinho'],
        'pedidos' => ['meusPedidos.php', '▤', 'Meus pedidos'],
        'enderecos' => ['enderecos.php', '⌖', 'Endereços'],
        'plano' => ['meu-plano.php', '▱', 'Meu plano'],
        'pontuacao' => ['pontuacao.php', '♜', 'Pontuação'],
        'seguranca' => ['seguranca.php', '♧', 'Segurança'],
        'notificacoes' => ['notificacao.php', '♧', 'Notificações'],
        'privacidade' => ['privacidadeConta.php', '▧', 'Privacidade e conta']
    ];
    ?>
    <aside class="sidebar navigation-container">
        <header class="navigation-header">
            <div class="brand">
                <div class="brand-icon">✂</div>
                <div class="brand-name">ESTILO<br>BARBEARIA</div>
            </div>
        </header>
        <nav class="navigation navigation-links" aria-label="Navegação da conta">
            <?php foreach ($links as $chave => [$href, $icone, $rotulo]): ?>
                <a href="<?= $href ?>"
                   class="nav-item <?= $activePage === $chave ? 'active' : '' ?>"
                   <?= $activePage === $chave ? 'aria-current="page"' : '' ?>>
                    <span><?= $icone ?></span><?= $rotulo ?>
                </a>
            <?php endforeach; ?>
        </nav>
        <div class="sidebar-footer navigation-actions">
            <a href="index.html" class="footer-button">↩ Voltar ao início</a>
            <a href="logout.php" class="footer-button logout">⇥ Sair da conta</a>
        </div>
    </aside>
    <?php
}
