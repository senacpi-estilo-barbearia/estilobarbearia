SET @descricao_existe = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'produtos'
    AND COLUMN_NAME = 'descricao'
);
SET @sql_descricao = IF(
  @descricao_existe = 0,
  'ALTER TABLE produtos ADD COLUMN descricao TEXT NULL AFTER nome',
  'SET @migration_noop = 1'
);
PREPARE stmt_descricao FROM @sql_descricao;
EXECUTE stmt_descricao;
DEALLOCATE PREPARE stmt_descricao;

SET @imagem_existe = (
  SELECT COUNT(*)
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'produtos'
    AND COLUMN_NAME = 'imagem'
);
SET @sql_imagem = IF(
  @imagem_existe = 0,
  'ALTER TABLE produtos ADD COLUMN imagem VARCHAR(500) NULL AFTER descricao',
  'SET @migration_noop = 1'
);
PREPARE stmt_imagem FROM @sql_imagem;
EXECUTE stmt_imagem;
DEALLOCATE PREPARE stmt_imagem;
