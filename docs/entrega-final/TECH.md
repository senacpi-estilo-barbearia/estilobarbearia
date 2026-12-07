# TECH — Arquitetura e Decisões Técnicas

## Visão geral

Aplicação multipágina em PHP tradicional. O Apache executa uma página por URL; a página valida sessão/entrada, chama controllers e models, consulta o MariaDB/MySQL via PDO e renderiza HTML. JavaScript clássico complementa a interface.

## Stack

- PHP 8.x, PDO.
- MySQL/MariaDB, InnoDB e `utf8mb4`.
- HTML5, CSS3 e JavaScript clássico ES2020.
- Apache e XAMPP para execução local.
- Git e GitHub para versionamento.

Não há framework, API REST, SPA, Composer, npm, bundler ou etapa de build.

## Componentes

| Camada | Localização | Responsabilidade |
|---|---|---|
| Páginas | `frontend/pages/` | Sessão, validação inicial, fluxo de formulário e montagem da interface |
| Painel | `frontend/pages/admin/` | Visão geral e telas de administração |
| Models | `backend/models/` | Consultas e persistência via PDO |
| Controllers | `backend/controllers/` | Orquestração de autenticação e operações |
| Services | `backend/services/` | Serviços reutilizáveis, incluindo upload de imagem |
| Migrações | `backend/database/`, `backend/migrations/apply.php` | Criação do schema e dados iniciais |

## Banco ativo

O schema informado pela equipe contém cinco tabelas: `usuarios`, `servicos`, `profissionais`, `profissional_servicos` e `agendamentos`. A instalação configurada aplica as migrações 000–002. Os arquivos 003–005 permanecem no repositório como scripts legados e não são executados pelo aplicador atual.

## Segurança observada/documentada

- Senhas com `password_hash()` e `password_verify()`.
- PDO com prepared statements.
- Sessão PHP com regeneração do ID após autenticação.
- CSRF em operações de alteração de estado.
- Escape de saída com `htmlspecialchars()` ou helpers equivalentes.
- Upload de imagens de perfil validado por MIME, tamanho e dimensões.

## Execução local

1. Criar o banco `estilobarbearia` no MariaDB/MySQL.
2. Configurar a conexão local em `backend/config/connection.database.php`.
3. Iniciar Apache e MySQL no XAMPP.
4. Em um banco vazio de desenvolvimento, aplicar `C:\xampp\php\php.exe backend\migrations\apply.php`.
5. Abrir `http://localhost/estilobarbearia/frontend/pages/index.php`.

Não executar migrações em ambiente com dados sem autorização e cópia de segurança. Este documento não atesta que o ambiente foi iniciado ou testado nesta tarefa.

## Decisões e limites

- MPA em vez de SPA.
- Sem novos pacotes externos.
- Perfis do schema: cliente e administrador.
- Sem tabelas de loja/pedidos e sem relação `profissional_usuarios`.
