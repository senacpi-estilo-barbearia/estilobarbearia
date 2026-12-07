# 03 — Fluxos de navegação
> **Atualizacao de banco de 06/12/2026:** a instalacao cria somente `usuarios`, `profissionais`, `profissional_servicos`, `servicos` e `agendamentos`. O acesso individual de barbeiros depende da tabela ausente `profissional_usuarios`.

Estado atual da navegação, conferido no código. "Cliente" é o estado de demonstração mantido por
`frontend/js/navegacao.js`; não é uma sessão real.

> Desde a conversão de 19/11/2026 (E-05), as páginas e os links usam a extensão `.php`. Os fluxos são os
> mesmos de antes da conversão (confirmado pelos testes de regressão em `09-testes-de-integracao.md`,
> seção 7).

## 1. Estrutura geral

```
Público ── navbar pública (Início · Serviços · Portfólio · Meu Plano · Entrar/Registrar)
  frontend/pages/index.php ─┬─ frontend/pages/portfolio.php
                             ├─ agendamento (seção 2)
                             └─ acesso (seção 3)

Cliente ── navbar do cliente (Início · Serviços · Pontuação · Resgatar · Portfólio · Meu Plano · perfil)
  frontend/pages/inicio-logado.php · frontend/pages/pontuacao.php · frontend/pages/meu-plano.php
  └─ nome/foto do perfil ──► área da conta (seção 4)

Visitante na área da conta ── menu de visitante (seção 5)

Administração ── menu do painel (seção 6), independente do site
```

As navbars do topo e o menu lateral da conta do cliente são montados por `frontend/js/navegacao.js`
a partir de um modelo único. O menu de visitante e o menu do painel são HTML fixo nas próprias páginas.

## 2. Agendamento

```
frontend/pages/escolha-serviço.php
  └─ Próximo ─► frontend/pages/escolha-profissional.php
                   └─ Próximo ─► frontend/pages/escolha-data.php
                                    └─ Próximo ─► frontend/pages/escolha-horario.php
                                                     └─ Confirmar ─► frontend/pages/Finalização-de-agendamento.php
                                                                        └─ Voltar à página inicial ─► início*
```

- Cada etapa tem "Voltar" para a anterior; "Voltar" da primeira etapa leva ao início*.
- Entradas no fluxo: "Fazer Agendamento", "Agendar" e "Iniciar agora" (início), "Serviços" (navbar
  do cliente), "Novo agendamento" (Meus agendamentos), "Fazer Agendamento" e "Agendar novamente"
  (Minha rotina).
- **Limitação registrada na época:** nenhuma escolha era feita nem guardada; a confirmação era fixa.

> **Atualização de 06/12/2026:** o fluxo foi integrado ao banco e passou a exigir cliente autenticado.
> As cinco etapas redirecionam visitantes para `login.php` antes de qualquer `POST`. Os botões de
> agendamento da página inicial (`Fazer Agendamento`, `Iniciar agora` e `Agendar`) entram por
> `admin/login.php`, que redireciona para o login único em `login.php`.

> **Correção de navegação de 06/12/2026:** `rotine.php` e `notificacao.php` foram removidas. Os links de
> início e conta do cliente agora levam a `meuPerfil.php`, e os itens “Minha rotina” e “Notificações”
> saíram do menu da conta.

> **Atualizacao administrativa de 06/12/2026:** as telas `admin/pedidos.php`, `admin/produtos.php` e `admin/portfolio.php` foram removidas. Os itens Pedidos, Produtos e Portfolio tambem foram retirados das barras laterais do painel.

> O resumo de `admin/index.php` deixou de consultar `produtos`, tabela ausente do banco atual.

## 3. Acesso (login e cadastro)

```
"Entrar/Registrar" ─► frontend/pages/login.php ⇄ frontend/pages/cadastro.php
login/cadastro demonstrativo ─► página pedida (?destino=) ou frontend/pages/inicio-logado.php
```

- Página exclusiva do cliente aberta por visitante → `frontend/pages/login.php?destino=<página>`.
- O destino só é aceito se estiver na lista de páginas do cliente.
- "Assinar" nos planos do início → login (visitante) ou `frontend/pages/meu-plano.php` (cliente).

## 4. Área da conta do cliente

Menu lateral (9 itens, na ordem):

| Item | Destino |
|---|---|
| Minha rotina | `frontend/pages/rotine.php` |
| Meu perfil | `frontend/pages/meuPerfil.php` |
| Meus agendamentos | `frontend/pages/meusAgendamentos.php` |
| Endereços | **sem destino** (sem tela na área logada — `D-10`) |
| Meu plano | `frontend/pages/meu-plano.php` |
| Pontuação | `frontend/pages/pontuacao.php` |
| Segurança | `frontend/pages/seguranca.php` |
| Notificações | `frontend/pages/notificacao.php` |
| Privacidade e conta | `frontend/pages/privacidadeConta.php` |

> **Atualização de 06/12/2026:** `rotine.php` e `notificacao.php` foram excluídas do repositório. O menu
> da conta gerado por `frontend/js/navegacao.js` passou a ter cinco itens: Meu perfil, Meus agendamentos,
> Endereços (sem destino), Segurança e Privacidade e conta. Na mesma data, o menu foi reduzido a dois
> itens — Meu perfil e Meus agendamentos —, e `seguranca.php`, `privacidadeConta.php` e
> `privacidadeContaConfirmar.php` também foram excluídas. A tabela acima é o registro histórico.

Ações do menu: "Voltar ao meu perfil" → `frontend/pages/meuPerfil.php`; "Sair da conta" →
`frontend/pages/sair-da-conta.php`.

> **Atualização de 06/12/2026:** depois de confirmar um agendamento, o cliente pode abrir
> `meusAgendamentos.php` e ver o próximo horário e o histórico. A mesma informação resumida aparece em
> `meuPerfil.php`, no bloco “Próximo agendamento”. As duas páginas leem o model `Agendamento` e só
> mostram registros do próprio cliente.
>
> **Atualização de 06/12/2026 (cancelamento):** em `meusAgendamentos.php`, o cliente cancela um horário
> confirmado e futuro pelo botão de lixeira do card ou da tabela de futuros. Depois da confirmação e do
> `POST` com CSRF, a página recarrega com aviso de sucesso; o registro sai de “próximos” e aparece como
> “Cancelado” no histórico, e o agendamento seguinte assume o destaque.

Saída:

```
frontend/pages/sair-da-conta.php
  ├─ Permanecer na conta ─► frontend/pages/meuPerfil.php
  └─ Sair e voltar ao início ─► (limpa o estado de demonstração) ─► frontend/pages/sessao-encerrada.php
```

## 5. Área de visitante

Menu lateral fixo (2 itens): Meu perfil e Meus agendamentos — ambos apontando para as páginas
`frontend/pages/visitante-*.php`. As telas convidam a entrar ou criar conta.

> **Atualização de 06/12/2026:** os itens “Minha rotina”, “Notificações”, “Endereços”, “Segurança” e
> “Privacidade e conta” saíram do menu de visitante, acompanhando o menu da conta. As páginas
> `visitante-minha-rotina.php`, `visitante-notificacoes.php`, `visitante-enderecos.php`,
> `visitante-seguranca.php` e `visitante-privacidade.php` não estão mais no repositório.

Cliente que abrir uma tela de visitante é levado à versão equivalente da conta
(tabela em `02-inventario-frontend.md`, seção 1.3).

## 6. Administração

```
frontend/pages/admin/login.php ─► frontend/pages/admin/agendamentos.php ⇄ frontend/pages/admin/profissionais.php
menu do painel: "Ver site da barbearia" ─► frontend/pages/index.php · "Sair da conta" ─► frontend/pages/admin/login.php
```

- Não existe link para o painel a partir do site; o acesso é pelo endereço.
- `frontend/pages/anallise.php` não tem link de entrada (`Q-10`). Fica fora de `frontend/pages/admin/`
  e é tratada por `frontend/js/navegacao.js` como página pública. Sua navbar fixa leva a páginas
  públicas e a `frontend/pages/pontuacao.php`, exclusiva do cliente, para onde o visitante é levado ao
  login. Ver a divergência descrita em `02-inventario-frontend.md`, seção 1.4.

## 7. Destinos que dependem do estado

| Elemento | Visitante | Cliente |
|---|---|---|
| "Início" (navbars, agendamento, confirmação) | `frontend/pages/index.php` | `frontend/pages/inicio-logado.php` |
| "Assinar" (planos do início) | `frontend/pages/login.php` | `frontend/pages/meu-plano.php` |
| Navbar das páginas compartilhadas | pública | do cliente |

## 8. Links ainda sem destino

"Esqueceu a senha?" (login), Termos de Uso e Política de Privacidade (cadastro), "Resgatar" (navbar de
`frontend/pages/anallise.php`), Instagram e Facebook (rodapé), "Esqueci minha senha" (painel — exibe
aviso). Os destinos dependem de decisões da equipe (`Q-12`; "Resgatar" de `anallise` também de `Q-10`).
Nenhum destino foi criado.
