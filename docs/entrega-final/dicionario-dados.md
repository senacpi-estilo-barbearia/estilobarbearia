# Dicionário de Dados

Tipos e restrições conforme `backend/database/000_usuarios.sql`, `001_agendamentos.sql` e `002_admin_catalogos.sql`.

## `usuarios`

| Campo | Tipo | Nulo | Chave/valor padrão | Descrição |
|---|---|---|---|---|
| `id` | `INT UNSIGNED` | Não | PK, auto incremento | Identificador da conta |
| `nome_completo` | `VARCHAR(150)` | Não | — | Nome da pessoa |
| `nome_usuario` | `VARCHAR(50)` | Sim | UNIQUE | Apelido opcional |
| `telefone` | `VARCHAR(20)` | Sim | — | Telefone |
| `data_nascimento` | `DATE` | Sim | — | Data de nascimento |
| `email` | `VARCHAR(191)` | Não | UNIQUE | E-mail de autenticação |
| `senha_hash` | `VARCHAR(255)` | Não | — | Hash da senha |
| `tipo` | `ENUM('cliente','admin')` | Não | `cliente` | Perfil de acesso |
| `foto_perfil` | `VARCHAR(255)` | Sim | — | Caminho relativo da foto |
| `criado_em` | `DATETIME` | Sim | `CURRENT_TIMESTAMP` | Criação da conta |
| `atualizado_em` | `DATETIME` | Sim | automático | Última atualização |

## `servicos`

| Campo | Tipo | Nulo | Chave/valor padrão | Descrição |
|---|---|---|---|---|
| `id` | `INT UNSIGNED` | Não | PK, auto incremento | Identificador do serviço |
| `nome` | `VARCHAR(100)` | Não | UNIQUE | Nome do serviço |
| `descricao` | `TEXT` | Sim | — | Descrição |
| `preco` | `DECIMAL(10,2)` | Não | — | Preço em moeda |
| `duracao_minutos` | `INT UNSIGNED` | Não | — | Duração estimada |
| `ativo` | `TINYINT(1)` | Não | `1` | Disponibilidade no catálogo |

## `profissionais`

| Campo | Tipo | Nulo | Chave/valor padrão | Descrição |
|---|---|---|---|---|
| `id` | `INT UNSIGNED` | Não | PK, auto incremento | Identificador do profissional |
| `nome` | `VARCHAR(150)` | Não | UNIQUE | Nome de exibição |
| `especialidade` | `VARCHAR(150)` | Sim | — | Especialidade |
| `foto` | `VARCHAR(255)` | Sim | — | Caminho da foto |
| `ativo` | `TINYINT(1)` | Não | `1` | Disponibilidade no catálogo |

## `profissional_servicos`

| Campo | Tipo | Nulo | Chave/valor padrão | Descrição |
|---|---|---|---|---|
| `profissional_id` | `INT UNSIGNED` | Não | PK composta, FK | Profissional vinculado |
| `servico_id` | `INT UNSIGNED` | Não | PK composta, FK | Serviço vinculado |

## `agendamentos`

| Campo | Tipo | Nulo | Chave/valor padrão | Descrição |
|---|---|---|---|---|
| `id` | `INT UNSIGNED` | Não | PK, auto incremento | Identificador do agendamento |
| `usuario_id` | `INT UNSIGNED` | Não | FK | Cliente associado |
| `servico_id` | `INT UNSIGNED` | Não | FK | Serviço reservado |
| `profissional_id` | `INT UNSIGNED` | Não | FK | Profissional responsável |
| `data_agendamento` | `DATE` | Não | — | Data do atendimento |
| `hora_agendamento` | `TIME` | Não | — | Horário inicial |
| `status` | `ENUM('confirmado','cancelado','concluido')` | Não | `confirmado` | Estado persistido |
| `criado_em` | `DATETIME` | Não | `CURRENT_TIMESTAMP` | Criação do registro |
| `atualizado_em` | `DATETIME` | Não | automático | Última atualização |

## Índices e relacionamentos

- E-mail e nome de usuário são únicos em `usuarios`.
- Nome é único em `servicos` e `profissionais`.
- `profissional_servicos` usa PK composta (`profissional_id`, `servico_id`).
- `agendamentos` possui índices para busca por profissional/data/horário e usuário/status/data.
- Todas as tabelas usam InnoDB e `utf8mb4_unicode_ci` nas migrações.

Confirme o resultado contra o banco real antes da entrega; este dicionário deriva dos scripts ativos.
