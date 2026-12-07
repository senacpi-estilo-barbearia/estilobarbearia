# Escopo do Projeto — Estilo Barbearia

## Problema

Uma barbearia precisa apresentar seus serviços e profissionais e organizar os horários de atendimento. O projeto reúne uma experiência pública de apresentação, um fluxo de agendamento e ferramentas administrativas para manter cadastros e consultar a agenda.

## Objetivo

Construir uma aplicação web em PHP e MySQL/MariaDB que permita ao cliente criar uma conta, consultar serviços e profissionais, solicitar um horário e acompanhar seus agendamentos. A área administrativa apoia a gestão de clientes, serviços e agenda.

## Público-alvo

- **Cliente:** pessoa que deseja conhecer a barbearia, consultar serviços e agendar um atendimento.
- **Administrador:** pessoa autorizada a consultar e manter informações operacionais pelo painel.
- **Equipe da barbearia:** representada no catálogo de profissionais e nos agendamentos.

O banco atual não oferece conta de acesso individual para profissionais.

## Escopo incluído no estado atual

- Site institucional com informações da barbearia, serviços e profissionais.
- Cadastro, login e logout de clientes e administradores.
- Perfil do cliente e envio de foto de perfil.
- Fluxo de agendamento associado a cliente, serviço, profissional, data e horário.
- Consulta de agendamentos do cliente e cancelamento de agendamento futuro confirmado.
- Painel administrativo com visão geral e operações integradas de clientes e serviços; agenda administrativa conforme as telas disponíveis no repositório.
- Persistência relacional por PDO em MySQL/MariaDB.

## Fora do escopo funcional atual

- Loja, estoque, carrinho, pedidos e pagamento.
- Acesso individual de barbeiro: a tabela de vínculo `profissional_usuarios` não pertence ao schema atual.
- Assinatura/cobrança de planos, programa de pontos e resgates.
- Aplicativo móvel, API REST ou arquitetura SPA.
- Notificações externas e integração com gateways de pagamento.

## Restrições

- Aplicação multipágina (MPA), PHP tradicional, HTML, CSS e JavaScript clássico.
- PHP 8.x, PDO, MySQL/MariaDB e execução local via XAMPP.
- O banco reportado pela equipe possui cinco tabelas: `usuarios`, `servicos`, `profissionais`, `profissional_servicos` e `agendamentos`.
- O projeto não usa framework, Composer, npm, bundler ou etapa de build.

## Critérios de aceite do escopo

1. Um cliente consegue autenticar-se e acessar as páginas da própria conta.
2. O fluxo apresenta serviços e profissionais ativos e permite escolher data e horário.
3. O agendamento persistido fica associado ao cliente, serviço e profissional selecionados.
4. O cliente vê os próprios horários futuros e o histórico, sem consultar dados de outro cliente.
5. Um administrador autenticado consegue acessar o painel e as operações administrativas implementadas.
6. A aplicação não apresenta módulos removidos como funcionalidades disponíveis.

> Este documento foi elaborado pela leitura do código e da documentação existentes. A equipe deve revisar a descrição do problema, público-alvo e limites antes de exportar ou entregar.
