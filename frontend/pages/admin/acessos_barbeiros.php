<?php
require_once __DIR__ . '/_bootstrap.php';

admin_render_header(
    'Acessos dos barbeiros',
    'acessos_barbeiros',
    'Este recurso depende de uma tabela que não existe no banco atual.'
);
?>
<section class="admin-card">
    <h2>Recurso indisponível</h2>
    <p>A criação de contas individuais para barbeiros requer a tabela <code>profissional_usuarios</code>,
        que não faz parte do schema atual da Estilo Barbearia.</p>
</section>
<?php admin_render_footer(); ?>
