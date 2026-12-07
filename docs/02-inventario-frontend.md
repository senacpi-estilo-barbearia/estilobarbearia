# 02 — Inventário do Front-end

> **Atualização de 06/12/2026:** `admin/acessos_barbeiros.php` informa que depende de `profissional_usuarios`, ausente do banco atual. O link administrativo está desativado; a rota antiga redireciona ao login. Os itens Pedidos, Produtos e Portfólio foram removidos das barras laterais administrativas.

Levantamento feito por leitura do código. Contagem conferida pelos arquivos do projeto.

## 1. Páginas (33 arquivos `.php`, convertidos de `.html` em 19/11/2026)

| Categoria | Quantidade |
|---|---|
| Públicas | 9 |
| Exclusivas do cliente | 11 |
| Exclusivas do visitante | 9 |
| Administrativas | 4 |
| **Total** | **33** |

Distribuição física: **30 páginas em `frontend/pages/`** (incluindo `anallise.php`) e **3 em
`frontend/pages/admin/`**. A classificação por categoria acima descreve o acesso, não a pasta (ver a
observação sobre `anallise.php` na seção 1.4).

O antigo arquivo PHP de placeholder que existia em `frontend/pages/login.php` foi movido, sem alteração,
para `frontend/legacy/login.php` (fora da raiz pública). Ele **não é contado** entre as 33 páginas nem é
uma tela do projeto (ver seção 6). O `frontend/pages/login.php` atual é a tela de login do cliente.

> **Conversão executada em 19/11/2026 (E-05):** as 33 páginas passaram de `.html` para `.php`, com os
> nomes atuais preservados (inclusive acentos e `anallise`) e o conteúdo inalterado, salvo a troca de
> extensão nas referências. A correspondência dos nomes está em `10-conversao-para-php.md`, seção 2.

O acesso às 33 páginas é controlado apenas no navegador por `frontend/js/navegacao.js` (listas
`SOMENTE_CLIENTE` e `SOMENTE_VISITANTE`). Só as páginas da seção 1.5 têm proteção no servidor.

### 1.1 Públicas (9)

| # | Arquivo | Função |
|---|---|---|
| 1 | `frontend/pages/index.php` | Página inicial: serviços, como funciona, planos, barbeiros e localização |
| 2 | `frontend/pages/portfolio.php` | Galeria de trabalhos com filtros (galeria ainda vazia) |
| 3 | `frontend/pages/login.php` | Login demonstrativo do cliente |
| 4 | `frontend/pages/cadastro.php` | Cadastro demonstrativo do cliente |
| 5 | `frontend/pages/escolha-serviço.php` | Agendamento — etapa 1: serviço |
| 6 | `frontend/pages/escolha-profissional.php` | Agendamento — etapa 2: profissional |
| 7 | `frontend/pages/escolha-data.php` | Agendamento — etapa 3: data |
| 8 | `frontend/pages/escolha-horario.php` | Agendamento — etapa 4: horário |
| 9 | `frontend/pages/Finalização-de-agendamento.php` | Agendamento — confirmação |

### 1.2 Exclusivas do cliente (11) — visitante é levado a `login.php?destino=<página>`

| # | Arquivo | Função |
|---|---|---|
| 10 | `frontend/pages/inicio-logado.php` | Início do cliente: pontos, recompensas e cortes do mês |
| 11 | `frontend/pages/pontuacao.php` | Pontuação e ranking |
| 12 | `frontend/pages/meu-plano.php` | Plano atual e opções de upgrade |
| 13 | `frontend/pages/rotine.php` | Minha rotina (painel da conta) |
| 14 | `frontend/pages/meuPerfil.php` | Meu perfil |
| 15 | `frontend/pages/meusAgendamentos.php` | Meus agendamentos |
| 16 | `frontend/pages/notificacao.php` | Preferências de notificação |
| 17 | `frontend/pages/seguranca.php` | Alteração de senha e sessões |
| 18 | `frontend/pages/privacidadeConta.php` | Privacidade e conta |
| 19 | `frontend/pages/privacidadeContaConfirmar.php` | Privacidade e conta — confirmação |
| 20 | `frontend/pages/sair-da-conta.php` | Confirmação de saída |

> **Atualização de 06/12/2026:** `admin/acessos_barbeiros.php` informa que depende de `profissional_usuarios`, ausente do banco atual. O link administrativo está desativado; a rota antiga redireciona ao login.
> contagens e as tabelas desta seção registram o inventário de 19/11/2026.
>
> **Atualização de 06/12/2026:** `admin/acessos_barbeiros.php` informa que depende de `profissional_usuarios`, ausente do banco atual. O link administrativo está desativado; a rota antiga redireciona ao login.
> `visitante-seguranca.php` e `visitante-privacidade.php` também foram excluídas; `visitante-enderecos.php`
> e `visitante-alterar-foto.php` já não existiam. O menu da conta e o menu de visitante ficaram com dois
> itens: Meu perfil e Meus agendamentos.
>
> **Atualização de 06/12/2026:** `admin/acessos_barbeiros.php` informa que depende de `profissional_usuarios`, ausente do banco atual. O link administrativo está desativado; a rota antiga redireciona ao login.
> `meusAgendamentos.php` passou a listar próximos horários e histórico a partir do model `Agendamento`.
> As duas telas exigem sessão de cliente e não usam mais dados fixos.
>
> **Atualização de 06/12/2026:** `admin/acessos_barbeiros.php` informa que depende de `profissional_usuarios`, ausente do banco atual. O link administrativo está desativado; a rota antiga redireciona ao login.
> no card “Próximo agendamento” e na tabela “Outros agendamentos futuros”. O botão de lixeira cancela o
> agendamento confirmado e futuro depois de uma confirmação do navegador. `frontend/js/main.js` passou a
> tratar `form[data-confirmar]`; `frontend/css/meusAgendamentos.css` ganhou `.btn-cancelar`,
> `.alert-sucesso` e a coluna “AÇÕES” da tabela de futuros.

### 1.3 Exclusivas do visitante (9) — cliente é levado à versão da conta

| # | Arquivo | Cliente é levado a |
|---|---|---|
| 21 | `frontend/pages/visitante-minha-rotina.php` | `frontend/pages/meuPerfil.php` |
| 22 | `frontend/pages/visitante-meu-perfil.php` | `frontend/pages/meuPerfil.php` |
| 23 | `frontend/pages/visitante-alterar-foto.php` | `frontend/pages/meuPerfil.php` |
| 24 | `frontend/pages/visitante-meus-agendamentos.php` | `frontend/pages/meusAgendamentos.php` |
| 25 | `frontend/pages/visitante-enderecos.php` | `frontend/pages/meuPerfil.php` |
| 26 | `frontend/pages/visitante-seguranca.php` | `frontend/pages/seguranca.php` |
| 27 | `frontend/pages/visitante-notificacoes.php` | `frontend/pages/meuPerfil.php` |
| 28 | `frontend/pages/visitante-privacidade.php` | `frontend/pages/privacidadeConta.php` |
| 29 | `frontend/pages/sessao-encerrada.php` | `frontend/pages/inicio-logado.php` |

### 1.4 Administrativas (4) — sem nenhuma proteção

| # | Arquivo | Função |
|---|---|---|
| 30 | `frontend/pages/admin/login.php` | Login demonstrativo do painel |
| 31 | `frontend/pages/admin/agendamentos.php` | Agendamentos do dia, indicadores e filtros |
| 32 | `frontend/pages/admin/profissionais.php` | Equipe e status dos profissionais |
| 33 | `frontend/pages/anallise.php` | Analytics (sem link de entrada; usa a navbar antiga de cliente) |

**Divergência em `frontend/pages/anallise.php`** (auditoria da Fase 1). Três aspectos diferentes, que
não devem ser confundidos:

| Aspecto | Situação |
|---|---|
| Localização física | Fica em `frontend/pages/`, **não** em `frontend/pages/admin/` |
| Comportamento atual da navegação | `frontend/js/navegacao.js` a trata como **página pública**: não está em `SOMENTE_CLIENTE` nem em `SOMENTE_VISITANTE`, e o contexto administrativo só vale para caminhos com `/admin/`. A navbar fixa da página mistura links públicos e de cliente: "Pontuação" leva o visitante ao login, e "Resgatar" não tem destino (`href="#"`) |
| Classificação documentada | Esta documentação a lista entre as **administrativas**, pelo conteúdo (analytics) |

A finalidade, as permissões e a localização definitivas da página **não foram decididas** (`Q-10`).
Esta divergência não autoriza mover, renomear ou alterar a navegação da página.

### 1.5 Páginas com sessão real, vindas da `main` (PRs #18 e #19) — 27/11/2026

Estas 7 páginas **não fazem parte das 33**. Foram criadas por outra pessoa, em PHP com acesso ao banco, e
entraram na branch pelo merge de 27/11/2026. O Front-end apenas trocou os links `../index.html` por
`../index.php`. Não usam `navegacao.js`, `animacoes.js` nem os componentes compartilhados, e carregam
`frontend/css/admin.css` (o do PR #18; o do painel demonstrativo agora é `admin-painel.css`).

| Arquivo | Função | Acesso |
|---|---|---|
| `frontend/pages/logout.php` | Encerra a sessão PHP e volta ao `login.php` | Qualquer |
| `frontend/pages/admin/index.php` | Painel inicial do administrador | Administrador (sessão) |
| `frontend/pages/admin/meuPerfil.php` | Perfil do administrador | Administrador (sessão) |
| `frontend/pages/admin/clientes.php` | Lista de clientes, com busca | Administrador (sessão) |
| `frontend/pages/admin/cliente.php` | Detalhe do cliente | Administrador (sessão) |
| `frontend/pages/admin/editar_cliente.php` | Edição do cliente (POST, CSRF) | Administrador (sessão) |
| `frontend/pages/admin/excluir_cliente.php` | Exclusão do cliente (POST, CSRF); sem tela | Administrador (sessão) |

Observações: `clientes.php` tem um link para `cards.php`, que **não existe** na `main`; e todas essas
páginas, mais `login.php`, `cadastro.php` e `meuPerfil.php`, dependem do MySQL: com o banco desligado, a
página mostra apenas a mensagem de erro de conexão (comportamento do Back-end, `Q-18`).

## 2. Formulários e campos

| Tela | Estrutura | Campos (`name` ou `id`) | Situação atual |
|---|---|---|---|
| `frontend/pages/login.php` | `<form class="login-form" method="POST" action="login.php">` | `csrf_token` (hidden), `email` (email, required), `senha` (password, required), `remember` (checkbox, **ignorado pelo servidor**) | **Login real** (`AuthController`): erro na própria página; cliente vai para `meuPerfil.php` e administrador para `admin/index.php` |
| `frontend/pages/cadastro.php` | `<form class="register-form">` | `name` (text), `phone` (tel), `birth` (date), `email` (email), `password` (password); avatar por botões | **Nenhum campo obrigatório no HTML**; o envio passa mesmo vazio |
| `frontend/pages/meuPerfil.php` | `<form class="personal-card" method="POST" action="meuPerfil.php">` | `csrf_token`, `nome_completo`, `nome_usuario`, `email`, `telefone`, `data_nascimento` (date); "Trocar foto" desativado | **Perfil real**: exige cliente logado e grava no banco |
| `frontend/pages/seguranca.php` | sem `<form>` | `current-password`, `new-password`, `confirm-password` | Botão exibe `alert` com mensagem de preferências (texto inadequado) |
| `frontend/pages/notificacao.php` | sem `<form>` | 6 interruptores sem `name` | `alert` de demonstração |
| `frontend/pages/privacidadeConta.php` e `frontend/pages/privacidadeContaConfirmar.php` | sem `<form>` | 4 interruptores sem `name`; botões "solicitar dados" e "excluir conta" | `alert` de demonstração |
| `frontend/pages/admin/login.php` | `<form id="form-login-admin">` sem `method` | `email` (required), `senha` (required, minlength 6), `manter` | Validação em `frontend/js/admin.js` e redirecionamento |
| `frontend/pages/admin/agendamentos.php` | sem `<form>` | busca, profissional (select), navegação de data, abas de status | Filtro local sobre 6 linhas fixas |
| `frontend/pages/admin/profissionais.php` | sem `<form>` | busca, status (select) | Filtro local sobre 4 cartões fixos |
| Agendamento (4 telas) | sem `<form>` | cartões de serviço e profissional, 31 dias, 15 horários | **Nenhuma seleção funciona nem é guardada** |

## 3. Funcionalidades demonstrativas

| Funcionalidade | Onde | Como funciona hoje |
|---|---|---|
| Login, cadastro e sessão do cliente | site e área do cliente | `frontend/js/navegacao.js` grava um marcador no `localStorage` |
| Login do painel | `frontend/pages/admin/login.php` | `frontend/js/admin.js` valida o formato e redireciona |
| Ações da área do cliente | salvar, cancelar, detalhes, reagendar, resgatar recompensa | `alert()` em `frontend/js/main.js` |
| Avisos visuais | painel (18) | atributo `data-aviso` tratado por `frontend/js/conta.js` |
| Agendamento | 5 telas | Navegação fixa; a confirmação mostra sempre o mesmo resumo |
| Filtros | painel e portfólio | Locais, sobre o HTML fixo |
| Paginação, novo agendamento (painel), upgrade de plano, ranking, recompensas, foto de perfil | várias | Sem ação ou com aviso |
| Links sem destino | "Esqueceu a senha?", Termos de Uso e Política de Privacidade (cadastro), "Resgatar" (`frontend/pages/anallise.php`), Instagram e Facebook | `href="#"` ou elemento sem link. Destinos pendentes (`Q-12`; "Resgatar" de `anallise` também depende de `Q-10`) |

## 4. Dados fictícios fixos

- **No HTML:** serviços, preços, durações, planos, horários de funcionamento, datas e horários de
  agendamento, profissionais, clientes do painel, ranking e pontuação. Há contradições entre telas
  (ver `D-01` a `D-10` em `08-pendencias-e-decisoes.md`).
- **Em `frontend/js/navegacao.js`:** cliente de demonstração (nome, pontos, nível e avatar).
- **Em `frontend/js/admin.js`:** data base da agenda (28/08/2026) e total de agendamentos lido do HTML.
- **Imagens de exemplo externas (`placehold.co`):** 12 imagens em 6 páginas, carregadas de um serviço
  externo e não de `frontend/assets/`:

  | Página | Imagens |
  |---|---|
  | `frontend/pages/escolha-serviço.php` | 1 |
  | `frontend/pages/escolha-profissional.php` | 5 |
  | `frontend/pages/escolha-data.php` | 1 |
  | `frontend/pages/escolha-horario.php` | 1 |
  | `frontend/pages/pontuacao.php` | 1 |
  | `frontend/pages/rotine.php` | 3 (quadros "146 × 150") |

  Dependem de conexão com a internet: sem ela, ou se o serviço estiver indisponível, podem não aparecer.
  Manter, substituir por imagens definitivas ou trocar por recursos locais é uma **decisão pendente**
  (`08-pendencias-e-decisoes.md`, seção 4). Nenhuma imagem foi substituída.

## 5. Scripts e dependências

| Arquivo | Carregado em | Responsabilidade |
|---|---|---|
| `frontend/js/navegacao.js` | 30 páginas (todas fora de `frontend/pages/admin/`) | Estado de demonstração, proteção de páginas, navbars e menu da conta |
| `frontend/js/animacoes.js` | 33 páginas | Animações de entrada e transição entre páginas |
| `frontend/js/main.js` | login, cadastro, início do cliente e 7 páginas da conta | Login/cadastro demonstrativos e avisos |
| `frontend/js/conta.js` | área de visitante, saída e painel | Gaveta do menu, diálogos e avisos |
| `frontend/js/admin.js` | 3 páginas do painel | Validação e filtros |
| `frontend/js/site.js` | início, portfólio e início do cliente | Filtros do portfólio |
| Motion 12.23.24 (CDN) | 33 páginas | Animações; sem internet, as animações de entrada não rodam |
| Google Fonts (CDN) | 31 páginas | Tipografia |
| Bootstrap 5.3.3 (CDN) | apenas arquivos-modelo PHP | Não usado pelas telas |
| Imagens de `placehold.co` | 6 páginas (seção 4) | Imagens de exemplo; exigem internet |

Recursos aparentemente não utilizados (nenhum uso encontrado em HTML, CSS ou JavaScript; **não foram
excluídos**):

- `frontend/css/style.css` — nenhuma página o carrega.
- `frontend/assets/icons/menu.png` — nenhuma referência encontrada.

`frontend/components/` contém, desde 20/11/2026, cinco componentes PHP compartilhados, incluídos por
`require` em 14 páginas: `menu-visitante.php` (8 páginas `visitante-*` e `sessao-encerrada`),
`menu-admin.php` e `rodape-admin.php` (`admin/agendamentos` e `admin/profissionais`), `rodape-site.php`
(`index`, `portfolio` e `inicio-logado`) e `secao-localizacao.php` (`index` e `inicio-logado`). A
implementação foi validada e está documentada em `12-plano-implementacao-frontend.md` (Fase 3b) e
`09-testes-de-integracao.md` (seção 8). Os componentes opcionais `head-recursos.php` e
`whatsapp-flutuante.php` não foram implementados nem autorizados.

## 6. Arquivos PHP existentes (somente descrição; não alterados)

| Arquivo | Responsabilidade | Observações |
|---|---|---|
| `backend/config/connection.database.php` | Conexão PDO com o banco MySQL `estilobarbearia` | Ver aviso `S-01` em `08-pendencias-e-decisoes.md` |
| `backend/controllers/`, `backend/models/`, `backend/services/` | Pastas vazias (`.gitkeep`) | Estrutura prevista no README |
| `frontend/legacy/login.php` | **Placeholder obsoleto** do modelo do curso ("atividade futura: login"); não é a tela de login do projeto | Estava em `frontend/pages/login.php` e foi movido sem alteração em 19/11/2026 (`Q-13`), liberando o nome para a tela real. Aponta para `../index.php` e `../css/styles.css`, que não existem a partir de `legacy/`. Fica fora da raiz pública: não tem endereço HTTP (testado: 404). Seus requisitos de autenticação estão preservados em `07-autenticacao-e-sessao.md`, seção 6. Exclusão definitiva não foi decidida |
| `frontend/template_inicial.php` | Página de teste do ambiente PHP | Mantido sem alteração (`Q-13`). Exibe o texto `git add .` na página (erro de digitação após `?>`). Caminhos locais, relativos a `frontend/`: `css/styles.css` → **não existe** (`frontend/css/styles.css`); `js/main.js` → existe (`frontend/js/main.js`); `pages/login.php` → desde a conversão, aponta para a **tela real** de login do cliente (`10-conversao-para-php.md`, seção 4.1). Pela E-06, o arquivo fica fora da raiz pública e não tem endereço HTTP |

## 7. Observações de organização

- Nomes de arquivos com padrões diferentes (camelCase nas páginas antigas, hífens nas novas) e com
  acentos (`frontend/pages/escolha-serviço.php`, `frontend/pages/Finalização-de-agendamento.php`),
  que podem falhar em alguns servidores. Na conversão para `.php` os nomes foram **mantidos** (`Q-14`,
  19/11/2026); no XAMPP local, as páginas com acento abriram normalmente nos testes.
- `frontend/pages/anallise.php` tem o nome com erro de digitação; o nome também foi mantido na conversão
  (`Q-14`).
- Páginas antigas usam CSS próprio por página; as novas usam CSS compartilhado.
- **Atualizado em 06/12/2026:** a meta description de `frontend/pages/index.php` descreve serviços, profissionais e agendamento; a loja não faz parte do schema atual.
- **Nenhuma das 33 páginas tem favicon.** Adicionar um é uma melhoria pendente de avaliação
  (`08-pendencias-e-decisoes.md`, seção 4); nenhum favicon foi criado.
