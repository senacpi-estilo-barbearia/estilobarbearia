# 10 — Conversão das páginas para `.php` (executada em 19/11/2026)

> **Decisão da equipe (E-05):** as 33 páginas de `frontend/pages/` passarão a usar a extensão `.php`.
> **Executada em 19/11/2026**, por uma conversão coordenada: as 33 páginas foram renomeadas e as 267
> referências funcionais foram atualizadas na mesma alteração. Os nomes atuais foram mantidos (`Q-14`) e o
> placeholder antigo de login foi movido para `frontend/legacy/` (`Q-13`). A regressão contra a linha de
> base foi aprovada (`09-testes-de-integracao.md`, seção 7).
>
> Este documento registra o que foi planejado e o que foi feito. Os nomes `.html` aparecem aqui como
> registro do estado anterior à conversão.
>
> **Atualização de 06/12/2026:** `rotine.php` e `notificacao.php` foram excluídas do repositório depois
> da conversão. A tabela abaixo continua registrando a conversão executada em 19/11/2026.

## 1. O que mudou e o que não mudou

| Item | Na conversão |
|---|---|
| Páginas em `frontend/pages/` e `frontend/pages/admin/` | `.html` → `.php` (33 páginas) |
| Scripts em `frontend/js/` | continuam `.js`; só `navegacao.js` e `main.js` tiveram as referências de navegação atualizadas |
| Estilos em `frontend/css/` | continuam `.css`, sem alteração |
| Imagens e ícones em `frontend/assets/` | permanecem no mesmo lugar, sem alteração |
| Conteúdo visual das páginas | não mudou: cada `.php` é idêntico ao `.html` original, salvo a troca de extensão nas referências |
| Lógica de servidor | **não fez parte da conversão**; continua sendo responsabilidade do Back-end |

Trocar a extensão permite que o Apache execute as páginas com PHP. Isso **não define** a forma de
integração com o Back-end (`Q-01`): com páginas `.php`, os dados ainda podem ser montados no servidor
ou buscados pelo JavaScript.

## 2. Nomes das 33 páginas antes e depois da conversão

| # | Antes (`.html`) | Depois (`.php`) |
|---|---|---|
| 1 | `frontend/pages/index.html` | `frontend/pages/index.php` |
| 2 | `frontend/pages/portfolio.html` | `frontend/pages/portfolio.php` |
| 3 | `frontend/pages/login.html` | `frontend/pages/login.php` — o nome era ocupado pelo placeholder antigo, movido antes da conversão (seção 3) |
| 4 | `frontend/pages/cadastro.html` | `frontend/pages/cadastro.php` |
| 5 | `frontend/pages/escolha-serviço.html` | `frontend/pages/escolha-serviço.php` (acento no nome mantido — `Q-14`) |
| 6 | `frontend/pages/escolha-profissional.html` | `frontend/pages/escolha-profissional.php` |
| 7 | `frontend/pages/escolha-data.html` | `frontend/pages/escolha-data.php` |
| 8 | `frontend/pages/escolha-horario.html` | `frontend/pages/escolha-horario.php` |
| 9 | `frontend/pages/Finalização-de-agendamento.html` | `frontend/pages/Finalização-de-agendamento.php` (acento e maiúscula mantidos — `Q-14`) |
| 10 | `frontend/pages/inicio-logado.html` | `frontend/pages/inicio-logado.php` |
| 11 | `frontend/pages/pontuacao.html` | `frontend/pages/pontuacao.php` |
| 12 | `frontend/pages/meu-plano.html` | `frontend/pages/meu-plano.php` |
| 13 | `frontend/pages/rotine.html` | `frontend/pages/rotine.php` |
| 14 | `frontend/pages/meuPerfil.html` | `frontend/pages/meuPerfil.php` |
| 15 | `frontend/pages/meusAgendamentos.html` | `frontend/pages/meusAgendamentos.php` |
| 16 | `frontend/pages/notificacao.html` | `frontend/pages/notificacao.php` |
| 17 | `frontend/pages/seguranca.html` | `frontend/pages/seguranca.php` |
| 18 | `frontend/pages/privacidadeConta.html` | `frontend/pages/privacidadeConta.php` |
| 19 | `frontend/pages/privacidadeContaConfirmar.html` | `frontend/pages/privacidadeContaConfirmar.php` |
| 20 | `frontend/pages/sair-da-conta.html` | `frontend/pages/sair-da-conta.php` |
| 21 | `frontend/pages/visitante-minha-rotina.html` | `frontend/pages/visitante-minha-rotina.php` |
| 22 | `frontend/pages/visitante-meu-perfil.html` | `frontend/pages/visitante-meu-perfil.php` |
| 23 | `frontend/pages/visitante-alterar-foto.html` | `frontend/pages/visitante-alterar-foto.php` |
| 24 | `frontend/pages/visitante-meus-agendamentos.html` | `frontend/pages/visitante-meus-agendamentos.php` |
| 25 | `frontend/pages/visitante-enderecos.html` | `frontend/pages/visitante-enderecos.php` |
| 26 | `frontend/pages/visitante-seguranca.html` | `frontend/pages/visitante-seguranca.php` |
| 27 | `frontend/pages/visitante-notificacoes.html` | `frontend/pages/visitante-notificacoes.php` |
| 28 | `frontend/pages/visitante-privacidade.html` | `frontend/pages/visitante-privacidade.php` |
| 29 | `frontend/pages/sessao-encerrada.html` | `frontend/pages/sessao-encerrada.php` |
| 30 | `frontend/pages/admin/login.html` | `frontend/pages/admin/login.php` |
| 31 | `frontend/pages/admin/agendamentos.html` | `frontend/pages/admin/agendamentos.php` |
| 32 | `frontend/pages/admin/profissionais.html` | `frontend/pages/admin/profissionais.php` |
| 33 | `frontend/pages/anallise.html` | `frontend/pages/anallise.php` (nome com erro de digitação mantido — `Q-14`) |

Os arquivos `.html` não existem mais. No XAMPP local, os endereços `.html` antigos das 30 páginas de
`frontend/pages/` responderam 404 (os 3 do painel não foram testados individualmente).

## 3. Placeholder antigo de login (`Q-13`)

- Era um **placeholder obsoleto** do modelo do curso em `frontend/pages/login.php`, que não era a tela de
  login do projeto (a tela real era `frontend/pages/login.html`) e ocupava o nome que ela teria depois da
  conversão.
- **Antes da conversão**, foi movido sem alteração (hash conferido) para `frontend/legacy/login.php`, fora
  da raiz pública: não tem endereço HTTP no ambiente local (testado: 404). Sua exclusão definitiva não foi
  decidida.
- Os requisitos de autenticação que ele registra estão preservados em `07-autenticacao-e-sessao.md`,
  seção 6.
- `frontend/template_inicial.php` foi mantido no local, sem alteração (seção 4.1).

## 4. Referências atualizadas

Levantamento anterior à conversão: **269 ocorrências de `.html` em 27 arquivos**, das quais **267 eram
referências funcionais** a páginas. As 267 foram atualizadas para `.php`:

| Onde | Ocorrências totais | Referências funcionais atualizadas | Observação |
|---|---|---|---|
| `frontend/js/navegacao.js` | 61 | 60 | Listas `SOMENTE_CLIENTE` e `SOMENTE_VISITANTE`, página padrão (`'index.php'`), `destinoSeguro`, destinos dos menus, redirecionamentos e `?destino=`. A ocorrência restante é o exemplo `pagina.html` em um comentário (linha 16), mantido |
| `frontend/js/main.js` | 3 | 2 | Destinos de botões e do login demonstrativo. A ocorrência restante é o exemplo `pagina.html` em um comentário (linha 7), mantido |
| Páginas de `frontend/pages/` e `frontend/pages/admin/` (25 arquivos) | 205 | 205 | Links, `data-href`, `data-href-cliente` e o `action` do login do painel (lido por `frontend/js/admin.js`, que não precisou de alteração). Nenhuma estava em comentário |
| **Total** | **269** | **267** | |

- A atualização **não usou substituição global**: só foram trocados os nomes das 33 páginas, dentro de
  atributos (`href`, `data-href`, `data-href-cliente`, `action`) nas páginas e dentro de literais de texto
  nos scripts. As contagens foram conferidas antes de gravar.
- Os 2 comentários com `pagina.html` não são links e ficaram como estavam.
- Em `frontend/pages/admin/agendamentos.php` e `frontend/pages/admin/profissionais.php`, `login.php`
  aponta para o login do **painel** (`frontend/pages/admin/login.php`), não para o do cliente.
- As referências a páginas nos documentos de `docs/` que descrevem o estado atual foram revisadas depois
  da conversão (passo 6 da seção 5); registros históricos mantêm os nomes `.html` da época.

### 4.1 Referência fora das páginas: `frontend/template_inicial.php`

`frontend/template_inicial.php` (linha 34) contém o link `pages/login.php`. O arquivo **não foi alterado**
(`Q-13`).

| Momento | Destino do link |
|---|---|
| Antes da conversão | O placeholder obsoleto `frontend/pages/login.php` |
| Depois da conversão | A tela real de login do cliente (`frontend/pages/login.php`, convertida de `frontend/pages/login.html`) |

Pela E-06, `frontend/template_inicial.php` fica **fora da raiz pública** e não tem endereço HTTP no
ambiente local; o link só é relevante se o arquivo for aberto por outro meio.

As páginas não tinham caminhos absolutos (`/frontend/...`), trechos `<?` nem marca BOM, e por isso são
entregues pelo PHP exatamente como estão (verificado: saída idêntica ao arquivo nas 33 páginas).

## 5. Ordem seguida na conversão

1. Resolver `Q-13` e `Q-14` — **feito em 19/11/2026** (placeholder movido para `frontend/legacy/`;
   nomes mantidos).
2. Registrar a linha de base de testes com as páginas ainda em `.html` — **feito em 19/11/2026**
   (`09-testes-de-integracao.md`, seção 6).
3. Renomear as 33 páginas para `.php`, sem alterar o conteúdo — **feito em 19/11/2026**.
4. Atualizar as 267 referências funcionais de forma coordenada com o passo 3 e revisar o link de
   `frontend/template_inicial.php` — **feito em 19/11/2026**, na mesma alteração.
5. Executar os testes, comparando com a linha de base — **feito em 19/11/2026**
   (`09-testes-de-integracao.md`, seção 7).
6. Atualizar a documentação para refletir o novo estado — feito nesta revisão.

A conversão foi feita como um conjunto coerente, em uma alteração própria e separada de qualquer outra
mudança, sem divisão em lotes. Antes de começar, foi feita uma cópia integral de `frontend/` fora do
repositório.

Os componentes compartilhados por `include`/`require` (E-07) **não fizeram parte desta conversão**: são
aplicados depois, em outra alteração, com as páginas já em `.php` e testadas
(`12-plano-implementacao-frontend.md`, fase 3b).
