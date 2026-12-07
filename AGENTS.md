# AGENTS.md — Guia de atuação dos agentes no Estilo Barbearia

> **Leia este arquivo inteiro antes de planejar, editar ou executar qualquer comando no projeto.**
> Ele vale para qualquer agente de IA que trabalhe neste repositório, inclusive subagentes.
>
> **Ordem de precedência:** pedido explícito do usuário → este arquivo → `README.md` da raiz e código
> atual → documentos de `docs/`. Se o pedido do usuário contrariar uma regra de segurança ou exigir
> destruição de dados, alerte e peça confirmação antes de agir.
>
> **Regra de ouro:** entender antes de mudar; alterar o mínimo necessário; preservar o que já funciona;
> testar; relatar com honestidade o que foi e o que não foi feito.
>
> **Sincronização obrigatória:** toda mudança no projeto deve atualizar `AGENTS.md` e `README.md` na
> mesma tarefa. Toda alteração de **código** deve atualizar também ao menos um documento de `docs/`,
> antes de a alteração ser considerada concluída (detalhes na seção 7.6).

---

## 1. O que é o projeto

O **Estilo Barbearia** é um projeto acadêmico (Centro Universitário Senac, 2026) que simula o site e o
sistema de gestão de uma barbearia. O projeto reúne:

- site institucional com serviços, planos, profissionais, portfólio e localização;
- cadastro, login, logout e área do cliente;
- agendamento de serviços;
- painel administrativo com clientes, serviços, profissionais e visão geral;
- upload de foto de perfil.

**Em uma frase:** é uma aplicação web de várias páginas (MPA), em PHP tradicional com MySQL, executada
no XAMPP, sem framework, sem etapa de build e com interface baseada no Figma.

O projeto **não é** uma SPA, não usa API REST e não possui front-end separado do back-end. Cada URL é uma
página PHP que monta o HTML no servidor; os formulários enviam `POST` para a própria página ou para uma
página PHP próxima.

---

## 2. Stack e arquitetura

| Camada | Tecnologia | Observações |
|---|---|---|
| Interface | HTML5, CSS3, JavaScript clássico (ES2020) | Sem React, Vue, Angular, Bootstrap nas telas reais, bundler ou pré-processador |
| Apresentação | PHP 8.x | Páginas em `frontend/pages/`, componentes em `frontend/components/` |
| Back-end | PHP 8.x com PDO | Controllers, models e services em `backend/` |
| Banco | MySQL/MariaDB, InnoDB, `utf8mb4` | Banco local `estilobarbearia` |
| Servidor local | Apache + PHP do XAMPP | MySQL precisa estar ativo para as telas integradas |
| Design | Figma | Fonte da identidade visual e dos layouts |
| Versionamento | Git + GitHub | Issues, branches e Pull Requests |

**Decisões que não podem ser mudadas sem autorização explícita da equipe:**

- manter a arquitetura de várias páginas, sem transformar o projeto em SPA;
- não introduzir frameworks, bibliotecas, Composer, npm, bundler ou etapa de build;
- manter CSS e JavaScript em arquivos separados, sem mover lógica de negócio para o navegador;
- preservar a identidade visual e o comportamento definidos no Figma;
- manter PHP + MySQL + XAMPP como base do projeto.

Dependências externas já usadas: Google Fonts, Motion 12.23.24 via CDN (com SRI) e imagens de exemplo do
`placehold.co`. Sem internet, as páginas abrem, mas fontes, animações e imagens externas podem falhar.
**Não adicione novas dependências externas sem aprovação.**

---

## 3. Mapa do repositório

```text
estilobarbearia/
├── frontend/
│   ├── pages/                 → páginas PHP; raiz pública do site
│   │   └── admin/             → páginas do painel administrativo
│   ├── components/            → componentes PHP internos (include/require)
│   ├── css/                   → folhas de estilo
│   ├── js/                    → JavaScript clássico
│   ├── assets/                → imagens, ícones, logos
│   ├── uploads/               → fotos de perfil enviadas
│   ├── legacy/                → placeholder antigo de login; não é tela do sistema
│   └── template_inicial.php   → modelo antigo; não é usado pelas telas reais
├── backend/
│   ├── config/                → conexão PDO com o MySQL
│   ├── controllers/           → orquestração de autenticação e operações
│   ├── models/                → acesso ao banco e regras de persistência
│   ├── services/              → serviços reutilizáveis (upload, autenticação)
│   ├── database/              → scripts SQL 000 a 005 (003 a 005 são legado)
│   └── migrations/apply.php   → aplica os scripts SQL
├── docs/                      → documentação de arquitetura, fluxos, testes e decisões
├── agents/                    → reservado/vazio; não é carregado automaticamente
├── .github/                   → templates de Issue/PR e CODEOWNERS
├── README.md                  → visão geral, regras de negócio e instruções gerais
└── AGENTS.md                  → este guia
```

### Responsabilidades por pasta

| Caminho | Pode ser acessado pelo navegador? | Papel |
|---|---|---|
| `frontend/pages/` e `frontend/pages/admin/` | Sim | Páginas públicas e painel |
| `frontend/css/`, `frontend/js/`, `frontend/assets/` | Sim | Recursos estáticos |
| `frontend/uploads/` | Sim | Imagens enviadas por usuários |
| `frontend/components/` | **Não** | Componentes incluídos por `require` |
| `frontend/legacy/`, `frontend/template_inicial.php` | **Não** | Arquivos históricos/modelos |
| `backend/`, `docs/`, `.git/`, `.github/` | **Não** | Código interno, documentação e configuração |

**Nunca crie páginas PHP dentro de `css/`, `js/` ou `assets/`.** Essas pastas são públicas e não devem
executar código. Componentes compartilhados ficam em `frontend/components/` e são carregados pelo servidor.

---

## 4. Como o sistema funciona

### 4.1 Fluxo de uma requisição

1. O navegador pede uma página PHP ao Apache.
2. O PHP executa o bloco inicial da página: `session_start()`, verificação de login/perfil,
   `require_once` de models/controllers/services e processamento de `POST`.
3. O model consulta o MySQL com PDO e prepared statements.
4. A página monta o HTML e inclui componentes compartilhados, quando existirem.
5. O JavaScript melhora a navegação, menus, animações e validações de interface.
6. Depois de um `POST`, a página normalmente redireciona e usa uma mensagem flash na sessão.

Não há endpoint JSON, rota central ou front controller. **Não crie uma API ou um roteador sem autorização.**

### 4.2 Autenticação, sessão e perfis

- O login real fica em `frontend/pages/login.php` e usa `AuthController`.
- `frontend/pages/admin/login.php` redireciona para o login único em `../login.php`; os botões de
  agendamento da página inicial apontam para essa entrada.
- A sessão guarda `$_SESSION['usuario']` com `id`, `nome`, `email` e `tipo`.
- Na estrutura atual do banco, os tipos criados são `cliente` e `admin`. O código de acesso individual
  de barbeiros é legado e depende de `profissional_usuarios`, ausente nas cinco tabelas confirmadas.
- O login usa `password_verify()` e regenera o ID da sessão com `session_regenerate_id(true)`.
- O logout fica em `frontend/pages/logout.php` e destrói a sessão.
- `sair-da-conta.php` exige sessão autenticada e busca nome/inicial do usuário atual com o model `Usuario`;
  não usa dados fictícios do navegador para identificar a conta.
- Páginas do cliente redirecionam visitantes para `login.php`.
- As páginas do fluxo de agendamento — `escolha-serviço.php`, `escolha-profissional.php`,
  `escolha-data.php`, `escolha-horario.php`, `Finalização-de-agendamento.php` e `agendamento.php` —
  exigem `tipo === 'cliente'`; quem não estiver autenticado como cliente é redirecionado para `login.php`
  antes de qualquer `POST`.
- Páginas administrativas novas devem usar `frontend/pages/admin/_bootstrap.php`, que:
  - inicia a sessão;
  - exige `tipo === 'admin'`;
  - recarrega a conta no banco;
  - gera/valida CSRF;
  - fornece `admin_e()`, `admin_csrf_valid()`, `admin_flash()`, `admin_take_flash()`,
    `admin_render_header()` e `admin_render_footer()`.
- Formulários que alteram estado usam **CSRF** (`csrf_token` + `hash_equals`).
- Senhas nunca são armazenadas em texto puro: use `password_hash()` com `PASSWORD_DEFAULT`.

**Atenção:** `frontend/pages/admin/agendamentos.php` e `frontend/pages/admin/profissionais.php` são telas
antigas/demonstrativas. Elas **não têm guarda de sessão no topo**. Não use essas páginas como modelo para
novas telas administrativas. A proteção definitiva do painel depende da decisão registrada como `Q-18`.

### 4.3 Banco de dados

Banco local: `estilobarbearia`. Conexão: `backend/config/connection.database.php`, usando PDO e `utf8mb4`.

| Tabela | Função |
|---|---|
| `usuarios` | Contas de clientes e administradores; e-mail único; `tipo` `cliente`/`admin` |
| `servicos` | Catálogo de serviços, preço, duração e status ativo |
| `profissionais` | Equipe, especialidade e status ativo |
| `profissional_servicos` | Vínculo N:N entre profissionais e serviços |
| `agendamentos` | Cliente + serviço + profissional + data/hora + status |

Os scripts ficam em `backend/database/` e são aplicados em ordem por
`C:\xampp\php\php.exe backend\migrations\apply.php`:

- `000_usuarios.sql`
- `001_agendamentos.sql` (inclui dados iniciais de serviços e profissionais)
- `002_admin_catalogos.sql` (vínculo profissional-serviço)

O aplicador executa somente essas três migrações e cria as cinco tabelas acima. Os scripts `003` a `005`
permanecem no repositório como legado e não fazem parte da instalação atual. A lista de tabelas informada
em 06/12/2026 não inclui suporte a contas individuais de barbeiro (`profissional_usuarios`).

**Regras sobre banco:**

- não altere estrutura ou dados sem autorização explícita;
- não execute `DROP`, `DELETE` ou `UPDATE` em massa sem confirmação;
- não edite uma migração já aplicada em ambiente compartilhado; crie uma nova migração numerada;
- ao implementar operações com várias tabelas, use transação e trate exceções;
- nunca concatene entrada de usuário em SQL; use prepared statements;
- não presuma que reexecutar `apply.php` altera tabelas existentes: os scripts usam
  `CREATE TABLE IF NOT EXISTS`, então mudanças de coluna exigem migração própria.

### 4.4 Loja, carrinho e pedidos

A loja, o carrinho, os pedidos e seus modelos não fazem parte do schema atual nem da instalação nova.
As páginas públicas relacionadas foram removidas; `checkout.php` e scripts SQL antigos ainda são legado
e não devem ser usados com o banco atual.

### 4.5 Uploads

`backend/services/image_upload_service.php` aceita JPG, PNG e WEBP de até 5 MB, valida MIME e dimensões,
gera nome aleatório e salva fotos de perfil em `frontend/uploads/perfis/`. O suporte a upload de produto é legado.

- Use sempre o service; não implemente upload manual em cada página.
- Nunca confie no nome ou na extensão enviada pelo navegador.
- Não permita upload de PHP, HTML, SVG ou executáveis.
- O Apache precisa de permissão de escrita em `frontend/uploads/`.
- Não versione imagens de teste enviadas durante a validação.

### 4.6 Front-end, navegação e componentes

- As páginas usam caminhos relativos: `../css/...`, `../js/...`, `../assets/...` em `pages/`;
  `../../...` em `pages/admin/`. **Nunca use caminhos absolutos como `/css/...`.**
- `frontend/js/navegacao.js` deve continuar sendo carregado no `<head>`, **sem `defer` e antes dos demais
  scripts**, porque ele aplica a proteção demonstrativa antes da primeira pintura.
- `navegacao.js` mantém um estado de demonstração no `localStorage` e gera navbar/menu da conta. Páginas
  com sessão real podem declarar `data-sessao-real="cliente"` ou `"nenhuma"` no `<html>` para sincronizar
  a demonstração com o login real. A página inicial pública declara `data-sessao-real="nenhuma"` para
  sempre exibir a navegação de visitante, mesmo quando houver um estado de cliente antigo no navegador.
  `rotine.php`, `notificacao.php`, `seguranca.php`, `privacidadeConta.php` e
  `privacidadeContaConfirmar.php` foram removidas; os links de início/conta do cliente levam a
  `meuPerfil.php`. Os menus da conta e de visitante ficaram com “Meu perfil” e “Meus agendamentos”.
- Não substitua esse mecanismo por sessão PHP sem tratar `Q-17`/`Q-18` e sem autorização.
- Componentes compartilhados são incluídos com `require __DIR__ . '/../components/...'` (páginas) ou
  `/../../components/...` (admin). O caminho é do sistema de arquivos, não uma URL.
- Componentes devem preservar exatamente classes, IDs, atributos `aria-*`, `data-*`, posição no DOM e
  ganchos de JavaScript. Não crie componente para bloco usado em uma única página.
- Preserve o item ativo dos menus por parâmetro (`$menuAdminAtivo`, `$menuVisitanteAtivo`).
- CSS é organizado por página/área (`site.css`, `home.css`, `conta.css`, `admin.css`,
  `admin-painel.css`, etc.). Reutilize o que existe antes de criar novo arquivo.
- JavaScript é clássico, sem módulos ES. Use `textContent` para dados de usuário; evite `innerHTML` com
  conteúdo não confiável.
- Preserve acessibilidade: labels, `aria-*`, `sr-only`, foco visível, navegação por teclado e contraste.
- Layout responsivo deve ser verificado em 360, 390, 768, 1024 e 1440 px.

---

## 5. Estado atual e divergências

O código atual é a única fonte confiável sobre o que já está implementado. Os documentos `docs/01` a
`docs/12` foram escritos em etapas anteriores e **não são um retrato atualizado da `main`**. Eles são
úteis como histórico de decisões, inventário e referência de arquitetura, mas não devem ser usados para
concluir que algo não existe nem para remover código.

Ainda assim, `docs/` não é descartável: **toda alteração de código deve atualizar ao menos um documento
que descreva a área afetada**, na mesma tarefa, registrando a mudança com data (seção 7.6).

### 5.1 O que já está integrado ao PHP/MySQL

- login, cadastro, logout, sessão e proteção de páginas do cliente;
- perfil do cliente e do administrador, incluindo foto;
- painel real com visao geral, clientes e servicos; os itens Pedidos, Produtos e Portfolio foram removidos dos menus por nao fazerem parte do schema atual.
- agendamento em `frontend/pages/agendamento.php` e no fluxo público `escolha-serviço.php` →
  `escolha-profissional.php` → `escolha-data.php` → `escolha-horario.php` →
  `Finalização-de-agendamento.php`, ambos com gravação no banco, validação de conflito e exigência de
  cliente autenticado. **Não remova nem unifique os dois fluxos sem autorização.**
- exibição do próximo agendamento em `meuPerfil.php` e listagem de próximos e histórico em
  `meusAgendamentos.php`, ambos alimentados pelo model `Agendamento` e restritos ao cliente autenticado;
  `meusAgendamentos.php` também permite que o cliente cancele um agendamento `confirmado` e futuro, com
  CSRF e confirmação; o registro passa para o status `cancelado` e para o histórico;
- legado de loja/checkout fora do schema atual; não usar com o banco atual;
- upload de perfil;
- catálogos administrativos de serviços e clientes; a tela de profissionais ainda é a
  antiga/demonstrativa.

### 5.2 O que ainda é demonstrativo ou estático

- As páginas `inicio-logado.php`, `pontuacao.php`, `meu-plano.php`, `seguranca.php`,
  `privacidadeConta.php` e `privacidadeContaConfirmar.php` não estão mais no repositório.
- As páginas `visitante-*` e `sessao-encerrada.php` são demonstrativas.
- `admin/login.php` redireciona para o login único; `admin/agendamentos.php` e
  `admin/profissionais.php` são telas antigas. O painel real começa em `admin/index.php` após login com
  tipo `admin`.

### 5.3 Divergências conhecidas entre documentação e código

| Documento | O que ele diz | Estado atual |
|---|---|---|
| `docs/README.md` | 33 páginas; parte do sistema simulada; integração a partir de 27/11/2026 | A `main` tem mais arquivos e mais fluxos reais; contagem e status mudaram |
| `docs/11-execucao-no-xampp.md` | VirtualHost em `http://localhost:8081/`, repositório fora de `htdocs` | Neste ambiente o projeto está em `C:\xampp\htdocs\estilobarbearia` e respondeu em `http://localhost/estilobarbearia/frontend/pages/index.php`; a porta 8081 não estava ativa |
| `docs/08-pendencias-e-decisoes.md` | Venda de produtos, carrinho e pedidos classificados como DESCARTADO | Alinhado à lista de tabelas atual, confirmada em 06/12/2026 |
| `docs/12-plano-implementacao-frontend.md` | 14 páginas usando componentes e foco nas telas antigas | O painel real usa `_bootstrap.php` e as telas novas não seguem todos os componentes antigos |
| `.gitignore` | Protege `backend/config/database.php` | O arquivo versionado é `backend/config/connection.database.php` (`S-01`) |

### 5.4 Pendências conhecidas — não “resolva” sem combinar

- **`S-01`**: credenciais/configuração de banco versionadas e `.gitignore` com nome divergente.
- **`S-02`**: mensagem técnica de erro de conexão exibida ao usuário.
- **`S-03` / `Q-18`**: proteção do painel incompleta; `admin/agendamentos.php` e
  `admin/profissionais.php` sem guarda de sessão; login do painel ainda demonstrativo.
- **`Q-17`**: navbar e menu da conta ainda dependem do estado demonstrativo do `localStorage`.
- **`D-01` a `D-09`**: divergências de preços, planos, horários e dados entre telas. `D-10` (item
  “Endereços”) foi resolvida em 06/12/2026 com a retirada do item dos menus da conta e de visitante.
- **Referências `.html` antigas** em `cadastro.php`, `meusPedidos.php` e `admin/_bootstrap.php`.
  Corrija apenas se fizer parte do escopo e teste a navegação; não faça substituição global.
- **`admin/clientes.php` e páginas relacionadas** podem ter links/rotinas legadas; confira antes de
  alterar.

Se a tarefa esbarrar em uma dessas pendências, **registre o achado e pergunte** em vez de decidir pela
equipe.

---

## 6. Como executar e validar

### 6.1 Ambiente local

1. Abra o XAMPP Control Panel e inicie **Apache** e **MySQL**.
2. Confirme o banco `estilobarbearia` no phpMyAdmin.
3. Confira as credenciais em `backend/config/connection.database.php` (ambiente local).
4. Se necessário e **com autorização**, aplique as migrações:

   ```powershell
   C:\xampp\php\php.exe backend\migrations\apply.php
   ```

5. Acesse:

   ```text
   http://localhost/estilobarbearia/frontend/pages/index.php
   http://localhost/estilobarbearia/frontend/pages/login.php
   http://localhost/estilobarbearia/frontend/pages/admin/index.php
   ```

6. Para criar um administrador: cadastre uma conta normal e, **com autorização**, altere o tipo no
   MySQL:

   ```sql
   UPDATE usuarios SET tipo = 'admin' WHERE email = 'email_autorizado@exemplo.com';
   ```

   Nunca faça isso em dados reais sem permissão. Nunca use senhas reais em exemplos.

> A URL acima foi a que respondeu neste ambiente. Se o Apache for reconfigurado, confirme o endereço
> antes de testar. **Não abra arquivos `.php` por `file://`** — o PHP não executa.

### 6.2 Testes mínimos

Não há suíte automatizada versionada. A validação é manual e deve ser registrada.

- Sintaxe PHP nos arquivos alterados:

  ```powershell
  C:\xampp\php\php.exe -l caminho\do\arquivo.php
  ```

- Carregar a página alterada por HTTP, com Apache e MySQL ativos, sem warnings/erros do PHP.
- Verificar console do navegador e rede (CSS, JS, imagens, fontes) sem erros novos.
- Testar o fluxo funcional afetado:
  - login/cadastro/logout;
  - perfil e upload;
  - agendamento real;
  - módulo de loja (legado): verificar se `checkout.php` redireciona para `index.php`;
  - CRUD administrativo;
  - menus, item ativo, gaveta mobile e teclado.
- Testar validações de erro e CSRF (submissão normal do formulário, sem desabilitar proteções).
- Verificar responsividade em 360, 390, 768, 1024 e 1440 px.
- Comparar mudanças visuais com o Figma e com o estado anterior.
- Conferir que nenhum arquivo temporário, log, upload de teste ou credencial entrou no diff.

**Não afirme que algo foi testado se não foi.** Se um teste depende de MySQL, Apache, conta de admin ou
internet, diga explicitamente o que ficou pendente.

---

## 7. Regras de atuação dos agentes

### 7.1 Antes de começar

1. Leia este `AGENTS.md`, o `README.md` da raiz e o documento de `docs/` mais próximo do assunto.
2. Rode `git status` e observe alterações existentes. **Não sobrescreva trabalho do usuário.**
3. Localize a implementação real: procure a página, o model, o controller, o CSS e o JS envolvidos.
4. Confirme se a funcionalidade é real ou demonstrativa (seção 5).
5. Defina o menor escopo possível e um plano de teste.
6. Se houver ambiguidade, impacto em banco, segurança, autenticação, regra de negócio ou visual
   aprovado, **pergunte antes**.

### 7.2 Durante a alteração

- Faça mudanças pequenas e focadas; não reformate arquivos inteiros.
- Siga o estilo e os padrões já existentes no arquivo e na pasta.
- Reutilize funções, helpers, models, services e componentes existentes.
- Não duplique lógica; se precisar abstrair, justifique pelo uso real em mais de um lugar.
- Mantenha textos, mensagens e comentários em português, como o restante do projeto.
- Preserve HTML, classes, IDs, atributos de acessibilidade e ganchos de JavaScript.
- Preserve codificação UTF-8 sem BOM e o padrão de quebras de linha do arquivo.
- Valide entradas no servidor; não confie apenas na validação do navegador.
- Escape toda saída dinâmica com `htmlspecialchars($valor, ENT_QUOTES, 'UTF-8')` ou helper equivalente.
- Use prepared statements; nunca concatene dados de usuário em SQL.
- Proteja formulários com CSRF e preserve a sessão.
- Não adicione `console.log`, `var_dump`, `print_r` ou mensagens de depuração no código final.
- Não altere arquivos não relacionados para “aproveitar a viagem”.
- Atualize `AGENTS.md` e `README.md` na mesma tarefa sempre que a mudança alterar o projeto; se houver
  alteração de código, atualize também ao menos um documento de `docs/` (seção 7.6).

### 7.3 Exigem autorização explícita

- executar migrações, alterar schema, apagar/alterar dados ou rodar SQL manual;
- excluir, renomear ou mover páginas, componentes, imagens ou qualquer arquivo existente;
- alterar `backend/config/`, Apache, `php.ini`, `.htaccess` ou `.github/`;
- alterar as **regras** deste `AGENTS.md` (atualizar o conteúdo factual para refletir uma mudança já
  autorizada faz parte da seção 7.6 e não exige autorização separada);
- adicionar framework, biblioteca, CDN, Composer, npm ou etapa de build;
- criar API, roteador, endpoint ou mudar a forma de comunicação com o servidor;
- mudar autenticação, permissões, sessão, CSRF ou regras de negócio;
- mudar identidade visual, layout aprovado ou estrutura de navegação;
- fazer commit, push, Pull Request, merge, rebase, reset, clean ou force push;
- acessar dados reais, contas reais ou credenciais de produção.

### 7.4 Proibido

- expor, commitar ou imprimir senhas, tokens, chaves ou credenciais;
- colocar segredos em JavaScript, HTML, `frontend/` ou arquivos versionados;
- desabilitar CSRF, escaping, prepared statements ou verificação de sessão para “facilitar o teste”;
- usar `query()` com entrada de usuário;
- confiar em validação apenas do navegador;
- criar páginas PHP em `css/`, `js/` ou `assets/`;
- incluir componentes por URL em vez de `require`/`__DIR__`;
- substituir `.html` por `.php` em massa sem conferir cada referência;
- apagar ou reescrever trabalho do usuário;
- inventar resultados de teste ou funcionalidades que não existem;
- tomar decisões de produto, preço, plano, horário ou regra de negócio sem a equipe.

### 7.5 Ao concluir

Relate de forma objetiva:

1. **Arquivos alterados** (caminhos completos).
2. **O que mudou e por quê**, em poucas linhas.
3. **Como foi testado** (comandos, URLs, contas/fluxos, larguras de tela).
4. **Resultados** e eventuais avisos/erros.
5. **O que não foi feito** ou ficou pendente.
6. **Riscos, decisões necessárias e próximos passos.**

Não diga “está pronto” se não testou. Não oculte uma divergência encontrada. Se encontrou um problema
fora do escopo, registre e pergunte se deve corrigir.

### 7.6 Sincronização obrigatória de `AGENTS.md`, `README.md` e `docs/`

Toda alteração no projeto — código, banco de dados, configuração, comportamento, regra de negócio,
estrutura de pastas, dependência, forma de executar ou de testar — deve atualizar **`AGENTS.md` e
`README.md` na mesma tarefa e no mesmo diff**. Além disso, **toda alteração de código deve atualizar ao
menos um documento de `docs/` na mesma tarefa**, escolhendo o que descreve a área afetada:

| Área alterada | Documento de `docs/` |
|---|---|
| Página, componente, formulário, script, estilo ou arquivo novo/removido | `02-inventario-frontend.md` |
| Navegação, menu, link, redirect ou fluxo entre telas | `03-fluxos-de-navegacao.md` |
| Dados exibidos, enviados ou persistidos | `04-dados-por-funcionalidade.md` |
| Integração, model, controller, service ou operação no banco | `05-integracao-backend.md` |
| Validação, mensagem, estado de interface ou acessibilidade | `06-interface-e-validacoes.md` |
| Autenticação, sessão, perfil ou permissão | `07-autenticacao-e-sessao.md` |
| Pendência, dúvida ou decisão da equipe | `08-pendencias-e-decisoes.md` |
| Teste, regressão ou roteiro de validação | `09-testes-de-integracao.md` |
| Conversão de nomes ou extensões de arquivo | `10-conversao-para-php.md` |
| Execução, ambiente, configuração ou migração | `11-execucao-no-xampp.md` |
| Arquitetura, componente ou plano de implementação | `12-plano-implementacao-frontend.md` |

- **`AGENTS.md`** — mantenha coerentes as seções que descrevem o projeto: stack, mapa do repositório,
  banco e migrações, autenticação e perfis, estado atual e divergências (seções 4 e 5), regras de atuação,
  fluxos críticos (seção 10) e documentos de referência (seção 11).
- **`README.md`** — mantenha coerentes a visão geral, os requisitos e a situação atual, a stack, as
  instruções de execução, o banco e as migrações, a estrutura de pastas, os links e as pendências.
- **`docs/`** — registre a mudança no documento mais próximo da área afetada, com data quando houver
  mudança de comportamento. Se mais de um documento for afetado, atualize todos.

Regras:

1. A atualização faz parte da própria mudança; não a deixe para depois nem para outra tarefa.
2. Se a mudança não afetar nenhuma informação documentada em `AGENTS.md` ou `README.md`, registre no
   relatório final que esses arquivos foram revisados e não precisaram de alteração. Não invente conteúdo
   apenas para gerar diff. A obrigação de atualizar `docs/` em alterações de código continua valendo.
3. Não reescreva o histórico de `docs/` nem apague registros antigos; ajuste o que descreve o estado atual
   e registre a mudança com data.
4. Mudanças que afetarem `docs/` seguem também a seção 8.4.
5. Uma alteração que deixe `AGENTS.md` ou `README.md` desatualizados não atende ao critério de conclusão
   da seção 12.
6. Uma alteração de **código** que não atualize ao menos um documento de `docs/` não atende ao critério de
   conclusão da seção 12.

---

## 8. Padrões de código

### 8.1 PHP

- Arquivos começam com `<?php` e usam `require_once __DIR__ . '/...'` para dependências internas.
- Classes em `PascalCase`; métodos em `camelCase`; funções auxiliares no padrão do arquivo.
- Models recebem a conexão PDO global no construtor, como os models atuais.
- Controllers orquestram validação e chamadas de model; não misture SQL na página.
- Services concentram operações reutilizáveis (upload, autenticação).
- Mensagens de erro para o usuário devem ser claras e não revelar detalhes técnicos.
- Não use `eval`, `extract`, includes dinâmicos com entrada de usuário ou funções perigosas.
- Verifique o retorno de operações e trate `PDOException`, `DomainException`, `InvalidArgumentException` e
  `RuntimeException` conforme o padrão existente.

### 8.2 Front-end

- Preserve a estrutura HTML e o visual; mudanças de layout exigem validação com o Figma.
- Use CSS existente antes de criar novo; siga a organização por página/área.
- JavaScript clássico, sem `import`/`export`, sem bundler.
- `navegacao.js` no `<head>`, sem `defer`, antes dos demais scripts.
- Preserve `data-href`, `data-href-cliente`, `data-sair-demo`, `data-sessao-real` e demais ganchos.
- Não remova `aria-*`, `sr-only`, labels ou foco visível.
- Teste menus, gaveta mobile, diálogos e navegação por teclado quando mexer em interação.
- Não use `innerHTML` com dados de usuário; prefira `textContent` e criação de elementos.

### 8.3 Segurança

- Prepared statements sempre.
- Escape na saída, validação na entrada.
- CSRF em todo `POST` que altera estado.
- Sessão PHP para autenticação real; `localStorage` é apenas demonstração e nunca deve ser tratado como
  login seguro.
- Upload validado por MIME real, tamanho e dimensões.
- Painel novo sempre com `_bootstrap.php`.
- Credenciais fora do Git. Se tocar em configuração de banco, considere `S-01` e avise a equipe.

### 8.4 Git e documentação

- Trabalhe em branch; não commite direto na `main` sem pedido.
- Use mensagens claras no padrão do projeto: `feat:`, `fix:`, `docs:`, `refactor:`, `test:`, `chore:`.
- Não faça commit, push ou PR sem autorização.
- Atualize `AGENTS.md`, `README.md` e, em toda alteração de código, ao menos um documento de `docs/`
  na mesma alteração (seção 7.6), preservando registros históricos.
- Se alterar comportamento documentado em `docs/`, registre a data e a decisão; não reescreva o histórico
  como se ele nunca tivesse existido.

---

## 9. Perfis de atuação

| Perfil | Pode atuar em | Limites |
|---|---|---|
| **Front-end** | `frontend/pages/`, `frontend/components/`, `css/`, `js/`, `assets/` | Não escreve SQL nem regra de negócio; usa models/controllers existentes; preserva Figma e ganchos |
| **Back-end** | `backend/controllers/`, `models/`, `services/` | Não altera layout sem necessidade; mantém PDO, validação, CSRF e sessão |
| **Banco de dados** | `backend/database/`, migrations | Só com autorização; backup, transação e migração reversível; nunca em dados reais sem permissão |
| **Documentação** | `README.md`, `docs/`, `AGENTS.md` | Preserva registros históricos; não decide regra de negócio; atualiza com data |
| **Revisão** | Leitura de diff e testes | Não edita sem pedido; aponta riscos, segurança, regressões e testes faltantes |
| **Full-stack** | Qualquer área | Respeita todos os limites acima e pede autorização quando cruzar uma fronteira sensível |

Subagentes herdam estas regras. Quem delegar deve passar o contexto necessário e deixar claro o escopo,
os arquivos permitidos e o que **não** pode ser alterado.

---

## 10. Fluxos críticos para testar

| Fluxo | Caminho principal | O que verificar |
|---|---|---|
| Site público | `index.php`, `portfolio.php` | Links, imagens, planos, localização, responsividade |
| Login/cadastro | `login.php`, `cadastro.php` | Validação, CSRF, erro, sucesso, redirecionamento, sessão |
| Logout | `logout.php`, `sair-da-conta.php` | Sessão encerrada, retorno ao login, navegação |
| Área do cliente | `meuPerfil.php`, `meusAgendamentos.php` | Dados reais, próximo agendamento, histórico, cancelamento de horário futuro, isolamento por cliente, menu, foto, responsividade |
| Agendamento (fluxo alternativo) | `agendamento.php` | Serviço, profissional, data, horário, conflito, gravação e redirecionamento de visitante para `login.php` |
| Agendamento público | `escolha-serviço.php` → `Finalização-de-agendamento.php` | Integração, conflito, gravação e redirecionamento de visitante para `login.php` |
| Loja/carrinho (legado) | `checkout.php` | Redireciona para o início; loja, carrinho e pedidos não fazem parte do schema |
| Painel real | `admin/index.php`, `clientes.php`, `servicos.php`, `acessos_barbeiros.php` | Guarda de admin, CSRF, CRUD, mensagens, upload; acesso de barbeiros indisponível no schema atual |
| Painel antigo | `admin/agendamentos.php`, `admin/profissionais.php` | Apenas se for o escopo; lembrar que não têm guarda |
| Visitante | `visitante-*.php`, `sessao-encerrada.php` | Menu, item ativo, redirecionamentos |

---

## 11. Documentos de referência

| Documento | Quando consultar |
|---|---|
| `README.md` (raiz) | Visão geral, regras de negócio, stack, execução, fluxo de contribuição |
| `docs/README.md` | Índice da documentação e convenções (`D-`, `Q-`, `S-`) |
| `docs/01-arquitetura.md` | Arquitetura, camadas e proposta do núcleo JavaScript |
| `docs/02-inventario-frontend.md` | Inventário das telas, formulários e scripts (contagem histórica) |
| `docs/03-fluxos-de-navegacao.md` | Fluxos público, agendamento, acesso, cliente, visitante e admin |
| `docs/04-dados-por-funcionalidade.md` | Dados que cada tela exibe, envia e precisa guardar |
| `docs/05-integracao-backend.md` | Operações necessárias e convenções de integração |
| `docs/06-interface-e-validacoes.md` | Validações, mensagens, estados de interface e acessibilidade |
| `docs/07-autenticacao-e-sessao.md` | Comportamento de visitante, cliente e administrador |
| `docs/08-pendencias-e-decisoes.md` | Pendências, dúvidas, avisos `S-01` a `S-06` e decisões da equipe |
| `docs/09-testes-de-integracao.md` | Roteiro de testes e registros de regressão |
| `docs/10-conversao-para-php.md` | Histórico da conversão de `.html` para `.php` |
| `docs/11-execucao-no-xampp.md` | Configuração histórica do XAMPP (conferir contra o ambiente atual) |
| `docs/12-plano-implementacao-frontend.md` | Plano do front-end, componentes e fases |

---

## 12. Critério de conclusão (Definition of Done)

Uma alteração **de código** só está concluída quando:

- [ ] o escopo foi entendido e nenhuma decisão de negócio foi tomada sem autorização;
- [ ] os arquivos alterados fazem sentido e não incluem mudanças não relacionadas;
- [ ] `php -l` passa nos arquivos PHP alterados;
- [ ] a página/fluxo foi carregada por HTTP com Apache e MySQL ativos;
- [ ] não há warnings/erros novos do PHP nem erros novos no console;
- [ ] o fluxo principal e pelo menos um cenário de erro foram testados;
- [ ] CSRF, escaping, prepared statements e sessão foram preservados;
- [ ] o visual continua fiel ao Figma e responsivo nas larguras combinadas;
- [ ] nenhum segredo, log, upload de teste ou arquivo temporário entrou no diff;
- [ ] `AGENTS.md` e `README.md` foram revisados e atualizados para refletir a mudança (seção 7.6);
- [ ] `docs/` foi atualizado na mesma tarefa — obrigatório em toda alteração de código (seção 7.6);
- [ ] o relatório final lista arquivos, mudanças, testes, resultados e pendências.

Para mudanças **apenas de documentação**, valem os itens de escopo, diff limpo, documentação coerente e
relatório final; os testes de PHP/HTTP só se aplicam se houver código envolvido.

---

**Dúvida? Pergunte antes de mudar.** Este projeto tem decisões pendentes e documentação histórica; agir
por suposição é mais arriscado do que pedir uma confirmação rápida.

## 13. Artefatos da Entrega Final (PRD, TECH e TASKS)

Os artefatos completos ficam em `docs/entrega-final/` e devem acompanhar o código atual:

- **PRD:** público, problema, objetivos, escopo, métricas de ensaio e limites em `docs/entrega-final/PRD.md`.
- **TECH:** stack, arquitetura, schema ativo, segurança observada e execução local em `docs/entrega-final/TECH.md`.
- **TASKS:** checklist de materiais e evidências a confirmar em `docs/entrega-final/TASKS.md`.

O cronograma da pasta é uma proposta; não representa datas, notas ou contribuições históricas. O dump SQL
entregue é somente de estrutura e não contém dados pessoais. Não declare como concluídas as evidências
externas ou demonstrações ainda não verificadas.
