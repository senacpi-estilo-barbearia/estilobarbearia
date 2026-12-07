# PRD — Estilo Barbearia

## Resumo

Aplicação web acadêmica para apresentar uma barbearia e apoiar o agendamento de serviços e a administração dos cadastros operacionais.

## Problema e oportunidade

Clientes precisam encontrar informações de serviços e profissionais e marcar um horário sem depender de uma troca manual de mensagens. A equipe precisa consultar os agendamentos e manter dados básicos da operação.

## Usuários

- Cliente autenticado que consulta e solicita horários.
- Administrador autenticado que acessa as telas administrativas implementadas.
- Profissionais aparecem como recursos associados aos serviços e agendamentos; o schema atual não oferece login individual para eles.

## Objetivos do produto

1. Apresentar a barbearia e seus serviços.
2. Permitir o fluxo de agendamento com persistência no banco.
3. Restringir dados da conta e agendamentos ao usuário autenticado.
4. Apoiar operações administrativas implementadas sem expor funcionalidades fora do schema.

## Escopo do produto

O escopo aprovado para esta entrega deve ser validado pela equipe. A implementação atual cobre autenticação de cliente/admin, perfil, agenda de serviços e profissionais, agendamentos e parte do painel administrativo. Loja, produtos, pedidos, pontos, planos transacionais e acesso individual de barbeiro não compõem o schema atual.

## Métricas de sucesso para a demonstração

- Cadastro/login concluídos sem erro.
- Um agendamento de demonstração é salvo e aparece na área do cliente.
- O cliente cancela somente um horário futuro confirmado que lhe pertence.
- O administrador acessa o painel e demonstra as operações atualmente integradas.
- O time explica a relação entre as cinco tabelas ativas.

As métricas acima são critérios de ensaio; os resultados precisam ser observados durante a demonstração e não foram presumidos neste documento.

## Riscos e limites

- O ambiente de demonstração depende do Apache e MySQL/MariaDB locais.
- A documentação histórica contém descrições anteriores à redução do schema; a equipe deve usar o código e este inventário atual como referência.
- Não há pagamento online nem API externa.
