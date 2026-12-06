<?php

/**
 * Worker de eventos (linha de comando).
 *
 * Processa os eventos pendentes/falhos do outbox. Pode ser executado
 * manualmente ou agendado no Windows (Agendador de Tarefas):
 *
 *   C:\xampp\php\php.exe backend\workers\processar_eventos.php
 *   C:\xampp\php\php.exe backend\workers\processar_eventos.php --lote=200
 */

require_once __DIR__ . '/../services/event_dispatcher.php';

$lote = 50;
foreach ($argv as $argumento) {
    if (preg_match('/^--lote=(\d+)$/', $argumento, $partes)) {
        $lote = (int) $partes[1];
    }
}

try {
    $dispatcher = new EventDispatcher();
    $processados = $dispatcher->processarPendentes($lote);
    echo "Eventos processados: {$processados}" . PHP_EOL;
    exit(0);
} catch (Throwable $e) {
    fwrite(STDERR, 'Falha ao processar eventos: ' . $e->getMessage() . PHP_EOL);
    exit(1);
}
