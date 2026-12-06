<?php

require_once __DIR__ . '/../config/connection.database.php';

/**
 * Barramento de eventos com outbox transacional.
 *
 * O evento é gravado na tabela `eventos` usando a mesma conexão e a mesma
 * transação da operação de negócio. Quem consome os eventos é o
 * EventDispatcher (processamento imediato) ou o worker de linha de comando
 * (reprocessamento). Nunca há envio externo dentro da transação.
 */
class EventBus
{
    private PDO $pdo;

    public function __construct(?PDO $pdo = null)
    {
        if ($pdo !== null) {
            $this->pdo = $pdo;
            return;
        }

        global $pdo;
        $this->pdo = $pdo;
    }

    /**
     * Registra um evento no outbox e devolve o ID gerado (ou o ID já existente
     * quando a chave de idempotência repete).
     *
     * @param array<string, mixed> $payload
     */
    public function registrar(
        string $tipo,
        string $agregadoTipo,
        ?int $agregadoId,
        array $payload,
        ?string $chaveIdempotencia = null
    ): int {
        if (!preg_match('/^[a-z0-9_]+(\.[a-z0-9_]+)+$/', $tipo)) {
            throw new InvalidArgumentException('Tipo de evento inválido.');
        }
        if (!preg_match('/^[a-z0-9_]+$/', $agregadoTipo)) {
            throw new InvalidArgumentException('Tipo de agregado inválido.');
        }
        if ($chaveIdempotencia !== null && strlen($chaveIdempotencia) > 120) {
            throw new InvalidArgumentException('Chave de idempotência muito longa.');
        }

        $json = json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);

        $stmt = $this->pdo->prepare(
            "INSERT INTO eventos
                (tipo, agregado_tipo, agregado_id, payload, chave_idempotencia)
             VALUES
                (:tipo, :agregado_tipo, :agregado_id, :payload, :chave)
             ON DUPLICATE KEY UPDATE id = LAST_INSERT_ID(id)"
        );
        $stmt->execute([
            ':tipo' => $tipo,
            ':agregado_tipo' => $agregadoTipo,
            ':agregado_id' => $agregadoId,
            ':payload' => $json,
            ':chave' => $chaveIdempotencia,
        ]);

        return (int) $this->pdo->lastInsertId();
    }
}
