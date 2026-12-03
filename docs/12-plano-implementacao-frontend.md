# 12 — Plano de implementação do Front-end

> **Situação (20/11/2026):** a direção arquitetural (seção 1) está aprovada (E-07). Concluídos: a **Fase 1
> (auditoria)**, o **ambiente local** (`Q-16`), a **linha de base de testes**, a **Fase 3a (conversão
> das 33 páginas para `.php`)**, com regressão aprovada, e, em 20/11/2026, a **implementação dos cinco
> componentes compartilhados** (Fase 2 na autorização da equipe; seção 3, Fase 3b), com regressão
> aprovada. Em 27/11/2026, a `main` (PR #18 e PR #19) foi integrada na branch `frontend-integracao-main`,
> publicada no PR #20 (Fase 3c). As demais fases continuam **PROPOSTAS**; cada fase depende de autorização
> explícita.

## 1. Direção arquitetural (decisão E-07)

| Item | Definição |
|---|---|
| Linguagem das páginas | PHP tradicional, sem framework |
| Organização | Páginas independentes (várias páginas, sem SPA), convertidas de `.html` para `.php` (E-05) |
| Componentes compartilhados | Inclusão com `include` ou `require`, **somente** onde houver repetição real comprovada |
| Separação | HTML/PHP de apresentação, CSS e JavaScript em arquivos separados |
| Scripts | Continuam `.js`, em `frontend/js/` |
| Estilos | Continuam `.css`, em `frontend/css/` |
| Recursos visuais | Continuam em `frontend/assets/` |
| Ambiente local | XAMPP, VirtualHost local em `http://localhost:8081/` servindo `frontend/pages/` diretamente do repositório (E-06; configuração aplicada e testada em 19/11/2026 — `Q-16` concluída) |

**O que esta direção não define** (continua pendente):

- A forma de integração com o Back-end: dados montados na página ou buscados pelo JavaScript (`Q-01`).
- A forma como os arquivos do Back-end serão expostos no futuro (`Q-01`). O ambiente local do Front-end já
  está configurado e testado (`Q-16` concluída em 19/11/2026).
- Quem mantém os componentes que dependem de dados do servidor, como a navbar com o nome do cliente (`Q-17`).
- Sessão, autenticação, permissões e regras de negócio, que são do Back-end.

### 1.1 Limites do Front-end neste plano

| Pode ser feito pelo Front-end | Depende do Back-end (não implementar sem autorização) |
|---|---|
| Estrutura das páginas, HTML e PHP de apresentação | Conexão com banco de dados e consultas SQL |
| CSS e responsividade | Autenticação real e sessões |
| JavaScript de interface, navegação visual, animações | Regras de negócio |
| Componentes visuais compartilhados | APIs, endpoints e processamento de formulários no servidor |
| Validações de interface | Segurança e autorização no servidor |
| Preparação das telas para integração | Persistência de dados |

"PHP de apresentação" significa apenas: incluir componentes, repetir marcação e escolher qual item do
menu está ativo. Nenhum componente do Front-end acessa banco, sessão ou dados do usuário.

## 2. Levantamento dos componentes reutilizáveis

Levantamento feito por leitura das 33 páginas de `frontend/pages/` e de `frontend/js/navegacao.js`.
Para dizer que um bloco é "idêntico", comparei o texto do bloco entre as páginas, ignorando a indentação.

### 2.1 Como cada grupo monta a navegação hoje

| Grupo | Páginas | Navegação | Rodapé |
|---|---|---|---|
| Públicas — site | `index`, `portfolio` | Navbar gerada por `navegacao.js` (`EstiloNavegacao.topo()`) | `site-rodape` |
| Públicas — acesso | `login`, `cadastro` | Cabeçalho próprio de cada página (`login-header` × `<header>` sem classe) | Rodapé próprio de cada página, diferentes entre si |
| Públicas — agendamento | `escolha-serviço`, `escolha-profissional`, `escolha-data`, `escolha-horario`, `Finalização-de-agendamento` | Sem navbar; indicador de etapas próprio em cada página (a confirmação não tem cabeçalho) | Nenhum |
| Cliente — site | `inicio-logado`, `meu-plano`, `pontuacao` | Navbar gerada por `navegacao.js` | `site-rodape` (`inicio-logado`), rodapé próprio (`meu-plano`), nenhum (`pontuacao`) |
| Cliente — conta | `rotine`, `meuPerfil`, `meusAgendamentos`, `notificacao`, `seguranca`, `privacidadeConta`, `privacidadeContaConfirmar`, `sair-da-conta` | Menu lateral gerado por `navegacao.js` (`EstiloNavegacao.menuConta()`), mais um cabeçalho interno próprio de cada página | Nenhum |
| Visitante | 8 páginas `visitante-*` e `sessao-encerrada` | Menu lateral **em HTML fixo**, repetido em cada página | Nenhum |
| Administração | `admin/login`, `admin/agendamentos`, `admin/profissionais` | Login sem menu; as outras duas têm menu lateral em HTML fixo e um topo do painel | `admin-rodape` (exceto no login) |
| Administração — analytics | `anallise` (em `frontend/pages/`) | Cabeçalho próprio (navbar antiga de cliente) | Nenhum |

### 2.2 Tabela de componentes

| Elemento | Páginas onde aparece | Reutilização recomendada | Observações |
|---|---|---|---|
| Navbar superior do site (visitante ou cliente) | `index`, `portfolio`, `inicio-logado`, `meu-plano`, `pontuacao` (5) | **Manter em `navegacao.js` por enquanto** | Já existe um modelo único. A versão exibida depende do estado de demonstração, que fica no `localStorage`, e o PHP não tem acesso a ele. Só pode virar `include` quando houver sessão real (`Q-01`, `Q-11`, `Q-17`) |
| Menu lateral da conta do cliente | `rotine`, `meuPerfil`, `meusAgendamentos`, `notificacao`, `seguranca`, `privacidadeConta`, `privacidadeContaConfirmar`, `sair-da-conta` (8) | **Manter em `navegacao.js` por enquanto** | Já existe um modelo único, que recebe o item ativo como parâmetro. Mesma dependência de sessão da navbar |
| Menu lateral de visitante (`conta-topo` + `conta-barra`) | 8 páginas `visitante-*` e `sessao-encerrada` (9) | **Componente PHP — candidato prioritário** | Bloco de 30 linhas idêntico nas 9 páginas; só muda o item ativo (`aria-current`). `visitante-alterar-foto` marca "Meu perfil" como ativo e `sessao-encerrada` não marca nenhum. O item ativo vira parâmetro |
| Menu lateral do painel (`conta-barra#menu-admin`) | `admin/agendamentos`, `admin/profissionais` (2) | **Componente PHP — candidato** | Bloco de 31 linhas idêntico nas 2 páginas. Usa as classes `conta-*` de `conta.css`, as mesmas do menu de visitante, mas o conteúdo é outro: não é o mesmo componente |
| Topo do painel (`admin-topo`) | `admin/agendamentos`, `admin/profissionais` (2) | **Não converter agora** | Só o item atual da trilha de navegação muda, mas o bloco exibe dados do usuário ("Administrador") e a data da agenda, que deverão vir do servidor (`Q-17`). Ganho pequeno com 2 páginas |
| Rodapé do painel (`admin-rodape`) | `admin/agendamentos`, `admin/profissionais` (2) | **Componente PHP — candidato** | Idêntico nas 2 páginas |
| Rodapé do site (`site-rodape`) | `index`, `portfolio`, `inicio-logado` (3) | **Componente PHP — candidato** | Bloco de 33 linhas idêntico nas 3 páginas. Traz horários de funcionamento divergentes do cartão da unidade (`D-06`): o componente mantém o texto atual, sem escolher um valor |
| Rodapé de `meu-plano` (`footer`) | `meu-plano` (1) | Não compartilhar | Estrutura e classes diferentes do `site-rodape`. Unificar mudaria o visual |
| Cabeçalho e indicador de etapas do agendamento | `escolha-serviço`, `escolha-profissional`, `escolha-data`, `escolha-horario` (4) | **Não compartilhar nesta etapa** | São 3 estruturas diferentes: `booking-header` com `steps` (serviço e profissional, que diferem só no título, no texto e na etapa ativa), `hero` com `steps` (data) e `page-header` com `progress-steps` (horário). Cada página tem estilos embutidos próprios. Unificar exige alinhar o visual antes |
| Cabeçalho e rodapé de login e cadastro | `login`, `cadastro` (2) | Não compartilhar | Conteúdo e classes diferentes |
| Cabeçalhos internos da área da conta | 7 páginas da conta do cliente | Não compartilhar, por ora | Conteúdo diferente em cada página. Só `privacidadeConta` e `privacidadeContaConfirmar` têm cabeçalho idêntico (7 linhas): ganho pequeno |
| Final comum do `<head>`: `animacoes.css`, Motion (CDN com SRI) e `animacoes.js` | 33 páginas | **Componente PHP — candidato**, com o prefixo de caminho como parâmetro | A tag do Motion é idêntica nas 33 páginas. O prefixo muda entre `frontend/pages/` (`../`) e `frontend/pages/admin/` (`../../`) |
| `navegacao.js` no `<head>` | 30 páginas (todas fora de `admin/`) | Fica em cada página ou entra no componente do `<head>` só para páginas fora de `admin/` | Precisa continuar **antes dos demais scripts e sem `defer`**: a proteção demonstrativa age antes da primeira pintura |
| Google Fonts | 31 páginas (não aparece em `login` nem em `cadastro`) | **Não unificar nesta etapa** | Há 6 variações da tag, com famílias e pesos diferentes. Unificar mudaria as fontes carregadas e pode alterar o visual |
| CSS específicos de cada página | Variam por página | Mantidos em cada página | Cada grupo carrega um conjunto diferente (`site.css`, `home.css`, `conta.css`, `admin-painel.css`, CSS por página; `admin.css` é o do PR #18, só das páginas dele) |
| Estilos embutidos (`<style>`) | `Finalização-de-agendamento`, `anallise`, `cadastro`, `escolha-data`, `escolha-horario`, `escolha-profissional`, `escolha-serviço`, `login`, `meu-plano`, `pontuacao` (10; de 196 a 818 linhas) | Não extrair nesta etapa | Movê-los para arquivos `.css` é uma melhoria futura, separada da conversão (`OPCIONAL`) |
| Scripts no fim da página (`main.js`, `conta.js`, `admin.js`, `site.js`) | Variam por grupo | Mantidos em cada página | A combinação muda conforme o grupo (seção 5 de `02-inventario-frontend.md`) |
| Diálogo de confirmação (`dialogo`) | `visitante-privacidade` (1) | Não compartilhar | Aparece numa única página |
| Avisos visuais (`data-aviso`) | Painel e `visitante-privacidade` | Já compartilhados por `conta.js` | É um atributo tratado por JavaScript, não precisa de componente PHP |
| Cartões, botões e outros elementos visuais repetidos | Não verificado | Não verificado | Esses elementos não foram comparados entre páginas, nem na auditoria da Fase 1. Avaliar na Fase 2, se houver necessidade |
| Cabeçalho de `anallise` | `anallise` (1) | Não compartilhar | Navbar fixa antiga, com links públicos e de cliente ("Resgatar" sem destino). A página fica em `frontend/pages/` e é tratada como pública por `navegacao.js`, embora documentada como administrativa (`02-inventario-frontend.md`, seção 1.4). Finalidade e permissões dependem de `Q-10` |

**Resumo:** a navegação está centralizada no JavaScript em dois casos (navbar do site e menu da conta)
e repetida em HTML em outros três (menu de visitante, menu do painel e rodapés). Os candidatos a
componente PHP são os blocos **idênticos e independentes de sessão**: menu de visitante, menu do
painel, rodapé do painel, rodapé do site e o final comum do `<head>`.

Em 20/11/2026 foram implementados o menu de visitante, o menu do painel, o rodapé do painel, o rodapé do
site e a seção de localização (seção 3, Fase 3b). O final comum do `<head>` não foi autorizado e continua
como candidato.

## 3. Fases

Sequência: **Fase 1** (concluída) → **Fase 2** → **ambiente local (`Q-16`)** → **Linha de base de
testes** → **pré-condições** → **Fase 3a** → regressão → **Fase 3b** (regressão após cada componente) →
**Fase 4**.

### Fase 1 — Auditoria (CONCLUÍDA)

Auditoria somente de leitura da estrutura real de `frontend/`, comparada com esta documentação. Nenhum
arquivo do projeto foi alterado.

| Resultado | Situação |
|---|---|
| Páginas | 33 páginas HTML: 30 em `frontend/pages/` e 3 em `frontend/pages/admin/`. O `frontend/pages/login.php` antigo (placeholder) não é contado |
| Classificação por acesso | Públicas 9, cliente 11, visitante 9, administrativas 4, coerente com as listas de `navegacao.js` |
| Referências `.html` | 269 ocorrências: **267 funcionais** (60 em `navegacao.js`, 2 em `main.js`, 205 em 25 páginas) e **2 em comentários** (`10-conversao-para-php.md`, seção 4) |
| Caminhos | Todas as referências locais das 33 páginas e dos CSS existem; não há caminhos absolutos, BOM nem `<?` nas páginas. Só os arquivos PHP antigos apontam para arquivos inexistentes |
| `<head>` | Ordem uniforme: `navegacao.js` (sem `defer`, 30 páginas) → Motion (`defer`) → `animacoes.js` (33 páginas) |
| Componentes | Candidatos confirmados por comparação de texto (seção 2.2). `frontend/components/` contém só `.gitkeep` |
| Lacunas documentais | 7 registradas: imagens de `placehold.co`, links sem destino em privacidade e `anallise`, `menu.png` sem uso, meta description com "produtos", ausência de favicon, divergência de `anallise.html` e estado de `frontend/components/` (`02-inventario-frontend.md`, seções 1.4, 3, 4, 5 e 7) |

### Fase 2 — Preparação (CONCLUÍDA em 20/11/2026)

Organização e preparação do Front-end para a conversão, dentro da decisão E-07. Nesta fase os componentes
são **definidos**, não criados: a inclusão com `include`/`require` só funciona depois que as páginas forem
`.php` (Fase 3a).

Na autorização da equipe de 20/11/2026, a implementação dos componentes foi chamada de "Fase 2 —
Componentes reutilizáveis do Front-end". Neste plano, a definição está nesta seção e a implementação está
registrada na Fase 3b; as duas foram concluídas em 20/11/2026.

| # | Atividade | Diretriz |
|---|---|---|
| 2.1 | Definir quais componentes serão compartilhados | Partir dos candidatos da seção 2.2. Um bloco só vira componente se estiver em mais de uma página e for idêntico ou variar por um parâmetro simples (por exemplo, o item ativo) |
| 2.2 | Planejar a localização | **Definido (E-06):** `frontend/components/` (desde 20/11/2026 contém os cinco componentes da Fase 3b, além de `.gitkeep`), sem endereço público: fica fora da raiz `frontend/pages/` e dos Alias. Testado em 19/11/2026: `/components/` e `/frontend/components/` retornam 404 sem conteúdo (`11-execucao-no-xampp.md`, seção 7.5) |
| 2.3 | Definir a forma de inclusão | **Aplicado em 20/11/2026:** `require` com caminho baseado em `__DIR__`, para não depender da pasta de onde o PHP é executado. Parâmetros simples (item ativo, título, prefixo de caminho) são definidos na página antes da inclusão (Fase 3b) |
| 2.4 | Verificar os caminhos de CSS, JS e imagens | O caminho do `include` é do **sistema de arquivos**. Os links e imagens dentro do componente são relativos à **página que o inclui**, não ao componente. Um componente usado em `pages/` e em `pages/admin/` precisa de prefixo (`../` ou `../../`) |
| 2.5 | Evitar duplicação | Um componente por bloco repetido, sem cópias parciais. Não duplicar no PHP o que já é gerado por `navegacao.js` |
| 2.6 | Preservar as diferenças visuais | Grupos com layouts diferentes não compartilham componente. O menu de visitante e o menu do painel continuam separados, mesmo usando as mesmas classes |
| 2.7 | Preservar os ganchos de JavaScript | Componentes mantêm exatamente as classes, ids e atributos usados pelos scripts (`.conta`, `.botao-menu`, `.conta-fundo`, `#menu-conta`, `#menu-admin`, `data-aviso`, o `action` do login do painel) |

Não criar componentes sem necessidade comprovada: modais, cartões e outros elementos só entram se houver
repetição real.

### Linha de base de testes (obrigatória antes da conversão)

Registro do funcionamento das páginas ainda em `.html`, para servir de referência confiável na comparação
depois da conversão. **Executada em 19/11/2026** (`09-testes-de-integracao.md`, seção 6): 33 páginas em 5
larguras e 2 estados, 175 conjuntos de captura e 21 testes funcionais (15 aprovados e 6 observados).

**Pré-requisito:** a `Q-16` concluída (`11-execucao-no-xampp.md`, seção 7.7), para que a linha de base e
a regressão sejam feitas no mesmo ambiente, em `http://localhost:8081/`. **Atendido em 19/11/2026**; o
início da linha de base continua dependendo de autorização explícita. Como esse endereço é uma origem
nova no navegador, o estado de demonstração começa vazio e deve ser preparado (visitante e cliente) antes
das capturas.

| # | Registro | Detalhe |
|---|---|---|
| B.1 | Capturas de tela das 33 páginas | Nos estados visitante e cliente, quando a página muda conforme o estado |
| B.2 | Comportamento visual atual | Animações de entrada, transição entre páginas, menus abertos e fechados, gavetas no celular |
| B.3 | Links internos e destinos | Destino de cada link e botão, incluindo `data-href`, `data-href-cliente`, `?destino=` e o `action` do login do painel; links sem destino conhecidos (`href="#"`) registrados como tais |
| B.4 | Console do navegador | Erros e avisos de cada página |
| B.5 | Carregamento de recursos | CSS, JavaScript, fontes, imagens locais e externas (`placehold.co`, Motion, Google Fonts) |
| B.6 | Navegação por estado | Visitante, cliente de demonstração e administrador: proteção das páginas do cliente, redirecionamento das páginas de visitante, login e saída, painel |
| B.7 | Responsividade | 360, 390, 768, 1024 e 1440 px |
| B.8 | Fluxos críticos para regressão | No mínimo: agendamento (5 etapas), login e cadastro com `?destino=`, saída da conta e "Sessão encerrada", menus da conta e de visitante com item ativo, login do painel e navegação entre agendamentos e profissionais |

A forma de registro (ferramenta, pasta onde os resultados ficam e se a suíte será versionada) ainda precisa
ser definida (`09-testes-de-integracao.md`, seção 5).

### Pré-condições para a Fase 3a

A conversão só começa quando todas estiverem atendidas:

| # | Pré-condição | Referência |
|---|---|---|
| P.1 | **`Q-13` resolvida**: destino do placeholder `frontend/pages/login.php`, que ocupava o nome de `frontend/pages/login.html` convertido — **atendida em 19/11/2026** (movido para `frontend/legacy/login.php`) | `08-pendencias-e-decisoes.md`; `10-conversao-para-php.md`, seção 3 |
| P.2 | **`Q-14` resolvida**: manter ou padronizar nomes com acento, maiúscula ou erro de digitação (`escolha-serviço`, `Finalização-de-agendamento`, `anallise`) — **atendida em 19/11/2026** (nomes mantidos) | `08-pendencias-e-decisoes.md` |
| P.3 | Estratégia de atualização das referências confirmada: as 267 funcionais conferidas uma a uma, sem substituição global, preservando os 2 comentários, textos e URLs externas — **atendida** | `10-conversao-para-php.md`, seção 4 |
| P.4 | Linha de base de testes registrada — **atendida em 19/11/2026** | `09-testes-de-integracao.md`, seção 6 |
| P.5 | Forma de garantir que caminhos e destinos continuem funcionando durante toda a conversão definida — **atendida**: conversão coordenada, sem lotes | Fase 3a |

### Fase 3a — Conversão coordenada para PHP

Segue `10-conversao-para-php.md`. Não inclui componentes.

**CONCLUÍDA em 19/11/2026:** as 33 páginas foram renomeadas para `.php` com os nomes atuais, as 267
referências funcionais foram atualizadas (205 nas páginas, 60 em `navegacao.js`, 2 em `main.js`) e o
placeholder antigo foi movido para `frontend/legacy/`. A regressão foi aprovada: 173 de 175 capturas
idênticas byte a byte, 2 com variação de renderização sem relação com a conversão, e os 21 testes
funcionais iguais à linha de base (`09-testes-de-integracao.md`, seção 7).

A conversão é tratada como **um conjunto coerente e testável**: em nenhum momento pode haver páginas
apontando para extensões que não existem. Isso **não obriga** a fazer tudo num único commit. A conversão
pode ser dividida em lotes técnicos **somente** se houver uma estratégia que preserve a navegação e a
compatibilidade entre as páginas durante todo o processo. Sem essa estratégia, as páginas e suas
referências são convertidas juntas.

| # | Atividade | Cuidado |
|---|---|---|
| 3a.1 | Confirmar as pré-condições P.1 a P.5 | Sem elas, a conversão não começa |
| 3a.2 | Renomear as 33 páginas para `.php`, sem alterar o conteúdo | Conteúdo e design preservados |
| 3a.3 | Atualizar as 267 referências funcionais | **Sem substituição global de `.html` por `.php`.** Cada referência é conferida |
| 3a.4 | Revisar o link de `frontend/template_inicial.php` (seção 4.1 do documento 10) | Depende de `Q-13` — feito: arquivo mantido sem alteração; o link passou a apontar para a tela real de login |
| 3a.5 | Revisar os caminhos de navegação: menus, `?destino=`, listas de páginas e a página padrão `'index.html'` em `navegacao.js`, redirecionamentos | Páginas do painel apontam para o login do **painel** |
| 3a.6 | Executar os testes de regressão | Antes de seguir para 3b |

Em todas as etapas, os arquivos `.js`, `.css` e `frontend/assets/` continuam com a extensão e o lugar
atuais. As únicas mudanças em `.js` são as referências de navegação da etapa 3a.3.

### Fase 3b — Componentes compartilhados (CONCLUÍDA em 20/11/2026)

Aplicados um de cada vez, já com as páginas em `.php` e testadas. Cada componente substitui um bloco
repetido página por página, e o HTML entregue antes e depois deve ser equivalente.

Ordem de prioridade proposta na análise de 19/11/2026 (registro histórico):

| # | Componente | Páginas | Parâmetro |
|---|---|---|---|
| 1 | Rodapé administrativo (`admin-rodape`) | `admin/agendamentos`, `admin/profissionais` | Nenhum |
| 2 | Menu administrativo (`aside#menu-admin` + `conta-topo`) | as mesmas 2 | Item ativo |
| 3 | Menu de visitante (`aside#menu-conta` + `conta-topo`) | 8 `visitante-*` e `sessao-encerrada` | Item ativo (nenhum em `sessao-encerrada`) |
| 4 | Rodapé do site (`site-rodape`) | `index`, `portfolio`, `inicio-logado` | Nenhum |
| 5 | Trecho final do `<head>` (`animacoes.css`, Motion, `animacoes.js`) | 33 | Prefixo de caminho. **Somente se aprovado**, depois de avaliar os riscos, por afetar todas as páginas |

#### Especificação aprovada (20/11/2026)

A análise de componentes sobre as páginas `.php` (busca de trechos repetidos de 8 linhas ou mais e
comparação byte a byte) confirmou os blocos e encontrou a seção de localização. Ficaram **aprovados e
autorizados** cinco componentes, a implementar **nesta ordem**, cada um em uma alteração própria:

| # | Arquivo | Bloco extraído | Páginas consumidoras | Parâmetro | Posição no DOM a preservar |
|---|---|---|---|---|---|
| 1 | `frontend/components/rodape-admin.php` | `footer.admin-rodape` (4 linhas, idêntico) | `admin/agendamentos.php`, `admin/profissionais.php` | Nenhum | Filho direto de `<main>` |
| 2 | `frontend/components/menu-admin.php` | `header.conta-topo` + `aside.conta-barra#menu-admin` + `div.conta-fundo` (32 linhas) | as mesmas 2 | `$menuAdminAtivo`: `agendamentos` ou `profissionais` | Filhos diretos de `div.conta`, na ordem atual |
| 3 | `frontend/components/menu-visitante.php` | `header.conta-topo` + `aside.conta-barra#menu-conta` + `div.conta-fundo` (31 linhas) | 8 `visitante-*.php` e `sessao-encerrada.php` | `$menuVisitanteAtivo`: `minha-rotina`, `meu-perfil` (também em `visitante-alterar-foto`), `meus-agendamentos`, `enderecos`, `seguranca`, `notificacoes`, `privacidade` ou `null` (`sessao-encerrada`) | Filhos diretos de `div.conta`, na ordem atual |
| 4 | `frontend/components/rodape-site.php` | `footer.site-rodape` (33 linhas, idêntico) | `index.php`, `portfolio.php`, `inicio-logado.php` | Nenhum | Filho direto de `<body>` |
| 5 | `frontend/components/secao-localizacao.php` | `section.local#contato` (31 linhas, idêntica) | `index.php`, `inicio-logado.php` | Nenhum | Filha direta de `<main>` |

Regras de implementação:

- A marcação é **extraída sem alteração**: textos, classes, ids, atributos, acessibilidade, ordem dos
  elementos e dados de demonstração (endereço, horários de `D-06`, WhatsApp, e-mail) permanecem iguais.
- Inclusão com `require` e caminho baseado em `__DIR__` (`/../components/` nas páginas e
  `/../../components/` no painel). Parâmetros são variáveis definidas antes do `require`, lidas no
  componente com `?? null`. Sem funções nem abstrações adicionais.
- Arquivos em UTF-8 sem BOM e com quebras de linha LF.
- O menu de visitante **nunca** é incluído em página que chama `EstiloNavegacao.menuConta()`, para não
  duplicar `#menu-conta` nem o `view-transition-name` do menu lateral.
- **Não autorizados nesta etapa:** `head-recursos.php` (final do `<head>`) e `whatsapp-flutuante.php`.

Critérios de aceitação, para cada componente:

1. A saída HTTP de **todas** as páginas é **idêntica byte a byte** à saída anterior ao componente. Uma
   diferença não é aceita por parecer insignificante; diferença inevitável exige autorização.
2. Nenhum aviso ou erro do PHP.
3. Ids, classes e ganchos de JavaScript corretos; posição no DOM preservada.
4. Comportamentos de JavaScript associados verificados e testes visuais nas páginas afetadas.
5. Ao final dos cinco: regressão completa (navegação de visitante, cliente e administrador, console, rede
   e recursos), comparada com as evidências da linha de base e da conversão, sem sobrescrevê-las.

Situação em 20/11/2026: **implementação concluída e aprovada** (detalhes abaixo).

#### Implementação (20/11/2026)

Os cinco componentes foram criados na ordem aprovada, um de cada vez, com a comparação HTTP feita após
cada um antes de seguir para o próximo. Cada componente é o bloco original extraído sem alteração; nos
menus, só o atributo `aria-current="page"` passou a depender do parâmetro.

| # | Componente | Linhas | Páginas que o incluem |
|---|---|---|---|
| 1 | `frontend/components/rodape-admin.php` | 4 | `admin/agendamentos.php`, `admin/profissionais.php` |
| 2 | `frontend/components/menu-admin.php` | 32 | `admin/agendamentos.php`, `admin/profissionais.php` |
| 3 | `frontend/components/menu-visitante.php` | 31 | `visitante-minha-rotina.php`, `visitante-meu-perfil.php`, `visitante-alterar-foto.php`, `visitante-meus-agendamentos.php`, `visitante-enderecos.php`, `visitante-seguranca.php`, `visitante-notificacoes.php`, `visitante-privacidade.php`, `sessao-encerrada.php` |
| 4 | `frontend/components/rodape-site.php` | 33 | `index.php`, `portfolio.php`, `inicio-logado.php` |
| 5 | `frontend/components/secao-localizacao.php` | 31 | `index.php`, `inicio-logado.php` |

**14 páginas** passaram a usar componentes: as 2 do painel, as 9 de visitante e `index.php`,
`portfolio.php` e `inicio-logado.php`. Nenhum outro arquivo de `frontend/` foi alterado (conferido por
hash contra a cópia feita antes da implementação).

Estrutura de inclusão: uma única linha substitui o bloco, no mesmo recuo e na mesma posição:

```php
<?php require __DIR__ . '/../components/rodape-site.php'; ?>
<?php $menuVisitanteAtivo = 'meu-perfil'; require __DIR__ . '/../components/menu-visitante.php'; ?>
<?php $menuAdminAtivo = 'agendamentos'; require __DIR__ . '/../../components/menu-admin.php'; ?>
```

As páginas de `frontend/pages/` usam `/../components/`; as do painel usam `/../../components/`. No
componente, o item ativo é lido com `($variavel ?? null) === '<valor>'`.

Parâmetros dos menus:

| Variável | Página | Valor |
|---|---|---|
| `$menuAdminAtivo` | `admin/agendamentos.php` | `'agendamentos'` |
| `$menuAdminAtivo` | `admin/profissionais.php` | `'profissionais'` |
| `$menuVisitanteAtivo` | `visitante-minha-rotina.php` | `'minha-rotina'` |
| `$menuVisitanteAtivo` | `visitante-meu-perfil.php` e `visitante-alterar-foto.php` | `'meu-perfil'` |
| `$menuVisitanteAtivo` | `visitante-meus-agendamentos.php` | `'meus-agendamentos'` |
| `$menuVisitanteAtivo` | `visitante-enderecos.php` | `'enderecos'` |
| `$menuVisitanteAtivo` | `visitante-seguranca.php` | `'seguranca'` |
| `$menuVisitanteAtivo` | `visitante-notificacoes.php` | `'notificacoes'` |
| `$menuVisitanteAtivo` | `visitante-privacidade.php` | `'privacidade'` |
| `$menuVisitanteAtivo` | `sessao-encerrada.php` | `null` (nenhum item ativo) |

O link "Conhecer planos" (`index.php#planos`) do menu de visitante nunca é marcado como ativo, como antes.

**Quebras de linha (decisão de 20/11/2026):** quatro componentes estão em LF, como especificado.
`menu-visitante.php` foi **mantido em CRLF** para preservar a equivalência da saída HTTP com as páginas
de origem: as 9 páginas de visitante estão em CRLF na cópia de trabalho (o Git as guarda em LF e as
converte na saída, por `core.autocrlf=true`), e um componente em LF mudaria os bytes entregues por elas.
Pelo mesmo motivo, a linha do `require` nessas 9 páginas termina em CRLF, como o restante do arquivo. O
arquivo não deve ser convertido para LF sem nova decisão.

Critérios de aceitação atendidos:

| # | Critério | Resultado |
|---|---|---|
| 1 | Saída HTTP idêntica byte a byte | **Atendido:** após cada um dos cinco componentes e na verificação final, as **33 páginas** responderam 200 com saída idêntica byte a byte à saída anterior aos componentes |
| 2 | Nenhum aviso ou erro do PHP | **Atendido:** nenhuma mensagem do PHP na saída; `php -l` sem erros nos 5 componentes e nas 14 páginas; nenhuma entrada nova no `error.log` do Apache |
| 3 | Ids, classes, ganchos de JavaScript e posição no DOM | **Atendido:** consequência da saída idêntica; nenhuma página que usa `menuConta()` inclui o menu de visitante |
| 4 | Comportamentos de JavaScript e testes visuais | **Atendido:** item ativo dos menus (F7), gavetas e Esc em 360 px (F9), diálogo de privacidade (F10), navegação e aviso do painel (F12, F14) e capturas das páginas afetadas sem diferença |
| 5 | Regressão completa ao final | **Atendida:** 21 testes funcionais iguais à regressão da conversão e 315 combinações de captura, sem sobrescrever evidências anteriores (`09-testes-de-integracao.md`, seção 8) |

Além disso, os cinco componentes respondem 404 por HTTP (`/components/<nome>.php`), conforme a E-06.

**Pendências e componentes não implementados:**

- `head-recursos.php` (trecho final do `<head>`, 33 páginas) e `whatsapp-flutuante.php`: **não
  autorizados**; continuam como candidatos opcionais e dependem de nova decisão.
- Navbar do site, menu da conta do cliente e topo do painel: continuam fora dos componentes PHP (lista
  abaixo), à espera da `Q-17`.
- Os testes da seção 1.1 de `09-testes-de-integracao.md` (outros navegadores e celular real) continuam
  pendentes.

**Não convertidos agora** (dependem da integração com o Back-end, especialmente `Q-17`):

- Navbar superior do site (gerada por `navegacao.js`).
- Menu da conta do cliente (gerado por `navegacao.js`).
- Topo administrativo, que exibe dados do usuário ("Administrador") e a data da agenda.
- Qualquer componente que dependa de sessão real ou de dados do servidor.

A lógica de navegação em JavaScript não é substituída sem decisão específica.

### Fase 3c — Integração com a `main`: PR #18 e PR #19 (EXECUTADA em 27/11/2026; PR #20)

Depois da Fase 3b, a `main` recebeu o PR #18 (login, cadastro, perfil e logout reais, com sessão PHP e
banco) e o PR #19 (gestão de clientes no painel), de outra pessoa. A branch e a `main` divergiram, com
conflito em 4 arquivos. A integração foi feita numa branch nova, `frontend-integracao-main`, a partir da
branch dos componentes, com o merge de `origin/main` (`962b381`), e publicada no PR #20, que contém também
os commits do PR #17. O PR #17 foi fechado em favor do #20.

Decisões tomadas (recomendações aprovadas em 27/11/2026; o que depende do Back-end está em `Q-18`):

| # | Decisão | Aplicação |
|---|---|---|
| 1 | Base de `login`, `cadastro` e `meuPerfil`: o PHP da `main` com a interface do Figma | O bloco PHP inicial de cada página é idêntico ao da `main`; a marcação, o visual e os scripts são os da branch, com os campos, mensagens e `csrf_token` da `main` |
| 2 | `admin.css` | O da `main` mantém o nome (as páginas dele já o usam); o do painel demonstrativo passou a `admin-painel.css` (nenhum seletor em comum), nas 3 páginas dele |
| 3 | Modelo demonstrativo | Continua nas demais páginas do cliente; acompanha o login real por `data-sessao-real` (`07-autenticacao-e-sessao.md`, seção 1.1) |
| 4 | Área administrativa | Nada foi unificado: o login real leva o administrador a `admin/index.php`; o painel demonstrativo segue sem proteção no servidor (`Q-18`) |
| 5 | Ordem | A branch de integração contém também os commits do PR #17 |

Alterações do Front-end: `login.php`, `cadastro.php` e `meuPerfil.php` (3 páginas integradas);
`navegacao.js` (`data-sessao-real` e chamada a `logout.php` em `SessaoDemo.sair()`); `main.js` (formulários e
botões com `action` seguem para o servidor); `admin-painel.css`; e a troca de `../index.html` por
`../index.php` em 5 páginas do painel da `main`. Back-end, `README.md` da raiz, `logout.php` e demais
páginas da `main` ficaram idênticos aos dela.

Resultado dos testes: `09-testes-de-integracao.md`, seção 9 (ambiente de teste, sem o Back-end real). Um
defeito de `main.js` foi encontrado e corrigido na regressão.

Pendências: `Q-18`, `Q-11` e `Q-17`; testar com o Back-end e o MySQL reais no XAMPP; decidir a ordem de
revisão e merge do PR #20; documentos `01`, `03`, `04`, `05` e `06` ainda não revisados para a
integração.

### Testes de regressão (após cada conjunto de alterações)

Após a Fase 3a e após cada componente da Fase 3b, os resultados são comparados com a linha de base. Os
testes seguem `09-testes-de-integracao.md` e `11-execucao-no-xampp.md`, seção 6, e cada teste é
registrado como executado, não executado ou não aplicável.

| Área | O que verificar |
|---|---|
| Integridade dos caminhos | Nenhum CSS, JS, fonte ou imagem "não encontrado", inclusive em `admin/` (`../../`) e nos componentes; nenhuma referência `.html` sobrando |
| Navegação | Fluxos de `03-fluxos-de-navegacao.md` iguais à linha de base: público, agendamento, acesso, conta, visitante e painel |
| Menus e itens ativos | Item ativo correto em cada página; menus iguais aos da linha de base; gaveta no celular |
| Login e logout | Login e cadastro demonstrativos com `?destino=`; saída da conta e "Sessão encerrada"; login do painel |
| Acesso às páginas | Proteção demonstrativa conforme o comportamento atual: visitante levado ao login, cliente levado à conta |
| Carregamento de recursos | Igual à linha de base, incluindo recursos externos |
| Responsividade | 360, 390, 768, 1024 e 1440 px, sem rolagem lateral |
| Console | Sem erros novos em relação à linha de base |
| XAMPP | `http://localhost:8081/` por IPv4 e IPv6; páginas com acento no nome (`Q-14`); arquivos internos inacessíveis pelo navegador (teste 14 e seção 7.5 do documento 11) |
| Visual | Capturas iguais às da linha de base e ao Figma |
| Navegadores | Chrome, Edge, Firefox, Safari e um celular real, com a versão registrada (`09-testes-de-integracao.md`, seção 1.1) |

### Fase 4 — Preparação para integração

| # | Atividade | Referência |
|---|---|---|
| 4.1 | Identificar as telas que precisam receber dados do Back-end | `04-dados-por-funcionalidade.md` |
| 4.2 | Identificar os formulários que vão enviar dados | `02-inventario-frontend.md`, seção 2; `06-interface-e-validacoes.md` |
| 4.3 | Documentar os pontos de integração | `05-integracao-backend.md` |
| 4.4 | Alinhar com o responsável pelo Back-end o modelo de comunicação | `Q-01`, `Q-11`, `Q-17` |
| 4.5 | Decidir com o Back-end como a navbar e o menu da conta vão conhecer o estado do usuário | `Q-17` |

Nesta fase **não** são implementados endpoints, banco de dados, autenticação real nem sessões.

## 4. Riscos e decisões pendentes

| Risco ou pendência | Impacto | Tratamento |
|---|---|---|
| Dependência de alinhamento com o Back-end | A integração, a sessão e a navbar dinâmica não podem ser concluídas pelo Front-end | `Q-01`, `Q-11`, `Q-17`; a Fase 4 só prepara |
| Segurança das pastas internas no XAMPP | Configuração aplicada em 19/11/2026: `backend/`, `docs/`, `.git/`, `.github/` e `frontend/components/` sem acesso, confirmado por testes. A exposição de código-fonte de arquivos PHP em `css/`, `js/` e `assets/`, encontrada no primeiro teste, foi corrigida no mesmo dia | `S-04`, `S-05`, `S-06` (resolvido), `Q-16` (concluída); seções 7.5 e 7.8 do documento 11. Testes com arquivos reais só em `assets/`; em `css/` e `js/`, pedidos representativos |
| Conflito dos arquivos de login | `frontend/pages/login.php` (placeholder) ocupava o nome de `login.html` convertido | **Resolvido** em 19/11/2026: placeholder movido para `frontend/legacy/` antes da etapa 3a.2 (`Q-13`) |
| Referências e caminhos | 267 referências funcionais, listas em `navegacao.js`, prefixos `../` e `../../`, caminhos dentro dos componentes | Atualização conferida uma a uma (3a.3); testes de regressão |
| Nomes com acento, maiúscula ou erro de digitação | Falhas de abertura em alguns servidores | `Q-14` resolvida: nomes mantidos; funcionam no XAMPP local; outros servidores não verificados |
| Diferenças de layout entre grupos | Um componente único para grupos diferentes mudaria o visual | Compartilhar só blocos idênticos (seção 2.2) |
| Regressões visuais | Estilos embutidos, 6 variações de Google Fonts e CSS por página podem ser afetados por mudanças no `<head>` | Não unificar fontes nem estilos nesta etapa; comparação visual após cada passo |
| Navbar dependente de estado | Mover a navbar para PHP sem sessão real quebraria a troca entre visitante e cliente | Manter em `navegacao.js` até `Q-17` |
| Dados comerciais inconsistentes | Preços, planos e horários divergem entre telas | `D-01` a `D-10`; a conversão e os componentes mantêm os textos atuais, sem escolher valores |
| Navegação e responsividade após a conversão | Links quebrados ou layout alterado sem ninguém perceber | Testes de regressão completos após 3a e após cada componente em 3b, comparados com a linha de base |
| Ausência de referência anterior à conversão | Sem registro do estado atual, não há como provar que nada mudou | **Resolvido**: linha de base registrada em 19/11/2026 e usada na regressão da conversão |
| Conversão parcial | Páginas apontando para extensões inexistentes | **Não ocorreu**: conversão coordenada em uma única alteração (19/11/2026) |
| `navegacao.js` | 60 referências funcionais, listas de páginas e a página padrão `'index.html'`: um erro quebra a proteção demonstrativa ou causa redirecionamento em laço | Conferência individual (3a.5); fluxos de acesso na regressão |
| Recursos externos | 12 imagens de `placehold.co`, Motion e Google Fonts exigem internet | Registrado em `02-inventario-frontend.md`, seção 4; manter ou substituir as imagens é decisão pendente |
| Situação de `anallise.html` | Localização, comportamento de navegação e classificação documentada divergem | `Q-10`; nenhuma mudança antes da decisão |

## 5. Ordem de execução e autorização

1. Fase 1 — Auditoria (**concluída**)
2. Fase 2 — Preparação (**concluída em 20/11/2026**; especificação de cinco componentes aprovada e
   implementada)
3. Ambiente local — aplicação e testes da configuração da E-06 até concluir a `Q-16`
   (`11-execucao-no-xampp.md`, seção 7). **CONCLUÍDA em 19/11/2026:** configuração aplicada; o bloqueio de
   PHP nos recursos foi reprovado no primeiro teste, corrigido e aprovado no novo teste
4. Linha de base de testes, em `http://localhost:8081/` (**concluída em 19/11/2026**)
5. Pré-condições P.1 a P.5, incluindo `Q-13` e `Q-14` (**atendidas em 19/11/2026**)
6. Fase 3a — Conversão coordenada, seguida dos testes de regressão (**concluída em 19/11/2026**; regressão
   aprovada)
7. Fase 3b — Componentes, com testes de regressão após cada um (**concluída em 20/11/2026**: cinco
   componentes implementados; regressão aprovada)
8. Fase 3c — Integração com a `main` (PR #18 e PR #19): **executada em 27/11/2026**; publicada no
   PR #20; pendências em `Q-18`
9. Fase 4 — Preparação para integração

Cada fase começa somente com autorização explícita. Nem a aprovação da E-06, nem a conclusão da `Q-16`,
nem a conversão concluída autorizam a criação de componentes. A conversão (3a) e a aplicação de componentes (3b)
são alterações separadas, para facilitar a revisão.
