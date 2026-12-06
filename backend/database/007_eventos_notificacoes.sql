-- Arquitetura orientada a eventos: outbox transacional, processamento idempotente
-- por listener, notificações da conta e preferências de canal.
--
-- Regras:
-- - os eventos são gravados na mesma transação da operação de negócio (outbox);
-- - cada listener registra seu próprio processamento em evento_processamentos;
-- - notificações são idempotentes por (evento_id, usuario_id, tipo).

CREATE TABLE IF NOT EXISTS eventos (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  tipo VARCHAR(80) NOT NULL,
  agregado_tipo VARCHAR(40) NOT NULL,
  agregado_id INT UNSIGNED NULL,
  payload JSON NOT NULL,
  chave_idempotencia VARCHAR(120) NULL,
  status ENUM('pendente','processando','processado','falhou','esgotado') NOT NULL DEFAULT 'pendente',
  tentativas TINYINT UNSIGNED NOT NULL DEFAULT 0,
  disponivel_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  ultimo_erro TEXT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  processado_em DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_eventos_chave_idempotencia (chave_idempotencia),
  KEY idx_eventos_status_disponivel (status, disponivel_em),
  KEY idx_eventos_agregado (agregado_tipo, agregado_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS evento_processamentos (
  evento_id BIGINT UNSIGNED NOT NULL,
  listener VARCHAR(80) NOT NULL,
  status ENUM('processado','falhou') NOT NULL,
  tentativas TINYINT UNSIGNED NOT NULL DEFAULT 0,
  erro TEXT NULL,
  processado_em DATETIME NULL,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (evento_id, listener),
  CONSTRAINT fk_evento_processamentos_evento
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notificacoes (
  id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  evento_id BIGINT UNSIGNED NULL,
  tipo VARCHAR(60) NOT NULL,
  titulo VARCHAR(160) NOT NULL,
  mensagem TEXT NOT NULL,
  link VARCHAR(255) NULL,
  lida TINYINT(1) NOT NULL DEFAULT 0,
  criada_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  lida_em DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_notificacoes_evento_usuario_tipo (evento_id, usuario_id, tipo),
  KEY idx_notificacoes_usuario (usuario_id, lida, criada_em),
  CONSTRAINT fk_notificacoes_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  CONSTRAINT fk_notificacoes_evento
    FOREIGN KEY (evento_id) REFERENCES eventos(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS notificacao_preferencias (
  usuario_id INT UNSIGNED NOT NULL,
  tipo VARCHAR(60) NOT NULL,
  email TINYINT(1) NOT NULL DEFAULT 1,
  whatsapp TINYINT(1) NOT NULL DEFAULT 1,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (usuario_id, tipo),
  CONSTRAINT fk_notificacao_preferencias_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
