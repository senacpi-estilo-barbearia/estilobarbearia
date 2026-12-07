# 07 — Autenticação e sessão (necessidades da interface)

> **Atualização de 06/12/2026:** o banco atual oferece perfis `cliente` e `admin`. O login rejeita o perfil legado `barbeiro`; as rotas de agenda e acesso não consultam `profissional_usuarios`, tabela ausente do schema confirmado.

A autenticação real é responsabilidade do Back-end. Este documento descreve **como a interface
deve se comportar** em cada situação.

## 1. Situação atual (demonstração)

- `frontend/js/navegacao.js` mantém o estado visitante × cliente em `localStorage`
  (chave `estilo-barbearia:sessao-demo`).
- **Isso não é autenticação nem segurança:** qualquer pessoa pode alterar o valor pelo navegador.
- O login e o cadastro do cliente apenas gravam o marcador; nenhum dado é verificado ou enviado.
- O painel administrativo tem login independente, que só valida o formato, e **nenhuma proteção** de páginas.

### 1.1 Integração com o login real (27/11/2026)

A `main` trouxe login, cadastro, perfil e logout reais (sessão PHP, CSRF e banco; PRs #18 e #19). A
branch passou a conviver com os dois modelos:

- `login.php`, `cadastro.php` e `meuPerfil.php` enviam os formulários ao servidor. A interface é a do Figma;
  a lógica PHP é a da `main`, sem alteração.
- `login.php` só é exibido a quem **não** tem sessão (o servidor redireciona quem tem) e declara
  `data-sessao-real="nenhuma"`; `meuPerfil.php` só é exibido a um cliente logado e declara
  `data-sessao-real="cliente"`. O `navegacao.js` lê esse atributo e acerta o marcador da demonstração, para
  a área do cliente continuar navegável com o login real e voltar ao modo visitante depois de sair.
  Isso **não é segurança**: a proteção real é a do servidor, e o atributo é estático.
- `SessaoDemo.sair()` também chama `logout.php` (quando existe sessão real) para encerrar a sessão.
- `main.js` não intercepta formulários nem botões de formulários com `action`.
- Limites: o login do servidor ignora `?destino=` (o cliente sempre vai para `meuPerfil.php`); "Lembrar de
  mim" e "Esqueceu a senha?" continuam sem função; o nome e os pontos das demais páginas do cliente (navbar,
  `inicio-logado`) seguem sendo os do cliente fictício; o login do painel demonstrativo
  (`admin/login.php`) e as telas de agendamentos e profissionais **não** têm proteção no servidor.
- Pendente com o Back-end: `Q-11`, `Q-17` e `Q-18`.

Interface pública já existente, que a integração deve preservar:

| Elemento | Função |
|---|---|
| `SessaoDemo.logado` | indica se há cliente |
| `SessaoDemo.entrar()` | conclui o login e segue para o destino |
| `SessaoDemo.sair()` | encerra a sessão |
| `data-href-cliente` | destino alternativo de um link quando há cliente |
| `data-sair-demo` | elemento que encerra a sessão ao ser clicado |

## 2. Estados e papéis

### Atualização de 06/12/2026 — confirmação de saída

`frontend/pages/sair-da-conta.php` exige uma sessão PHP autenticada, recarrega a conta pelo model
`Usuario` e exibe o nome e a inicial reais do usuário. Se a sessão não existir ou a conta não puder ser
encontrada, redireciona para o login; a tela não usa mais o nome fixo “Rafael”.

| Estado | Navegação | Pode acessar |
|---|---|---|
| Visitante | navbar pública; menu de visitante na área da conta | páginas públicas e de visitante |
| Cliente | navbar do cliente; menu da conta | páginas públicas e exclusivas do cliente |
| Administrador | menu do painel | painel administrativo |
| Barbeiro | menu da agenda profissional | agenda do próprio cadastro e cancelamento de horários confirmados |

## 3. Comportamentos esperados (PROPOSTO)

| Situação | Comportamento da interface |
|---|---|
| Abrir qualquer página | Conhecer o estado atual (consultando o servidor ou recebendo da página — `Q-01`) antes de montar a navbar |
| Login concluído | Seguir para a página pedida (`?destino=`, apenas páginas da lista permitida) ou para `frontend/pages/inicio-logado.php` |
| Login recusado | Mensagem de credenciais inválidas, sem informar se o e-mail existe |
| Cadastro concluído | Entrar automaticamente ou pedir confirmação — `Q-05` |
| Logout | Encerrar no servidor e exibir `frontend/pages/sessao-encerrada.php` |
| Sessão expirada | Avisar, guardar a página atual e levar ao login com `?destino=` |
| Acesso negado | Exibir aviso ou tela de permissão negada, sem redirecionamentos em sequência |
| Página exclusiva aberta por visitante | Levar ao login com `?destino=` (comportamento atual) |
| Página de visitante aberta por cliente | Levar à versão equivalente da conta (comportamento atual) |
| Voltar do navegador após sair | Não mostrar dados da conta (já tratado para páginas restauradas do cache) |

## 4. Regras de segurança para o Front-end

- **NECESSÁRIO:** a proteção real das páginas e dos dados é feita no servidor; a do navegador é só conveniência.
- **NECESSÁRIO:** nunca guardar senha no `localStorage` ou `sessionStorage`.
- **PROPOSTO:** não guardar credenciais ou tokens de acesso em armazenamento do navegador acessível por
  JavaScript; seguir a orientação do Back-end (`Q-11`).
- **PROPOSTO:** enviar formulários sensíveis apenas pela forma definida pelo Back-end (ex.: sem dados na URL).
  Hoje `frontend/pages/admin/login.php` não define `method` e, sem JavaScript, enviaria a senha na URL.
- **PROPOSTO:** o retorno pós-login (`?destino=`) aceita somente páginas internas da lista permitida.

## 5. Pendências relacionadas

`Q-01` (forma de integração), `Q-05` (cadastro), `Q-07` (papéis), `Q-11` (forma da sessão, duração,
"manter conectado"). A `Q-13` (placeholder antigo de login) foi resolvida para a conversão em
19/11/2026: o arquivo foi movido para `frontend/legacy/login.php`.

## 6. Requisitos registrados no placeholder antigo (hoje `frontend/legacy/login.php`)

### Decisão da equipe em 04/12/2026 — acesso de barbeiros

- Cada barbeiro tem uma conta com perfil separado `barbeiro`, vinculada a um cadastro da tabela `profissionais`.
- O barbeiro consulta somente os agendamentos atribuídos a ele e pode cancelar horários confirmados da própria agenda.
- O administrador continua podendo consultar a agenda de todos os profissionais e cancelar qualquer agendamento confirmado.
- O perfil de barbeiro não pode acessar as páginas administrativas gerais.

O placeholder obsoleto do modelo do curso, que ficava em `frontend/pages/login.php` e foi movido sem
alteração para `frontend/legacy/login.php` (`Q-13`), traz em seu comentário os requisitos abaixo. Eles
ficam preservados aqui para que não se percam caso o arquivo seja removido no futuro.

| # | Requisito do placeholder | Responsável | Situação |
|---|---|---|---|
| 1 | Formulário de login | Front-end | Existe em `frontend/pages/login.php` (cliente) e `frontend/pages/admin/login.php` (painel), sem envio real |
| 2 | Autenticação consultando usuários no MySQL | Back-end | Não implementada |
| 3 | Verificação da senha com `password_verify()` (senhas armazenadas com hash, nunca em texto puro) | Back-end | Não implementada |
| 4 | Sessão PHP | Back-end | Não implementada; hoje há apenas o estado de demonstração (`localStorage`) |
| 5 | Redirecionamento para área administrativa protegida | Back-end (proteção) e Front-end (navegação) | Não implementado; o painel não tem proteção (`S-03`). O projeto tem hoje dois logins (cliente e painel) — como esse requisito se aplica a cada um depende de `Q-07` |

O README do projeto também orienta: validar no servidor os dados recebidos, usar consultas preparadas e
não armazenar senhas em texto puro — orientações para o Back-end, registradas aqui como referência.
