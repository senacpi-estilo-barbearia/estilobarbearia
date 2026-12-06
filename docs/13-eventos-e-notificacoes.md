# 13 — Eventos, notificações e dados reais da conta

Registro da primeira entrega de arquitetura orientada a eventos (EDA) e da substituição de dados
fictícios nas telas de agendamentos, notificações e rotina do cliente.

Data: 06/12/2026
Branch: `feat/eda`
Migração: `backend/database/007_eventos_notificacoes.sql`

## Objetivo

- parar de exibir dados fictícios em três telas da conta do cliente;
- registrar eventos de negócio do agendamento sem acoplar envio de notificação à transação principal;
- permitir reprocessamento e auditoria básica do que aconteceu.

## Decisões de arquitetura

1. **Outbox transacional.** O evento é gravado na tabela `eventos` na mesma transação que altera o
   agendamento. Se a operação falhar, o evento também é desfeito; se a operação funcionar, o evento
   existe mesmo que o processamento falhe.
2. **Dispatcher em PHP.** `backend/services/event_dispatcher.php` lê o outbox, reserva o evento e
   executa os listeners registrados. O processamento pode ser imediato (logo após o `POST`) ou
   posterior, pelo worker.
3. **Idempotência por listener.** Cada listener grava seu resultado em `evento_processamentos`; a
   notificação tem chave única `(evento_id, usuario_id, tipo)`. Reprocessar não duplica dados.
4. **Worker de linha de comando.** `backend/workers/processar_eventos.php` reprocessa pendências e
   falhas. Não há cron nem fila externa: o worker é manual ou agendado no sistema operacional.
5. **Sem framework, sem API e sem dependência externa.** Tudo em PHP + PDO + MySQL, como o restante do
   projeto.

## Tabelas criadas (007)

| Tabela | Papel |
|---|---|
| `eventos` | Outbox: tipo, agregado, payload JSON, status, tentativas, erro e datas |
| `evento_processamentos` | Um registro por evento × listener, para idempotência e diagnóstico |
| `notificacoes` | Notificações da conta do cliente, com vínculo opcional ao evento |
| `notificacao_preferencias` | Preferências de canal (e-mail e WhatsApp) por tipo de aviso |

Status do evento: `pendente`, `processando`, `processado`, `falhou`, `esgotado`.
Falhas têm espera progressiva (30 s, 60 s, 120 s, 240 s) e viram `esgotado` após 5 tentativas.
Todos os caminhos usam prepared statements.

## Eventos implementados

| Evento | Quando é gerado | Listener |
|---|---|---|
| `agendamento.criado` | `Agendamento::criar()` | `NotificacaoAgendamentoListener` |
| `agendamento.cancelado` | cancelamento pelo cliente, admin ou barbeiro | `NotificacaoAgendamentoListener` |
| `agendamento.concluido` | conclusão pelo admin | `NotificacaoAgendamentoListener` |

Chave de idempotência: `agendamento:{id}:{sufixo}`.

O listener grava a notificação na conta do cliente:

- agendamento confirmado;
- agendamento cancelado;
- atendimento concluído.

## Telas substituídas

| Tela | Antes | Agora |
|---|---|---|
| `frontend/pages/meusAgendamentos.php` | HTML estático, nome "Rafael", nenhum agendamento | sessão real, próximo agendamento, histórico e cancelamento com CSRF |
| `frontend/pages/notificacao.php` | toggles sem `name` nem persistência, nome fictício | notificações reais da conta, leitura individual/total e preferências persistidas |
| `frontend/pages/rotine.php` | próximo agendamento, histórico, profissionais e produtos fictícios | próximos agendamentos, serviço favorito, histórico recente, profissionais e produtos ativos, avisos não lidos |

As três páginas declaram `data-sessao-real="cliente"`, mantendo o mecanismo demonstrativo do
`navegacao.js` alinhado à sessão PHP (pendência `Q-17` não foi alterada estruturalmente).

## Integração com o fluxo existente

A emissão do evento foi colocada no model `Agendamento`, dentro da transação, e o processamento
imediato é chamado pela página que executou a ação:

- `frontend/pages/agendamento.php` — após criar;
- `frontend/pages/meusAgendamentos.php` — após cancelar pelo cliente;
- `frontend/pages/admin/agenda.php` e `admin/agenda-profissional.php` — após cancelar/concluir;
- `frontend/pages/barbeiro/agenda.php` — após cancelar.

Se o processamento imediato falhar, o agendamento continua válido e o evento permanece no outbox para
o worker.

## Como aplicar e operar

Com autorização e o MySQL do XAMPP ativo:

```powershell
C:\xampp\php\php.exe backend\migrations\apply.php
```

Para processar eventos pendentes manualmente:

```powershell
C:\xampp\php\php.exe backend\workers\processar_eventos.php
C:\xampp\php\php.exe backend\workers\processar_eventos.php --lote=200
```

**A migração 007 é obrigatória.** Sem as tabelas de eventos, a criação e o cancelamento de agendamentos
falham de propósito, porque o outbox precisa ser gravado na mesma transação.

## Limitações conhecidas

- E-mail e WhatsApp **não são enviados**: não há integração externa autorizada. As preferências de canal
  são persistidas, mas as notificações existentes são internas à conta.
- As telas administrativas antigas e a área do barbeiro continuam com as pendências `S-03`/`Q-18`
  (parte delas sem guarda de sessão). Esta entrega não alterou esse ponto.
- O agendamento demonstrativo (`escolha-serviço.php` → `Finalização-de-agendamento.php`) continua
  separado do fluxo real. A tela `rotine.php` agora aponta para `agendamento.php`.
- `loja.php`, `carrinho.php` e `meusPedidos.php` não existem nesta branch; a rotina lista produtos ativos
  sem link para uma loja inexistente.
- A validação foi feita com `php -l` nos arquivos alterados. O teste HTTP/MySQL ficou pendente porque o
  Apache não estava ativo e a credencial configurada para o MySQL local foi recusada no ambiente do
  agente.

## Próximos passos sugeridos

1. Aplicar a 007 em ambiente de teste e percorrer criação, cancelamento e conclusão de agendamento.
2. Agendar o worker (Agendador de Tarefas do Windows ou cron) e definir retenção para eventos antigos.
3. Decidir com a equipe se os canais e-mail/WhatsApp serão integrados e com qual provedor.
4. Tratar `Q-17`/`Q-18` separadamente, com autorização, para remover definitivamente o estado fictício de
   navegação e proteger todas as telas administrativas.
