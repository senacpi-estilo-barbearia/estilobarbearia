# Requisitos e Regras de Negócio

Este inventário descreve funcionalidades observáveis no código atual. Itens marcados como pendentes precisam de validação manual da equipe.

## Requisitos funcionais

| ID | Requisito | Estado documentado |
|---|---|---|
| RF-01 | Permitir cadastro de conta de cliente e armazenar senha como hash. | Implementado |
| RF-02 | Autenticar cliente ou administrador e encerrar sessão. | Implementado |
| RF-03 | Permitir ao cliente consultar e atualizar os dados de perfil e foto. | Implementado |
| RF-04 | Listar serviços ativos e profissionais ativos associados ao serviço. | Implementado no fluxo de agendamento |
| RF-05 | Permitir ao cliente escolher serviço, profissional, data e horário e confirmar o agendamento. | Implementado; requer validação de demonstração |
| RF-06 | Consultar agendamentos futuros e histórico do cliente autenticado. | Implementado |
| RF-07 | Permitir cancelamento de agendamento confirmado e futuro pelo próprio cliente. | Implementado com CSRF |
| RF-08 | Permitir ao administrador consultar a visão geral e manter clientes e serviços conforme as telas integradas. | Implementado parcialmente por área; conferir telas antes da apresentação |
| RF-09 | Permitir ao administrador consultar agenda e alterar operações administrativas disponíveis. | Conferir a cobertura atual em `frontend/pages/admin/agenda.php` |
| RF-10 | Criar logins individuais de barbeiro. | Fora do schema atual; indisponível |
| RF-11 | Vender produtos, persistir carrinho e criar pedidos. | Fora do schema atual; indisponível |

## Requisitos não funcionais

| ID | Requisito |
|---|---|
| RNF-01 | Executar no XAMPP com PHP 8.x e MySQL/MariaDB. |
| RNF-02 | Usar PDO e consultas preparadas para acesso ao banco. |
| RNF-03 | Armazenar senhas com `password_hash()` e validá-las com `password_verify()`. |
| RNF-04 | Proteger formulários que alteram estado com token CSRF. |
| RNF-05 | Escapar conteúdo dinâmico antes de exibi-lo em HTML. |
| RNF-06 | Manter layout responsivo e acessível por teclado, com labels e foco visível. |
| RNF-07 | Manter a aplicação multipágina e sem dependência de etapa de build. |
| RNF-08 | Exibir mensagens de erro compreensíveis sem revelar detalhes técnicos ao usuário. |

## Regras de negócio

| ID | Regra |
|---|---|
| RN-01 | Os tipos de conta suportados pelo schema ativo são `cliente` e `admin`. |
| RN-02 | O fluxo de agendamento requer uma sessão de cliente autenticada. |
| RN-03 | O cliente consulta apenas seus próprios agendamentos. |
| RN-04 | O cliente só pode cancelar um agendamento próprio que esteja confirmado e no futuro. |
| RN-05 | A agenda associa cada registro a exatamente um usuário, serviço e profissional existentes. |
| RN-06 | A disponibilidade considera a duração do serviço e os horários confirmados do profissional. |
| RN-07 | Serviços e profissionais inativos não devem ser oferecidos como disponíveis no fluxo de agendamento. |
| RN-08 | O schema não inclui tabelas de produtos, carrinho, pedidos ou vínculo de contas de barbeiros. |
| RN-09 | Não há processamento de pagamento online. |

## Pendências que não devem ser apresentadas como requisitos concluídos

- Prazo mínimo para cancelamento e política de reagendamento.
- Horário oficial de funcionamento e confirmação de regras para feriados.
- Tratamento operacional de faltas e encerramento de atendimentos.
- Critérios completos de privacidade, retenção e exclusão de dados.

Referências: `backend/database/000_usuarios.sql` a `002_admin_catalogos.sql`, models de `backend/models/` e decisões em `docs/08-pendencias-e-decisoes.md`.
