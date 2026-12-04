-- Preserva o histórico de alterações dos agendamentos.
-- A chave estrangeira passa de CASCADE para RESTRICT; desta forma, nenhum
-- agendamento com histórico pode ser excluído fisicamente.
SET @fk_historico_ok := (
  SELECT COUNT(*)
  FROM information_schema.REFERENTIAL_CONSTRAINTS rc
  JOIN information_schema.KEY_COLUMN_USAGE kcu
    ON kcu.CONSTRAINT_SCHEMA = rc.CONSTRAINT_SCHEMA
   AND kcu.CONSTRAINT_NAME = rc.CONSTRAINT_NAME
  WHERE rc.CONSTRAINT_SCHEMA = DATABASE()
    AND rc.TABLE_NAME = 'agendamento_historico'
    AND rc.CONSTRAINT_NAME = 'fk_historico_agendamento'
    AND rc.DELETE_RULE = 'RESTRICT'
    AND kcu.TABLE_NAME = 'agendamento_historico'
    AND kcu.COLUMN_NAME = 'agendamento_id'
    AND kcu.REFERENCED_TABLE_NAME = 'agendamentos'
    AND kcu.REFERENCED_COLUMN_NAME = 'id'
);
SET @tem_fk_historico := (
  SELECT COUNT(*)
  FROM information_schema.TABLE_CONSTRAINTS
  WHERE CONSTRAINT_SCHEMA = DATABASE()
    AND TABLE_NAME = 'agendamento_historico'
    AND CONSTRAINT_NAME = 'fk_historico_agendamento'
);
SET @sql_historico := IF(
  @fk_historico_ok = 1,
  'SELECT 1',
  IF(
    @tem_fk_historico > 0,
    'ALTER TABLE agendamento_historico DROP FOREIGN KEY fk_historico_agendamento, ADD CONSTRAINT fk_historico_agendamento FOREIGN KEY (agendamento_id) REFERENCES agendamentos(id) ON DELETE RESTRICT',
    'ALTER TABLE agendamento_historico ADD CONSTRAINT fk_historico_agendamento FOREIGN KEY (agendamento_id) REFERENCES agendamentos(id) ON DELETE RESTRICT'
  )
);
PREPARE stmt_historico FROM @sql_historico;
EXECUTE stmt_historico;
DEALLOCATE PREPARE stmt_historico;
