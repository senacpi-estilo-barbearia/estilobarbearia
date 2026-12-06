# 09 — Testes de integração

Roteiro de testes do Front-end, antes e depois da integração com o Back-end.
Cada teste deve ser registrado como **executado**, **não executado** ou **não aplicável** — nunca
declarado aprovado sem execução.

## 1. Ambientes

| Ambiente | Uso |
|---|---|
| Servidor local de arquivos estáticos | Testes da interface com dados de demonstração. Usado só enquanto as páginas eram `.html`; desde a conversão de 19/11/2026, os testes são feitos pelo XAMPP |
| XAMPP (Apache + PHP) | Testes em `http://localhost:8081/`, VirtualHost local da E-06 que serve `frontend/pages/` diretamente do repositório (configuração aplicada e testada em 19/11/2026; `Q-16` concluída após a correção do bloqueio de PHP nos recursos — seção 5.1); obrigatório após a conversão para `.php` (roteiro em `11-execucao-no-xampp.md`, seção 6). `localhost:8081` é uma origem própria: o estado de demonstração do navegador começa vazio nesse endereço |
| Back-end de desenvolvimento | Testes de integração, quando existir |

Navegadores a testar: Chrome, Edge, Firefox e Safari, e ao menos um celular real.

### 1.1 Transição entre páginas por navegador

A transição entre páginas usa a View Transition API entre documentos (`@view-transition` em
`frontend/css/animacoes.css`) e eventos de navegação lidos em `frontend/js/animacoes.js`. O suporte a
esses recursos varia entre navegadores e versões; esta documentação **não declara compatibilidade nem
incompatibilidade** de nenhum navegador sem teste registrado.

| Situação | O que se sabe |
|---|---|
| **Previsto pela implementação** | Onde o recurso for suportado, a troca de página é animada. Onde não for, o código prevê que as regras sejam ignoradas e a navegação siga normalmente, sem transição. Com `prefers-reduced-motion`, a transição é desativada |
| **Efetivamente testado** | Microsoft Edge, com Playwright, durante a preparação do PR #17 (seção 5). Os scripts e os resultados detalhados não foram versionados, e a versão do navegador não está registrada |
| **Ainda não verificado** | Chrome, Firefox, Safari (macOS e iOS) e navegadores de celular. Não se sabe se a transição aparece nem se a alternativa sem transição funciona como previsto |
| **Possíveis diferenças** | Navegadores ou versões sem suporte podem exibir a navegação sem animação; o sentido da animação ao voltar no histórico depende de eventos de navegação que também podem não existir em todos os navegadores. A confirmar nos testes |

**PENDENTE:** testar a transição em cada navegador da lista acima e registrar, para cada um, a versão, se
a transição apareceu e se a navegação sem transição funcionou sem erros no console.

## 2. Testes por área

| Área | O que verificar |
|---|---|
| Formulários | campos obrigatórios; formatos; mensagens por campo; foco no primeiro erro; envio duplicado bloqueado; dados preservados após erro |
| Agendamento | escolhas mantidas nas 5 etapas; "Voltar" sem perder dados; voltar/avançar do navegador; rascunho ausente ou inválido; horário indisponível na confirmação; resumo com os dados escolhidos |
| Autenticação | login válido e inválido; `?destino=`; logout; sessão expirada; voltar do navegador após sair; páginas exclusivas; páginas de visitante |
| Permissões | cliente no painel; administrador na área do cliente; profissional (se aplicável — `Q-07`) |
| Erros | cada tipo de `06-interface-e-validacoes.md`, seção 4, com a mensagem e o comportamento esperados |
| Estados | carregando, vazio, erro e pronto nas listas |
| Navegação | links internos sem destino quebrado; navbars iguais por contexto; menus no celular |
| Responsividade | 360, 390, 768, 1024 e 1440 px; sem rolagem lateral |
| Console | sem erros de JavaScript nem recursos não encontrados |
| Visual | comparação com o Figma após cada mudança |
| Acessibilidade | navegação por teclado; mensagens anunciadas; movimento reduzido |

## 3. Testes de compatibilidade com o Back-end

1. Combinar exemplos de respostas para cada operação de `05-integracao-backend.md`, incluindo erros.
2. Executar cada tela com esses exemplos antes da integração real.
3. Na integração, repetir os testes da seção 2 com o servidor.
4. Conferir datas, fusos e valores monetários exibidos.
5. Conferir que nenhuma senha ou credencial aparece na URL, no armazenamento do navegador ou no console.
6. Conferir que arquivos internos e credenciais não podem ser pedidos diretamente pelo navegador
   (`11-execucao-no-xampp.md`, seção 6, teste 14, e seção 7.5; `S-04`).

## 4. Simulação de erros com dados de demonstração (PROPOSTO)

Quando a fonte de dados de demonstração existir (`01-arquitetura.md`, seção 4), ela deve permitir
simular atraso e cada tipo de erro, para testar a interface sem servidor.

## 5. Testes já realizados no protótipo

Durante a preparação do PR #17 foram executados, com Playwright no Microsoft Edge, testes de:
estado visitante × cliente, consistência das navbars, transição entre páginas, links, console,
responsividade, microinterações e menu lateral. Esses scripts ficaram fora do repositório.
Não houve testes registrados em outros navegadores (seção 1.1).
**OPCIONAL:** versionar uma suíte de testes de regressão.

### 5.1 Testes do ambiente local (`Q-16`, 19/11/2026)

Executados por HTTP em `http://localhost:8081/`, depois da aplicação da configuração da E-06. Detalhes e
critérios em `11-execucao-no-xampp.md`, seção 7.

| Grupo | Resultado |
|---|---|
| Testes da aplicação da configuração (64): escutas locais, acesso por IPv4 e IPv6, bloqueio pela rede, cabeçalhos e `TRACE`, compatibilidade com o XAMPP, 45 pedidos de proteção de pastas internas, as 33 páginas, recursos, PHP das páginas, console e logs | **APROVADOS** |
| Atualização de CSS pelo OneDrive (alteração temporária em `frontend/css/site.css`, restaurada com hash idêntico ao original) | **APROVADO** |
| Bloqueio de PHP nas pastas de recursos — primeiro teste (arquivo temporário em `frontend/assets/`, removido após o teste) | **REPROVADO**: o PHP não foi executado, mas o código-fonte foi entregue ao navegador (`S-06`) |
| Bloqueio de PHP nas pastas de recursos — novo teste após a correção (24 testes) | **APROVADOS**: arquivos reais em `frontend/assets/` com `.php`, `.PHP`, `.phtml`, `.PHTML`, `.phps`, `.PHPS`, `.phar` e `.PHAR` → 403; variantes de URL (ponto final, espaço final codificado, maiúsculas mistas, ponto codificado) → 403; `::$DATA` → 404; pedidos representativos em `frontend/css/` e `frontend/js/` → 403; `/login.php` processado normalmente (200, sem código-fonte); página inicial, CSS, JS e imagens legítimos idênticos aos arquivos. Nenhuma resposta entregou o marcador nem o código-fonte |
| Repetição após a correção | **APROVADOS**: os 45 testes de proteção mantiveram os resultados esperados; as 33 páginas e as 466 verificações de links, CSS, JavaScript e imagens passaram novamente |
| Acesso pelo celular na mesma rede (opcional) | **NÃO EXECUTADO** — fora do escopo: o acesso pretendido é exclusivamente local, por `localhost` |

**Limitação:** os testes com arquivos reais foram feitos somente em `frontend/assets/`. Em `frontend/css/` e
`frontend/js/` foram feitos pedidos representativos, **sem criar arquivos reais** nessas pastas
(`11-execucao-no-xampp.md`, seção 7.8).

Ferramentas usadas: `curl` e o Microsoft Edge sem janela, pelo protocolo de depuração, com perfil
temporário e controle negativo para confirmar a captura de erros de console. Os scripts ficaram fora do
repositório. Nenhum arquivo do projeto ficou alterado: os arquivos temporários de teste (o `.php` do
primeiro teste e os 8 arquivos `q16c-*` do novo teste, todos em `frontend/assets/`) foram removidos, o
`frontend/css/site.css` foi restaurado byte a byte e a verificação dos 147 arquivos do projeto fora de
`docs/` não identificou alterações.

## 6. Linha de base do Front-end (19/11/2026)

Registro do funcionamento das 33 páginas **antes** da conversão para `.php`, para comparação nos testes de
regressão (`12-plano-implementacao-frontend.md`, seção 3). Nenhum arquivo do projeto foi alterado para
produzir estas evidências.

### 6.1 Execução

| Item | Registro |
|---|---|
| Datas e horários | 19/11/2026 (horário de Brasília, UTC−3). Capturas: 10:42–11:01, 11:55–11:57 e 14:35–14:40. Testes funcionais: 14:43 |
| Ambiente | Windows 11; XAMPP com Apache 2.4.58 e PHP 8.0.30; VirtualHost local da E-06 |
| Navegador | Microsoft Edge 157.0.4341.60, sem janela, controlado pelo protocolo de depuração, com perfis temporários separados (o perfil habitual do usuário não foi usado) |
| Endereço | `http://localhost:8081/` |
| Larguras | 360, 390, 768, 1024 e 1440 px |
| Tela | Altura de 900 px, escala 1, sem emulação de celular ou toque, barras de rolagem ocultas, cache desativado |
| Preparação de cada página | Espera do carregamento das fontes e das imagens; rolagem completa da página para disparar as animações de entrada; confirmação de que nenhum elemento ficou oculto pelas animações antes de capturar |
| Formato das capturas | **Segmentos do tamanho da tela** (largura × 900 px), na ordem de rolagem (`parte-01.png`, `parte-02.png`…), que juntos cobrem a página inteira. A captura de "página inteira" do navegador foi testada e descartada: ela recalcula as unidades `vh` durante a captura e desloca as seções, sem representar o layout real. Elementos fixos (navbar, botão do WhatsApp) aparecem em cada segmento, como na tela |

### 6.2 Estados

| Estado | Como foi representado |
|---|---|
| Visitante | Chave `estilo-barbearia:sessao-demo` **ausente** no `localStorage` (`frontend/js/navegacao.js`) |
| Cliente | Pelo **login demonstrativo do próprio projeto** (`frontend/pages/login.html`, com dados fictícios), que grava o valor `cliente` nessa chave (`SessaoDemo.entrar()`). Nenhum dado foi enviado a servidor |
| Administrativo | Páginas de `frontend/pages/admin/`, registradas à parte, sem estado de cliente (o painel não usa a sessão demonstrativa) |

Páginas que redirecionam no estado (visitante em página do cliente; cliente em página de visitante) foram
registradas como **redirecionamento**, com o destino, sem captura. Quando a captura do cliente foi
idêntica à do visitante (mesmo conteúdo, verificado por hash), ela não foi gravada de novo e a igualdade foi
registrada.

### 6.3 Inventário capturado

| Estado | Por largura | Observação |
|---|---|---|
| Visitante | 19 capturadas e 11 redirecionadas | Capturadas: as 9 públicas, `anallise` e as 9 de visitante. As 11 do cliente levam a `login.html?destino=<página>` |
| Cliente | 13 capturadas, 8 idênticas ao visitante e 9 redirecionadas | Capturadas: as 11 do cliente, `index` e `portfolio`. Idênticas: `login`, `cadastro`, `anallise`, as 4 telas do agendamento e a confirmação. As 9 de visitante levam à versão da conta |
| Administrativo | 3 capturadas | `admin/login`, `admin/agendamentos`, `admin/profissionais` |

Total: **175 conjuntos de captura** (33 páginas distintas) e **499 arquivos PNG**, além de 40 registros de
igualdade com o visitante e 100 redirecionamentos.

### 6.4 Testes funcionais (B.8 e complementares)

Executados em 1440 px, salvo indicação. "APROVADO" indica que o comportamento observado coincide com o
esperado; "OBSERVADO" registra o estado atual sem expectativa de aprovação.

| ID | Teste | Classificação | Situação | Observado |
|---|---|---|---|---|
| F1 | Agendamento em 5 etapas | demonstrativo | OBSERVADO | Navegação por links funciona; clicar num horário não altera nada; nenhuma escolha é guardada; a confirmação mostra sempre o mesmo resumo |
| F1b | "Voltar" da 1ª etapa por estado | efetivo | APROVADO | Visitante → `index.html`; cliente → `inicio-logado.html` |
| F2 | Login com `?destino=` | demonstrativo | APROVADO | Visitante em página do cliente vai ao login; envio vazio é barrado pelo navegador; envio preenchido volta à página pedida |
| F3 | Destino externo no login | demonstrativo | APROVADO | `?destino=` externo é ignorado: segue para `inicio-logado.html` |
| F4 | Cadastro enviado vazio | incompleto | OBSERVADO | Entra como cliente sem nenhum dado: não há campos obrigatórios |
| F5 | Saída da conta | demonstrativo | APROVADO | Vai a `sessao-encerrada.html`, a chave é removida e as páginas do cliente voltam a exigir login |
| F6 | Página de visitante com cliente | demonstrativo | APROVADO | Cliente é levado à versão da conta |
| F7 | Item ativo dos menus | efetivo | APROVADO | Correto nas 8 páginas da conta e nas 9 de visitante |
| F8 | Navbar por estado | demonstrativo | APROVADO | Navbar de visitante × navbar do cliente com "Rafael Martins" |
| F9 | Gavetas e menu em 360 px | efetivo | APROVADO | Menu de visitante, navbar do site e menu da conta abrem e fecham com Esc |
| F10 | Diálogo de `visitante-privacidade` | efetivo | APROVADO | Abre e fecha com Esc |
| F11 | Login do painel | demonstrativo | APROVADO | Mensagens de campo vazio e inválido; dados válidos abrem o painel (sem autenticação real) |
| F12 | Navegação do painel | efetivo | APROVADO | Agendamentos ⇄ profissionais; "Ver site" aponta para `/index.html` |
| F13 | Filtros do painel | demonstrativo | OBSERVADO | Filtram as 6 linhas e os 4 cartões fixos do HTML; outro dia mostra "nenhum agendamento" |
| F14 | Avisos do painel | demonstrativo | APROVADO | Aviso visual aparece |
| F15 | Ações da conta com `alert()` | incompleto | OBSERVADO | Salvar perfil, cancelar agendamento, alterar senha e resgatar só exibem `alert()`; em `meuPerfil` e `seguranca` a mensagem fala de "preferências" |
| F16 | Âncoras `#planos` e `#recompensas` | efetivo | APROVADO | Destinos existem e a página rola até eles |
| F17 | Filtros do portfólio | efetivo | OBSERVADO | Funcionam; a galeria está vazia |
| F18 | Links que dependem do estado | demonstrativo | APROVADO | "Assinar" do início: `login.html` (visitante) × `meu-plano.html` (cliente) |
| F19 | Entrada pela raiz (`Q-15`) | efetivo | APROVADO | `http://localhost:8081/` abre a página inicial |
| F20 | Seleção de data no agendamento | não implementado | OBSERVADO | 33 botões sem efeito ao clicar |

Total: **15 APROVADO e 6 OBSERVADO** (F1, F4, F13, F15, F17 e F20). Nenhum teste apresentou
comportamento divergente do esperado. Funcionalidades demonstrativas não são autenticação nem integração
real.

A linha de base foi registrada com as páginas ainda em `.html`; os nomes desta seção são os da época. A
correspondência com os nomes `.php` atuais está em `10-conversao-para-php.md`, seção 2.

### 6.5 Console e recursos (nesta execução)

| Verificação | Resultado |
|---|---|
| Erros de JavaScript | 0 |
| Avisos do console | 0 |
| Respostas HTTP com erro nas requisições das páginas | 0 |
| Falhas de carregamento (CSS, JS, imagens, fontes) | 0 |
| Imagens quebradas | 0 |
| Elementos deixados ocultos pelas animações | 0 |
| Log de acesso do Apache nas janelas da execução | 6379 requisições: 6375 com 200 e 4 com 404, todas `/favicon.ico` (pedido automático do navegador; ausência de favicon já registrada) |
| Recursos externos | Carregaram: `cdn.jsdelivr.net` (Motion), `fonts.googleapis.com` e `fonts.gstatic.com` (Google Fonts), `placehold.co` (imagens de exemplo) |
| Fontes carregadas | `login` e `cadastro` não carregam **nenhuma** fonte do projeto; as outras 31 páginas carregam Kadwa e Instrument Sans, e `index` e `portfolio` carregam também Inter |

**Diferença entre larguras:** `admin/agendamentos.html` a 360 px tem conteúdo com 362 px de largura, o que
gera **rolagem lateral de 2 px**. Nas demais páginas e larguras não houve rolagem lateral. A altura das
páginas varia com a largura (ex.: `index`, visitante: 10726 px a 360 e 6431 px a 1440).

### 6.6 Comparação com o levantamento anterior

| Ponto | Levantamento anterior (19/11/2026, só leitura) | Esta execução (navegador real) |
|---|---|---|
| Links e recursos | 420 referências e 11 âncoras válidas por HTTP | Confirmado: nenhuma falha de carregamento |
| Fontes de `login` e `cadastro` | Pela marcação, sem Google Fonts | **Confirmado no navegador**: nenhuma fonte do projeto carregada; capturas mostram a fonte padrão do sistema |
| Console | Último registro (19/11) com 404 de `/favicon.ico` | 0 erros e 0 avisos; os 404 de `/favicon.ico` aparecem no log do Apache |
| Responsividade | Não verificada visualmente | Capturada nas 5 larguras; rolagem lateral de 2 px em `admin/agendamentos` a 360 px (novo) |

### 6.7 Problemas conhecidos preservados (sem correção)

- Fontes ausentes em `login` e `cadastro`.
- Estilos embutidos repetidos (`escolha-profissional` × `escolha-serviço`, `cadastro` × `login` e entre as
  telas do agendamento).
- Fragmentação dos tokens de tema e tons de dourado fora da paleta (`#f8c601`, `#c9a84c`, `#d7b75c`).
- Pontos de quebra inconsistentes (24 larguras diferentes).
- Telas e modais que existem só no Figma.
- Funcionalidades simuladas ou incompletas (F1, F4, F13, F15, F20).
- Imagens externas de `placehold.co`.
- Ausência de favicon.
- Inconsistências já documentadas: `anallise.html` (`Q-10`), placeholder `login.php` (`Q-13`), nomes com
  acento (`Q-14`), dados divergentes (`D-01` a `D-10`), meta description com "produtos".
- Novo nesta execução: rolagem lateral de 2 px em `admin/agendamentos.html` a 360 px.

### 6.8 Limitações e testes não executados

- **Interrupções:** a captura foi interrompida duas vezes porque o computador entrou em modo de espera
  (registro de energia do Windows: 10:53 e 11:57). Foi retomada a partir do ponto exato da interrupção, sem
  sobrescrever evidências; a última parte pediu ao Windows para não suspender durante a execução, sem alterar
  configurações de energia.
- Não foram testados outros navegadores (Chrome, Firefox, Safari) nem celular real; a seção 1.1 continua
  pendente.
- As larguras de celular foram simuladas no navegador de computador, sem emulação de toque.
- Não houve comparação visual com o Figma: o cruzamento com o Figma foi feito só pelos nomes das telas.
- Estados abertos de menus, gavetas e diálogos foram verificados nos testes funcionais, mas não capturados
  em imagem; animações e transições entre páginas não foram gravadas em vídeo.
- A avaliação visual das capturas não foi feita página por página: as capturas são a referência para
  comparação futura.
- No registro técnico (`capturas.json`), o campo `largura` guarda a largura do conteúdo; a largura da tela é
  a da pasta da captura (só difere no caso de rolagem lateral acima). O redirecionamento de
  `sessao-encerrada` (cliente, 1024 px) aparece em duas partes do registro, por causa da interrupção.

### 6.9 Evidências

Pasta externa ao repositório: `<diretório local de evidências>\linha-base-estilobarbearia-2026-11-19\`

| Caminho | Conteúdo |
|---|---|
| `capturas\visitante\<largura>\<página>\parte-NN.png` | Capturas do visitante |
| `capturas\cliente\<largura>\<página>\parte-NN.png` | Capturas do cliente (só as diferentes do visitante) |
| `capturas\administrativo\<largura>\<página>\parte-NN.png` | Capturas do painel |
| `relatorio\resumo.md` | Índice por página, estado e largura, e resumo dos testes funcionais |
| `relatorio\capturas.json`, `capturas-parte2.json`, `capturas-parte3.json` | Registro técnico de cada página: destino, altura, fontes, console, rede e hashes dos segmentos |
| `relatorio\funcionais.json` | Resultado dos 21 testes funcionais |

## 7. Regressão da conversão para `.php` (19/11/2026)

Comparação do projeto depois da conversão das 33 páginas para `.php` (`10-conversao-para-php.md`) com a
linha de base da seção 6, pelo mesmo método, ambiente e navegador (Microsoft Edge 157.0.4341.60).
Capturas: 15:37–16:02; testes funcionais: 16:05.

### 7.1 Verificações estáticas e por HTTP

| Verificação | Resultado |
|---|---|
| Páginas `.php` | 33 existem; nenhuma `.html` restante em `frontend/pages/` |
| Conteúdo | Cada `.php` é idêntico ao `.html` original, salvo a troca de extensão nas referências (200 linhas alteradas nas páginas, 43 em `navegacao.js` e 2 em `main.js`); nenhum outro arquivo do projeto mudou |
| Referências `.html` funcionais restantes | Nenhuma; restam só os 2 exemplos `pagina.html` em comentários |
| Saída pelo Apache | As 33 páginas respondem 200 com saída idêntica ao arquivo |
| Endereços `.html` antigos (30 páginas de `frontend/pages/`) | 404 |
| `frontend/legacy/login.php` | Sem endereço HTTP (404) |
| Links, recursos e âncoras das páginas | 420 referências locais e 11 âncoras, nenhuma quebrada |
| Destinos nos scripts | 24 destinos `.php` distintos, todos existentes; âncoras `index.php#servicos`, `index.php#planos` e `inicio-logado.php#recompensas` existentes |

### 7.2 Capturas comparadas com a linha de base

| Resultado | Combinações (página × estado × largura) |
|---|---|
| Capturas idênticas byte a byte, em todos os segmentos | 173 |
| Cliente idêntico ao visitante (igual à linha de base) | 40 |
| Redirecionamentos com o mesmo destino (só a extensão muda) | 100 |
| Capturas com diferença | 2 |
| **Total** | **315** |

As 2 diferenças são `rotine` e `sair-da-conta` no estado cliente, a 1440 px: 37 e 67 pixels no menu lateral
(bordas do ícone de tesoura e do botão "Sair da conta"), sem diferença visível. Ao repetir essas capturas
com as páginas já em `.php`, a primeira repetição reproduziu **exatamente** o hash da linha de base, e as
seguintes variaram: trata-se de variação de suavização na renderização, não de efeito da conversão.

### 7.3 Testes funcionais e console

| Verificação | Resultado |
|---|---|
| 21 testes funcionais (F1 a F20, com F1b) | **Idênticos à linha de base**, salvo a extensão: **15 APROVADO e 6 OBSERVADO** |
| Erros de JavaScript, avisos, erros HTTP, falhas de rede, imagens quebradas | 0 |
| Fontes carregadas | Iguais às da linha de base |
| Rolagem lateral | Igual à linha de base: 2 px em `admin/agendamentos.php` a 360 px |

**Resultado: regressão aprovada.** Nenhuma diferença foi causada pela conversão.

### 7.4 Problemas preexistentes mantidos

Os problemas da seção 6.7 continuam como estavam, sem correção nesta etapa: fontes ausentes em `login` e
`cadastro`, rolagem lateral de 2 px no painel a 360 px, ausência de favicon (404 de `/favicon.ico`),
funcionalidades demonstrativas e incompletas, `placehold.co` e as demais inconsistências documentadas.

### 7.5 Limitações

- Os 45 testes de proteção de pastas internas (`11-execucao-no-xampp.md`, seção 7.5) e o acesso explícito
  por `127.0.0.1` e `::1` não foram repetidos depois da conversão; a configuração do Apache não mudou.
- Continuam não testados: outros navegadores, celular real e a transição entre páginas em navegadores
  diferentes do Edge (seção 1.1).

### 7.6 Evidências

Pasta externa ao repositório: `<diretório local de evidências>\regressao-conversao-php-2026-11-19\`, com a mesma
estrutura da linha de base (`capturas\` e `relatorio\capturas.json`, `relatorio\funcionais.json`). A linha
de base não foi alterada.

## 8. Regressão dos componentes compartilhados (20/11/2026)

Comparação do projeto depois da criação dos cinco componentes (`12-plano-implementacao-frontend.md`, Fase
3b) com a regressão da conversão (seção 7), pelo mesmo método, ambiente e navegador (Microsoft Edge
157.0.4341.60). Capturas: 01:35–02:02; repetições: 02:04–02:05; testes funcionais: 02:07.

### 8.1 Verificações por HTTP (após cada componente)

| Verificação | Resultado |
|---|---|
| Saída das 33 páginas | Após cada um dos cinco componentes e na verificação final: 200 e saída **idêntica byte a byte** à saída anterior aos componentes |
| Mensagens do PHP na saída | Nenhuma |
| `php -l` (5 componentes e 14 páginas alteradas) | Sem erros |
| `error.log` do Apache | Nenhuma entrada nova |
| Componentes por HTTP (`/components/<nome>.php`) | 404 nos cinco |

### 8.2 Capturas comparadas com a regressão da conversão

| Resultado | Combinações (página × estado × largura) |
|---|---|
| Capturas idênticas byte a byte, em todos os segmentos | 172 |
| Cliente idêntico ao visitante (igual à regressão anterior) | 40 |
| Redirecionamentos com o mesmo destino | 100 |
| Capturas com diferença | 3 |
| **Total** | **315** |

**312 resultados iguais à regressão anterior** e 3 capturas com diferença; não houve 315 capturas
idênticas.

As 3 diferenças estão no estado cliente, a 1440 px, em páginas que **não usam componentes** e cuja saída
HTTP é idêntica à anterior:

| Página | Diferença |
|---|---|
| `privacidadeConta` | 10 pixels, no canto superior esquerdo do menu lateral |
| `rotine` | 37 pixels, no menu lateral |
| `sair-da-conta` | 57 pixels, no menu lateral |

As três capturas foram repetidas 5 vezes cada, com o mesmo HTML servido. As repetições **alternaram entre o
resultado antigo e o novo**:

| Página | Iguais à regressão da conversão | Iguais à captura desta regressão | Variantes distintas nas 5 repetições |
|---|---|---|---|
| `privacidadeConta` | 4 de 5 | 1 de 5 | 2 |
| `rotine` | 2 de 5 | 1 de 5 | 3 |
| `sair-da-conta` | 1 de 5 | 1 de 5 | 4 |

Não há evidência de alteração causada pelo código: as diferenças são variação de suavização na
renderização, como já registrado para `rotine` e `sair-da-conta` na seção 7.2.

### 8.3 Testes funcionais, console e recursos

| Verificação | Resultado |
|---|---|
| 21 testes funcionais (F1 a F20, com F1b) | **Idênticos à regressão da conversão**: **15 APROVADO e 6 OBSERVADO**, sem nenhuma diferença no que foi observado |
| Item ativo do menu de visitante (F7) | Correto nas 9 páginas: `visitante-alterar-foto` marca "Meu perfil" e `sessao-encerrada` não marca nenhum |
| Menus e gavetas em 360 px (F9), diálogo de privacidade (F10), painel (F11, F12, F14) | Iguais à regressão anterior |
| Erros de JavaScript, avisos, erros HTTP, falhas de rede, imagens quebradas | 0 |
| Elementos deixados ocultos pelas animações | 0 |
| Recursos externos | Carregaram os mesmos da linha de base: `cdn.jsdelivr.net`, `fonts.googleapis.com`, `fonts.gstatic.com` e `placehold.co` |
| Fontes carregadas | Iguais às da regressão anterior em todas as combinações |
| Rolagem lateral | Igual à regressão anterior: 2 px em `admin/agendamentos.php` a 360 px |

**Resultado: regressão aprovada.** Nenhuma diferença foi causada pelos componentes.

### 8.4 Problemas preexistentes mantidos

Os problemas das seções 6.7 e 7.4 continuam como estavam, sem correção nesta etapa: fontes ausentes em
`login` e `cadastro`, rolagem lateral de 2 px no painel a 360 px, ausência de favicon, funcionalidades
demonstrativas e incompletas (F1, F4, F13, F15, F20), filtros do portfólio sem trabalhos publicados (F17),
`placehold.co` e as demais inconsistências documentadas. Os componentes mantêm os textos atuais, inclusive
os horários divergentes (`D-06`).

### 8.5 Limitações

- O log de acesso do Apache não foi analisado nesta execução.
- Os testes de proteção de pastas internas (`11-execucao-no-xampp.md`, seção 7.5) não foram repetidos; a
  configuração do Apache não mudou e só os cinco componentes novos foram testados por HTTP (404).
- Continuam não testados: outros navegadores, celular real e a transição entre páginas em navegadores
  diferentes do Edge (seção 1.1). Não houve nova comparação visual com o Figma; a equivalência com o estado
  anterior foi verificada pela saída HTTP e pelas capturas.

### 8.6 Evidências

Pasta externa ao repositório: `<diretório local de evidências>\regressao-componentes-php-2026-11-20\`, com a mesma
estrutura da seção 7.6 (`capturas\`, `relatorio\capturas.json` e `relatorio\funcionais.json`) e a
subpasta `repeticoes\` com as 15 capturas repetidas (`relatorio\repeticoes.json`). As evidências da linha
de base e da regressão da conversão não foram alteradas.

## 9. Regressão da integração com a `main` (27/11/2026)

Comparação do projeto depois do merge da `main` (`962b381`: PR #18, login e perfil reais, e PR #19, gestão de
clientes) na branch `frontend-integracao-main` (`12-plano-implementacao-frontend.md`, Fase 3c).
Navegador: Microsoft Edge 158.0.4370.45 (as seções 7 e 8 usaram a 157.0.4341.60).

**Ambiente desta regressão (diferente das anteriores).** O Apache do XAMPP não estava em execução e o MySQL
também não. Para não alterar o XAMPP, os testes usaram o servidor embutido do PHP, só no endereço local, com
um roteador de teste que reproduz a raiz `frontend/pages/` e os atalhos `/css`, `/js` e `/assets`. As páginas
que dependem do banco (`login.php`, `cadastro.php`, `meuPerfil.php` e as do painel da `main`) foram testadas
em **cópias fora do repositório, com um Back-end de mentira** que imita só as assinaturas usadas pelas
páginas. Portanto: **o Back-end real, o banco e o Apache não foram testados** nesta regressão.

### 9.1 Saída das 33 páginas

| Resultado | Páginas |
|---|---|
| Saída idêntica byte a byte à da seção 8 | 27 |
| Diferem só na troca `css/admin.css` → `css/admin-painel.css` (7 bytes) | 3: `admin/login`, `admin/agendamentos`, `admin/profissionais` (conferido) |
| Não comparáveis: com o MySQL desligado devolvem só a mensagem de erro de conexão (145 bytes) | 3: `login`, `cadastro`, `meuPerfil` |

O arquivo `backend/config/connection.database.php` conecta ao ser incluído e interrompe a página com uma
mensagem simples quando o banco não responde (comportamento do Back-end, `Q-18`).

### 9.2 Roteiro de interface (T1 a T9, ambiente de teste)

| # | Verificação | Resultado |
|---|---|---|
| T1 | Login inválido: formulário enviado ao servidor, mensagem de erro na página, sem entrar na demonstração | OK |
| T2 | Login válido de cliente: abre `meuPerfil.php` com os dados do usuário e marca a sessão da demonstração | OK |
| T3 | Com login real, as 7 páginas do cliente testadas abrem sem voltar ao login | OK |
| T4 | Salvar o perfil (POST): mensagem de sucesso e dados atualizados | OK |
| T5 | Com sessão real, `login.php` redireciona para `meuPerfil.php` | OK |
| T6 | "Sair da conta": abre `sessao-encerrada.php`, apaga a demonstração e a sessão real | OK |
| T7 | Visitante em página do cliente continua indo para `login.php?destino=...` | OK |
| T8 | Cadastro válido: mensagem de sucesso com link para o login, sem entrar na demonstração | OK |
| T9 | Administrador real abre `admin/index.php` (`admin.css`); o painel demonstrativo usa `admin-painel.css` | OK |

**Defeito encontrado e corrigido nesta regressão:** na primeira execução, T4 falhou, porque `main.js` ainda
capturava `.save-button` e `.cancel-button` (um `alert` de demonstração) e o perfil nunca era enviado ao
servidor. Corrigido: `main.js` ignora botões dentro de formulários com `action`. T1 a T9 foram repetidos
depois da correção: 9 de 9.

### 9.3 Testes funcionais (F1 a F20, ambiente de teste)

**15 APROVADO e 6 OBSERVADO**, o mesmo total da seção 8. Mudanças em relação à seção 8:

| Teste | Antes | Agora |
|---|---|---|
| F2 Login com `?destino=` | APROVADO (demonstrativo) | OBSERVADO (real): o login do servidor ignora `?destino=` e leva a `meuPerfil.php` |
| F3 Destino externo | APROVADO (demonstrativo) | APROVADO (real): vai a `meuPerfil.php`, sem sair do site |
| F4 Cadastro vazio | OBSERVADO (entrava como cliente) | APROVADO: os campos obrigatórios impedem o envio |
| F15 Ações que só exibem `alert()` | incluía `meuPerfil.php .save-button` | o botão de `meuPerfil.php` envia o formulário e não exibe `alert`; os demais continuam |

Nos demais (F1, F1b, F5 a F14, F16 a F20) o resultado é o mesmo da seção 8. Para o roteiro, o login usou o
usuário do Back-end de mentira e `visitante()` passou a encerrar também a sessão do servidor.

### 9.4 Visual

Capturadas e examinadas `login` (1440 e 390 px, e com mensagem de erro), `cadastro` (1440 e 390 px) e
`meuPerfil` (1440 e 390 px). O layout do Figma foi preservado. Diferenças: o `login` agora carrega as fontes
do projeto (o PR #18 acrescentou o link do Google Fonts; o `cadastro` continua sem elas); campos com
`placeholder`, mensagens de erro e sucesso; e, no `meuPerfil`, dados e inicial do usuário real e textos de
apoio atualizados pelo PR #18. **As 315 combinações de captura não foram refeitas:** a saída de 27 páginas é
idêntica, e o que mudou nas demais foi o nome do CSS do painel e dois scripts (`navegacao.js` e `main.js`).

### 9.5 Limitações e testes não executados

- Back-end real, MySQL, Apache e a política de proteção de pastas (`11-execucao-no-xampp.md`, seção 7.5):
  **não testados** nesta regressão.
- Login, cadastro, perfil e as páginas do painel da `main` só foram testados com o Back-end de mentira; o
  código e o contrato reais dependem do responsável pelo Back-end (`Q-18`).
- `admin/clientes.php`, `cliente.php`, `editar_cliente.php` e `excluir_cliente.php` não foram abertos no
  navegador; só passaram pela troca de link e pela checagem de sintaxe.
- Console, rede, imagens e fontes não foram refeitos para as 33 páginas.
- Continuam não testados: outros navegadores, celular real e a transição entre páginas (seção 1.1).

### 9.6 Evidências

Pasta externa ao repositório: `<diretório local de evidências>\regressao-integracao-main-2026-11-27\`, com
`relatorio\funcionais.json` (21 testes), `relatorio\roteiro-integracao.txt` (T1 a T9) e `capturas\` (7 imagens).
As evidências anteriores não foram alteradas.

## 10. Regressão da área do cliente — 06/12/2026

Alteração: `meuPerfil.php` e `meusAgendamentos.php` passaram a consultar o model `Agendamento`
(`listarProximos()` e `listarHistorico()`), com guarda de sessão de cliente.

| Teste | Como foi executado | Resultado |
|---|---|---|
| Sintaxe PHP | `php -l` em `backend/models/agendamento.php`, `meuPerfil.php` e `meusAgendamentos.php` | aprovado |
| Acesso sem sessão | `GET` em `meusAgendamentos.php` sem cookie de sessão | redireciona para `login.php` (HTTP 302) |
| Cliente com agendamentos | sessão de teste com usuário cliente que possui 9 registros | as duas páginas carregaram (HTTP 200) e exibiram próximo agendamento, futuros e histórico |
| Cliente sem agendamentos | sessão de teste com usuário cliente sem registros | exibiu os estados vazios nas duas páginas |
| Isolamento por cliente | duas sessões de clientes diferentes | o cliente sem registros não viu os agendamentos do outro |
| HTML/PHP | inspeção das respostas HTTP | sem warnings, notices ou erros fatais do PHP |
| CSS | conferência de marcadores de conflito e contagem de chaves em `meusAgendamentos.css` e `meuPerfil.css` | sem marcadores; chaves balanceadas |

**Não executado nesta regressão:** teste visual em navegador real nas larguras 360, 390, 768, 1024 e
1440 px, teste de console/rede e fluxo completo de criação de agendamento pela interface. O ambiente
usado foi `http://localhost/estilobarbearia/frontend/pages/` com Apache e MySQL ativos.
