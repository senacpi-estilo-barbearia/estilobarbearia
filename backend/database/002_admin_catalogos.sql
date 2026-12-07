CREATE TABLE IF NOT EXISTS profissional_servicos (
  profissional_id INT UNSIGNED NOT NULL,
  servico_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (profissional_id, servico_id),
  CONSTRAINT fk_profissional_servico_profissional
    FOREIGN KEY (profissional_id) REFERENCES profissionais(id) ON DELETE CASCADE,
  CONSTRAINT fk_profissional_servico_servico
    FOREIGN KEY (servico_id) REFERENCES servicos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO profissional_servicos (profissional_id, servico_id)
SELECT p.id, s.id
FROM profissionais p
CROSS JOIN servicos s
WHERE p.nome IN (
  "Lucas 'Razor' Silva",
  'Felipe Santos',
  'Rodrigo Lima',
  'Arthur Souza'
)
AND s.nome IN (
  'Corte Simples',
  'Barba Completa',
  'Corte + Barba',
  'Combo Imperial',
  'Corte Infantil',
  'Pigmentação'
);
