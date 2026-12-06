# Documentação do Front-end — Estilo Barbearia

Documentação de arquitetura, inventário e necessidades de integração do Front-end.
Ela descreve **o que a interface precisa** para funcionar com um Back-end ainda não definido,
sem escolher tecnologias, endpoints ou regras de negócio em nome da equipe.

> **Estado do projeto:** o Front-end é um protótipo navegável baseado no Figma. Desde a integração de
> 27/11/2026, o login, o cadastro, o perfil do cliente, o logout e a área administrativa de clientes usam o
> Back-end em PHP e o banco de dados da `main` (PRs #18 e #19, de outra pessoa). O restante — pontos,
> planos, agendamentos, a área do cliente e o painel de agendamentos e profissionais — continua simulado no
> navegador, com dados fictícios (`12-plano-implementacao-frontend.md`, Fase 3c).
>
> **Atualização de 06/12/2026:** `meusAgendamentos.php`, `notificacao.php` e `rotine.php` passaram a usar
> sessão e dados reais, com eventos de agendamento no outbox. Ver
> [13-eventos-e-notificacoes.md](13-eventos-e-notificacoes.md). As demais telas simuladas continuam
> pendentes.

## Documentos

| Arquivo | Conteúdo |
|---|---|
| [01-arquitetura.md](01-arquitetura.md) | Visão geral, responsabilidades, camadas e proposta do núcleo JavaScript (`window.Estilo`) |
| [02-inventario-frontend.md](02-inventario-frontend.md) | As 33 páginas, estados de acesso, formulários, scripts, dependências e arquivos PHP |
| [03-fluxos-de-navegacao.md](03-fluxos-de-navegacao.md) | Fluxos público, agendamento, acesso, área do cliente, visitante e administração |
| [04-dados-por-funcionalidade.md](04-dados-por-funcionalidade.md) | O que cada tela exibe, envia e precisa guardar |
| [05-integracao-backend.md](05-integracao-backend.md) | Operações necessárias, independentes de tecnologia, e convenções sugeridas |
| [06-interface-e-validacoes.md](06-interface-e-validacoes.md) | Regras de validação, mensagens, estados de interface e acessibilidade |
| [07-autenticacao-e-sessao.md](07-autenticacao-e-sessao.md) | Comportamento esperado da interface para visitante, cliente e administrador |
| [08-pendencias-e-decisoes.md](08-pendencias-e-decisoes.md) | Divergências de dados, dúvidas para o Back-end, avisos e registro de decisões |
| [09-testes-de-integracao.md](09-testes-de-integracao.md) | Roteiro de testes do Front-end e da integração |
| [10-conversao-para-php.md](10-conversao-para-php.md) | Conversão das páginas de `.html` para `.php` (executada em 19/11/2026): nomes antes e depois, placeholder antigo, referências atualizadas e ordem seguida |
| [11-execucao-no-xampp.md](11-execucao-no-xampp.md) | Execução local em `http://localhost:8081/` (E-06): estrutura aprovada, arquivos públicos × internos, configuração do Apache (aplicada e testada), endereços, caminhos e testes da `Q-16` |
| [12-plano-implementacao-frontend.md](12-plano-implementacao-frontend.md) | Arquitetura PHP tradicional com componentes compartilhados (E-07), resultado da auditoria da Fase 1, componentes reutilizáveis, linha de base de testes, pré-condições, fases de implementação e riscos |
| [13-eventos-e-notificacoes.md](13-eventos-e-notificacoes.md) | EDA com outbox transacional (06/12/2026): tabelas da migração 007, eventos de agendamento, notificações reais, worker e limitações |

> **Estado das páginas:** desde 19/11/2026 as 33 páginas estão em `.php` (decisão E-05, executada),
> com os nomes e o conteúdo preservados, e o projeto é executado pelo XAMPP em `http://localhost:8081/`
> (E-06). Os documentos 01 a 08 descrevem os arquivos atuais; registros históricos (linha de base,
> testes anteriores e auditorias) mantêm os nomes `.html` da época.

## Convenções

### Classificação dos itens

| Classe | Significado |
|---|---|
| **NECESSÁRIO** | Requisito confirmado do projeto |
| **PROPOSTO** | Solução recomendada, aguardando aprovação da equipe |
| **OPCIONAL** | Recurso futuro, sem compromisso |
| **DESCARTADO** | Recurso que não será utilizado |
| **PENDENTE** | Depende de uma decisão da equipe (ver `08-pendencias-e-decisoes.md`) |

### Identificadores

- `D-xx` — divergência de dados encontrada no Front-end, aguardando decisão.
- `Q-xx` — dúvida para o responsável pelo Back-end.
- `S-xx` — aviso de segurança.

### Outras convenções

- Caminhos de arquivos são relativos à raiz do repositório.
- Exemplos de estruturas de dados são **ilustrativos**. Não representam formatos aprovados.
- Nenhum endpoint, método HTTP ou tecnologia de servidor é definido nesta documentação.

## Escopo confirmado

- **NECESSÁRIO:** agendamento de serviços; planos mensais; login e cadastro; área do cliente;
  painel administrativo (agendamentos e profissionais); fidelidade visual ao Figma.
- **NECESSÁRIO (executado em 19/11/2026):** páginas em `.php` executadas pelo XAMPP.
- **NECESSÁRIO (decidido; páginas convertidas; cinco componentes implementados em 20/11/2026):** Front-end em PHP
  tradicional, sem framework, com componentes compartilhados por `include`/`require` onde houver
  repetição comprovada (E-07).
- **DESCARTADO (decisão da equipe):** venda de produtos, carrinho, checkout, pedidos e entrega;
  transformar o projeto em SPA.

## Responsabilidades

| Front-end | Back-end (outra pessoa) |
|---|---|
| HTML, CSS e JavaScript | Processamento no servidor |
| Interfaces, componentes e navegação | Banco de dados, SQL e migrations |
| Responsividade e validação no navegador | Autenticação real e sessões |
| Estados de interface e mensagens | Regras de negócio |
| Organização da comunicação com o servidor | Operações, APIs e persistência |
| Documentação das necessidades da interface | Segurança dos dados |
