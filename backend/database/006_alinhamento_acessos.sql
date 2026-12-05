-- Alinha o schema de acessos ao código atual sem remover os valores já existentes.
-- O perfil 'barbeiro' é usado pelo login e pela área restrita do barbeiro.
ALTER TABLE usuarios
  MODIFY COLUMN tipo ENUM('cliente','profissional','barbeiro','admin','super_admin') NOT NULL DEFAULT 'cliente';

-- Vínculo 1:1 entre a conta de barbeiro e o cadastro em profissionais.
CREATE TABLE IF NOT EXISTS profissional_usuarios (
  profissional_id INT UNSIGNED NOT NULL,
  usuario_id INT UNSIGNED NOT NULL,
  criado_em DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (profissional_id),
  UNIQUE KEY uq_profissional_usuarios_usuario (usuario_id),
  CONSTRAINT fk_profissional_usuarios_profissional
    FOREIGN KEY (profissional_id) REFERENCES profissionais(id) ON DELETE CASCADE,
  CONSTRAINT fk_profissional_usuarios_usuario
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
