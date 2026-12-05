-- Estrutura e dados iniciais do módulo de agendamentos.
CREATE TABLE IF NOT EXISTS servicos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(100) NOT NULL,
  descricao TEXT NULL,
  preco DECIMAL(10,2) NOT NULL,
  duracao_minutos INT UNSIGNED NOT NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_servicos_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS profissionais (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  nome VARCHAR(150) NOT NULL,
  especialidade VARCHAR(150) NULL,
  foto VARCHAR(255) NULL,
  ativo TINYINT(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  UNIQUE KEY uq_profissionais_nome (nome)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS agendamentos (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  usuario_id INT UNSIGNED NOT NULL,
  servico_id INT UNSIGNED NOT NULL,
  profissional_id INT UNSIGNED NOT NULL,
  data_agendamento DATE NOT NULL,
  hora_agendamento TIME NOT NULL,
  status ENUM('confirmado','cancelado','concluido') NOT NULL DEFAULT 'confirmado',
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atualizado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_agendamento_profissional_data (profissional_id,data_agendamento,hora_agendamento),
  KEY idx_agendamento_usuario (usuario_id,status,data_agendamento),
  CONSTRAINT fk_agendamento_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE,
  CONSTRAINT fk_agendamento_servico FOREIGN KEY (servico_id) REFERENCES servicos(id),
  CONSTRAINT fk_agendamento_profissional FOREIGN KEY (profissional_id) REFERENCES profissionais(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO servicos (nome, descricao, preco, duracao_minutos) VALUES
('Corte Simples','Corte tradicional finalizado com lavagem e pomada.',35.00,30),
('Barba Completa','Barboterapia com toalha quente e navalha.',25.00,25),
('Corte + Barba','Corte e barba completos.',55.00,50),
('Combo Imperial','Corte premium, barba detalhada e sobrancelha.',65.00,60),
('Corte Infantil','Corte especializado para crianças.',30.00,30),
('Pigmentação','Camuflagem de fios brancos e preenchimento.',45.00,40)
ON DUPLICATE KEY UPDATE nome=nome;

INSERT INTO profissionais (nome, especialidade) VALUES
("Lucas 'Razor' Silva",'Fundador & Master Barber'),
('Felipe Santos','Especialista em Degradê'),
('Rodrigo Lima','Especialista em Barboterapia'),
('Arthur Souza','Especialista Visagismo')
ON DUPLICATE KEY UPDATE nome=nome;
