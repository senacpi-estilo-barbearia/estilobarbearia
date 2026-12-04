CREATE TABLE IF NOT EXISTS profissional_expedientes (
  profissional_id INT UNSIGNED NOT NULL,
  dia_semana TINYINT UNSIGNED NOT NULL,
  hora_inicio TIME NOT NULL,
  hora_fim TIME NOT NULL,
  PRIMARY KEY (profissional_id, dia_semana),
  CONSTRAINT fk_expediente_profissional
    FOREIGN KEY (profissional_id) REFERENCES profissionais(id) ON DELETE CASCADE,
  CONSTRAINT chk_expediente_dia CHECK (dia_semana BETWEEN 1 AND 7),
  CONSTRAINT chk_expediente_horario CHECK (hora_inicio < hora_fim)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO profissional_expedientes
  (profissional_id, dia_semana, hora_inicio, hora_fim)
SELECT p.id, dias.dia_semana, '09:00:00', '19:00:00'
FROM profissionais p
CROSS JOIN (
  SELECT 1 AS dia_semana UNION ALL SELECT 2 UNION ALL SELECT 3
  UNION ALL SELECT 4 UNION ALL SELECT 5
) dias
WHERE NOT EXISTS (
  SELECT 1
  FROM profissional_expedientes pe
  WHERE pe.profissional_id = p.id
);
