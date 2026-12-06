<?php

require_once __DIR__ . '/../config/connection.database.php';

class Notificacao
{
    /** Tipos exibidos na tela de preferências. */
    public const TIPOS_PREFERENCIA = [
        'lembretes_agendamento',
        'alteracoes_agendamento',
        'novidades_promocionais',
    ];

    /** Canais suportados pela tela de preferências. */
    public const CANAIS = ['email', 'whatsapp'];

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
     * @return array<int, array<string, mixed>>
     */
    public function listarPorUsuario(int $usuarioId, int $limite = 50): array
    {
        $limite = max(1, min(200, $limite));
        $stmt = $this->pdo->prepare(
            "SELECT id, tipo, titulo, mensagem, link, lida, criada_em, lida_em
             FROM notificacoes
             WHERE usuario_id = :usuario_id
             ORDER BY lida ASC, criada_em DESC, id DESC
             LIMIT $limite"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function contarNaoLidas(int $usuarioId): int
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM notificacoes WHERE usuario_id = :usuario_id AND lida = 0"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        return (int) $stmt->fetchColumn();
    }

    public function marcarLida(int $id, int $usuarioId): bool
    {
        $stmt = $this->pdo->prepare(
            "UPDATE notificacoes
             SET lida = 1, lida_em = NOW()
             WHERE id = :id AND usuario_id = :usuario_id AND lida = 0"
        );
        $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);
        return $stmt->rowCount() > 0;
    }

    public function marcarTodasLidas(int $usuarioId): int
    {
        $stmt = $this->pdo->prepare(
            "UPDATE notificacoes
             SET lida = 1, lida_em = NOW()
             WHERE usuario_id = :usuario_id AND lida = 0"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->rowCount();
    }

    /**
     * Devolve as preferências do usuário com os padrões da interface.
     *
     * @return array<string, array{email: bool, whatsapp: bool}>
     */
    public function obterPreferencias(int $usuarioId): array
    {
        $preferencias = $this->padroes();

        $stmt = $this->pdo->prepare(
            "SELECT tipo, email, whatsapp
             FROM notificacao_preferencias
             WHERE usuario_id = :usuario_id"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);

        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $linha) {
            $tipo = (string) $linha['tipo'];
            if (!in_array($tipo, self::TIPOS_PREFERENCIA, true)) {
                continue;
            }
            $preferencias[$tipo] = [
                'email' => (bool) $linha['email'],
                'whatsapp' => (bool) $linha['whatsapp'],
            ];
        }

        return $preferencias;
    }

    /**
     * @param array<string, mixed> $dados
     * @return array<string, array{email: bool, whatsapp: bool}>
     */
    public function salvarPreferencias(int $usuarioId, array $dados): array
    {
        $preferencias = [];

        foreach (self::TIPOS_PREFERENCIA as $tipo) {
            foreach (self::CANAIS as $canal) {
                $preferencias[$tipo][$canal] = !empty($dados[$tipo][$canal]);
            }
        }

        $stmt = $this->pdo->prepare(
            "INSERT INTO notificacao_preferencias (usuario_id, tipo, email, whatsapp)
             VALUES (:usuario_id, :tipo, :email, :whatsapp)
             ON DUPLICATE KEY UPDATE
                email = VALUES(email),
                whatsapp = VALUES(whatsapp)"
        );

        $this->pdo->beginTransaction();
        try {
            foreach ($preferencias as $tipo => $canais) {
                $stmt->execute([
                    ':usuario_id' => $usuarioId,
                    ':tipo' => $tipo,
                    ':email' => $canais['email'] ? 1 : 0,
                    ':whatsapp' => $canais['whatsapp'] ? 1 : 0,
                ]);
            }
            $this->pdo->commit();
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }

        return $preferencias;
    }

    /**
     * @return array<string, array{email: bool, whatsapp: bool}>
     */
    private function padroes(): array
    {
        return [
            'lembretes_agendamento' => ['email' => true, 'whatsapp' => true],
            'alteracoes_agendamento' => ['email' => true, 'whatsapp' => true],
            'novidades_promocionais' => ['email' => false, 'whatsapp' => false],
        ];
    }
}
