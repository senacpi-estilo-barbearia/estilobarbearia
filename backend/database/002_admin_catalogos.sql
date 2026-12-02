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

CREATE TABLE IF NOT EXISTS produtos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(150) NOT NULL,
  preco DECIMAL(10,2) NOT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_produtos_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
