
<?php

require_once __DIR__ . '/../config/connection.database.php';

$arquivos = [
    __DIR__ . '/../database/000_usuarios.sql',
    __DIR__ . '/../database/001_agendamentos.sql',
    __DIR__ . '/../database/002_admin_catalogos.sql',
    __DIR__ . '/../database/003_produtos_detalhes.sql',
    __DIR__ . '/../database/004_carrinho_pedidos.sql',
    __DIR__ . '/../database/005_acessos_barbeiros.sql',
    __DIR__ . '/../database/006_alinhamento_acessos.sql',
    __DIR__ . '/../database/007_eventos_notificacoes.sql'
];

try {
    foreach ($arquivos as $arquivo) {
        if (!file_exists($arquivo)) {
            throw new RuntimeException(
                "Arquivo não encontrado: " . basename($arquivo)
            );
        }

        $sql = file_get_contents($arquivo);

        if ($sql === false) {
            throw new RuntimeException(
                "Não foi possível ler: " . basename($arquivo)
            );
        }

        $pdo->exec($sql);

        echo basename($arquivo) . " aplicado com sucesso.\n";
    }

    echo "Todas as migrações foram aplicadas!\n";

} catch (Throwable $e) {
    fwrite(STDERR, "Erro: " . $e->getMessage() . "\n");
    exit(1);
}
