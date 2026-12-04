-- Estrutura da tabela de usuários.
-- Execute este arquivo antes de 001_agendamentos.sql,
-- pois a tabela agendamentos possui uma chave estrangeira para usuarios(id).

CREATE TABLE IF NOT EXISTS usuarios (
    id INT(10) UNSIGNED NOT NULL AUTO_INCREMENT,
    nome_completo VARCHAR(150) NOT NULL,
    nome_usuario VARCHAR(50) DEFAULT NULL,
    telefone VARCHAR(20) DEFAULT NULL,
    data_nascimento DATE DEFAULT NULL,
    cpf CHAR(11) DEFAULT NULL,
    email VARCHAR(191) NOT NULL,
    senha_hash VARCHAR(255) NOT NULL,
    tipo ENUM('cliente', 'admin') NOT NULL DEFAULT 'cliente',
    foto_perfil VARCHAR(255) DEFAULT NULL,
    criado_em DATETIME DEFAULT CURRENT_TIMESTAMP,
    atualizado_em DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_usuarios_email (email),
    UNIQUE KEY uq_usuarios_nome_usuario (nome_usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
