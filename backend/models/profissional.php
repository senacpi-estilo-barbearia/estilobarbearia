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

    public function listarAcessosBarbeiros(): array
    {
        $stmt = $this->pdo->query(
            "SELECT p.id, p.nome, p.especialidade, p.ativo,
                    u.id AS usuario_id, u.email
             FROM profissionais p
             LEFT JOIN profissional_usuarios pu ON pu.profissional_id = p.id
             LEFT JOIN usuarios u ON u.id = pu.usuario_id AND u.tipo = 'barbeiro'
             ORDER BY p.ativo DESC, p.nome"
        );
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function salvar(array $dados, array $servicoIds, ?int $id = null): int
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

            $this->pdo->commit();
            return $id;
        } catch (Throwable $e) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }
            throw $e;
        }
    }

    public function alterarAtivo(int $id, bool $ativo): bool
    {
        $stmt = $this->pdo->prepare("UPDATE profissionais SET ativo = :ativo WHERE id = :id");
        $stmt->execute([':ativo' => $ativo ? 1 : 0, ':id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function contarAtivos(): int
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM profissionais WHERE ativo = 1");
        return (int) $stmt->fetchColumn();
    }
}
