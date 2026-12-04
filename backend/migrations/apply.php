<?php

// As migrações alteram o banco: só podem ser executadas pela linha de comando.
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Este script só pode ser executado pela linha de comando.');
}

require_once __DIR__ . '/../config/connection.database.php';

$arquivos = [
    __DIR__ . '/../database/000_usuarios.sql',
    __DIR__ . '/../database/001_agendamentos.sql',
    __DIR__ . '/../database/002_admin_catalogos.sql',
    __DIR__ . '/../database/003_produtos_detalhes.sql',
    __DIR__ . '/../database/004_carrinho_pedidos.sql'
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
