# 05 — Necessidades de integração com o Back-end

> **Atualização de schema de 06/12/2026:** o banco informado pela equipe possui somente `usuarios`,
> `profissionais`, `profissional_servicos`, `servicos` e `agendamentos`. `backend/migrations/apply.php`
> executa apenas `000_usuarios.sql`, `001_agendamentos.sql` e `002_admin_catalogos.sql`; a migração 002
> cria somente o vínculo profissional-serviço. Os scripts 003 a 005 continuam no repositório como legado
> e não são aplicados. O acesso individual de barbeiros foi desativado porque depende de
> `profissional_usuarios`, ausente do schema confirmado. Nenhuma migração foi executada no banco.

Lista das **operações** que a interface precisa, descritas pelo que fazem — não por rotas, métodos
ou tecnologia. A forma de comunicação será definida com o responsável pelo Back-end (`Q-01`).

> Todos os itens deste documento são **PROPOSTOS**. Nenhuma operação existe ou foi aprovada.

A decisão de converter as páginas para `.php` e executá-las pelo XAMPP (E-05, E-06) não define
como os dados serão trocados: isso continua pendente em `Q-01`.

A arquitetura do Front-end em PHP tradicional com componentes por `include`/`require` (E-07) também
não define a integração. Esses componentes são **só de apresentação** e não fazem nenhuma das operações
abaixo. Componentes que precisem exibir dados do servidor (por exemplo, o nome e os pontos do cliente na
navbar) dependem de combinar com o Back-end quem os mantém e de onde vêm os dados (`Q-17`).

## 1. Operações por domínio

| Domínio | Operação | Entrada | Saída esperada pela interface | Erros que a interface trata | Acesso |
|---|---|---|---|---|---|
| Conta | Cadastrar cliente | nome, e-mail, senha, telefone?, nascimento?, avatar? | conta criada; sessão iniciada? (`Q-05`) | dados inválidos; e-mail já usado | público |
| Conta | Entrar | e-mail, senha, manter conectado | resumo do usuário (nome, papel) | credenciais inválidas | público |
| Conta | Consultar sessão atual | — | visitante, cliente ou administrador, com resumo | sessão expirada | público |
| Conta | Sair | — | confirmação | — | autenticado |
| Conta | Consultar / atualizar perfil | campos do perfil | perfil atualizado | dados inválidos; e-mail em uso | cliente |
| Conta | Alterar foto | arquivo de imagem | endereço da nova foto | formato ou tamanho inválido (`Q-09`) | cliente |
| Conta | Alterar senha | senha atual, nova senha | confirmação | senha atual incorreta; senha fraca | cliente |
| Conta | Preferências de notificação | tipo × canal → ativo/inativo | preferências salvas | — | cliente |
| Conta | Privacidade, solicitar dados, excluir conta | opções; confirmação | confirmação ou protocolo | confirmação obrigatória | cliente |
| Catálogo | Listar serviços | — | lista de serviços | indisponibilidade | público |
| Catálogo | Listar profissionais | serviço? | lista de profissionais | — | público |
| Catálogo | Dados da unidade | — | endereço, contato, funcionamento | — | público |
| Catálogo | Itens do portfólio | categoria? | lista de itens | lista vazia | público |
| Agendamento | Consultar datas disponíveis | serviço, profissional, mês | dias disponíveis e indisponíveis | — | cliente (`Q-04` resolvida em 06/12/2026) |
| Agendamento | Consultar horários disponíveis | serviço, profissional, data | horários livres | dia sem horários | cliente (`Q-04` resolvida em 06/12/2026) |
| Agendamento | Criar agendamento | serviço, profissional, data e hora | agendamento com status | horário indisponível; login exigido | cliente (`Q-04` resolvida em 06/12/2026) |
| Agendamento | Listar meus agendamentos | — | próximo e histórico | lista vazia | cliente |
| Agendamento | Ver detalhes / reagendar / cancelar | identificador; nova data e hora | agendamento atualizado | fora do prazo? (`Q-08`); horário indisponível | cliente |
| Planos | Listar planos | — | planos com preço mensal e benefícios | — | público |
| Planos | Consultar plano do cliente | — | plano atual, uso do ciclo, renovação | cliente sem plano | cliente |
| Planos | Contratar ou alterar plano | plano escolhido | resultado | depende de `Q-06` | cliente |
| Pontuação | Saldo e movimentações | período? | pontos, nível, movimentações | — | cliente |
| Pontuação | Ranking | semana, mês ou ano | posições e pontos | — | cliente |
| Pontuação | Listar recompensas / resgatar | identificador da recompensa | resgate confirmado | pontos insuficientes | cliente |
| Admin | Entrar no painel (formulário de login) | e-mail, senha | resumo do administrador | credenciais; sem permissão | não autenticado (apenas o formulário de login) |
| Admin | Agendamentos do dia | data, status?, profissional?, busca?, página | lista, total e indicadores | — | administrador |
| Admin | Criar agendamento / mudar status | dados; novo status | atualizado | conflito de horário | administrador |
| Admin | Profissionais | status?, busca? | lista com status e agenda do dia | — | administrador |
| Admin | Analytics | período | indicadores e séries | — | `Q-10` |

> **Implementado em 06/12/2026:** a listagem do cliente usa
> `Agendamento::listarProximos()` (confirmados com data/hora futura, em ordem crescente) e
> `Agendamento::listarHistorico()` (concluídos, cancelados ou já passados, em ordem decrescente).
> `meuPerfil.php` usa o primeiro item de `listarProximos()`; `meusAgendamentos.php` usa as duas listas.
> As consultas são filtradas por `usuario_id` e continuam com prepared statements.
>
> **Implementado em 06/12/2026 (cancelamento):** `Agendamento::cancelar($id, $usuarioId)` atualiza o
> status para `cancelado` apenas quando o registro pertence ao cliente, está `confirmado` e tem data/hora
> futura (`TIMESTAMP(data_agendamento, hora_agendamento) > NOW()`). `meusAgendamentos.php` valida o
> `csrf_token`, exige `acao=cancelar` e usa `filter_input(..., FILTER_VALIDATE_INT)` no
> `agendamento_id`; em caso de sucesso, grava um aviso na sessão e redireciona para a própria página.

### 1.1 Significado da coluna "Acesso"

| Valor | Significado |
|---|---|
| público | Pode ser usado por qualquer pessoa, com ou sem sessão |
| não autenticado | Pode ser usado sem sessão **apenas para realizar a autenticação**. Não torna pública a área a que o login dá acesso |
| autenticado | Exige qualquer sessão válida |
| cliente | Exige sessão de cliente |
| administrador | Exige usuário autorizado no painel, **com verificação no servidor** em cada página e operação |
| `Q-xx` | Depende de decisão pendente |

**Login administrativo × área administrativa:** o formulário de login do painel
(`frontend/pages/admin/login.php`) precisa ser acessível sem autenticação, para que o administrador
possa entrar. Isso **não significa que a área administrativa seja pública**: o painel e todas as suas
funcionalidades (agendamentos, profissionais e as demais operações "Admin") são de acesso restrito a
usuários autorizados, com verificação no servidor (`S-03`). Quais papéis são autorizados e com quais
permissões ainda não foi definido (`Q-07`; analytics em `Q-10`).

Os valores da coluna descrevem a necessidade da interface; as regras de autorização são definidas pelo
Back-end.

## 2. Exemplo ilustrativo (não é um formato aprovado)

Dados trocados ao **criar um agendamento**, apenas para orientar a conversa com o Back-end:

```json
{
  "envio":    { "servicoId": "servico-01", "profissionalId": "profissional-02", "inicio": "2026-08-28T14:30:00-03:00" },
  "resposta": { "id": "agendamento-901", "status": "confirmado", "inicio": "2026-08-28T14:30:00-03:00", "fim": "2026-08-28T15:00:00-03:00" },
  "erro":     { "tipo": "horario_indisponivel", "mensagem": "Esse horário acabou de ser reservado." }
}
```

## 3. Convenções sugeridas (PROPOSTO — a combinar)

| Tema | Sugestão | Motivo |
|---|---|---|
| Codificação | UTF-8 | Textos com acentos |
| Datas e horários | ISO 8601 com fuso (`America/Sao_Paulo`) | Evitar erros de fuso e horário de verão |
| Valores monetários | Centavos inteiros ou texto decimal | Evitar arredondamento de ponto flutuante |
| Identificadores | Tratados como texto pelo front | Independência do formato do banco |
| Listas longas | Paginação com total | Painel administrativo |
| Imagens | Endereço da imagem | Fotos de perfil, profissionais e portfólio |
| Erros | Tipo + mensagem + erros por campo | Mensagens consistentes (`06-interface-e-validacoes.md`) |

## 4. O que o Front-end entrega para a integração

- Esta documentação, com as necessidades de cada tela.
- Formulários com `name` em todos os campos e validações no navegador (a implementar — `06`).
- Uma camada de acesso a dados com formato único de resultado (proposta em `01-arquitetura.md`).
- Tratamento padronizado de erros e estados de interface.

## 5. O que depende do Back-end

- Escolha da forma de comunicação e do formato dos dados (`Q-01`).
- Implementação das operações, autenticação, permissões e persistência.
- Validação no servidor de todos os dados recebidos (a validação do navegador não é suficiente).
