# 08 — Pendências e decisões da equipe

Itens que **não podem ser decididos pelo Front-end**. Nenhum valor abaixo foi escolhido: todos estão
registrados como encontrados no código, com a tela de origem.

## 1. Divergências de dados (PENDENTE)

| ID | Tema | Valores encontrados (arquivo → valor) | Quem decide |
|---|---|---|---|
| **D-01** | Catálogo de serviços | `frontend/pages/index.php`: Corte Simples, Barba Completa, Corte + Barba, Combo Imperial, Corte Infantil, Pigmentação · `frontend/pages/escolha-serviço.php`: os mesmos + Barboterapia · `frontend/pages/inicio-logado.php`: Corte Simples, Corte + Barba, Corte Degradê, Corte + Sobrancelha, Barba Completa, Corte Infantil, Combo Premium, Hidratação Capilar · `frontend/pages/admin/agendamentos.php`: inclui Barboterapia e Visagismo | equipe |
| **D-02** | Preços dos serviços | Barba Completa: R$ 25,00 (`index`, `escolha-serviço`) × R$ 30,00 (`inicio-logado`) · Corte Infantil: R$ 30,00 × R$ 25,00 (`inicio-logado`) · Corte + Barba: R$ 55,00 × R$ 65,00 (`admin/agendamentos`) · Barboterapia: R$ 55,00 (`escolha-serviço`) × R$ 45,00 (`admin/agendamentos`) | equipe |
| **D-03** | Duração dos serviços | Durações aparecem só em `index` e `escolha-serviço`; serviços exclusivos de outras telas não têm duração | equipe |
| **D-04** | Nomes e preços dos planos | `frontend/pages/index.php`: Bronze R$ 49,90 · Prata R$ 99,90 · Ouro R$ 159,90 × `frontend/pages/meu-plano.php`: Bronze R$ 49,90 · Prata R$ 79,90 · Gold R$ 119,90 | equipe |
| **D-05** | Plano atual do cliente de demonstração | Bronze (`meu-plano`) × Plano Prata Mensal (`inicio-logado`) × Plano Barbeiro (`rotine`) | equipe |
| **D-06** | Horário de funcionamento | Cartão da unidade em `index` e `inicio-logado`: segunda a sexta 08h00–20h00, sábado 08h00–16h00, intervalo 13h00–14h00 × rodapé de `index`, `portfolio` e `inicio-logado`: segunda a sexta 09h–20h, sábado 09h–18h. Divergência também presente no Figma | equipe |
| **D-07** | Horários e intervalo de agendamento | `escolha-horario`: 09:00–11:30 e 14:00–18:00, de 30 em 30 minutos (sem horários entre 12h e 14h, enquanto o cartão da unidade indica intervalo de 13h às 14h) · `admin/agendamentos`: 14:00–16:30 | equipe |
| **D-08** | Nível × plano | Resolvida em 04/12/2026: o indicador de nível associado à pontuação foi retirado da navegação; o programa de pontos não será usado. | resolvida |
| **D-09** | Regras de pontuação | Pontos e recompensas não serão usados. Decisão da equipe em 04/12/2026; telas antigas ficam sem links na navegação e os arquivos são mantidos. | resolvida |
| **D-10** | Item "Endereços" | **Resolvida em 06/12/2026:** o item foi retirado dos menus da conta e de visitante. A entrega de produtos continua fora do escopo e não há tela logada. | resolvida |

## 2. Dúvidas para o responsável pelo Back-end (PENDENTE)

| ID | Dúvida |
|---|---|
| **Q-01** | Forma de integração: o servidor devolve dados ao JavaScript ou monta as páginas? Qual formato e meio de comunicação? (A conversão para `.php` — E-05 — permite as duas formas e não resolve esta dúvida.) |
| **Q-02** | Quais dados oficiais (D-01 a D-09) vêm do servidor e quem os cadastra? |
| **Q-03** | No agendamento, o cliente pode escolher "qualquer profissional"? |
| **Q-04** | **Resolvida em 06/12/2026:** o agendamento exige conta de cliente autenticada. Visitantes são redirecionados para `login.php` antes de acessar qualquer etapa, inclusive datas e horários. |
| **Q-05** | Cadastro: campos obrigatórios, regras de senha, formato do telefone, idade mínima, entrada automática ou confirmação por e-mail? |
| **Q-06** | Planos: como é a contratação e a cobrança? O upgrade proporcional mostrado no Figma vale? |
| **Q-07** | Resolvida em 04/12/2026: cada barbeiro tem perfil separado, consulta e cancela somente a própria agenda; o administrador pode consultar e cancelar agendamentos de todos os barbeiros. **Estado do código atualizado em 06/12/2026:** o banco confirmado não possui `profissional_usuarios`; o acesso individual está desativado até que o schema seja definido para suportá-lo. |
| **Q-08** | Agendamento: lista de status, prazo para cancelar e reagendar, significado de "pendente". **Decisão de 06/12/2026:** o cliente pode cancelar em `meusAgendamentos.php` qualquer agendamento com status `confirmado` e data/hora futuras, sem antecedência mínima; o registro passa para o status `cancelado` e para o histórico. Reagendamento, lista oficial de status e o significado de "pendente" continuam pendentes. |
| **Q-09** | Foto de perfil: formatos aceitos, tamanho máximo, onde é armazenada |
| **Q-10** | `frontend/pages/anallise.php` (analytics) entra no painel? Quem pode ver? Hoje a página fica em `frontend/pages/` (não em `admin/`), é tratada como pública por `navegacao.js` e está documentada como administrativa; sua navbar tem "Resgatar" sem destino (`02-inventario-frontend.md`, seção 1.4). Nenhuma mudança antes da decisão |
| **Q-11** | Sessão: forma de manter a sessão, duração e funcionamento do "manter conectado" |
| **Q-12** | Destinos ainda inexistentes: recuperação de senha, Termos de Uso, Política de Privacidade, redes sociais (ocorrências em `02-inventario-frontend.md`, seção 3) |
| **Q-13** | Arquivos-modelo `frontend/pages/login.php` (placeholder obsoleto, que ocupava o nome da tela real de login após a conversão) e `frontend/template_inicial.php`: continuam no projeto? **Resolvida em 19/11/2026 (decisão do responsável pelo projeto, executada na conversão):** o placeholder foi movido sem alteração para `frontend/legacy/login.php`, fora da raiz pública (sem endereço HTTP), liberando o nome para a tela real; `frontend/template_inicial.php` foi mantido no local, sem alteração. Os dois arquivos continuam no projeto; uma eventual exclusão definitiva não foi decidida. Os requisitos do placeholder estão preservados em `07-autenticacao-e-sessao.md`, seção 6. |
| **Q-14** | Na conversão para `.php`, padronizar nomes com acento, maiúscula ou erro de digitação (`escolha-serviço`, `Finalização-de-agendamento`, `anallise`) ou manter os nomes atuais? **Resolvida em 19/11/2026 (decisão do responsável pelo projeto, executada na conversão):** os nomes atuais foram **mantidos**, inclusive acentos, maiúscula e `anallise` (`frontend/pages/escolha-serviço.php`, `frontend/pages/Finalização-de-agendamento.php`, `frontend/pages/anallise.php`). No XAMPP local essas páginas abriram normalmente nos testes; o comportamento em outros servidores não foi verificado. |
| **Q-15** | Página de entrada no XAMPP. **Respondida pela E-06 revisada e confirmada em teste real (19/11/2026):** `http://localhost:8081/` abre o `index` da raiz pública `frontend/pages/` (`index.php` desde a conversão de 19/11/2026; antes, `index.html`) — `11-execucao-no-xampp.md`, seção 7.4 |
| **Q-16** | Estrutura e proteção do ambiente local. A estrutura foi aprovada na E-06 revisada (VirtualHost na porta 8081, raiz `frontend/pages/`, Alias somente para `css`, `js` e `assets`). Configuração **aplicada e testada em 19/11/2026** (`11-execucao-no-xampp.md`, seção 7): escutas locais, VirtualHost, Alias, bloqueio das pastas internas, recursos, console e atualização pelo OneDrive aprovados. O primeiro teste de bloqueio de PHP nas pastas de recursos foi **reprovado** (código-fonte entregue ao navegador — `S-06`); a correção foi aplicada no mesmo dia e o novo teste foi **aprovado** (seção 7.8), com arquivos reais em `assets/` e pedidos representativos, sem arquivos reais, em `css/` e `js/`. **CONCLUÍDA em 19/11/2026**: todos os critérios da seção 7.7 atendidos. A conclusão não autoriza a conversão das páginas nem a criação de componentes. A exposição futura dos arquivos do Back-end não é definida por esta configuração (`Q-01`); o responsável pelo Back-end deve ser informado, sem que isso seja pré-requisito do ambiente local. Ver `S-04` e `S-05` |
| **Q-18** | Contrato das telas reais da `main` com a interface (27/11/2026): (1) nomes dos campos e fluxo depois do login e do cadastro (hoje o login ignora `?destino=` e o cadastro não entra na conta); (2) como as páginas da área do cliente conhecerão o usuário real em vez do cliente fictício; a pontuação foi descartada em 04/12/2026; (3) proteção das páginas legadas `admin/agendamentos.php` e `admin/profissionais.php` e login único: **proteção e redirecionamento ao login único aplicados em 04/12/2026**; a agenda integrada está em `admin/agenda.php`; (4) `remember` e "Esqueceu a senha?" (`Q-12`); (5) telefone obrigatório e CPF, conforme as regras `RN-CLI-01` e `RN-CLI-02` do `README.md` da raiz; (6) comportamento com o banco desligado (hoje a página mostra só a mensagem de erro); (7) `admin/clientes.php` aponta para `cards.php`, que não existe |
| **Q-17** | Componentes compartilhados entre Front-end e Back-end: quem mantém os componentes que dependem de dados do servidor (navbar com nome do cliente, menu da conta, painel)? Como a página vai conhecer o estado do usuário quando a navbar sair do `localStorage` de demonstração? A informação de pontos foi retirada da navegação em 04/12/2026. Até essa definição, a navbar e o menu da conta continuam gerados por `frontend/js/navegacao.js` (`12-plano-implementacao-frontend.md`, seção 2.2) |

## 3. Avisos de segurança para o responsável pelo Back-end

| ID | Aviso | Recomendação |
|---|---|---|
| **S-01** | `backend/config/connection.database.php` está versionado com usuário e senha padrão do banco. O `.gitignore` protege outro nome (`backend/config/database.php`). | Ver seção 3.1. **O Front-end não alterou esse arquivo nem o `.gitignore`.** |
| **S-02** | O mesmo arquivo exibe a mensagem técnica do erro de conexão para o usuário (`die(... $e->getMessage())`). | Avaliar exibir mensagem genérica e registrar o detalhe apenas no servidor. |
| **S-03** | Resolvido em 04/12/2026: as páginas legadas `admin/agendamentos.php` e `admin/profissionais.php` agora exigem perfil admin; `admin/login.php` redireciona ao login único. A agenda real fica em `admin/agenda.php`. | Revisar o restante das telas legadas em decisão separada. |
| **S-04** | Na estrutura anterior, o repositório ficava na pasta pública do Apache, incluindo `backend/`, `docs/` e `.git/`. A cópia em `C:\xampp\htdocs\estilobarbearia\` foi removida intencionalmente. A estrutura aprovada na E-06 revisada não mapeia `backend/`, `docs/`, `.git/`, `.github/` nem `frontend/components/` para nenhum endereço (`11-execucao-no-xampp.md`, seção 1). | Configuração aplicada em 19/11/2026. Os 45 pedidos por HTTP a pastas internas, arquivos ocultos, listagens, tentativas de sair da raiz e recursos herdados do XAMPP foram bloqueados sem entregar conteúdo interno (`11-execucao-no-xampp.md`, seção 7.5), e mantiveram os resultados ao serem repetidos depois da correção do `S-06`. A ressalva sobre arquivos PHP nas pastas de recursos foi resolvida (`S-06`). |
| **S-05** | Antes da E-06 revisada, foi verificado por leitura que o Apache do XAMPP escuta em todas as interfaces de rede (portas 80 e 443), que há regras de firewall permitindo entrada do Apache no perfil Público e que `ServerTokens Full`, `ServerSignature On`, `TraceEnable` com valor padrão e `expose_php=On` revelam versões e detalhes do servidor. | **Aplicado e testado em 19/11/2026:** escuta só em `127.0.0.1` e `::1` (portas 80, 443 e 8081), conexão pelo IP da rede recusada, `Server: Apache` sem versão, sem `X-Powered-By`, `TRACE` recusado (`11-execucao-no-xampp.md`, seção 7.4). As regras de firewall foram mantidas, conforme decidido. |
| **S-06** | Teste de 19/11/2026: com `php_admin_flag engine off`, um arquivo `.php` colocado em `frontend/css/`, `frontend/js/` ou `frontend/assets/` não é executado, mas o Apache entrega seu **código-fonte** ao navegador. Hoje não existe nenhum arquivo PHP nessas pastas. | **RESOLVIDO em 19/11/2026.** Correção aplicada somente em `httpd-vhosts.conf`: `<FilesMatch "(?i)\.(php[0-9]?|pht|phtml|phps|phar)$">` com `Require all denied` em cada um dos três diretórios, mantendo `php_admin_flag engine off` como defesa adicional. Novo teste aprovado: arquivos reais em `frontend/assets/` com as extensões em minúsculas e maiúsculas e variantes de URL negados, sem entregar o marcador nem o código-fonte; em `frontend/css/` e `frontend/js/`, pedidos representativos negados, **sem criação de arquivos reais** nessas pastas (`11-execucao-no-xampp.md`, seção 7.8). |

### 3.1 Providências para S-01 (responsável pelo Back-end)

> **Se credenciais reais foram enviadas ao GitHub ou a outro repositório remoto, devem ser tratadas como
> potencialmente comprometidas**, mesmo que o arquivo seja corrigido depois: o histórico do Git e cópias
> do repositório (clones, forks, caches) continuam podendo contê-las.

Esta documentação não reproduz os valores do arquivo, e o Front-end não verificou se são reais.
Providências sugeridas, na ordem:

| # | Providência |
|---|---|
| 1 | Identificar se as credenciais do arquivo são reais (usadas em algum banco) ou apenas valores de demonstração do ambiente local |
| 2 | Se forem reais e tiverem sido expostas, **substituir ou revogar** a credencial no banco de dados |
| 3 | Retirar os segredos do código versionado e usar uma configuração externa apropriada (por exemplo, um arquivo local fora do Git ou variáveis de ambiente — a forma é decisão do Back-end) |
| 4 | Corrigir o `.gitignore` para proteger os arquivos efetivamente usados (hoje ele protege `backend/config/database.php`, e o arquivo versionado é `backend/config/connection.database.php`) |
| 5 | Verificar o **histórico do Git** e os **repositórios remotos**, e não apenas a versão atual do arquivo; remover a credencial do histórico, se necessário, é uma operação delicada que deve ser combinada com a equipe |
| 6 | Confirmar que a aplicação continua funcionando (conexão com o banco) após a mudança |

Situação: **PENDENTE** — nenhuma providência foi executada.

## 4. Classificação geral

| Item | Classe |
|---|---|
| Agendamento de serviços; planos mensais; login e cadastro; área do cliente; painel (agendamentos e profissionais); fidelidade ao Figma | NECESSÁRIO |
| Validação no servidor; proteção real de páginas; nunca guardar senha no navegador | NECESSÁRIO |
| O estado em `localStorage` é apenas demonstração e não pode ser usado como sessão real | NECESSÁRIO |
| Páginas de `frontend/pages/` em `.php` e execução pelo XAMPP (E-05, E-06) | NECESSÁRIO (executado: conversão em 19/11/2026; XAMPP aplicado e testado — `Q-16`) |
| Arquitetura do Front-end em PHP tradicional, sem framework, com componentes por `include`/`require` (E-07) | NECESSÁRIO (decidido; páginas convertidas; cinco componentes implementados em 20/11/2026) |
| Plano de fases, componentes candidatos, localização em `frontend/components/` e forma de inclusão (`12-plano-implementacao-frontend.md`) | PROPOSTO |
| Não adotar frameworks, bibliotecas ou etapa de build sem justificativa e aprovação | NECESSÁRIO |
| Núcleo `window.Estilo` (dados centralizados, fonte de dados, erros, mensagens, validação, formulários, avisos) | PROPOSTO |
| Rascunho do agendamento no `sessionStorage` | PROPOSTO |
| Formas de integração A/B; convenções de dados; comportamentos de sessão | PROPOSTO (decisão com o Back-end) |
| Ordem de execução da conversão para `.php` (`10-conversao-para-php.md`, seção 5) | Executada em 19/11/2026 (conversão coordenada) |
| Estados de carregamento, configuração separada, serviços por domínio, controladores por tela | OPCIONAL (quando houver necessidade) |
| Notificações reais; testes automatizados versionados | OPCIONAL |
| Venda de produtos, carrinho, checkout, pedidos e entrega | DESCARTADO (decisão da equipe, E-01) |
| Transformar o projeto em SPA | DESCARTADO (decisão da equipe) |
| Configuração local do VirtualHost na porta 8081 e restrição da escuta do Apache (E-06; `11-execucao-no-xampp.md`, seções 1.4 e 7) | NECESSÁRIO (aplicado e testado em 19/11/2026; bloqueio de PHP nos recursos reprovado e corrigido no mesmo dia — `Q-16` concluída, `S-06` resolvido) |
| Imagens de exemplo de `placehold.co` (12, em 6 páginas): manter, substituir por imagens definitivas ou usar recursos locais (`02-inventario-frontend.md`, seção 4) | PENDENTE (decisão da equipe) |
| Novo texto da meta description de `frontend/pages/index.php`, que ainda menciona produtos (E-01) | PENDENTE (decisão da equipe) |
| Favicon (nenhuma das 33 páginas tem) | OPCIONAL (melhoria pendente de avaliação) |
| Recursos aparentemente não utilizados (`frontend/css/style.css`, `frontend/assets/icons/menu.png`): manter ou remover | PENDENTE (nenhum arquivo foi excluído) |
| Linha de base de testes antes da conversão (`12-plano-implementacao-frontend.md`, seção 3) | Executada em 19/11/2026 (`09-testes-de-integracao.md`, seção 6); regressão da conversão aprovada (seção 7) |
| D-01 a D-10; Q-01 a Q-12, Q-17 e Q-18 (inclui analytics — `Q-10`, recuperação de senha — `Q-12`, componentes com dados do servidor — `Q-17`; `Q-13` e `Q-14` resolvidas na conversão, `Q-15` confirmada em teste e `Q-16` concluída, todas em 19/11/2026); providências de S-01 a S-03 | PENDENTE |

## 5. Registro de decisões

Modelo para registrar cada decisão tomada:

| Data | ID | Decisão | Quem decidiu | Impacto no Front-end |
|---|---|---|---|---|
| 18/11/2026 | E-06 (revisão) | Execução direta do repositório pelo Apache do XAMPP, em VirtualHost local na porta 8081 (ver E-06). Substitui a versão anterior: "Execução do projeto pelo XAMPP, em `C:\xampp\htdocs\estilobarbearia\`" | responsável pelo projeto | Endereços passam a `http://localhost:8081/...`; o projeto deixa de usar `htdocs`; `Q-15` respondida (a confirmar em teste); configuração e testes em `Q-16` |
| 19/11/2026 | E-06 (aplicação) | Configuração aplicada no XAMPP. Diferença em relação à proposta: `Include conf/extra/httpd-vhosts.conf` movido para depois de `httpd-xampp.conf`, para o `php_module` já estar carregado quando o VirtualHost é lido | responsável pelo projeto | Projeto acessível em `http://localhost:8081/`; `Q-15` confirmada; `Q-16` em aberto pelo teste reprovado de bloqueio de PHP nos recursos (`S-06`) |
| 19/11/2026 | Q-16 (correção) | Bloqueio do acesso HTTP a arquivos PHP em `frontend/css/`, `frontend/js/` e `frontend/assets/` por `<FilesMatch>` com `Require all denied`, somente em `httpd-vhosts.conf`, mantendo `php_admin_flag engine off` | responsável pelo projeto | `S-06` resolvido; `Q-16` concluída. Firewall, Back-end, credenciais, `main` e PR #17 não alterados |
| 19/11/2026 | Linha de base | Registro das 33 páginas (então `.html`) em 5 larguras e 2 estados, com 21 testes funcionais (15 aprovados, 6 observados) | responsável pelo projeto | Referência para a regressão (`09-testes-de-integracao.md`, seção 6) |
| 19/11/2026 | Q-13 e Q-14 | Mover o `login.php` antigo para `frontend/legacy/`, manter `template_inicial.php` e manter os nomes atuais das páginas, inclusive acentos e `anallise` | responsável pelo projeto | Pré-condições P.1 e P.2 da conversão atendidas |
| 19/11/2026 | E-05 (execução) | Conversão coordenada das 33 páginas para `.php` e atualização das 267 referências funcionais (205 nas páginas, 60 em `navegacao.js`, 2 em `main.js`) | responsável pelo projeto | Projeto em `.php`; regressão aprovada (`09-testes-de-integracao.md`, seção 7); componentes ainda não implementados |
| 27/11/2026 | E-08 (integração com a `main`) | Merge da `main` (PR #18, login e perfil reais; PR #19, gestão de clientes) na branch do Front-end, com a lógica PHP da `main` e a interface do Figma; `admin.css` da `main` mantido e o do painel demonstrativo renomeado para `admin-painel.css`; a demonstração acompanha o login real e continua nas demais páginas do cliente | responsável pelo Front-end (recomendações aprovadas); pendências com o Back-end em `Q-18` | `login.php`, `cadastro.php`, `meuPerfil.php`, `navegacao.js`, `main.js` e links das páginas do painel da `main` (`12-plano-implementacao-frontend.md`, Fase 3c) |

Decisões já tomadas:

| ID | Decisão | Origem | Situação |
|---|---|---|---|
| E-01 | Sem venda de produtos: carrinho, checkout, pedidos e compras removidos | equipe | Aplicada |
| E-02 | Apenas planos mensais | equipe | Aplicada |
| E-03 | Estado de visitante consistente; páginas do cliente exigem o estado demonstrativo | equipe | Aplicada |
| E-04 | Identidade fictícia única do cliente de demonstração ("Rafael Martins") | equipe | Aplicada |
| E-05 | As 33 páginas de `frontend/pages/` passarão a `.php`; JS, CSS e `frontend/assets/` permanecem como estão | equipe | **Executada em 19/11/2026** (`10-conversao-para-php.md`): as 33 páginas estão em `.php`; `.js`, `.css` e `frontend/assets/` mantiveram extensões e locais, e só `navegacao.js` e `main.js` tiveram as referências de navegação atualizadas; regressão aprovada (`09-testes-de-integracao.md`, seção 7) |
| E-06 | Execução local pelo Apache do XAMPP **diretamente do repositório** (`<pasta do repositório>`), em VirtualHost exclusivo na porta 8081, com acesso somente local por `http://localhost:8081/`. Raiz pública: `frontend/pages/`; por Alias, somente `frontend/css/`, `frontend/js/` e `frontend/assets/`. Sem acesso HTTP direto a `backend/`, `docs/`, `.git/`, `.github/` e `frontend/components/`; componentes carregados por `require`/`__DIR__` | responsável pelo projeto (revisão de 18/11/2026, que substitui a versão anterior — ver o registro acima) | **Aprovada; configuração aplicada em 19/11/2026** (`11-execucao-no-xampp.md`, seção 7). Define o ambiente de execução local do Front-end, não a arquitetura do Back-end. Não autoriza a conversão nem os componentes. Testes aprovados, inclusive o bloqueio de PHP nos recursos após a correção (`Q-16` concluída; `S-06` resolvido) |
| E-07 | Arquitetura do Front-end: PHP tradicional sem framework; páginas independentes (`.html` → `.php`, E-05); componentes compartilhados por `include`/`require` somente onde houver repetição comprovada; HTML/PHP de apresentação, CSS e JavaScript separados; `.js`, `.css` e `frontend/assets/` mantidos; XAMPP como ambiente local de desenvolvimento | equipe | **Aprovada; em execução**: páginas convertidas para `.php` em 19/11/2026 (E-05); cinco componentes compartilhados implementados e validados em 20/11/2026, em `frontend/components/`, usados pelas 14 páginas autorizadas (`12-plano-implementacao-frontend.md`, Fase 3b; `09-testes-de-integracao.md`, seção 8); `head-recursos.php` e `whatsapp-flutuante.php` não foram autorizados. Não define a integração com o Back-end (`Q-01`), a organização das pastas no servidor (`Q-16`) nem a responsabilidade pelos componentes com dados do servidor (`Q-17`) |
| E-08 | Integração com a `main` (PR #18 e PR #19): lógica PHP e sessão da `main` com a interface do Figma nas telas de login, cadastro e perfil; `admin.css` da `main` mantido e o do painel demonstrativo renomeado para `admin-painel.css`; demonstração acompanha o login real e continua nas demais páginas do cliente; Back-end da `main` não alterado | responsável pelo Front-end (recomendações aprovadas em 27/11/2026) | **Executada em 27/11/2026** na branch `frontend-integracao-main` (PR #20). Depende de alinhamento com o Back-end (`Q-18`, `Q-11`, `Q-17`). Não substitui a decisão sobre o login único do painel |
