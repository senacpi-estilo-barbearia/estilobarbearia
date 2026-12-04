SET @tipo_pagamento := (
  SELECT COLUMN_TYPE
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'pedidos'
    AND COLUMN_NAME = 'status_pagamento'
);

SET @precisa_transicao_pagamento := IF(
  @tipo_pagamento IS NOT NULL
  AND @tipo_pagamento LIKE '%''pendente''%'
  AND @tipo_pagamento NOT LIKE '%''na_retirada''%',
  1,
  0
);
SET @sql_transicao_pagamento := IF(
  @precisa_transicao_pagamento = 1,
  'ALTER TABLE pedidos MODIFY COLUMN status_pagamento ENUM(''pendente'',''na_retirada'',''pago'',''reembolsado'') NOT NULL DEFAULT ''na_retirada''',
  'SELECT 1'
);
PREPARE stmt_transicao_pagamento FROM @sql_transicao_pagamento;
EXECUTE stmt_transicao_pagamento;
DEALLOCATE PREPARE stmt_transicao_pagamento;

UPDATE pedidos
SET status_pagamento = 'na_retirada'
WHERE status_pagamento = 'pendente';

SET @tipo_pagamento := (
  SELECT COLUMN_TYPE
  FROM information_schema.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'pedidos'
    AND COLUMN_NAME = 'status_pagamento'
);
SET @pagamento_final := IF(
  @tipo_pagamento = 'enum(''na_retirada'',''pago'',''reembolsado'')',
  1,
  0
);
SET @sql_final_pagamento := IF(
  @pagamento_final = 0,
  'ALTER TABLE pedidos MODIFY COLUMN status_pagamento ENUM(''na_retirada'',''pago'',''reembolsado'') NOT NULL DEFAULT ''na_retirada''',
  'SELECT 1'
);
PREPARE stmt_final_pagamento FROM @sql_final_pagamento;
EXECUTE stmt_final_pagamento;
DEALLOCATE PREPARE stmt_final_pagamento;
