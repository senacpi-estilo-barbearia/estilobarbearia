<?php

function renderAdminNavigation(string $activePage, ?string $nome = null, ?string $fotoUrl = null): void
{
    // Normaliza entrada: nunca deixar null vazar para string; nome vazio cai no rótulo padrão.
    $nome = trim((string) $nome);
    if ($nome === '') {
        $nome = 'Administrador';
    }
    $fotoUrl = is_string($fotoUrl) ? trim($fotoUrl) : '';
    $links = [
        'inicio' => ['index.php', '▦', 'Visão geral'],
        'agendamentos' => ['agendamentos.php', '▣', 'Agendamentos'],
        'agenda_profissional' => ['agenda_profissional.php', '◷', 'Agenda profissional'],
        'profissionais' => ['profissionais.php', '♧', 'Profissionais'],
        'clientes' => ['clientes.php', '♙', 'Clientes'],
        'servicos' => ['servicos.php', '✂', 'Serviços'],
        'produtos' => ['produtos.php', '▤', 'Produtos'],
        'pedidos' => ['pedidos.php', '▤', 'Pedidos'],
        'fidelidade' => ['fidelidade.php', '♛', 'Fidelidade']
    ];
    ?>
    <aside class="sidebar navigation-container">
        <header class="navigation-header">
            <a href="index.php" class="brand">
                <div class="brand-icon">✂</div>
                <div class="brand-name">ESTILO<br>BARBEARIA</div>
            </a>
        </header>
        <nav class="navigation navigation-links" aria-label="Navegação administrativa">
            <?php foreach ($links as $chave => [$href, $icone, $rotulo]): ?>
                <a href="<?= $href ?>"
                   class="nav-item <?= $activePage === $chave ? 'active' : '' ?>"
                   <?= $activePage === $chave ? 'aria-current="page"' : '' ?>>
                    <span><?= $icone ?></span><?= $rotulo ?>
                </a>
            <?php endforeach; ?>
            <a href="meuPerfil.php"
               class="nav-item <?= $activePage === 'perfil' ? 'active' : '' ?>"
               <?= $activePage === 'perfil' ? 'aria-current="page"' : '' ?>>
                <span>♙</span>Meu perfil
            </a>
        </nav>
        <div class="sidebar-footer navigation-actions">
            <a href="../index.html" class="footer-button">↩ Voltar ao site</a>
            <a href="../logout.php" class="footer-button logout">⇥ Sair da conta</a>
        </div>
    </aside>
    <?php
}
