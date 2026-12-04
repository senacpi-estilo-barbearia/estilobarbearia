-- Snapshot de nome dos serviços vinculados aos agendamentos.
SET @tem_nome_snapshot := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'agendamento_servicos'
    AND COLUMN_NAME = 'nome_servico'
);
SET @sql_nome_snapshot := IF(
  @tem_nome_snapshot = 0,
  'ALTER TABLE agendamento_servicos ADD COLUMN nome_servico VARCHAR(100) NULL AFTER servico_id',
  'SELECT 1'
);
PREPARE stmt_nome_snapshot FROM @sql_nome_snapshot;
EXECUTE stmt_nome_snapshot;
DEALLOCATE PREPARE stmt_nome_snapshot;

UPDATE agendamento_servicos ass
JOIN servicos s ON s.id = ass.servico_id
SET ass.nome_servico = s.nome
WHERE ass.nome_servico IS NULL;

-- Permite mais de um período no mesmo dia.
SET @tem_coluna_id := (
  SELECT COUNT(*) FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'profissional_expedientes'
    AND COLUMN_NAME = 'id'
);
SET @sql_coluna_id := IF(
  @tem_coluna_id = 0,
  'ALTER TABLE profissional_expedientes ADD COLUMN id INT UNSIGNED NOT NULL AUTO_INCREMENT UNIQUE',
  'SELECT 1'
);
PREPARE stmt_coluna_id FROM @sql_coluna_id;
EXECUTE stmt_coluna_id;
DEALLOCATE PREPARE stmt_coluna_id;

SET @pk_colunas_expediente := (
  SELECT COUNT(*)
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'profissional_expedientes'
    AND INDEX_NAME = 'PRIMARY'
);
SET @pk_eh_id_expediente := (
  SELECT COUNT(*)
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'profissional_expedientes'
    AND INDEX_NAME = 'PRIMARY'
    AND COLUMN_NAME = 'id'
    AND SEQ_IN_INDEX = 1
);
SET @pk_id_unico_expediente := IF(
  @pk_colunas_expediente = 1 AND @pk_eh_id_expediente = 1,
  1,
  0
);
SET @sql_pk_expediente := IF(
  @pk_id_unico_expediente = 0,
  IF(
    @pk_colunas_expediente > 0,
    'ALTER TABLE profissional_expedientes DROP PRIMARY KEY, ADD PRIMARY KEY (id)',
    'ALTER TABLE profissional_expedientes ADD PRIMARY KEY (id)'
  ),
  'SELECT 1'
);
PREPARE stmt_pk_expediente FROM @sql_pk_expediente;
EXECUTE stmt_pk_expediente;
DEALLOCATE PREPARE stmt_pk_expediente;

SET @tem_uq_expediente := (
  SELECT COUNT(*) FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'profissional_expedientes'
    AND INDEX_NAME = 'uq_expediente_periodo'
);
SET @sql_uq_expediente := IF(
  @tem_uq_expediente = 0,
  'ALTER TABLE profissional_expedientes ADD UNIQUE KEY uq_expediente_periodo (profissional_id, dia_semana, hora_inicio, hora_fim)',
  'SELECT 1'
);
PREPARE stmt_uq_expediente FROM @sql_uq_expediente;
EXECUTE stmt_uq_expediente;
DEALLOCATE PREPARE stmt_uq_expediente;

CREATE TABLE IF NOT EXISTS profissional_folgas (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  profissional_id INT UNSIGNED NOT NULL,
  data_inicio DATE NOT NULL,
  data_fim DATE NOT NULL,
  motivo VARCHAR(255) DEFAULT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_folga_profissional_periodo (profissional_id, data_inicio, data_fim),
  CONSTRAINT fk_folga_profissional FOREIGN KEY (profissional_id) REFERENCES profissionais(id) ON DELETE CASCADE,
  CONSTRAINT chk_folga_periodo CHECK (data_inicio <= data_fim)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS profissional_bloqueios (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  profissional_id INT UNSIGNED NOT NULL,
  data_agendamento DATE NOT NULL,
  hora_inicio TIME NOT NULL,
  hora_fim TIME NOT NULL,
  motivo VARCHAR(255) DEFAULT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_bloqueio_profissional_data (profissional_id, data_agendamento, hora_inicio),
  CONSTRAINT fk_bloqueio_profissional FOREIGN KEY (profissional_id) REFERENCES profissionais(id) ON DELETE CASCADE,
  CONSTRAINT chk_bloqueio_horario CHECK (hora_inicio < hora_fim)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS agendamento_historico (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  agendamento_id INT UNSIGNED NOT NULL,
  acao ENUM('cancelado','reagendado') NOT NULL,
  data_anterior DATE NOT NULL,
  hora_anterior TIME NOT NULL,
  data_nova DATE NULL,
  hora_nova TIME NULL,
  responsavel_tipo ENUM('cliente','admin') NOT NULL,
  responsavel_id INT UNSIGNED NOT NULL,
  alterado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_historico_agendamento (agendamento_id, alterado_em),
  CONSTRAINT fk_historico_agendamento FOREIGN KEY (agendamento_id) REFERENCES agendamentos(id) ON DELETE CASCADE,
  CONSTRAINT fk_historico_responsavel FOREIGN KEY (responsavel_id) REFERENCES usuarios(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
