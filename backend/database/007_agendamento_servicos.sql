CREATE TABLE IF NOT EXISTS agendamento_servicos (
  agendamento_id INT UNSIGNED NOT NULL,
  servico_id INT UNSIGNED NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  duracao_minutos INT UNSIGNED NOT NULL,
  PRIMARY KEY (agendamento_id, servico_id),
  KEY idx_agendamento_servico (servico_id),
  CONSTRAINT fk_agendamento_servico_agendamento
    FOREIGN KEY (agendamento_id) REFERENCES agendamentos(id) ON DELETE CASCADE,
  CONSTRAINT fk_agendamento_servico_servico
    FOREIGN KEY (servico_id) REFERENCES servicos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO agendamento_servicos
  (agendamento_id, servico_id, preco, duracao_minutos)
SELECT a.id, s.id, s.preco, s.duracao_minutos
FROM agendamentos a
JOIN servicos s ON s.id = a.servico_id;
