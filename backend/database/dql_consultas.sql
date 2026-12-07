-- Consultas DQL de referencia para o schema atual (somente leitura).
-- Executar depois de selecionar o banco estilobarbearia.

-- 1. Catalogo de servicos ativos.
SELECT id, nome, descricao, preco, duracao_minutos
FROM servicos
WHERE ativo = 1
ORDER BY nome;

-- 2. Profissionais ativos que atendem um servico.
SET @servico_id = 1;
SELECT p.id, p.nome, p.especialidade, p.foto
FROM profissionais AS p
INNER JOIN profissional_servicos AS ps ON ps.profissional_id = p.id
WHERE p.ativo = 1
  AND ps.servico_id = @servico_id
ORDER BY p.nome;

-- 3. Detalhes de agendamento (defina o ID antes da consulta).
SET @agendamento_id = 1;
SELECT a.id, a.data_agendamento, a.hora_agendamento, a.status,
       u.nome_completo AS cliente, s.nome AS servico,
       s.preco, s.duracao_minutos, p.nome AS profissional
FROM agendamentos AS a
INNER JOIN usuarios AS u ON u.id = a.usuario_id
INNER JOIN servicos AS s ON s.id = a.servico_id
INNER JOIN profissionais AS p ON p.id = a.profissional_id
WHERE a.id = @agendamento_id;

-- 4. Proximos agendamentos de um cliente (defina o ID).
SET @usuario_id = 1;
SELECT a.id, a.data_agendamento, a.hora_agendamento, a.status,
       s.nome AS servico, p.nome AS profissional
FROM agendamentos AS a
INNER JOIN servicos AS s ON s.id = a.servico_id
INNER JOIN profissionais AS p ON p.id = a.profissional_id
WHERE a.usuario_id = @usuario_id
  AND a.status = 'confirmado'
  AND TIMESTAMP(a.data_agendamento, a.hora_agendamento) > NOW()
ORDER BY a.data_agendamento, a.hora_agendamento;

-- 5. Resumo administrativo do dia.
SELECT a.status, COUNT(*) AS total
FROM agendamentos AS a
WHERE a.data_agendamento = CURDATE()
GROUP BY a.status
ORDER BY a.status;
