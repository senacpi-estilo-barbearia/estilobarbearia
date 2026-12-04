
<?php

require_once __DIR__ . '/../config/connection.database.php';

$arquivos = [
    __DIR__ . '/../database/000_usuarios.sql',
    __DIR__ . '/../database/001_agendamentos.sql',
    __DIR__ . '/../database/002_admin_catalogos.sql',
    __DIR__ . '/../database/003_produtos_detalhes.sql',
    __DIR__ . '/../database/004_carrinho_pedidos.sql',
    __DIR__ . '/../database/005_usuario_cpf.sql',
    __DIR__ . '/../database/006_profissional_expediente.sql',
    __DIR__ . '/../database/007_agendamento_servicos.sql',
    __DIR__ . '/../database/008_pedido_pagamento_retirada.sql',
    __DIR__ . '/../database/009_conta_preferencias_enderecos.sql',
    __DIR__ . '/../database/010_planos_fidelidade.sql',
    __DIR__ . '/../database/011_integridade_agenda_historico.sql',
    __DIR__ . '/../database/012_historico_agendamento_integridade.sql'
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

        try {
            $pdo->exec($sql);
        } catch (Throwable $e) {
            throw new RuntimeException(
                'Falha na migration ' . basename($arquivo) . ': ' . $e->getMessage(),
                (int) $e->getCode(),
                $e
            );
        }

        echo basename($arquivo) . " aplicado com sucesso.\n";
    }

    echo "Todas as migrações foram aplicadas!\n";

} catch (Throwable $e) {
    fwrite(STDERR, "Erro: " . $e->getMessage() . "\n");
    exit(1);
}
