<?php

require_once __DIR__ . '/../config/connection.database.php';

class Profissional
{
    private PDO $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    public function listarTodos(): array
    {
        $stmt = $this->pdo->query(
            "SELECT p.*,
                    GROUP_CONCAT(ps.servico_id ORDER BY s.nome) AS servico_ids,
                    GROUP_CONCAT(s.nome ORDER BY s.nome SEPARATOR ', ') AS servicos
             FROM profissionais p
             LEFT JOIN profissional_servicos ps ON ps.profissional_id = p.id
             LEFT JOIN servicos s ON s.id = ps.servico_id
             GROUP BY p.id
             ORDER BY p.ativo DESC, p.nome"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscar(int $id): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT p.*,
                    GROUP_CONCAT(ps.servico_id) AS servico_ids
             FROM profissionais p
             LEFT JOIN profissional_servicos ps ON ps.profissional_id = p.id
             WHERE p.id = :id
             GROUP BY p.id"
        );
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function listarExpediente(int $id): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT id, dia_semana, hora_inicio, hora_fim
             FROM profissional_expedientes
             WHERE profissional_id = :id
             ORDER BY dia_semana, hora_inicio, id"
        );
        $stmt->execute([':id' => $id]);
        $expediente = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $linha) {
            $expediente[(int) $linha['dia_semana']][] = [
                'id' => (int) $linha['id'],
                'hora_inicio' => substr((string) $linha['hora_inicio'], 0, 5),
                'hora_fim' => substr((string) $linha['hora_fim'], 0, 5)
            ];
        }
        return $expediente;
    }

    public function salvar(array $dados, array $servicoIds, array $expediente, ?int $id = null): int
    {
        $this->pdo->beginTransaction();
        try {
            if ($id === null) {
                $stmt = $this->pdo->prepare(
                    "INSERT INTO profissionais (nome, especialidade)
                     VALUES (:nome, :especialidade)"
                );
                $stmt->execute([
                    ':nome' => $dados['nome'],
                    ':especialidade' => $dados['especialidade'] !== '' ? $dados['especialidade'] : null
                ]);
                $id = (int) $this->pdo->lastInsertId();
            } else {
                $stmt = $this->pdo->prepare("SELECT id FROM profissionais WHERE id = :id FOR UPDATE");
                $stmt->execute([':id' => $id]);
                if (!$stmt->fetchColumn()) {
                    throw new InvalidArgumentException('Profissional não encontrado.');
                }
                $stmt = $this->pdo->prepare(
                    "UPDATE profissionais
                     SET nome = :nome, especialidade = :especialidade
                     WHERE id = :id"
                );
                $stmt->execute([
                    ':nome' => $dados['nome'],
                    ':especialidade' => $dados['especialidade'] !== '' ? $dados['especialidade'] : null,
                    ':id' => $id
                ]);
                if ($stmt->rowCount() === 0 && !$this->buscar($id)) {
                    throw new InvalidArgumentException('Profissional não encontrado.');
                }
            }

            $stmt = $this->pdo->prepare(
                "DELETE FROM profissional_servicos WHERE profissional_id = :id"
            );
            $stmt->execute([':id' => $id]);

            $stmt = $this->pdo->prepare(
                "INSERT INTO profissional_servicos (profissional_id, servico_id)
                 VALUES (:profissional_id, :servico_id)"
            );
            foreach (array_unique($servicoIds) as $servicoId) {
                $stmt->execute([
                    ':profissional_id' => $id,
                    ':servico_id' => $servicoId
                ]);
            }

            $periodosNormalizados = $this->validarExpediente($expediente);
            $conflitosExpediente = $this->conflitosExpediente($id, $periodosNormalizados);
            if ($conflitosExpediente) {
                throw new DomainException('A alteração do expediente conflita com agendamentos confirmados: ' . implode(', ', array_map(
                    static fn (array $item): string => "#{$item['id']} em {$item['data_agendamento']} às " . substr($item['hora_agendamento'], 0, 5),
                    $conflitosExpediente
                )));
            }
            $idsMantidos = [];
            $atualizar = $this->pdo->prepare(
                "UPDATE profissional_expedientes
                 SET dia_semana = :dia, hora_inicio = :inicio, hora_fim = :fim
                 WHERE id = :periodo_id AND profissional_id = :profissional_id"
            );
            $inserir = $this->pdo->prepare(
                "INSERT INTO profissional_expedientes
                 (profissional_id, dia_semana, hora_inicio, hora_fim)
                 VALUES (:profissional_id, :dia, :inicio, :fim)"
            );
            foreach ($periodosNormalizados as $diaSemana => $periodos) {
                foreach ($periodos as $periodo) {
                    $periodoId = (int) ($periodo['id'] ?? 0);
                    if ($periodoId > 0) {
                        $existente = $this->pdo->prepare(
                            "SELECT id
                             FROM profissional_expedientes
                             WHERE id = :periodo_id
                               AND profissional_id = :profissional_id
                             FOR UPDATE"
                        );
                        $existente->execute([
                            ':periodo_id' => $periodoId,
                            ':profissional_id' => $id
                        ]);
                        if (!$existente->fetchColumn()) {
                            throw new InvalidArgumentException(
                                'Um período de expediente informado não pertence a este profissional.'
                            );
                        }
                        $atualizar->execute([
                            ':dia' => $diaSemana,
                            ':inicio' => $periodo['hora_inicio'],
                            ':fim' => $periodo['hora_fim'],
                            ':periodo_id' => $periodoId,
                            ':profissional_id' => $id
                        ]);
                        $idsMantidos[] = $periodoId;
                    } else {
                        $inserir->execute([
                            ':profissional_id' => $id,
                            ':dia' => $diaSemana,
                            ':inicio' => $periodo['hora_inicio'],
                            ':fim' => $periodo['hora_fim']
                        ]);
                        $idsMantidos[] = (int) $this->pdo->lastInsertId();
                    }
                }
            }
            $placeholders = implode(',', array_fill(0, count($idsMantidos), '?'));
            $params = array_merge([(int) $id], $idsMantidos);
            if ($idsMantidos) {
                $stmt = $this->pdo->prepare(
                    "DELETE FROM profissional_expedientes
                     WHERE profissional_id = ? AND id NOT IN ($placeholders)"
                );
                $stmt->execute($params);
            } else {
                $stmt = $this->pdo->prepare("DELETE FROM profissional_expedientes WHERE profissional_id = :id");
                $stmt->execute([':id' => $id]);
            }

            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    private function agendamentoAindaNaoTerminou(array $agendamento): bool
    {
        $inicio = $this->inicioAgendamentoValido($agendamento);
        if (!$inicio) {
            return true;
        }
        $duracao = $this->duracaoAgendamentoValida($agendamento);
        if ($duracao === null) {
            return true;
        }
        $fim = $inicio->modify('+ ' . $duracao . ' minutes');
        return $fim > new DateTimeImmutable('now');
    }

    private function inicioAgendamentoValido(array $agendamento): ?DateTimeImmutable
    {
        $data = trim((string) ($agendamento['data_agendamento'] ?? ''));
        $hora = trim((string) ($agendamento['hora_agendamento'] ?? ''));
        if (
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', $data) ||
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d(?::[0-5]\d)?$/', $hora)
        ) {
            return null;
        }
        if (strlen($hora) === 5) {
            $hora .= ':00';
        }

        $inicio = DateTimeImmutable::createFromFormat(
            '!Y-m-d H:i:s',
            $data . ' ' . $hora,
            new DateTimeZone(APP_TIMEZONE)
        );
        $erros = DateTimeImmutable::getLastErrors();
        if (
            !$inicio ||
            ($erros !== false && (($erros['warning_count'] ?? 0) > 0 || ($erros['error_count'] ?? 0) > 0)) ||
            $inicio->format('Y-m-d H:i:s') !== $data . ' ' . $hora
        ) {
            return null;
        }
        return $inicio;
    }

    private function duracaoAgendamentoValida(array $agendamento): ?int
    {
        $duracao = $agendamento['duracao_minutos'] ?? null;
        if (
            (!is_int($duracao) && !is_string($duracao)) ||
            !preg_match('/^\d+$/', (string) $duracao)
        ) {
            return null;
        }
        $duracao = (int) $duracao;
        return $duracao > 0 ? $duracao : null;
    }

    private function conflitosExpediente(int $profissionalId, array $expediente): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.id, a.data_agendamento, a.hora_agendamento,
                    COALESCE(
                        NULLIF((SELECT SUM(ass.duracao_minutos)
                                FROM agendamento_servicos ass
                                WHERE ass.agendamento_id = a.id), 0),
                        s.duracao_minutos
                    ) AS duracao_minutos
             FROM agendamentos a
             LEFT JOIN servicos s ON s.id = a.servico_id
             WHERE a.profissional_id = :profissional_id
               AND a.status = 'confirmado'"
        );
        $stmt->execute([':profissional_id' => $profissionalId]);
        $conflitos = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $agendamento) {
            if (!$this->agendamentoAindaNaoTerminou($agendamento)) {
                continue;
            }
            $inicio = $this->inicioAgendamentoValido($agendamento);
            $duracao = $this->duracaoAgendamentoValida($agendamento);
            if (!$inicio) {
                $conflitos[] = $agendamento;
                continue;
            }
            $diaSemana = (int) $inicio->format('N');
            if ($duracao === null) {
                $conflitos[] = $agendamento;
                continue;
            }
            $fim = $inicio->modify('+ ' . $duracao . ' minutes');
            $dentro = false;
            foreach ($expediente[$diaSemana] ?? [] as $periodo) {
                $periodoInicio = DateTimeImmutable::createFromFormat('Y-m-d H:i',
                    $agendamento['data_agendamento'] . ' ' . $periodo['hora_inicio']);
                $periodoFim = DateTimeImmutable::createFromFormat('Y-m-d H:i',
                    $agendamento['data_agendamento'] . ' ' . $periodo['hora_fim']);
                if ($periodoInicio && $periodoFim && $inicio >= $periodoInicio && $fim <= $periodoFim) {
                    $dentro = true;
                    break;
                }
            }
            if (!$dentro) {
                $conflitos[] = $agendamento;
            }
        }
        return $conflitos;
    }

    private function validarExpediente(array $expediente): array
    {
        $normalizado = [];
        foreach ($expediente as $dia => $periodos) {
            $dia = (int) $dia;
            if ($dia < 1 || $dia > 7) {
                throw new InvalidArgumentException('Dia da semana inválido.');
            }
            $ordenados = [];
            foreach ((array) $periodos as $periodo) {
                $inicio = substr(trim((string) ($periodo['hora_inicio'] ?? '')), 0, 5);
                $fim = substr(trim((string) ($periodo['hora_fim'] ?? '')), 0, 5);
                if (
                    !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $inicio) ||
                    !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $fim) ||
                    strtotime("1970-01-01 {$inicio}") >= strtotime("1970-01-01 {$fim}")
                ) {
                    throw new InvalidArgumentException('Informe horários válidos de início e fim.');
                }
                $ordenados[] = [
                    'id' => (int) ($periodo['id'] ?? 0),
                    'hora_inicio' => $inicio,
                    'hora_fim' => $fim
                ];
            }
            usort($ordenados, static fn (array $a, array $b): int => strcmp($a['hora_inicio'], $b['hora_inicio']));
            for ($i = 0; $i < count($ordenados); $i++) {
                for ($j = $i + 1; $j < count($ordenados); $j++) {
                    if (
                        strtotime("1970-01-01 {$ordenados[$i]['hora_inicio']}") < strtotime("1970-01-01 {$ordenados[$j]['hora_fim']}") &&
                        strtotime("1970-01-01 {$ordenados[$j]['hora_inicio']}") < strtotime("1970-01-01 {$ordenados[$i]['hora_fim']}")
                    ) {
                        throw new InvalidArgumentException('Os períodos de expediente não podem se sobrepor.');
                    }
                }
            }
            $normalizado[$dia] = $ordenados;
        }
        return $normalizado;
    }

    public function alterarAtivo(int $id, bool $ativo): bool
    {
        $stmt = $this->pdo->prepare("UPDATE profissionais SET ativo = :ativo WHERE id = :id");
        $stmt->execute([':ativo' => $ativo ? 1 : 0, ':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function listarFolgas(int $profissionalId = 0): array
    {
        $sql = "SELECT f.*, p.nome AS profissional
                FROM profissional_folgas f
                JOIN profissionais p ON p.id = f.profissional_id";
        $params = [];
        if ($profissionalId > 0) {
            $sql .= ' WHERE f.profissional_id = :profissional_id';
            $params[':profissional_id'] = $profissionalId;
        }
        $sql .= ' ORDER BY f.data_inicio DESC, f.id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarBloqueios(int $profissionalId = 0): array
    {
        $sql = "SELECT b.*, p.nome AS profissional
                FROM profissional_bloqueios b
                JOIN profissionais p ON p.id = b.profissional_id";
        $params = [];
        if ($profissionalId > 0) {
            $sql .= ' WHERE b.profissional_id = :profissional_id';
            $params[':profissional_id'] = $profissionalId;
        }
        $sql .= ' ORDER BY b.data_agendamento DESC, b.hora_inicio, b.id DESC';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    private function lockProfissional(int $profissionalId): void
    {
        $stmt = $this->pdo->prepare("SELECT id FROM profissionais WHERE id = :id FOR UPDATE");
        $stmt->execute([':id' => $profissionalId]);
        if (!$stmt->fetchColumn()) {
            throw new InvalidArgumentException('Profissional inválido.');
        }
    }

    private function conflitosFolga(int $profissionalId, string $inicio, string $fim, ?int $ignorarId = null): array
    {
        $sql = "SELECT a.id, a.data_agendamento, a.hora_agendamento,
                       COALESCE(
                           NULLIF((SELECT SUM(ass.duracao_minutos)
                                   FROM agendamento_servicos ass
                                   WHERE ass.agendamento_id = a.id), 0),
                           s.duracao_minutos
                       ) AS duracao_minutos
                FROM agendamentos a
                LEFT JOIN servicos s ON s.id = a.servico_id
                WHERE a.profissional_id = :profissional_id
                  AND a.status = 'confirmado'
                  AND a.data_agendamento BETWEEN :inicio AND :fim";
        $params = [
            ':profissional_id' => $profissionalId,
            ':inicio' => $inicio,
            ':fim' => $fim
        ];
        if ($ignorarId) {
            $sql .= ' AND a.id <> :ignorar';
            $params[':ignorar'] = $ignorarId;
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $conflitos = [];
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $agendamento) {
            if ($this->agendamentoAindaNaoTerminou($agendamento)) {
                $conflitos[] = $agendamento;
            }
        }
        return $conflitos;
    }

    private function conflitosBloqueio(int $profissionalId, string $data, string $inicio, string $fim): array
    {
        $stmt = $this->pdo->prepare(
            "SELECT a.id, a.data_agendamento, a.hora_agendamento,
                    COALESCE(
                        NULLIF((SELECT SUM(ass.duracao_minutos)
                                FROM agendamento_servicos ass
                                WHERE ass.agendamento_id = a.id), 0),
                        s.duracao_minutos
                    ) AS duracao_minutos
             FROM agendamentos a
             LEFT JOIN servicos s ON s.id = a.servico_id
             WHERE a.profissional_id = :profissional_id
               AND a.status = 'confirmado'
               AND a.data_agendamento = :data"
        );
        $stmt->execute([
            ':profissional_id' => $profissionalId,
            ':data' => $data
        ]);
        $agendamentos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $conflitos = [];
        foreach ($agendamentos as $agendamento) {
            if (!$this->agendamentoAindaNaoTerminou($agendamento)) {
                continue;
            }
            $inicioAgendamento = $this->inicioAgendamentoValido($agendamento);
            $duracao = $this->duracaoAgendamentoValida($agendamento);
            if (!$inicioAgendamento || $duracao === null) {
                $conflitos[] = $agendamento;
                continue;
            }
            $fimAgendamento = $inicioAgendamento->modify('+ ' . $duracao . ' minutes');
            $inicioBloqueio = DateTimeImmutable::createFromFormat(
                '!Y-m-d H:i',
                "$data " . substr($inicio, 0, 5),
                new DateTimeZone(APP_TIMEZONE)
            );
            $fimBloqueio = DateTimeImmutable::createFromFormat(
                '!Y-m-d H:i',
                "$data " . substr($fim, 0, 5),
                new DateTimeZone(APP_TIMEZONE)
            );
            if (!$inicioBloqueio || !$fimBloqueio) {
                continue;
            }
            if ($inicioBloqueio < $fimAgendamento && $fimBloqueio > $inicioAgendamento) {
                $conflitos[] = $agendamento;
            }
        }
        return $conflitos;
    }

    public function salvarFolga(array $dados, ?int $id = null): int
    {
        $profissionalId = (int) ($dados['profissional_id'] ?? 0);
        $inicio = (string) ($dados['data_inicio'] ?? '');
        $fim = (string) ($dados['data_fim'] ?? '');
        $motivo = trim((string) ($dados['motivo'] ?? ''));
        $inicioValido = DateTimeImmutable::createFromFormat('!Y-m-d', $inicio);
        $fimValido = DateTimeImmutable::createFromFormat('!Y-m-d', $fim);
        if (
            !$profissionalId ||
            !$inicioValido || $inicioValido->format('Y-m-d') !== $inicio ||
            !$fimValido || $fimValido->format('Y-m-d') !== $fim ||
            $inicio > $fim
        ) {
            throw new InvalidArgumentException('Informe um período de folga válido.');
        }
        $this->pdo->beginTransaction();
        try {
            $profissionalOriginal = null;
            if ($id) {
                $existente = $this->pdo->prepare(
                    "SELECT id, profissional_id
                     FROM profissional_folgas
                     WHERE id = :id"
                );
                $existente->execute([':id' => $id]);
                $registro = $existente->fetch(PDO::FETCH_ASSOC);
                if (!$registro) {
                    throw new InvalidArgumentException('A folga informada não existe mais.');
                }
                $profissionalOriginal = (int) $registro['profissional_id'];
            }
            $profissionaisParaBloquear = array_values(array_unique(array_filter([
                $profissionalOriginal,
                $profissionalId
            ], static fn (?int $valor): bool => $valor !== null && $valor > 0)));
            sort($profissionaisParaBloquear);
            foreach ($profissionaisParaBloquear as $profissionalBloqueado) {
                $this->lockProfissional($profissionalBloqueado);
            }
            if ($id) {
                $bloqueado = $this->pdo->prepare(
                    "SELECT id, profissional_id
                     FROM profissional_folgas
                     WHERE id = :id
                     FOR UPDATE"
                );
                $bloqueado->execute([':id' => $id]);
                $registroBloqueado = $bloqueado->fetch(PDO::FETCH_ASSOC);
                if (
                    !$registroBloqueado ||
                    (int) $registroBloqueado['profissional_id'] !== $profissionalOriginal
                ) {
                    throw new RuntimeException('A folga foi alterada simultaneamente. Tente novamente.');
                }
            }
            $conflitos = $this->conflitosFolga($profissionalId, $inicio, $fim);
            if ($conflitos) {
                throw new DomainException('A folga conflita com agendamentos confirmados: ' . implode(', ', array_map(
                    static fn (array $item): string => "#{$item['id']} em {$item['data_agendamento']} às " . substr($item['hora_agendamento'], 0, 5),
                    $conflitos
                )));
            }
            if ($id) {
                $stmt = $this->pdo->prepare(
                    "UPDATE profissional_folgas
                     SET profissional_id = :profissional_id, data_inicio = :inicio, data_fim = :fim, motivo = :motivo
                     WHERE id = :id"
                );
            } else {
                $stmt = $this->pdo->prepare(
                    "INSERT INTO profissional_folgas
                     (profissional_id, data_inicio, data_fim, motivo)
                     VALUES (:profissional_id, :inicio, :fim, :motivo)"
                );
            }
            $params = [
                ':profissional_id' => $profissionalId,
                ':inicio' => $inicio,
                ':fim' => $fim,
                ':motivo' => $motivo !== '' ? $motivo : null
            ];
            if ($id) {
                $params[':id'] = $id;
            }
            $stmt->execute($params);
            $resultado = $id ?: (int) $this->pdo->lastInsertId();
            $this->pdo->commit();
            return $resultado;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function excluirFolga(int $id): bool
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                "SELECT id, profissional_id
                 FROM profissional_folgas
                 WHERE id = :id"
            );
            $stmt->execute([':id' => $id]);
            $registro = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$registro) {
                $this->pdo->rollBack();
                return false;
            }
            $profissionalId = (int) $registro['profissional_id'];
            $this->lockProfissional($profissionalId);
            $stmt = $this->pdo->prepare(
                "SELECT id, profissional_id
                 FROM profissional_folgas
                 WHERE id = :id
                 FOR UPDATE"
            );
            $stmt->execute([':id' => $id]);
            $registroBloqueado = $stmt->fetch(PDO::FETCH_ASSOC);
            if (
                !$registroBloqueado ||
                (int) $registroBloqueado['profissional_id'] !== $profissionalId
            ) {
                throw new RuntimeException('A folga foi alterada simultaneamente. Tente novamente.');
            }
            $stmt = $this->pdo->prepare("DELETE FROM profissional_folgas WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $this->pdo->commit();
            return $stmt->rowCount() > 0;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function salvarBloqueio(array $dados, ?int $id = null): int
    {
        $profissionalId = (int) ($dados['profissional_id'] ?? 0);
        $data = (string) ($dados['data_agendamento'] ?? '');
        $inicio = substr(trim((string) ($dados['hora_inicio'] ?? '')), 0, 5);
        $fim = substr(trim((string) ($dados['hora_fim'] ?? '')), 0, 5);
        $motivo = trim((string) ($dados['motivo'] ?? ''));
        $dataValida = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
        if (
            !$profissionalId ||
            !$dataValida || $dataValida->format('Y-m-d') !== $data ||
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $inicio) ||
            !preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d$/', $fim) ||
            strtotime("1970-01-01 $inicio") >= strtotime("1970-01-01 $fim")
        ) {
            throw new InvalidArgumentException('Informe um bloqueio válido.');
        }
        $this->pdo->beginTransaction();
        try {
            $profissionalOriginal = null;
            if ($id) {
                $existente = $this->pdo->prepare(
                    "SELECT id, profissional_id
                     FROM profissional_bloqueios
                     WHERE id = :id"
                );
                $existente->execute([':id' => $id]);
                $registro = $existente->fetch(PDO::FETCH_ASSOC);
                if (!$registro) {
                    throw new InvalidArgumentException('O bloqueio informado não existe mais.');
                }
                $profissionalOriginal = (int) $registro['profissional_id'];
            }
            $profissionaisParaBloquear = array_values(array_unique(array_filter([
                $profissionalOriginal,
                $profissionalId
            ], static fn (?int $valor): bool => $valor !== null && $valor > 0)));
            sort($profissionaisParaBloquear);
            foreach ($profissionaisParaBloquear as $profissionalBloqueado) {
                $this->lockProfissional($profissionalBloqueado);
            }
            if ($id) {
                $bloqueado = $this->pdo->prepare(
                    "SELECT id, profissional_id
                     FROM profissional_bloqueios
                     WHERE id = :id
                     FOR UPDATE"
                );
                $bloqueado->execute([':id' => $id]);
                $registroBloqueado = $bloqueado->fetch(PDO::FETCH_ASSOC);
                if (
                    !$registroBloqueado ||
                    (int) $registroBloqueado['profissional_id'] !== $profissionalOriginal
                ) {
                    throw new RuntimeException('O bloqueio foi alterado simultaneamente. Tente novamente.');
                }
            }
            $conflitos = $this->conflitosBloqueio($profissionalId, $data, $inicio, $fim);
            if ($conflitos) {
                throw new DomainException('O bloqueio conflita com agendamentos confirmados: ' . implode(', ', array_map(
                    static fn (array $item): string => "#{$item['id']} às " . substr($item['hora_agendamento'], 0, 5),
                    $conflitos
                )));
            }
            if ($id) {
                $stmt = $this->pdo->prepare(
                    "UPDATE profissional_bloqueios
                     SET profissional_id = :profissional_id, data_agendamento = :data,
                         hora_inicio = :inicio, hora_fim = :fim, motivo = :motivo
                     WHERE id = :id"
                );
            } else {
                $stmt = $this->pdo->prepare(
                    "INSERT INTO profissional_bloqueios
                     (profissional_id, data_agendamento, hora_inicio, hora_fim, motivo)
                     VALUES (:profissional_id, :data, :inicio, :fim, :motivo)"
                );
            }
            $params = [
                ':profissional_id' => $profissionalId,
                ':data' => $data,
                ':inicio' => $inicio,
                ':fim' => $fim,
                ':motivo' => $motivo !== '' ? $motivo : null
            ];
            if ($id) {
                $params[':id'] = $id;
            }
            $stmt->execute($params);
            $resultado = $id ?: (int) $this->pdo->lastInsertId();
            $this->pdo->commit();
            return $resultado;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function excluirBloqueio(int $id): bool
    {
        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                "SELECT id, profissional_id
                 FROM profissional_bloqueios
                 WHERE id = :id"
            );
            $stmt->execute([':id' => $id]);
            $registro = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$registro) {
                $this->pdo->rollBack();
                return false;
            }
            $profissionalId = (int) $registro['profissional_id'];
            $this->lockProfissional($profissionalId);
            $stmt = $this->pdo->prepare(
                "SELECT id, profissional_id
                 FROM profissional_bloqueios
                 WHERE id = :id
                 FOR UPDATE"
            );
            $stmt->execute([':id' => $id]);
            $registroBloqueado = $stmt->fetch(PDO::FETCH_ASSOC);
            if (
                !$registroBloqueado ||
                (int) $registroBloqueado['profissional_id'] !== $profissionalId
            ) {
                throw new RuntimeException('O bloqueio foi alterado simultaneamente. Tente novamente.');
            }
            $stmt = $this->pdo->prepare("DELETE FROM profissional_bloqueios WHERE id = :id");
            $stmt->execute([':id' => $id]);
            $this->pdo->commit();
            return $stmt->rowCount() > 0;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function contarAtivos(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM profissionais WHERE ativo = 1");
        return (int) $stmt->fetchColumn();
    }
}
