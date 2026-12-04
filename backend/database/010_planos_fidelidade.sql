CREATE TABLE IF NOT EXISTS planos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(50) NOT NULL,
  nivel TINYINT UNSIGNED NOT NULL,
  cortes_mensais VARCHAR(20) NOT NULL,
  multiplicador_pontos TINYINT UNSIGNED NOT NULL DEFAULT 1,
  desconto_produtos TINYINT UNSIGNED NOT NULL DEFAULT 0,
  barba_gratis_mensais VARCHAR(20) NOT NULL DEFAULT '0',
  agendamento_prioritario TINYINT(1) NOT NULL DEFAULT 0,
  produtos_exclusivos TINYINT(1) NOT NULL DEFAULT 0,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_plano_nome (nome),
  UNIQUE KEY uq_plano_nivel (nivel)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO planos
  (nome,nivel,cortes_mensais,multiplicador_pontos,desconto_produtos,barba_gratis_mensais,agendamento_prioritario,produtos_exclusivos)
VALUES
  ('Bronze',1,'2',1,10,'0',1,0),
  ('Prata',2,'4',2,15,'1',1,0),
  ('Ouro',3,'ilimitado',3,20,'ilimitada',1,1);

CREATE TABLE IF NOT EXISTS cliente_planos (
  usuario_id INT UNSIGNED NOT NULL,
  plano_id INT UNSIGNED NOT NULL,
  iniciado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (usuario_id),
  KEY idx_cliente_plano (plano_id),
  CONSTRAINT fk_cliente_plano_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  CONSTRAINT fk_cliente_plano_plano FOREIGN KEY (plano_id) REFERENCES planos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO cliente_planos (usuario_id, plano_id)
SELECT u.id, p.id
FROM usuarios u
JOIN planos p ON p.nome='Bronze'
WHERE u.tipo='cliente';

CREATE TABLE IF NOT EXISTS pontos_saldo (
  usuario_id INT UNSIGNED NOT NULL,
  saldo INT UNSIGNED NOT NULL DEFAULT 0,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (usuario_id),
  CONSTRAINT fk_pontos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO pontos_saldo (usuario_id)
SELECT id FROM usuarios WHERE tipo='cliente';

CREATE TABLE IF NOT EXISTS pontos_historico (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  pontos INT NOT NULL,
  tipo ENUM('credito','debito','ajuste') NOT NULL,
  descricao VARCHAR(255) NOT NULL,
  origem_tipo VARCHAR(30) DEFAULT NULL,
  origem_id INT UNSIGNED DEFAULT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_pontos_origem (usuario_id, origem_tipo, origem_id),
  KEY idx_pontos_usuario_data (usuario_id, criado_em),
  CONSTRAINT fk_pontos_historico_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS planos_resgates (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  plano_id INT UNSIGNED NOT NULL,
  pontos_utilizados INT UNSIGNED NOT NULL,
  status ENUM('pendente','confirmado','cancelado') NOT NULL DEFAULT 'pendente',
  solicitado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_resgate_usuario (usuario_id,status),
  CONSTRAINT fk_resgate_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  CONSTRAINT fk_resgate_plano FOREIGN KEY (plano_id) REFERENCES planos(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
