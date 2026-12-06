# 04 — Dados por funcionalidade

O que cada funcionalidade precisa **exibir**, **enviar** e **guardar**, independentemente da tecnologia
do servidor. Tipos são descritivos (texto, número, data, data e hora, valor monetário, lista).
Campos com `?` são opcionais ou dependem de decisão. Valores concretos ficam em `08-pendencias-e-decisoes.md`.

## 1. Catálogo (início, agendamento, início do cliente, painel)

| Dado | Campos que a interface usa | Observações |
|---|---|---|
| Serviço | identificador, nome, descrição, preço, duração, pontos ganhos?, ativo? | Catálogo e preços divergem entre telas (`D-01`, `D-02`, `D-03`) |
| Profissional | identificador, nome, apelido?, especialidade, foto, status? | Status usados no painel: "atendendo", "disponível" (`Q-07`) |
| Unidade | endereço, contato (telefone/WhatsApp, e-mail), horário de funcionamento, intervalo, dias fechados | Horários divergem (`D-06`) |
| Portfólio | imagem, categoria (cortes, barba, degradê, pigmentação), descrição? | Galeria vazia no Figma |

- **Exibe:** listas de serviços e profissionais; dados da unidade.
- **Envia:** nada.
- **Guarda:** nada (dados mantidos pela barbearia).

## 2. Agendamento (`frontend/pages/escolha-*.php` e confirmação)

| Etapa | Exibe | Envia / escolhe |
|---|---|---|
| Serviço | serviços com preço e duração | serviço escolhido |
| Profissional | profissionais disponíveis para o serviço? | profissional escolhido (ou "qualquer"? — `Q-03`) |
| Data | dias do mês com disponibilidade | data escolhida |
| Horário | horários livres da data | horário escolhido |
| Confirmação | resumo: serviço, profissional, data, horário, valor, duração | confirmação do agendamento |

- **Precisa guardar (servidor):** agendamento com cliente, serviço, profissional, início, fim, status e valor.
- **Respostas a exibir:** agendamento confirmado ou pendente; horário indisponível; necessidade de login (`Q-04`, resolvida em 06/12/2026).
- **Estado de interface (front):** rascunho das escolhas entre as etapas (limitações em `01-arquitetura.md`, seção 4.7).

## 3. Acesso

| Funcionalidade | Envia | Exibe / recebe |
|---|---|---|
| Login do cliente | e-mail, senha, manter conectado | nome e papel do usuário; erro de credenciais |
| Cadastro | nome, telefone?, data de nascimento?, e-mail, senha, avatar? | confirmação; erros por campo (ex.: e-mail já usado) |
| Sessão atual | — | visitante, cliente ou administrador, com resumo (nome, pontos, nível?) |
| Sair | — | confirmação |
| Login do painel | e-mail corporativo, senha, manter conectado | resumo do administrador; erro de credenciais ou de permissão |

- **Precisa guardar (servidor):** conta do cliente e do administrador; sessão.
- Obrigatoriedade dos campos do cadastro: `Q-05`.

## 4. Área do cliente

| Tela | Exibe | Envia |
|---|---|---|
| `frontend/pages/inicio-logado.php` | saldo de pontos, nível, cortes do ciclo, próximo resgate, serviços com pontos, recompensas, histórico do mês, plano e renovação | resgatar recompensa |
| `frontend/pages/rotine.php` (removida em 06/12/2026) | próximo agendamento, corte favorito, resumo do plano, histórico recente, profissionais | — |
| `frontend/pages/meuPerfil.php` | foto, nome completo, nome de usuário, e-mail, telefone, data de nascimento e próximo agendamento (data, hora, serviço, profissional, duração, preço e status) | os mesmos campos; foto como arquivo |
| `frontend/pages/meusAgendamentos.php` | próximo agendamento em destaque, outros agendamentos futuros e histórico (data, hora, serviço, profissional e status) | cancelar um agendamento confirmado e futuro (`acao=cancelar`, `agendamento_id`, `csrf_token`) |
| `frontend/pages/meu-plano.php` | plano atual (nome, preço, status, renovação, uso do ciclo, benefícios), planos disponíveis | contratar ou alterar plano (`Q-06`) |
| `frontend/pages/pontuacao.php` | posição e pontos por semana, mês e ano; pódio; classificação | — |
| `frontend/pages/notificacao.php` (removida em 06/12/2026) | preferências por tipo de aviso e canal | preferências alteradas |
| `frontend/pages/seguranca.php` (removida em 06/12/2026) | dispositivo atual; outras sessões | senha atual, nova senha, confirmação; encerrar outras sessões |
| `frontend/pages/privacidadeConta.php` e `frontend/pages/privacidadeContaConfirmar.php` (removidas em 06/12/2026) | opções de visibilidade e uso de dados | preferências; solicitar dados; excluir conta |

- **Precisa guardar (servidor):** perfil, foto, preferências, plano/assinatura, pontos e movimentações,
  resgates, solicitações de dados e de exclusão.
- Regras de pontos, níveis, recompensas e ranking: `D-08`, `D-09`.

## 5. Administração

| Tela | Exibe | Envia |
|---|---|---|
| `frontend/pages/admin/agendamentos.php` | indicadores do dia (total, concluídos, pendentes, ocupação), lista com horário, cliente, serviço, profissional, status e valor; paginação | filtros (data, status, profissional, busca); novo agendamento; detalhes; mudança de status? |
| `frontend/pages/admin/profissionais.php` | indicadores da equipe, cartões com foto, especialidade, status e agenda do dia | filtros (status, busca) |
| `frontend/pages/anallise.php` | indicadores e gráficos do período | período |

- Status de agendamento usados no painel: concluído, confirmado, pendente, cancelado (`Q-08`).
- Permissões do painel: `Q-07`.

## 6. Dados que precisam ser persistidos (visão resumida)

| Informação | Usada em |
|---|---|
| Conta e perfil do cliente | acesso, perfil, área do cliente |
| Conta e papel do administrador | painel |
| Serviços, profissionais, unidade e portfólio | site, agendamento, painel |
| Disponibilidade (agenda, folgas, horários) | agendamento, painel |
| Agendamentos e seus status | agendamento, área do cliente, painel |
| Planos e assinatura do cliente | início, meu plano, área do cliente |
| Pontos, movimentações, recompensas e resgates | início do cliente, pontuação |
| Preferências de notificação e privacidade | área do cliente |

A modelagem (tabelas, relacionamentos, chaves) é responsabilidade do Back-end.
