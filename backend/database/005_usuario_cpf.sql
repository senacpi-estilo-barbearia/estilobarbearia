SET @tem_cpf := (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'usuarios'
    AND COLUMN_NAME = 'cpf'
);
SET @sql_cpf := IF(
  @tem_cpf = 0,
  'ALTER TABLE usuarios ADD COLUMN cpf CHAR(11) DEFAULT NULL AFTER data_nascimento',
  'SELECT 1'
);
PREPARE stmt_cpf FROM @sql_cpf;
EXECUTE stmt_cpf;
DEALLOCATE PREPARE stmt_cpf;

SET @tem_indice := (
  SELECT COUNT(*)
  FROM information_schema.STATISTICS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'usuarios'
    AND INDEX_NAME = 'uq_usuarios_cpf'
);
SET @sql_indice := IF(
  @tem_indice = 0,
  'ALTER TABLE usuarios ADD UNIQUE INDEX uq_usuarios_cpf (cpf)',
  'SELECT 1'
);
PREPARE stmt_indice FROM @sql_indice;
EXECUTE stmt_indice;
DEALLOCATE PREPARE stmt_indice;
