<?php

require_once __DIR__ . '/../config/connection.database.php';
require_once __DIR__ . '/../config/agenda.php';
require_once __DIR__ . '/../config/timezone.php';

class Agendamento
{
    private PDO $pdo;

    public function __construct()
    {
        global $pdo;
        $this->pdo = $pdo;
    }

    private function temColuna(string $tabela, string $coluna): bool
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*)
             FROM information_schema.COLUMNS
             WHERE TABLE_SCHEMA = DATABASE()
               AND TABLE_NAME = :tabela
               AND COLUMN_NAME = :coluna"
        );
        $stmt->execute([':tabela' => $tabela, ':coluna' => $coluna]);
        return (int) $stmt->fetchColumn() > 0;
    }

    public function listarServicos(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM servicos WHERE ativo = 1 ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function listarProfissionais(int|array|null $servicoId = null): array
    {
        if ($servicoId !== null) {
            $servicoIds = array_values(array_unique(array_filter(
                is_array($servicoId) ? $servicoId : [$servicoId],
                static fn (mixed $id): bool => (int) $id > 0
            )));
            if (!$servicoIds) {
                return [];
            }
            $placeholders = implode(',', array_fill(0, count($servicoIds), '?'));
            $stmt = $this->pdo->prepare(
                "SELECT p.*
                 FROM profissionais p
                 WHERE p.ativo = 1
                   AND NOT EXISTS (
                       SELECT 1
                       FROM servicos s
                       WHERE s.id IN ($placeholders)
                         AND s.ativo = 1
                         AND NOT EXISTS (
                             SELECT 1 FROM profissional_servicos ps
                             WHERE ps.profissional_id = p.id
                               AND ps.servico_id = s.id
                         )
                   )
                 ORDER BY p.id"
            );
            $stmt->execute(array_map('intval', $servicoIds));
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        $stmt = $this->pdo->query("SELECT * FROM profissionais WHERE ativo = 1 ORDER BY id");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function buscarServico(int $id): array|false
    {
        $stmt = $this->pdo->prepare("SELECT * FROM servicos WHERE id = :id AND ativo = 1");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function buscarProfissional(int $id, int|array|null $servicoId = null): array|false
    {
        $sql = "SELECT p.* FROM profissionais p WHERE p.id = :id AND p.ativo = 1";
        $params = [':id' => $id];
        if ($servicoId !== null) {
            $servicoIds = array_values(array_unique(array_filter(
                is_array($servicoId) ? $servicoId : [$servicoId],
                static fn (mixed $item): bool => (int) $item > 0
            )));
            if (!$servicoIds) {
                return false;
            }
            $placeholders = [];
            foreach (array_values($servicoIds) as $indice => $servicoIdItem) {
                $chave = ':servico_' . $indice;
                $placeholders[] = $chave;
                $params[$chave] = (int) $servicoIdItem;
            }
            $placeholdersSql = implode(',', $placeholders);
            $sql .= " AND NOT EXISTS (
                SELECT 1
                FROM servicos s
                WHERE s.id IN ($placeholdersSql)
                  AND s.ativo = 1
                  AND NOT EXISTS (
                      SELECT 1 FROM profissional_servicos ps
                      WHERE ps.profissional_id = p.id
                        AND ps.servico_id = s.id
                  )
            )";
        }
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function horariosDisponiveis(int $profissionalId, string $data, int $duracao): array
    {
        $dia = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
        if (!$dia || $dia->format('Y-m-d') !== $data) {
            return [];
        }
        $expediente = $this->buscarExpediente($profissionalId, (int) $dia->format('N'));
        if (!$expediente) {
            return [];
        }

        $stmt = $this->pdo->prepare(
            "SELECT a.hora_agendamento,
                    SUM(COALESCE(ass.duracao_minutos, s.duracao_minutos)) AS duracao_minutos
             FROM agendamentos a
             LEFT JOIN agendamento_servicos ass ON ass.agendamento_id = a.id
             LEFT JOIN servicos s ON s.id = COALESCE(ass.servico_id, a.servico_id)
             WHERE a.profissional_id = :profissional_id
               AND a.data_agendamento = :data
               AND a.status = 'confirmado'
             GROUP BY a.id, a.hora_agendamento"
        );
        $stmt->execute([
            ':profissional_id' => $profissionalId,
            ':data' => $data
        ]);

        $ocupados = $stmt->fetchAll(PDO::FETCH_ASSOC);
        $horarios = [];
        $stmtFolga = $this->pdo->prepare(
            "SELECT COUNT(*) FROM profissional_folgas
             WHERE profissional_id = :profissional_id
               AND :data BETWEEN data_inicio AND data_fim"
        );
        $stmtFolga->execute([':profissional_id' => $profissionalId, ':data' => $data]);
        $estaDeFolga = (int) $stmtFolga->fetchColumn() > 0;
        $stmtBloqueios = $this->pdo->prepare(
            "SELECT hora_inicio, hora_fim FROM profissional_bloqueios
             WHERE profissional_id = :profissional_id AND data_agendamento = :data"
        );
        $stmtBloqueios->execute([':profissional_id' => $profissionalId, ':data' => $data]);
        $bloqueios = $stmtBloqueios->fetchAll(PDO::FETCH_ASSOC);
        foreach ($expediente as $periodo) {
            $inicioExpediente = strtotime("$data " . substr((string) $periodo['hora_inicio'], 0, 5));
            $fimExpediente = strtotime("$data " . substr((string) $periodo['hora_fim'], 0, 5));

            for ($inicio = $inicioExpediente; $inicio < $fimExpediente; $inicio += 30 * 60) {
                $horario = date('H:i', $inicio);
                $fim = $inicio + ($duracao * 60);
                $disponivel = $inicio > time() && $fim <= $fimExpediente;

                if ($estaDeFolga) {
                    $disponivel = false;
                }
                foreach ($bloqueios as $bloqueio) {
                    $inicioBloqueio = strtotime("$data {$bloqueio['hora_inicio']}");
                    $fimBloqueio = strtotime("$data {$bloqueio['hora_fim']}");
                    if ($inicio < $fimBloqueio && $fim > $inicioBloqueio) {
                        $disponivel = false;
                    }
                }

                foreach ($ocupados as $ocupado) {
                    $inicioOcupado = strtotime("$data {$ocupado['hora_agendamento']}");
                    $duracaoOcupada = (int) $ocupado['duracao_minutos'] * 60;
                    if ($inicio < $inicioOcupado + $duracaoOcupada && $fim > $inicioOcupado) {
                        $disponivel = false;
                    }
                }
                $chave = $horario;
                $horarios[$chave] = ['hora' => $horario, 'disponivel' => ($horarios[$chave]['disponivel'] ?? false) || $disponivel];
            }
        }

        ksort($horarios);
        return array_values($horarios);
    }

    private function buscarExpediente(int $profissionalId, int $diaSemana): array|false
    {
        $stmt = $this->pdo->prepare(
            "SELECT hora_inicio, hora_fim
             FROM profissional_expedientes
             WHERE profissional_id = :profissional_id
               AND dia_semana = :dia_semana
             ORDER BY hora_inicio"
        );
        $stmt->execute([
            ':profissional_id' => $profissionalId,
            ':dia_semana' => $diaSemana
        ]);
        $periodos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        return $periodos ?: false;
    }

    private function revalidarSelecaoServicos(int $profissionalId, array $ids): array
    {
        $ids = array_values(array_unique(array_filter(array_map('intval', $ids), static fn (int $id): bool => $id > 0)));
        if (!$ids) {
            throw new InvalidArgumentException('Selecione pelo menos um serviço.');
        }
        $placeholders = [];
        $params = [];
        foreach ($ids as $indice => $id) {
            $chave = ':servico_' . $indice;
            $placeholders[] = $chave;
            $params[$chave] = $id;
        }
        $stmt = $this->pdo->prepare(
            "SELECT id, nome, preco, duracao_minutos
             FROM servicos
             WHERE ativo = 1 AND id IN (" . implode(',', $placeholders) . ")
             FOR UPDATE"
        );
        $stmt->execute($params);
        $servicos = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (count($servicos) !== count($ids)) {
            throw new InvalidArgumentException('Selecione apenas serviços válidos e ativos.');
        }

        $placeholdersAssociacao = implode(',', $placeholders);
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(DISTINCT ps.servico_id)
             FROM profissional_servicos ps
             JOIN servicos s ON s.id = ps.servico_id
             WHERE ps.profissional_id = :profissional_id
               AND ps.servico_id IN ($placeholdersAssociacao)
               AND s.ativo = 1"
        );
        $stmt->execute(array_merge([':profissional_id' => $profissionalId], $params));
        if ((int) $stmt->fetchColumn() !== count($ids)) {
            throw new InvalidArgumentException('O profissional não realiza todos os serviços selecionados.');
        }
        return $servicos;
    }

    public function buscarServicos(array $ids): array
    {
        $ids = array_values(array_unique(array_filter(
            array_map('intval', $ids),
            static fn (int $id): bool => $id > 0
        )));
        if (!$ids) {
            return [];
        }
        $placeholders = [];
        $params = [];
        foreach ($ids as $indice => $id) {
            $chave = ':servico_' . $indice;
            $placeholders[] = $chave;
            $params[$chave] = $id;
        }
        $stmt = $this->pdo->prepare(
            "SELECT * FROM servicos
             WHERE ativo = 1 AND id IN (" . implode(',', $placeholders) . ")
             ORDER BY id"
        );
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function criar(int $usuarioId, int|array $servicoId, int $profissionalId, string $data, string $hora): int
    {
        if (!$this->validarHorizonte($data)) {
            throw new InvalidArgumentException('A data deve estar dentro do período disponível de 60 dias.');
        }
        $ids = is_array($servicoId) ? $servicoId : [$servicoId];
        $servicos = $this->buscarServicos($ids);
        $idsInformados = array_values(array_unique(array_filter(
            array_map('intval', $ids),
            static fn (int $id): bool => $id > 0
        )));
        if (count($servicos) !== count($idsInformados)) {
            throw new InvalidArgumentException('Selecione apenas serviços válidos e ativos.');
        }
        if (!$this->buscarProfissional($profissionalId, $idsInformados)) {
            throw new InvalidArgumentException('O profissional não realiza todos os serviços selecionados.');
        }

        $dataHora = DateTime::createFromFormat('Y-m-d H:i', "$data $hora");
        if (!$dataHora || $dataHora->format('Y-m-d H:i') !== "$data $hora") {
            throw new InvalidArgumentException('Data ou horário inválido.');
        }
        if ($dataHora->getTimestamp() <= time()) {
            throw new InvalidArgumentException('Escolha uma data e horário futuros.');
        }
        $expediente = $this->buscarExpediente(
            $profissionalId,
            (int) $dataHora->format('N')
        );
        if (!$expediente) {
            throw new InvalidArgumentException('O profissional não atende neste dia.');
        }
        $duracaoTotal = array_sum(array_map(
            static fn (array $servico): int => (int) $servico['duracao_minutos'],
            $servicos
        ));
        $fimAtendimento = (clone $dataHora)->modify("+{$duracaoTotal} minutes");
        $periodoValido = false;
        foreach ($expediente as $periodo) {
            $inicioPeriodo = DateTime::createFromFormat('Y-m-d H:i', "$data " . substr((string) $periodo['hora_inicio'], 0, 5));
            $fimPeriodo = DateTime::createFromFormat('Y-m-d H:i', "$data " . substr((string) $periodo['hora_fim'], 0, 5));
            if ($inicioPeriodo && $fimPeriodo && $dataHora >= $inicioPeriodo && $fimAtendimento <= $fimPeriodo) {
                $periodoValido = true;
                break;
            }
        }
        if (
            (int) $dataHora->format('i') % 30 !== 0 ||
            !$periodoValido
        ) {
            throw new InvalidArgumentException('O serviço precisa terminar dentro do expediente.');
        }

        $this->pdo->beginTransaction();
        try {
            $stmt = $this->pdo->prepare(
                "SELECT id
                 FROM profissionais
                 WHERE id = :id AND ativo = 1
                 FOR UPDATE"
            );
            $stmt->execute([':id' => $profissionalId]);
            if (!$stmt->fetchColumn()) {
                throw new InvalidArgumentException('Profissional inválido.');
            }
            $servicos = $this->revalidarSelecaoServicos($profissionalId, $idsInformados);
            $duracaoTotal = array_sum(array_map(
                static fn (array $servico): int => (int) $servico['duracao_minutos'],
                $servicos
            ));
            if (!$this->validarHorarioTransacional($profissionalId, $data, $hora, $duracaoTotal)) {
                throw new RuntimeException('Este horário não está mais disponível.');
            }

            $fim = (clone $dataHora)->modify("+{$duracaoTotal} minutes");
            $stmt = $this->pdo->prepare(
                "SELECT a.hora_agendamento,
                        SUM(COALESCE(ass.duracao_minutos, s.duracao_minutos)) AS duracao_minutos
                 FROM agendamentos a
                 LEFT JOIN agendamento_servicos ass ON ass.agendamento_id = a.id
                 LEFT JOIN servicos s ON s.id = COALESCE(ass.servico_id, a.servico_id)
                 WHERE a.profissional_id = :profissional_id
                   AND a.data_agendamento = :data
                   AND a.status = 'confirmado'
                 GROUP BY a.id, a.hora_agendamento"
            );
            $stmt->execute([
                ':profissional_id' => $profissionalId,
                ':data' => $data
            ]);

            $ocupados = $stmt->fetchAll(PDO::FETCH_ASSOC);
            foreach ($ocupados as $ocupado) {
                $ocupadoInicio = DateTime::createFromFormat('Y-m-d H:i:s', "$data {$ocupado['hora_agendamento']}");
                if (!$ocupadoInicio) {
                    continue;
                }
                $ocupadoFim = (clone $ocupadoInicio)->modify("+{$ocupado['duracao_minutos']} minutes");
                if ($dataHora < $ocupadoFim && $fim > $ocupadoInicio) {
                    throw new RuntimeException('Este horário acabou de ser reservado.');
                }
            }

            $stmt = $this->pdo->prepare(
                "INSERT INTO agendamentos
                 (usuario_id, servico_id, profissional_id, data_agendamento, hora_agendamento)
                 VALUES (:usuario_id, :servico_id, :profissional_id, :data, :hora)"
            );
            $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':servico_id' => (int) $idsInformados[0],
                ':profissional_id' => $profissionalId,
                ':data' => $data,
                ':hora' => $hora
            ]);
            $id = (int) $this->pdo->lastInsertId();

            $temNomeSnapshot = $this->temColuna('agendamento_servicos', 'nome_servico');
            $stmt = $this->pdo->prepare(
                $temNomeSnapshot
                    ? "INSERT INTO agendamento_servicos
                       (agendamento_id, servico_id, nome_servico, preco, duracao_minutos)
                       VALUES (:agendamento_id, :servico_id, :nome, :preco, :duracao)"
                    : "INSERT INTO agendamento_servicos
                       (agendamento_id, servico_id, preco, duracao_minutos)
                       VALUES (:agendamento_id, :servico_id, :preco, :duracao)"
            );
            foreach ($servicos as $servico) {
                $params = [
                    ':agendamento_id' => $id,
                    ':servico_id' => (int) $servico['id'],
                    ':preco' => (string) $servico['preco'],
                    ':duracao' => (int) $servico['duracao_minutos']
                ];
                if ($temNomeSnapshot) {
                    $params[':nome'] = (string) $servico['nome'];
                }
                $stmt->execute($params);
            }
            $stmt = $this->pdo->prepare(
                "INSERT INTO usuario_notificacoes
                 (usuario_id, tipo, titulo, mensagem)
                 VALUES (:usuario_id, 'agendamento', 'Agendamento confirmado',
                         :mensagem)"
            );
            $stmt->execute([
                ':usuario_id' => $usuarioId,
                ':mensagem' => "Seu agendamento #{$id} foi confirmado para {$data} às {$hora}."
            ]);
            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function listarUsuario(int $usuarioId): array
    {
        $temNomeSnapshot = $this->temColuna(
            'agendamento_servicos',
            'nome_servico'
        );
        $nomeServico = $temNomeSnapshot
            ? 'COALESCE(NULLIF(ass.nome_servico, \'\'), s.nome, ss.nome)'
            : 'COALESCE(s.nome, ss.nome)';
        $stmt = $this->pdo->prepare(
            "SELECT a.*,
                    GROUP_CONCAT(DISTINCT {$nomeServico} ORDER BY {$nomeServico} SEPARATOR ', ') AS servico,
                    COALESCE(SUM(ass.preco), 0) AS preco,
                    COALESCE(SUM(ass.duracao_minutos), COALESCE(ss.duracao_minutos, 0)) AS duracao_minutos,
                    p.nome AS profissional
             FROM agendamentos a
             LEFT JOIN agendamento_servicos ass ON ass.agendamento_id = a.id
             LEFT JOIN servicos s ON s.id = ass.servico_id
             LEFT JOIN servicos ss ON ss.id = a.servico_id
             JOIN profissionais p ON p.id = a.profissional_id
             WHERE a.usuario_id = :usuario_id
             GROUP BY a.id
             ORDER BY a.data_agendamento DESC, a.hora_agendamento DESC"
        );
        $stmt->execute([':usuario_id' => $usuarioId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cancelar(int $id, int $usuarioId): bool
    {
        $this->pdo->beginTransaction();
        try {
            $inicial = $this->pdo->prepare(
                "SELECT profissional_id FROM agendamentos
                 WHERE id = :id AND usuario_id = :usuario_id AND status = 'confirmado'"
            );
            $inicial->execute([':id' => $id, ':usuario_id' => $usuarioId]);
            $profissionalId = (int) $inicial->fetchColumn();
            if ($profissionalId > 0) {
                $lockProfissional = $this->pdo->prepare(
                    "SELECT id FROM profissionais WHERE id = :id FOR UPDATE"
                );
                $lockProfissional->execute([':id' => $profissionalId]);
                if (!$lockProfissional->fetchColumn()) {
                    $this->pdo->rollBack();
                    return false;
                }
            }
            $stmt = $this->pdo->prepare(
                "SELECT data_agendamento, hora_agendamento
                 FROM agendamentos
                 WHERE id = :id AND usuario_id = :usuario_id AND status = 'confirmado'
                 FOR UPDATE"
            );
            $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);
            $agendamento = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$agendamento) {
                $this->pdo->rollBack();
                return false;
            }
            $instante = new DateTimeImmutable($agendamento['data_agendamento'] . ' ' . $agendamento['hora_agendamento']);
            if ($instante->getTimestamp() - time() < AGENDAMENTO_ANTECEDENCIA_CANCELAMENTO_SEGUNDOS) {
                $this->pdo->rollBack();
                throw new DomainException('Cancelamentos devem ser feitos com pelo menos 2 horas de antecedência.');
            }
            $stmt = $this->pdo->prepare(
                "UPDATE agendamentos SET status = 'cancelado'
                 WHERE id = :id AND usuario_id = :usuario_id AND status = 'confirmado'"
            );
            $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);
            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }
            $stmt = $this->pdo->prepare(
                "INSERT INTO agendamento_historico
                 (agendamento_id, acao, data_anterior, hora_anterior, responsavel_tipo, responsavel_id)
                 VALUES (:agendamento_id, 'cancelado', :data, :hora, 'cliente', :responsavel)"
            );
            $stmt->execute([
                ':agendamento_id' => $id,
                ':data' => $agendamento['data_agendamento'],
                ':hora' => $agendamento['hora_agendamento'],
                ':responsavel' => $usuarioId
            ]);
            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function reagendar(int $id, int $usuarioId, string $novaData, string $novaHora): bool
    {
        if (!$this->validarHorizonte($novaData)) {
            throw new InvalidArgumentException('A nova data deve estar dentro do período disponível de 60 dias.');
        }
        $this->pdo->beginTransaction();
        try {
            $identificacao = $this->pdo->prepare(
                "SELECT profissional_id FROM agendamentos
                 WHERE id = :id AND usuario_id = :usuario_id AND status = 'confirmado'"
            );
            $identificacao->execute([':id' => $id, ':usuario_id' => $usuarioId]);
            $profissionalInicial = (int) $identificacao->fetchColumn();
            if ($profissionalInicial < 1) {
                $this->pdo->rollBack();
                return false;
            }
            $lockProfissional = $this->pdo->prepare(
                "SELECT id FROM profissionais WHERE id = :id AND ativo = 1 FOR UPDATE"
            );
            $lockProfissional->execute([':id' => $profissionalInicial]);
            if (!$lockProfissional->fetchColumn()) {
                $this->pdo->rollBack();
                throw new DomainException('O profissional foi inativado e não pode receber novos reagendamentos.');
            }
            $stmt = $this->pdo->prepare(
                "SELECT profissional_id, data_agendamento, hora_agendamento
                 FROM agendamentos
                 WHERE id = :id AND usuario_id = :usuario_id AND status = 'confirmado'
                 FOR UPDATE"
            );
            $stmt->execute([':id' => $id, ':usuario_id' => $usuarioId]);
            $atual = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$atual) {
                $this->pdo->rollBack();
                return false;
            }
            if ((int) $atual['profissional_id'] !== $profissionalInicial) {
                $this->pdo->rollBack();
                throw new RuntimeException('O profissional do agendamento foi alterado.');
            }
            $instanteAtual = new DateTimeImmutable($atual['data_agendamento'] . ' ' . $atual['hora_agendamento']);
            if ($instanteAtual->getTimestamp() - time() < AGENDAMENTO_ANTECEDENCIA_CANCELAMENTO_SEGUNDOS) {
                $this->pdo->rollBack();
                throw new DomainException('Reagendamentos devem ser feitos com pelo menos 2 horas de antecedência.');
            }
            $duracaoStmt = $this->pdo->prepare(
                "SELECT SUM(duracao_minutos) FROM agendamento_servicos WHERE agendamento_id = :id"
            );
            $duracaoStmt->execute([':id' => $id]);
            $duracao = (int) $duracaoStmt->fetchColumn();

            $sqlDisponibilidade = $this->validarHorarioTransacional(
                (int) $atual['profissional_id'],
                $novaData,
                $novaHora,
                $duracao,
                $id
            );
            if (!$sqlDisponibilidade) {
                $this->pdo->rollBack();
                throw new InvalidArgumentException('O novo horário não está disponível.');
            }

            $stmt = $this->pdo->prepare(
                "UPDATE agendamentos
                 SET data_agendamento = :nova_data, hora_agendamento = :nova_hora
                 WHERE id = :id AND usuario_id = :usuario_id AND status = 'confirmado'"
            );
            $stmt->execute([
                ':nova_data' => $novaData,
                ':nova_hora' => $novaHora,
                ':id' => $id,
                ':usuario_id' => $usuarioId
            ]);
            $stmt = $this->pdo->prepare(
                "INSERT INTO agendamento_historico
                 (agendamento_id, acao, data_anterior, hora_anterior, data_nova, hora_nova, responsavel_tipo, responsavel_id)
                 VALUES (:agendamento_id, 'reagendado', :data_ant, :hora_ant, :data_nova, :hora_nova, 'cliente', :responsavel)"
            );
            $stmt->execute([
                ':agendamento_id' => $id,
                ':data_ant' => $atual['data_agendamento'],
                ':hora_ant' => $atual['hora_agendamento'],
                ':data_nova' => $novaData,
                ':hora_nova' => $novaHora,
                ':responsavel' => $usuarioId
            ]);
            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function listarParaAdmin(array $filtros = []): array
    {
        $temNomeSnapshot = $this->temColuna(
            'agendamento_servicos',
            'nome_servico'
        );
        $nomeServico = $temNomeSnapshot
            ? 'COALESCE(NULLIF(ass.nome_servico, \'\'), s.nome, ss.nome)'
            : 'COALESCE(s.nome, ss.nome)';
        $where = [];
        $params = [];

        if (!empty($filtros['status'])) {
            $where[] = 'a.status = :status';
            $params[':status'] = $filtros['status'];
        }
        if (!empty($filtros['data'])) {
            $where[] = 'a.data_agendamento = :data';
            $params[':data'] = $filtros['data'];
        }

        $sql = "SELECT a.id, a.data_agendamento, a.hora_agendamento, a.status,
                       u.nome_completo AS cliente, u.telefone,
                       GROUP_CONCAT(DISTINCT {$nomeServico} ORDER BY {$nomeServico} SEPARATOR ', ') AS servico,
                       COALESCE(SUM(ass.preco), 0) AS preco,
                       COALESCE(SUM(ass.duracao_minutos), ss.duracao_minutos, 0) AS duracao_minutos,
                       p.nome AS profissional
                FROM agendamentos a
                JOIN usuarios u ON u.id = a.usuario_id
                LEFT JOIN agendamento_servicos ass ON ass.agendamento_id = a.id
                LEFT JOIN servicos s ON s.id = ass.servico_id
                LEFT JOIN servicos ss ON ss.id = a.servico_id
                JOIN profissionais p ON p.id = a.profissional_id";
        if ($where) {
            $sql .= ' WHERE ' . implode(' AND ', $where);
        }
        $sql .= ' GROUP BY a.id
                  ORDER BY a.data_agendamento DESC, a.hora_agendamento DESC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function atualizarStatusAdmin(int $id, string $status, ?int $adminId = null): bool
    {
        if (!in_array($status, ['cancelado', 'concluido'], true)) {
            throw new InvalidArgumentException('Status de agendamento inválido.');
        }
        $this->pdo->beginTransaction();
        try {
            $identificacao = $this->pdo->prepare(
                "SELECT profissional_id FROM agendamentos
                 WHERE id = :id AND status = 'confirmado'"
            );
            $identificacao->execute([':id' => $id]);
            $profissionalInicial = (int) $identificacao->fetchColumn();
            if ($profissionalInicial < 1) {
                $this->pdo->rollBack();
                return false;
            }
            $lockProfissional = $this->pdo->prepare(
                "SELECT id FROM profissionais WHERE id = :id FOR UPDATE"
            );
            $lockProfissional->execute([':id' => $profissionalInicial]);
            if (!$lockProfissional->fetchColumn()) {
                $this->pdo->rollBack();
                return false;
            }
            $stmt = $this->pdo->prepare(
                "SELECT profissional_id, usuario_id, data_agendamento, hora_agendamento
                 FROM agendamentos WHERE id = :id AND status = 'confirmado'
                 FOR UPDATE"
            );
            $stmt->execute([':id' => $id]);
            $atual = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$atual) {
                $this->pdo->rollBack();
                return false;
            }
            if ((int) $atual['profissional_id'] !== $profissionalInicial) {
                $this->pdo->rollBack();
                throw new RuntimeException('O profissional do agendamento foi alterado.');
            }
            if ($status === 'concluido') {
                $instante = new DateTimeImmutable($atual['data_agendamento'] . ' ' . $atual['hora_agendamento']);
                if ($instante > new DateTimeImmutable()) {
                    $this->pdo->rollBack();
                    return false;
                }
            }
            $stmt = $this->pdo->prepare(
                "UPDATE agendamentos SET status = :status WHERE id = :id AND status = 'confirmado'"
            );
            $stmt->execute([':status' => $status, ':id' => $id]);
            if ($stmt->rowCount() !== 1) {
                $this->pdo->rollBack();
                return false;
            }
            if ($status === 'cancelado' && $adminId) {
                $stmt = $this->pdo->prepare(
                    "INSERT INTO agendamento_historico
                     (agendamento_id, acao, data_anterior, hora_anterior, responsavel_tipo, responsavel_id)
                     VALUES (:id, 'cancelado', :data, :hora, 'admin', :responsavel)"
                );
                $stmt->execute([
                    ':id' => $id,
                    ':data' => $atual['data_agendamento'],
                    ':hora' => $atual['hora_agendamento'],
                    ':responsavel' => $adminId
                ]);
            }
            if ($status === 'concluido') {
                require_once __DIR__ . '/fidelidade.php';
                (new Fidelidade())->creditarConclusaoAgendamento((int) $atual['usuario_id'], $id);
            }
            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    private function validarHorizonte(string $data): bool
    {
        $dataInformada = DateTimeImmutable::createFromFormat('!Y-m-d', $data);
        if (!$dataInformada || $dataInformada->format('Y-m-d') !== $data) {
            return false;
        }
        $hoje = new DateTimeImmutable('today');
        $limite = $hoje->modify('+' . AGENDAMENTO_HORIZONTE_DIAS . ' days');
        return $dataInformada >= $hoje && $dataInformada <= $limite;
    }

    public function reagendarAdmin(int $id, string $novaData, string $novaHora, int $adminId): bool
    {
        $this->pdo->beginTransaction();
        try {
            $identificacao = $this->pdo->prepare(
                "SELECT profissional_id FROM agendamentos
                 WHERE id = :id AND status = 'confirmado'"
            );
            $identificacao->execute([':id' => $id]);
            $profissionalInicial = (int) $identificacao->fetchColumn();
            if ($profissionalInicial < 1) {
                $this->pdo->rollBack();
                return false;
            }
            $lockProfissional = $this->pdo->prepare(
                "SELECT id FROM profissionais WHERE id = :id AND ativo = 1 FOR UPDATE"
            );
            $lockProfissional->execute([':id' => $profissionalInicial]);
            if (!$lockProfissional->fetchColumn()) {
                $this->pdo->rollBack();
                throw new DomainException('O profissional foi inativado e não pode receber novos reagendamentos.');
            }
            $stmt = $this->pdo->prepare(
                "SELECT profissional_id, data_agendamento, hora_agendamento
                 FROM agendamentos
                 WHERE id = :id AND status = 'confirmado'
                 FOR UPDATE"
            );
            $stmt->execute([':id' => $id]);
            $atual = $stmt->fetch(PDO::FETCH_ASSOC);
            if (!$atual) {
                $this->pdo->rollBack();
                return false;
            }
            if ((int) $atual['profissional_id'] !== $profissionalInicial) {
                $this->pdo->rollBack();
                throw new RuntimeException('O profissional do agendamento foi alterado.');
            }
            $duracaoStmt = $this->pdo->prepare(
                "SELECT SUM(duracao_minutos) FROM agendamento_servicos WHERE agendamento_id = :id"
            );
            $duracaoStmt->execute([':id' => $id]);
            $duracao = (int) $duracaoStmt->fetchColumn();
            if (!$this->validarHorarioTransacional((int) $atual['profissional_id'], $novaData, $novaHora, $duracao, $id)) {
                $this->pdo->rollBack();
                throw new InvalidArgumentException('O novo horário não está disponível.');
            }
            $stmt = $this->pdo->prepare(
                "UPDATE agendamentos
                 SET data_agendamento = :nova_data, hora_agendamento = :nova_hora
                 WHERE id = :id AND status = 'confirmado'"
            );
            $stmt->execute([
                ':nova_data' => $novaData,
                ':nova_hora' => $novaHora,
                ':id' => $id
            ]);
            $stmt = $this->pdo->prepare(
                "INSERT INTO agendamento_historico
                 (agendamento_id, acao, data_anterior, hora_anterior, data_nova, hora_nova, responsavel_tipo, responsavel_id)
                 VALUES (:agendamento_id, 'reagendado', :data_ant, :hora_ant, :data_nova, :hora_nova, 'admin', :responsavel)"
            );
            $stmt->execute([
                ':agendamento_id' => $id,
                ':data_ant' => $atual['data_agendamento'],
                ':hora_ant' => $atual['hora_agendamento'],
                ':data_nova' => $novaData,
                ':hora_nova' => $novaHora,
                ':responsavel' => $adminId
            ]);
            $this->pdo->commit();
            return true;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    private function validarHorarioTransacional(int $profissionalId, string $data, string $hora, int $duracao, ?int $ignorarId = null): bool
    {
        $novoInicio = DateTime::createFromFormat('Y-m-d H:i', "$data $hora");
        if (!$novoInicio || $novoInicio->format('Y-m-d H:i') !== "$data $hora" || (int) $novoInicio->format('i') % 30 !== 0) {
            return false;
        }
        $novoFim = (clone $novoInicio)->modify("+{$duracao} minutes");

        $periodos = $this->buscarExpediente($profissionalId, (int) $novoInicio->format('N'));
        if (!$periodos) {
            return false;
        }
        $dentro = false;
        foreach ($periodos as $periodo) {
            $inicio = DateTime::createFromFormat('Y-m-d H:i', "$data " . substr((string) $periodo['hora_inicio'], 0, 5));
            $fim = DateTime::createFromFormat('Y-m-d H:i', "$data " . substr((string) $periodo['hora_fim'], 0, 5));
            if ($inicio && $fim && $novoInicio >= $inicio && $novoFim <= $fim) {
                $dentro = true;
            }
        }
        if (!$dentro || $novoInicio <= new DateTime()) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM profissional_folgas
             WHERE profissional_id = :profissional_id
               AND :data BETWEEN data_inicio AND data_fim"
        );
        $stmt->execute([':profissional_id' => $profissionalId, ':data' => $data]);
        if ((int) $stmt->fetchColumn() > 0) {
            return false;
        }

        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) FROM profissional_bloqueios
             WHERE profissional_id = :profissional_id
               AND data_agendamento = :data
               AND :hora_inicio < hora_fim
               AND :hora_fim > hora_inicio"
        );
        $stmt->execute([
            ':profissional_id' => $profissionalId,
            ':data' => $data,
            ':hora_inicio' => $novoInicio->format('H:i:s'),
            ':hora_fim' => $novoFim->format('H:i:s')
        ]);
        if ((int) $stmt->fetchColumn() > 0) {
            return false;
        }

        $sql = "SELECT a.id, a.hora_agendamento,
                       SUM(COALESCE(ass.duracao_minutos, s.duracao_minutos)) AS duracao_minutos
                FROM agendamentos a
                LEFT JOIN agendamento_servicos ass ON ass.agendamento_id = a.id
                LEFT JOIN servicos s ON s.id = COALESCE(ass.servico_id, a.servico_id)
                WHERE a.profissional_id = :profissional_id
                  AND a.data_agendamento = :data
                  AND a.status = 'confirmado'";
        $params = [':profissional_id' => $profissionalId, ':data' => $data];
        if ($ignorarId) {
            $sql .= ' AND a.id <> :ignorar';
            $params[':ignorar'] = $ignorarId;
        }
        $sql .= ' GROUP BY a.id, a.hora_agendamento';
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $ocupado) {
            $ocupadoInicio = DateTime::createFromFormat('Y-m-d H:i:s', "$data {$ocupado['hora_agendamento']}");
            if (!$ocupadoInicio) {
                continue;
            }
            $ocupadoFim = (clone $ocupadoInicio)->modify("+{$ocupado['duracao_minutos']} minutes");
            if ($novoInicio < $ocupadoFim && $novoFim > $ocupadoInicio) {
                return false;
            }
        }
        return true;
    }

    public function contarConfirmadosHoje(): int
    {
        $stmt = $this->pdo->query(
            "SELECT COUNT(*) FROM agendamentos
             WHERE status = 'confirmado' AND data_agendamento = CURRENT_DATE()"
        );
        return (int) $stmt->fetchColumn();
    }
}
