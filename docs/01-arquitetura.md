# 01 — Arquitetura

## 1. Visão geral

O Front-end é um site de várias páginas (MPA): cada tela é um arquivo `.php` em `frontend/pages/`
(convertidas de `.html` em 19/11/2026, sem mudança de conteúdo), com CSS e JavaScript nativos, sem
framework e sem etapa de build. As telas seguem o Figma do projeto.

```
Navegador
  └─ páginas PHP (frontend/pages/)
       ├─ CSS (frontend/css/)
       └─ JavaScript (frontend/js/)
            ├─ navegacao.js  estado de demonstração, proteção de páginas e navbars
            ├─ animacoes.js  animações de entrada e transição entre páginas
            ├─ main.js       login/cadastro demonstrativos e avisos da área do cliente
            ├─ conta.js      gaveta do menu, diálogos e avisos (área de visitante e admin)
            ├─ admin.js      validação do login e filtros do painel
            └─ site.js       filtros do portfólio
Servidor (a definir)
  └─ processamento, banco de dados, autenticação e regras de negócio
```

- **NECESSÁRIO:** manter a arquitetura de várias páginas.
- **DESCARTADO (decisão da equipe):** transformar o projeto em SPA.
- **NECESSÁRIO:** não adicionar frameworks, bibliotecas ou etapa de build sem justificativa e aprovação
  da equipe. Eles não estão descartados; apenas não são adotados sem essa avaliação.
- **NECESSÁRIO (executado):** as páginas de `frontend/pages/` foram convertidas para `.php` em 19/11/2026
  (E-05) e o projeto é executado pelo XAMPP em `http://localhost:8081/` (E-06); ver
  `10-conversao-para-php.md` e `11-execucao-no-xampp.md`.

### 1.1 Direção arquitetural do Front-end (decisão E-07)

- **NECESSÁRIO (decidido; páginas já convertidas; cinco componentes implementados em 20/11/2026):** PHP
  tradicional, **sem framework**, com páginas independentes. Componentes compartilhados (cabeçalho, navegação, rodapé, elementos visuais) são
  incluídos com `include` ou `require`, **somente onde houver repetição comprovada**. Nenhum componente
  é criado com antecedência.
- HTML/PHP de apresentação, CSS e JavaScript continuam em arquivos separados. Scripts continuam `.js` em
  `frontend/js/`, estilos continuam `.css` em `frontend/css/` e imagens continuam em `frontend/assets/`.
- O PHP do Front-end é **só de apresentação**: inclui componentes e repete marcação. Não acessa banco,
  sessão, autenticação nem regras de negócio, que são responsabilidade do Back-end.
- **Continua pendente:** a forma de integração (`Q-01`, seção 3), a organização das pastas no servidor
  (`Q-16`) e quem mantém os componentes que dependem de dados do servidor (`Q-17`).
- Levantamento dos componentes, fases e riscos: `12-plano-implementacao-frontend.md`.

```
Página .php (frontend/pages/)
  ├─ require de componentes de apresentação (somente blocos repetidos)   ← PHP do Front-end
  ├─ CSS (frontend/css/*.css)
  └─ JavaScript (frontend/js/*.js)                                       ← comportamento no navegador
Servidor do Back-end (a definir)                                         ← dados, sessão, regras
```

## 2. Tecnologias em uso

| Tecnologia | Uso | Observação |
|---|---|---|
| HTML, CSS, JavaScript (ES2020) | Toda a interface | Scripts clássicos, sem módulos |
| Motion 12.23.24 | Animações de entrada | Carregada por CDN (jsDelivr) com verificação de integridade (SRI) |
| View Transition API | Transição entre páginas | Nativa do navegador; pela implementação, sem suporte a navegação segue normal. Testada apenas no Edge; demais navegadores não verificados (`09-testes-de-integracao.md`, seção 1.1) |
| Google Fonts | Kadwa, Instrument Sans, Inter | Carregadas por CDN |
| Bootstrap 5.3.3 | Apenas `frontend/template_inicial.php` e `frontend/legacy/login.php` | Arquivos-modelo; não usado pelas telas reais |
| Apache + PHP (XAMPP) | Execução das páginas `.php` (desde 19/11/2026); componentes de apresentação por `include`/`require` (cinco, em `frontend/components/`, desde 20/11/2026) | E-06 aplicada e testada (`Q-16` concluída); E-07 em execução; ver `11-execucao-no-xampp.md` e `12-plano-implementacao-frontend.md` |

O README do projeto indica PHP e MySQL para o servidor, e a equipe decidiu executar o projeto pelo
XAMPP. A arquitetura do Back-end (organização, operações, formato dos dados, autenticação) ainda não foi
definida pelo responsável, e este documento não a presume. O XAMPP é o **ambiente de execução local**:
a E-06 define a configuração local do Front-end (VirtualHost em `http://localhost:8081/`, raiz pública
`frontend/pages/`; ver `11-execucao-no-xampp.md`, seção 1), mas não a arquitetura do Back-end nem como
os arquivos dele serão expostos no futuro (`Q-01`). A configuração foi aplicada e testada (`Q-16`,
concluída em 19/11/2026).

## 3. Formas possíveis de integração (PENDENTE — decisão com o Back-end)

| | Opção A — o servidor devolve dados ao JavaScript | Opção B — o servidor monta as páginas |
|---|---|---|
| Como funciona | As páginas continuam estáticas; o JavaScript pede dados e envia formulários | As páginas passam a ser geradas no servidor, já com os dados |
| Impacto no Front-end | Escrever apenas a camada de acesso ao servidor | Marcar no HTML onde entram os dados e definir o envio dos formulários |
| Sessão | Consultada pelo JavaScript | Conhecida pelo servidor ao montar a página |

A arquitetura proposta abaixo funciona com as duas opções. Ver `Q-01` em `08-pendencias-e-decisoes.md`.

A conversão das páginas para `.php` (E-05) permite as duas opções, mas **não escolhe nenhuma delas**:
uma página `.php` pode tanto receber os dados já montados pelo servidor quanto buscá-los pelo JavaScript.

## 4. Núcleo JavaScript `window.Estilo` (PROPOSTO)

> Proposta de organização. **Nenhum destes arquivos existe ainda.** A implementação depende de aprovação.

**Natureza desta proposta:**

- É uma **sugestão de organização, não uma implementação obrigatória**. Os nomes de arquivos, pastas e
  objetos abaixo são ilustrativos e podem mudar.
- **Não é necessário criar antecipadamente** todos os arquivos e camadas descritos. Cada módulo só deve
  ser criado quando uma tela real precisar dele; peças que nenhuma tela usa não devem existir.
- **Evitar abstrações desnecessárias:** se uma tela resolve o problema com um script simples, não é
  preciso passar por várias camadas. Uma camada nova precisa ser justificada por uso real (por exemplo,
  a mesma lógica repetida em mais de uma tela).
- **Relação com os componentes PHP (E-07):** os componentes PHP reúnem **marcação** repetida; esta
  proposta trata do **comportamento** e do acesso a dados no navegador. Uma não substitui a outra.
- **Separação preservada:** o HTML (e, após a conversão, o PHP de apresentação) define a estrutura e o
  conteúdo; o CSS define a aparência; o JavaScript define o comportamento. A proposta não move
  aparência para o JavaScript nem lógica de servidor para o Front-end.
- **Sem SPA, sem frameworks e sem novas dependências:** a proposta mantém a arquitetura de várias
  páginas e usa apenas JavaScript nativo. Qualquer dependência nova continua exigindo aprovação (seção 1).
- **A integração com o Back-end não é decidida aqui:** a fonte "servidor" e o formato dos dados dependem
  de decisões conjuntas com o responsável pelo Back-end (`Q-01`).

### 4.1 Objetivo

Separar a interface do acesso aos dados, para que as telas não dependam de onde os dados vêm.
Hoje os dados fictícios estão fixos no HTML e se contradizem entre páginas (ver `D-01` a `D-10`).

### 4.2 Princípios

- **Scripts clássicos** com um único objeto global, `window.Estilo`, no mesmo estilo do
  `frontend/js/navegacao.js` (que já expõe `SessaoDemo` e `EstiloNavegacao`).
  ES modules foram considerados e não recomendados agora: mudariam o carregamento de todas as
  páginas e não funcionam ao abrir os arquivos diretamente (`file://`).
- **O HTML continua sendo a fonte da aparência.** Listas dinâmicas usam `<template>` no próprio HTML.
- **Adoção gradual:** as telas passam a usar o núcleo uma de cada vez; as demais continuam como estão.
- **Simplicidade:** só criar uma peça quando houver uma tela que precise dela.

### 4.3 Peças do núcleo

Na tabela, "necessária" indica que a peça **resolve um problema já identificado** (por exemplo, dados
duplicados ou `alert()` espalhados) quando as telas forem migradas — não que deva ser criada agora nem
que tenha sido aprovada. Todas continuam **PROPOSTAS**.

| Peça | Responsabilidade | Classificação |
|---|---|---|
| `frontend/js/dados/demo.js` → `Estilo.dadosDemo` | Reunir em um só lugar os dados fictícios hoje espalhados pelo HTML | **PROPOSTO — necessária** para eliminar dados duplicados |
| `frontend/js/nucleo/fonte.js` → `Estilo.fonte` | Executar operações pelo nome e devolver um resultado padronizado; nesta fase, só a fonte "demo" | **PROPOSTO — necessária** para separar interface e dados |
| `frontend/js/nucleo/erros.js` + `mensagens.js` → `Estilo.erros`, `Estilo.mensagens` | Tipos de erro padronizados e textos da interface | **PROPOSTO — necessária** |
| `frontend/js/nucleo/validacao.js` → `Estilo.validacao` | Regras de validação reutilizáveis, lidas de atributos do HTML | **PROPOSTO — necessária** |
| `frontend/js/nucleo/formularios.js` → `Estilo.formularios` | Envio padronizado: validar, mostrar carregamento, chamar a operação, exibir a resposta | **PROPOSTO — necessária** |
| `frontend/js/nucleo/avisos.js` → `Estilo.avisos` | Aviso flutuante (hoje dentro de `conta.js`) no lugar dos `alert()` | **PROPOSTO — necessária** |
| `frontend/js/nucleo/estados.js` → `Estilo.estados` | Estados carregando, vazio, erro e pronto em um contêiner | **OPCIONAL** — só quando houver dados assíncronos de verdade |
| `frontend/js/nucleo/configuracao.js` → `Estilo.config` | Fonte ativa, atraso e erros simulados | **OPCIONAL** — pode começar como constantes dentro de `fonte.js` |
| `frontend/js/servicos/*.js` → `Estilo.servicos` | Nomear operações por domínio (conta, agendamento etc.) | **OPCIONAL** — só se várias telas usarem as mesmas operações |
| `frontend/js/paginas/*.js` | Controlador de cada tela interativa | **OPCIONAL** — criado tela a tela, quando a tela migrar |
| Fonte "servidor" | Acesso real ao Back-end | **PENDENTE** — depende de `Q-01` |

### 4.4 Fluxo entre as camadas

```
HTML (Figma) ── eventos ──► controlador da tela
                                 │
               avisos / estados / validação
                                 │
                        Estilo.fonte.executar('nome.da.operacao', entrada)
                                 │
                  ┌──────────────┴──────────────┐
            fonte "demo"                  fonte "servidor" (futura)
       (Estilo.dadosDemo)            (definida após a decisão Q-01)
```

### 4.5 Resultado padronizado (ilustrativo)

Toda operação devolve o mesmo formato, qualquer que seja a fonte. É um formato **interno** do
Front-end e não define o que o servidor deve responder.

```js
{ ok: true,  dados: { /* ... */ } }
{ ok: false, erro: { tipo: 'dados_invalidos', mensagem: 'Confira os campos destacados.', campos: { email: 'Informe um e-mail válido.' } } }
```

### 4.6 Dados simulados e divergências

Ao centralizar os dados em `Estilo.dadosDemo`, os conjuntos com divergência (`D-01` a `D-10`)
**não terão um valor escolhido pelo Front-end**: ficam marcados como pendentes, e cada tela continua
mostrando o que mostra hoje até a equipe decidir.

### 4.7 Limitações do `sessionStorage` no agendamento

O agendamento tem cinco telas (serviço → profissional → data → horário → confirmação). Hoje nenhuma
escolha é guardada. A proposta é manter um **rascunho** da escolha no `sessionStorage` do navegador,
como estado de interface. Limitações:

| Limitação | Consequência na interface |
|---|---|
| Vale apenas para a aba atual | Abrir o agendamento em outra aba começa do zero |
| É apagado ao fechar a aba | Fechar a aba descarta as escolhas |
| Pode estar indisponível (modo privado restrito, armazenamento bloqueado) | A interface precisa funcionar sem ele e pedir as escolhas de novo |
| Pode ser editado pelo próprio usuário (DevTools) | Os dados precisam ser revalidados antes de qualquer envio; nunca são confiáveis |
| Não reserva horário | Um horário pode deixar de estar disponível entre a escolha e a confirmação |
| Não é persistência | Nada é gravado; o agendamento real depende do Back-end |
| Pode ficar desatualizado | Ao reabrir uma etapa, conferir se o rascunho ainda é válido (serviço existe, data não passou) |
| Volta/avança do navegador | As telas precisam ler o rascunho ao abrir, e não só ao clicar em "Próximo" |
| Dados pessoais | Guardar apenas identificadores das escolhas; nenhum dado pessoal ou de pagamento |

Classificação: **PROPOSTO**. A forma definitiva de guardar um agendamento é responsabilidade do Back-end.

### 4.8 Sessão

O estado visitante × cliente está centralizado em `frontend/js/navegacao.js`, que expõe
`SessaoDemo.logado`, `SessaoDemo.entrar()` e `SessaoDemo.sair()`. A proposta é **manter essa interface**
e trocar apenas a origem do estado quando houver autenticação real (ver `07-autenticacao-e-sessao.md`).

## 5. Limites desta arquitetura

- Não implementa Back-end, banco de dados, autenticação real nem regras de negócio.
- Não altera arquivos PHP, credenciais ou o Figma.
- Não remove páginas nem funcionalidades existentes.
