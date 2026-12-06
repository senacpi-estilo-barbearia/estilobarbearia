# Projeto Integrador — Estilo-Barbearia

> Aplicação web de várias páginas (MPA) para uma barbearia, desenvolvida com **PHP puro, MySQL/MariaDB, HTML, CSS, JavaScript, XAMPP, Git e GitHub**. O projeto reúne site institucional, cadastro e login, área do cliente, agendamento on-line e painel administrativo.

O repositório oficial da equipe é mantido na GitHub Organization **senacpi-estilo-barbearia**. A aplicação está em desenvolvimento: o núcleo de autenticação, perfil, agendamento, painel administrativo e painel do barbeiro está integrado ao banco; algumas telas da área do cliente e telas legadas ainda são demonstrativas.

**Links rápidos:** [Repositório](https://github.com/senacpi-estilo-barbearia/estilobarbearia) · [Figma](https://www.figma.com/design/C1ESRfMM3zfXiVDauRHXTR/Estilo-Barbearia?node-id=52-29) · [Trello](https://trello.com/b/6IMP5kc8/estilo-barbearia-pi)

---

## Materiais do projeto


- 🌿 **Aula 02 — Git e GitHub:** [slides](https://docs.google.com/presentation/d/Projeto-Integrador-II-Aplica-o-Web-Din-mica-305dfca74d8d80ee9cf3dbbb08257c7c?source=copy_link)
- 🎨 **Design System da disciplina:** [Figma](https://www.figma.com/design/RbuACXkVr02fkyFvNqdrTQ/Design-System?node-id=0-1&t=hDUg7QS0vXN6TnDI-1)
- 💈 **Figma do projeto:** [Estilo-Barbearia](https://www.figma.com/design/C1ESRfMM3zfXiVDauRHXTR/Estilo-Barbearia?node-id=52-29)

---

# Antes de começar

Cada grupo deverá possuir **no máximo 4 integrantes**. A Estilo-Barbearia é formada por **4 integrantes**.

O projeto representa uma aplicação web para **prestação e gerenciamento de serviços de barbearia**. Independentemente do tema escolhido, o projeto final deverá possuir os requisitos abaixo — e a situação atual de cada um está indicada na sequência.

1. ✅ **Tela de login com autenticação via banco de dados** — `frontend/pages/login.php` usa `AuthController`, `password_verify()` e sessão PHP. As contas ficam na tabela `usuarios`.
2. ✅ **Área administrativa protegida** — a área administrativa exige uma conta com `tipo = 'admin'` no servidor. As telas mais novas usam `_bootstrap.php`; as telas de clientes e o perfil do administrador repetem a verificação de sessão e perfil. O perfil `barbeiro` acessa apenas a própria agenda em `frontend/pages/barbeiro/`.
3. ✅ **Pelo menos duas entidades relacionadas no banco** — o schema possui 10 tabelas com chaves primárias e estrangeiras, incluindo `usuarios`, `profissionais`, `servicos`, `agendamentos`, `pedidos` e `pedido_itens`.
4. ✅ **CRUD completo de pelo menos uma entidade principal** — o painel administrativo permite listar, visualizar, editar e excluir clientes (`clientes.php`, `cliente.php`, `editar_cliente.php`, `excluir_cliente.php`); o cadastro cria novos clientes. Serviços também possuem criação, leitura, edição e ativação/inativação.
5. ✅ **Front-end, back-end e banco de dados integrados** — as páginas PHP consomem models/controllers, que usam PDO com prepared statements.
6. ✅ **Interface funcional, navegável e consistente com a identidade visual** — o layout segue o Figma do projeto e é responsivo; as telas ainda demonstrativas estão listadas na seção de situação atual.

## Situação atual

| Área | Situação atual |
| :--- | :--- |
| **Site institucional** (`frontend/pages/index.php`, `portfolio.php`) | Conteúdo estático montado em PHP, com componentes compartilhados. Os botões “Fazer Agendamento”, “Iniciar agora” e “Agendar” levam a `admin/login.php`, que redireciona para o login único em `login.php`. |
| **Autenticação e sessão** (`login.php`, `cadastro.php`, `logout.php`, `sair-da-conta.php`) | Integradas; perfis `cliente`, `admin` e `barbeiro`; senhas com hash; sessão PHP; CSRF. A confirmação de saída mostra o nome real da conta autenticada. |
| **Perfil e uploads** (`meuPerfil.php`, `admin/meuPerfil.php`) | Integrados, com edição de dados e foto. Uploads de perfil e de produto aceitam JPG, PNG e WEBP de até 5 MB. |
| **Agendamento principal** (`escolha-serviço.php`, `escolha-profissional.php`, `escolha-data.php`, `escolha-horario.php`, `Finalização-de-agendamento.php`) | Integrado ao model `Agendamento`, com validação do vínculo profissional-serviço, bloqueio de conflitos e gravação transacional. Exige login de cliente; os demais perfis são redirecionados para `login.php` antes de iniciar o fluxo. |
| **Fluxo alternativo** (`agendamento.php`) | Fluxo de quatro etapas também integrado ao banco e restrito a clientes autenticados, mas sem link na navegação atual. |
| **Painel administrativo** (`frontend/pages/admin/`) | Visão geral, agenda filtrável, clientes, serviços, acessos de barbeiros e perfil. Protegido no servidor; as telas mais novas usam `_bootstrap.php` e CSRF nas operações que alteram estado. `pedidos.php`, `produtos.php` e `portfolio.php` foram removidas e seus itens de menu estão desativados. |
| **Painel do barbeiro** (`frontend/pages/barbeiro/agenda.php`) | Lista somente os agendamentos do próprio profissional e permite cancelar horários confirmados da própria agenda. |
| **Área do cliente** (`meuPerfil.php`, `meusAgendamentos.php`) | Perfil e agendamentos integrados ao banco. O perfil exibe o próximo agendamento e `meusAgendamentos.php` lista próximos horários e histórico do cliente autenticado, com estados vazios e status. O cliente também pode cancelar, com confirmação e CSRF, qualquer agendamento confirmado e futuro; o registro passa para o status `cancelado` e para o histórico. `rotine.php`, `notificacao.php`, `seguranca.php`, `privacidadeConta.php` e `privacidadeContaConfirmar.php` foram removidas; os links de início/conta levam a `meuPerfil.php`, e os menus da conta e de visitante ficaram com “Meu perfil” e “Meus agendamentos”. |
| **Loja, carrinho e pedidos** | As páginas públicas `loja.php`, `carrinho.php`, `produto.php` e `meusPedidos.php` foram removidas em 04/12/2026 (decisão E-01). Permanecem models, tabelas e `checkout.php` como legado; a página administrativa de pedidos também foi removida. |
| **Telas legadas** (`admin/agendamentos.php`, `admin/profissionais.php`, `admin/pontuacao.php`, `admin/resgatar.php`) | Demonstrativas. `admin/login.php` redireciona ao login único. |
| **Navbar e menu da conta** | Gerados por `navegacao.js` com estado demonstrativo no `localStorage`. A página inicial força a navegação de visitante; páginas com sessão real declaram `data-sessao-real` para sincronizar a demonstração. |
| **Documentação** (`docs/`) | Registro histórico de decisões e auditorias. Toda alteração de código deve atualizar ao menos um documento da pasta na mesma tarefa (ver `AGENTS.md`, seção 7.6). |

## Pendências conhecidas

- **`S-01`** — `backend/config/connection.database.php` está versionado com a configuração local, enquanto o `.gitignore` protege outro nome (`backend/config/database.php`).
- **`S-02`** — a mensagem técnica do erro de conexão é exibida ao usuário em `connection.database.php`.
- **`Q-17`** — a navbar e o menu da conta ainda dependem do estado demonstrativo do `localStorage`.
- **Área do cliente** — o próximo agendamento e o histórico já vêm do banco. O cancelamento de agendamentos confirmados e futuros está disponível em `meusAgendamentos.php`; reagendamento e a definição completa de prazos/status continuam pendentes (`Q-08`). Segurança, privacidade, rotina e notificações foram removidas.
- **Fluxos de agendamento** — o site público usa `escolha-serviço.php`; o fluxo `agendamento.php` existe e funciona, mas não está linkado.
- **Legado da loja** — `checkout.php` referencia páginas removidas; models e tabelas de carrinho/pedidos permanecem sem fluxo público de compra. Os links administrativos para pedidos, produtos e portfólio estão desativados enquanto essas telas permanecerem removidas.
- **Referências `.html`** — ainda existem links para `privacidadeConta.html` em `cadastro.php` (a página de privacidade foi removida) e para `../index.html` em `admin/_bootstrap.php`.
- **Visibilidade do repositório** — confirmar na Organization se o repositório está público, conforme a regra da disciplina.

---

# Fluxo inicial obrigatório no GitHub

O repositório oficial já está criado e clonado no ambiente local. O fluxo abaixo registra como o ambiente da equipe foi preparado.

## 1. Star no repositório-base

A equipe utilizou o repositório-base da disciplina como referência. A Star é uma etapa administrativa da conta que deve ser conferida diretamente no GitHub.

## 2. Organization

A Organization da equipe é:

```text
senacpi-estilo-barbearia
```

Link: [github.com/senacpi-estilo-barbearia](https://github.com/senacpi-estilo-barbearia)

## 3. Integrantes

A Organization deve reunir os quatro integrantes da equipe e o professor da disciplina. Os integrantes estão listados na seção [Equipe](#equipe); o convite do professor deve ser feito com o usuário informado pela disciplina.

## 4. Fork

O repositório oficial foi criado a partir do Fork do repositório-base e está na Organization da equipe:

```text
https://github.com/senacpi-estilo-barbearia/estilobarbearia
```

## 5. Clone

O projeto está clonado dentro do `htdocs` do XAMPP:

```text
C:\xampp\htdocs\estilobarbearia
```

Para replicar o ambiente em outra máquina:

```bash
cd C:\xampp\htdocs
git clone https://github.com/senacpi-estilo-barbearia/estilobarbearia.git estilobarbearia
cd estilobarbearia
git remote -v
```

O `origin` deve apontar para o repositório da Organization. Se o repositório estiver privado, o clone exige autenticação de uma conta com acesso.

---

# Ambiente de desenvolvimento — XAMPP

O projeto é executado localmente com o **XAMPP**, usando:

- **Apache** — servidor local;
- **PHP** — back-end;
- **MySQL/MariaDB** — banco de dados;
- **phpMyAdmin** — administração do banco.

## Stack atual

| Camada | Tecnologia |
| :--- | :--- |
| **Front-end** | HTML5, CSS3 e JavaScript clássico (ES2020), sem módulos ES |
| **Back-end** | PHP 8.5.12 com PDO |
| **Banco de dados** | MariaDB 10.11.16 (compatível com MySQL), InnoDB e `utf8mb4` |
| **Servidor local** | Apache 2.4.65 no XAMPP |
| **Versionamento** | Git 2.53.0 + GitHub |
| **Design e gestão** | Figma e Trello |
| **Extras já usados** | Google Fonts e Motion 12.23.24 via CDN (com SRI) |

> O projeto **não usa Bootstrap, Composer, npm, bundler, framework PHP ou etapa de build**. A interface é construída com CSS próprio. Sem internet, as páginas continuam abrindo, mas fontes, animações e imagens externas podem falhar.

## Executando o projeto

1. Abra o **XAMPP Control Panel**;
2. Inicie o **Apache**;
3. Inicie o **MySQL** (no XAMPP atual, o serviço é o MariaDB);
4. Confirme que o repositório está em `C:\xampp\htdocs\estilobarbearia`;
5. Abra o navegador e acesse:

```text
http://localhost/estilobarbearia/frontend/pages/index.php
```

> O repositório atual **não possui um `index.php` na raiz** que redirecione para `frontend/`. Por isso, use o caminho completo acima. Não abra arquivos `.php` por `file://`; o PHP não será executado.

## Acessando o phpMyAdmin

```text
http://localhost/phpmyadmin
```

Os scripts do banco ficam em `backend/database/`, e não em `database/database.sql`. O banco local se chama `estilobarbearia` e é criado manualmente antes da aplicação das migrações.

## Uploads

O `ImageUploadService` grava em `frontend/uploads/perfis/` e `frontend/uploads/produtos/`, criando as pastas quando necessário. O Apache precisa de permissão de escrita em `frontend/uploads/`.

São aceitos arquivos JPG, PNG e WEBP de até 5 MB, com validação de MIME real e dimensões. Não são aceitos PHP, HTML, SVG ou executáveis.

---

# ATIVIDADE 01 — Definição do Projeto

## Objetivo

Definir a proposta do projeto, a equipe, o segmento, o nome da aplicação e sua identidade visual antes do início da implementação.

## 1. Formação da equipe

A equipe possui **4 integrantes**, dentro do limite da disciplina.

| Integrante | Responsabilidade principal |
| :--- | :--- |
| Pedro Eduardo de Assunção | Banco de dados e Front-end |
| João Pedro Ferreira Ribeiro | Back-end |
| José Leite Duarte Junior | Gerenciamento do projeto |
| Kauã Vieira Guedes | Design de interfaces |

> Os papéis indicam a responsabilidade principal. Todos colaboram no desenvolvimento, nos testes e na revisão.

## 2. Escolha do segmento

O segmento escolhido foi **barbearia e cuidados masculinos**, uma das sugestões da disciplina. A escolha permite trabalhar serviços com duração, profissionais com especialidades, horários e uma identidade visual marcante.

## 3. Definição da solução

| Item | Definição |
| :--- | :--- |
| **Nome da aplicação** | Estilo-Barbearia |
| **Segmento** | Barbearia e cuidados masculinos |
| **Problema** | Filas e desorganização dos horários, conflitos entre profissionais, pouca visibilidade dos serviços e dificuldade de centralizar clientes e informações do estabelecimento. |
| **Público-alvo** | Clientes que desejam agendar atendimentos e conhecer os serviços; proprietários e profissionais responsáveis pela rotina da barbearia. |
| **Objetivo principal** | Oferecer uma experiência digital para consulta de serviços, agendamento on-line e organização interna da barbearia. |
| **Funcionalidades iniciais** | Site institucional, cadastro e login, perfil do cliente, agendamento de serviços, painel administrativo e gestão de clientes, serviços, profissionais e agenda. |

## 4. Identidade Visual no Figma

O projeto visual está disponível em:

🎨 [**Estilo-Barbearia — Figma**](https://www.figma.com/design/C1ESRfMM3zfXiVDauRHXTR/Estilo-Barbearia?node-id=52-29)

A identidade combina referências clássicas de barbearia com uma apresentação moderna:

- **Cores:** preto e tons escuros como base, dourado/amarelo para destaques e branco para contraste;
- **Tipografia:** títulos com estilo vintage/serifado e textos em fonte de apoio;
- **Elementos gráficos:** caveiras, navalhas, tesouras, tijolos aparentes e iluminação quente;
- **Componentes:** navegação escura e semitransparente, sobreposições, botões arredondados com contornos dourados ou brancos, cards e campos de formulário;
- **Aplicações:** botões principal e secundário, mensagens de sucesso e erro, menu/navbar e versões em fundo claro e escuro.

### Diretrizes de implementação visual

- Preservar a identidade definida no Figma;
- Manter consistência entre cores, tipografia e componentes;
- Reutilizar estilos e componentes existentes;
- Validar as telas em **360, 390, 768, 1024 e 1440 px**;
- Preservar labels, `aria-*`, `sr-only`, foco visível e navegação por teclado.

## 5. Gestão das tarefas

O acompanhamento é feito pelo **Trello** e pelas **Issues do GitHub**.

O quadro do Trello utiliza as etapas:

```text
Backlog → Doing → Done
             ↓
          Blocking
```

Cada tarefa deve possuir, sempre que aplicável:

- título;
- descrição;
- responsável;
- critérios de aceite;
- prazo;
- checklist.

## Entregáveis da Atividade 01

- [x] Nome da equipe definido;
- [x] Grupo com no máximo 4 integrantes;
- [x] Líderes definidos;
- [x] Segmento escolhido;
- [x] Nome da aplicação definido;
- [x] Problema e objetivo descritos;
- [x] Público-alvo definido;
- [x] Funcionalidades iniciais levantadas;
- [x] Manual de Identidade Visual criado no Figma;
- [x] Logo, cores e tipografia definidos;
- [x] Board de tarefas criado e organizado;
- [x] Links do Figma e board adicionados ao README.

---

# ATIVIDADE 02 — Setup do Projeto, Git e GitHub

## Objetivo

Preparar o repositório utilizado durante todo o projeto, aplicando boas práticas de organização, versionamento, Issues, branches, Pull Requests, Code Review e documentação.

## 1. Personalize este repositório

O repositório foi personalizado com:

- nome e descrição da aplicação;
- integrantes e responsabilidades;
- links do Figma, Trello, Organization e repositório;
- estrutura de pastas do projeto;
- scripts SQL e migrações;
- documentação de execução, testes e pendências.

## 2. Branches

Não desenvolvam diretamente na `main`. O padrão recomendado é:

```text
tipo/nome-da-tarefa
```

Exemplos já utilizados no repositório:

```text
feat-admin-management
feat-client-appointments
feat-customer-management
feat-profile-navigation
feat-store-cart-orders
fix/project-stabilization
qa-correcoes-2026-12-04
remove-loja-2026-12-04
```

Algumas dessas branches são históricas e podem ter sido integradas ou abandonadas. A branch `main` deve permanecer estável.

## 3. Issues

O repositório possui templates em:

```text
.github/ISSUE_TEMPLATE/
```

Templates disponíveis:

- Feature (`feature.yml`);
- Bug (`bug.yml`);
- Task técnica (`tech-task.yml`);
- Documentação (`documentation.yml`).

Antes de desenvolver uma funcionalidade relevante, crie uma Issue com:

- contexto;
- objetivo;
- escopo;
- critérios de aceitação.

## 4. Pull Requests

O template está em:

```text
.github/PULL_REQUEST_TEMPLATE.md
```

Toda alteração destinada à `main` deve passar por Pull Request. O fluxo esperado é:

```text
Issue
  ↓
Branch
  ↓
Desenvolvimento
  ↓
Commit
  ↓
Push
  ↓
Pull Request
  ↓
Code Review
  ↓
Merge
```

O repositório já possui Pull Requests integrados, como os PRs **#21** (`feat-client-appointments`) e **#22** (`feat-admin-management`). O Pull Request deve ser revisado por outro integrante sempre que possível.

Toda alteração de código deve incluir, no mesmo Pull Request, a atualização de `AGENTS.md`, `README.md` e ao menos um documento de `docs/` (ver `AGENTS.md`, seção 7.6).

## 5. Commits

Utilizem mensagens claras e objetivas, preferencialmente seguindo **Conventional Commits**:

```bash
git commit -m "feat: adiciona área administrativa"
git commit -m "feat: implementa agenda do barbeiro"
git commit -m "fix: corrige validação do agendamento"
git commit -m "docs: atualiza instruções do projeto"
git commit -m "style: aplica identidade visual"
git commit -m "refactor: reorganiza conexão com banco"
```

Evitem mensagens genéricas como `teste`, `alteração`, `ajustes`, `final`, `commit novo` ou `funcionando`.

## 6. Estrutura inicial

A estrutura atual do repositório é:

```text
.
├── .github/
│   ├── ISSUE_TEMPLATE/
│   ├── PULL_REQUEST_TEMPLATE.md
│   └── CODEOWNERS
│
├── frontend/
│   ├── pages/
│   │   ├── admin/              → painel administrativo
│   │   └── barbeiro/           → agenda do barbeiro
│   ├── components/             → componentes PHP compartilhados
│   ├── css/                    → estilos por página/área
│   ├── js/                     → JavaScript clássico
│   ├── assets/                 → imagens, ícones e logos
│   ├── uploads/                → fotos de perfil e imagens de produto
│   ├── legacy/                 → arquivo histórico; não é tela do sistema
│   └── template_inicial.php    → modelo antigo; não é usado pelas telas reais
│
├── backend/
│   ├── config/                 → conexão PDO com o banco
│   ├── controllers/            → orquestração de autenticação e operações
│   ├── models/                 → acesso ao banco e regras de persistência
│   ├── services/               → upload e autenticação
│   ├── database/               → scripts SQL 000 a 005
│   └── migrations/             → aplicação das migrações
│
├── docs/                       → arquitetura, fluxos, testes e decisões
├── AGENTS.md                   → guia de atuação dos agentes de IA
├── README.md
└── .gitignore
```

A equipe pode evoluir a arquitetura conforme o projeto avançar, preservando a separação entre páginas, componentes, back-end e banco.

## 7. Setup inicial do Front-end

A interface utiliza:

- HTML5;
- CSS3;
- JavaScript clássico, sem `import`/`export`;
- PHP para montar as páginas no servidor.

**Bootstrap não é utilizado neste projeto.** A estilização é feita principalmente com CSS próprio, organizado por página/área em `frontend/css/` (por exemplo, `site.css`, `home.css`, `conta.css`, `admin.css`, `admin-painel.css` e `barbeiro-agenda.css`). Algumas telas ainda usam blocos `<style>` internos.

Cuidados do front-end:

- `frontend/js/navegacao.js` deve ser carregado no `<head>`, **sem `defer` e antes dos demais scripts**;
- usar caminhos relativos (`../css/...`, `../../...` no admin);
- preservar classes, IDs, atributos `aria-*`, `data-*` e ganchos de JavaScript;
- não usar `innerHTML` com dados de usuário; preferir `textContent`;
- validar o layout em 360, 390, 768, 1024 e 1440 px.

## 8. Setup inicial do Back-end

O back-end é desenvolvido em **PHP puro**, com PDO e prepared statements.

- A conexão fica em `backend/config/connection.database.php`;
- Controllers ficam em `backend/controllers/`;
- Models ficam em `backend/models/`;
- Services ficam em `backend/services/`;
- A aplicação de migrações fica em `backend/migrations/apply.php`.

O projeto **não usa Composer** nem framework PHP. As dependências internas são carregadas com `require_once __DIR__ . '/...'`.

> A configuração local está versionada em `backend/config/connection.database.php`. O `.gitignore` protege outro nome (`backend/config/database.php`), divergência registrada como `S-01`. Não publique credenciais reais.

## 9. Banco de Dados

O banco local se chama `estilobarbearia` e usa MySQL/MariaDB com InnoDB e `utf8mb4_unicode_ci`. A administração é feita pelo phpMyAdmin.

### Tabelas do schema

| Tabela | Função |
| :--- | :--- |
| `usuarios` | Contas de clientes, administradores e barbeiros; e-mail único e senha com hash. |
| `profissional_usuarios` | Vínculo 1:1 entre uma conta de barbeiro e seu cadastro profissional. |
| `servicos` | Catálogo de serviços, com preço, duração e status ativo. |
| `profissionais` | Equipe da barbearia, com especialidade, foto e status ativo. |
| `profissional_servicos` | Vínculo N:N entre profissionais e serviços. |
| `agendamentos` | Atendimentos com cliente, serviço, profissional, data/hora e status. |


### Relacionamentos principais

```text
usuarios 1 ─────── N agendamentos
profissionais 1 ── N agendamentos
servicos 1 ─────── N agendamentos
profissionais N ── N servicos
usuarios 1 ─────── 1 profissional_usuarios N ── 1 profissionais


```


### Scripts e migrações

Os scripts ficam em `backend/database/` e são aplicados em ordem por `backend/migrations/apply.php`:

- `000_usuarios.sql` — tabela `usuarios`;
- `001_agendamentos.sql` — tabelas `servicos`, `profissionais` e `agendamentos`, com dados iniciais;
- `002_admin_catalogos.sql` — vínculo `profissional_servicos` e tabela `produtos`;
- `003_produtos_detalhes.sql` — adiciona `descricao` e `imagem` a `produtos`, caso ainda não existam;
- `004_carrinho_pedidos.sql` — tabelas `carrinho_itens`, `pedidos` e `pedido_itens`;
- `005_acessos_barbeiros.sql` — perfil `barbeiro` e tabela `profissional_usuarios`.

### Preparando o banco

O `apply.php` **não cria o banco**. Crie-o antes, pelo phpMyAdmin ou pela linha de comando:

```sql
CREATE DATABASE IF NOT EXISTS estilobarbearia
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS estilobarbearia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Depois, aplique as migrações:

```powershell
C:\xampp\php\php.exe backend\migrations\apply.php
```

Se o usuário `root` tiver senha, informe-a com `-p` ou use o phpMyAdmin. Ao final, o script deve exibir uma mensagem de sucesso para cada arquivo. Se aparecer `Unknown database 'estilobarbearia'`, o banco ainda não foi criado.

> Os scripts usam `CREATE TABLE IF NOT EXISTS`. Se a base já existir, confira se as 10 tabelas foram criadas; mudanças de coluna exigem uma nova migração.

### Dados iniciais

Em uma instalação limpa, os scripts criam:

- 6 serviços;
- 4 profissionais;
- os vínculos iniciais entre os quatro profissionais e os seis serviços;
- 0 usuários;
- 0 produtos.

Os produtos precisam ser cadastrados no painel administrativo. Como a loja pública foi removida, o catálogo de produtos permanece apenas como módulo administrativo/legado.

## 10. Primeiro fluxo colaborativo

O fluxo mínimo da disciplina foi executado pela equipe:

```text
Criar Issue
   ↓
Criar Branch
   ↓
Alterar o projeto
   ↓
Criar Commit
   ↓
Realizar Push
   ↓
Abrir Pull Request
   ↓
Outro integrante revisar
   ↓
Realizar Merge
```

Evidências no histórico do repositório:

- branches como `feat-admin-management`, `feat-client-appointments` e `remove-loja-2026-12-04`;
- Pull Requests integrados, como **#21** e **#22**;
- commits com prefixos `feat:`, `fix:` e `docs:`.

## Entregáveis da Atividade 02

- [x] Organization criada com o nome da equipe;
- [ ] Repositório público dentro da Organization — conferir a visibilidade no GitHub;
- [ ] Professor convidado — etapa administrativa da Organization;
- [ ] Todos os integrantes convidados — etapa administrativa da Organization;
- [x] Fork realizado;
- [ ] Star realizada no repositório-base — etapa administrativa da conta;
- [x] Clone realizado dentro do `htdocs` do XAMPP;
- [x] README personalizado;
- [x] Estrutura inicial organizada;
- [x] `.gitignore` configurado;
- [x] Templates de Issues disponíveis;
- [x] Template de Pull Request disponível;
- [ ] Issues iniciais criadas — conferir na aba Issues;
- [x] Front-end executando no XAMPP;
- [—] Bootstrap configurado — **não se aplica**: a interface usa CSS próprio, sem Bootstrap;
- [x] Estrutura do back-end preparada;
- [x] Estrutura do banco preparada;
- [x] Pelo menos uma branch criada;
- [x] Pelo menos um Pull Request aberto;
- [ ] Pelo menos um Code Review realizado — conferir nos Pull Requests;
- [x] Pelo menos um Merge realizado via Pull Request.

> Os itens que dependem da interface do GitHub (visibilidade, Star, convites, Issues e Code Review) não são verificáveis pelo código e foram deixados em aberto para conferência na Organization.

---

# Requisitos obrigatórios do projeto final

## Autenticação

- Tela de login em `frontend/pages/login.php`;
- usuários armazenados na tabela `usuarios`;
- senhas com `password_hash()` e verificação com `password_verify()`;
- sessão PHP para manter a autenticação;
- regeneração do ID da sessão após o login;
- perfis `cliente`, `admin` e `barbeiro`;
- o agendamento exige uma conta de cliente autenticada; os demais perfis são redirecionados para `login.php`;
- logout em `frontend/pages/logout.php`.

## Área administrativa

A área administrativa fica em:

```text
/frontend/pages/admin/
```

As telas mais novas são protegidas por `frontend/pages/admin/_bootstrap.php`, que:

- inicia a sessão;
- exige uma conta com `tipo = 'admin'`;
- recarrega a conta no banco;
- gera e valida CSRF;
- fornece helpers de escape, mensagens flash e layout.

As páginas `clientes.php`, `cliente.php`, `editar_cliente.php`, `excluir_cliente.php` e `admin/meuPerfil.php` não usam o bootstrap, mas repetem a verificação de sessão e de `tipo = 'admin'`.

O perfil `barbeiro` é redirecionado para `frontend/pages/barbeiro/agenda.php` e acessa somente a própria agenda. O perfil `cliente` é redirecionado para `meuPerfil.php`.

## Banco de dados

- MySQL/MariaDB;
- gerenciamento pelo phpMyAdmin;
- 10 tabelas com chaves primárias;
- chaves estrangeiras nos relacionamentos;
- restrições `UNIQUE` e `NOT NULL` quando aplicáveis;
- migrações numeradas em `backend/database/`;
- aplicação por `backend/migrations/apply.php`.

## CRUD

O CRUD completo de clientes existe no sistema:

- **Create** — cadastro em `frontend/pages/cadastro.php`;
- **Read** — `admin/clientes.php` e `admin/cliente.php`;
- **Update** — `admin/editar_cliente.php` e `meuPerfil.php`;
- **Delete** — `admin/excluir_cliente.php`.

Serviços e produtos também possuem criação, leitura, edição e ativação/inativação no painel. A exclusão física não é exposta para essas entidades; a inativação preserva o histórico.

## Interface

A aplicação é funcional, navegável e organizada, com layout responsivo e identidade visual baseada no Figma. As telas integradas usam CSS próprio e componentes PHP compartilhados.

Ainda são demonstrativas:

- `admin/agendamentos.php`, `admin/profissionais.php`, `admin/pontuacao.php` e `admin/resgatar.php`;
- `visitante-*.php` e `sessao-encerrada.php`;
- `anallise.php`.

## Segurança aplicada

- **SQL Injection:** prepared statements com PDO;
- **XSS:** escape de saída com `htmlspecialchars($valor, ENT_QUOTES, 'UTF-8')` ou helper equivalente;
- **Senhas:** `password_hash()` com `PASSWORD_DEFAULT` e `password_verify()`;
- **Sessão:** login regenera o ID da sessão; páginas protegidas verificam o perfil no servidor;
- **CSRF:** formulários que alteram estado enviam `csrf_token`, validado com `hash_equals()`;
- **Uploads:** `ImageUploadService` valida MIME real, tamanho de até 5 MB e dimensões, e gera nome aleatório;
- **Validação:** toda entrada é revalidada no PHP, além da validação de interface.

---

# Links do Projeto

- 📦 **Repositório:** [senacpi-estilo-barbearia/estilobarbearia](https://github.com/senacpi-estilo-barbearia/estilobarbearia)
- 🐙 **GitHub Organization:** [senacpi-estilo-barbearia](https://github.com/senacpi-estilo-barbearia)
- 🎨 **Figma:** [Estilo-Barbearia](https://www.figma.com/design/C1ESRfMM3zfXiVDauRHXTR/Estilo-Barbearia?node-id=52-29)
- 🎨 **Design System da disciplina:** [Figma](https://www.figma.com/design/RbuACXkVr02fkyFvNqdrTQ/Design-System?node-id=0-1&t=hDUg7QS0vXN6TnDI-1)
- 📋 **Board de tarefas:** [Trello — Estilo-Barbearia PI](https://trello.com/b/6IMP5kc8/estilo-barbearia-pi)
- 🐛 **Issues:** [acompanhar tarefas e problemas](https://github.com/senacpi-estilo-barbearia/estilobarbearia/issues)
- 🔀 **Pull Requests:** [revisar alterações propostas](https://github.com/senacpi-estilo-barbearia/estilobarbearia/pulls)

---

# Equipe

| Integrante | Responsabilidade principal |
| :--- | :--- |
| Pedro Eduardo de Assunção | Banco de dados e Front-end |
| João Pedro Ferreira Ribeiro | Back-end |
| José Leite Duarte Junior | Gerenciamento do projeto |
| Kauã Vieira Guedes | Design de interfaces |

---

# Regras importantes

- Não realizem desenvolvimento diretamente na `main`;
- não versionem senhas, tokens ou credenciais;
- não removam o histórico de commits da equipe;
- utilizem Issues para organizar implementações;
- utilizem Pull Requests para integrar mudanças;
- atualizem o README conforme o projeto evoluir;
- mantenham o repositório **público** durante a disciplina;
- todos os integrantes devem participar dos commits e das revisões;
- não adicionem frameworks, Bootstrap, Composer, npm, bundler ou etapa de build sem autorização da equipe;
- preservem a identidade visual e os componentes definidos no Figma;
- usem prepared statements, escaping, CSRF e verificação de sessão;
- não executem `DROP`, `DELETE` ou `UPDATE` em massa sem autorização;
- registrem mudanças de schema em uma nova migração numerada;
- não alterem uma migração já aplicada em ambiente compartilhado.

---

# Primeiro teste

Com o Apache e o MySQL ativos, acesse:

```text
http://localhost/estilobarbearia/frontend/pages/index.php
```

Se a página inicial da Estilo-Barbearia aparecer, o ambiente básico está funcionando.

Para testar o fluxo completo:

1. Acesse `http://localhost/estilobarbearia/frontend/pages/cadastro.php` e crie uma conta de cliente;
2. faça login em `http://localhost/estilobarbearia/frontend/pages/login.php`;
3. edite o perfil em `meuPerfil.php` e teste o upload de foto;
4. inicie um agendamento em `escolha-serviço.php` e conclua o fluxo (sem sessão de cliente, você será redirecionado para `login.php`);
5. para acessar o painel, conceda o perfil administrativo a uma conta, **com autorização**:

```sql
UPDATE usuarios
SET tipo = 'admin'
WHERE email = 'email_autorizado@exemplo.com';
```

Depois, encerre a sessão, faça login novamente e acesse:

```text
http://localhost/estilobarbearia/frontend/pages/admin/index.php
```

> O login do painel é o mesmo login único do site. `admin/login.php` apenas redireciona para `login.php`. A loja pública não faz parte do fluxo atual; as páginas de carrinho, produto e pedidos do cliente foram removidas.

---

<p align="center">
  <strong>Estilo-Barbearia</strong><br>
  Projeto Integrador • Centro Universitário Senac • São Paulo, SP • 2026
</p>
