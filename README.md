# 💈 Estilo-Barbearia


**Projeto Integrador • Centro Universitário Senac • 2026**

Uma proposta digital para melhorar a presença on-line e apoiar a organização e rotina de atendimentos em barbearias.

[![GitHub](https://img.shields.io/badge/GitHub-Repositório-181717?logo=github)](https://github.com/senacpi-estilo-barbearia/estilo-barbearia) [![Figma](https://img.shields.io/badge/Design-Figma-A259FF?logo=figma&logoColor=white)](https://www.figma.com/design/C1ESRfMM3zfXiVDauRHXTR/Estilo-Barbearia?node-id=52-29) [![Trello](https://img.shields.io/badge/Gestão-Trello-0052CC?logo=trello&logoColor=white)](https://trello.com/b/6IMP5kc8/estilo-barbearia-pi)

---

## 📚 Sumário

- [Sobre o projeto](#-sobre-o-projeto)
- [Problema e proposta de solução](#-problema-e-proposta-de-solução)
- [Objetivos](#-objetivos)
- [Público-alvo](#-público-alvo)
- [Funcionalidades e escopo](#-funcionalidades-e-escopo)
- [Regras de negócio](#-regras-de-negócio)
- [Identidade visual](#-identidade-visual)
- [Tecnologias e ferramentas](#-tecnologias-e-ferramentas)
- [Arquitetura da aplicação](#-arquitetura-da-aplicação)
- [Organização do projeto](#-organização-do-projeto)
- [Banco de dados](#-banco-de-dados)
- [Diretrizes de desenvolvimento](#-diretrizes-de-desenvolvimento)
- [Equipe](#-equipe)
- [Como executar](#-como-executar)
- [Contribuição e fluxo de trabalho](#-contribuição-e-fluxo-de-trabalho)
- [Próximos passos](#-próximos-passos)
- [Contexto acadêmico](#-contexto-acadêmico)

---

## 📌 Sobre o projeto

A **Estilo-Barbearia** é um projeto acadêmico desenvolvido no Centro Universitário Senac, com a proposta de criar uma solução digital para uma barbearia, fortalecendo sua presença on-line e oferecendo recursos que possam auxiliar na organização dos atendimentos e na gestão do negócio.

O projeto busca reunir informações sobre o estabelecimento em uma plataforma digital, apresentando seus serviços, produtos e identidade visual, com possibilidade de evolução para um sistema de agendamento e gerenciamento administrativo.

A aplicação utiliza HTML, CSS e JavaScript no Front-end, PHP no Back-end e MySQL para persistência dos dados.

> **Estado atual do projeto:** cadastro e login, gerenciamento de clientes e agendamentos estão conectados ao MySQL. O painel administrativo permite acompanhar agendamentos, clientes, serviços, profissionais e produtos. A validação integrada deve ser feita com Apache e MySQL ativos.

## 🧩 Problema e proposta de solução

Barbearias podem enfrentar desafios relacionados à organização dos atendimentos, como:

- Filas e superlotação em determinados horários.
- Dificuldade para prever a demanda de serviços.
- Conflitos de horários entre profissionais.
- Pouca visibilidade dos serviços e produtos oferecidos.
- Dificuldade de organização das informações dos clientes.
- Falta de ferramentas centralizadas para acompanhar a rotina do estabelecimento.

A proposta da Estilo-Barbearia é fortalecer a presença digital do estabelecimento, facilitar o acesso às informações e evoluir para uma plataforma que permita organizar agendamentos, clientes, profissionais e serviços.

## 🎯 Objetivos

### Objetivo geral

Desenvolver uma aplicação web para uma barbearia, proporcionando uma experiência digital moderna aos clientes e oferecendo recursos que auxiliem na organização dos processos internos do estabelecimento.

### Objetivos específicos

- Ampliar a presença digital e a visibilidade da barbearia.
- Apresentar os serviços e produtos de maneira clara.
- Facilitar a consulta de informações sobre profissionais e horários.
- Desenvolver uma experiência de agendamento on-line.
- Apoiar a organização da agenda e da equipe.
- Centralizar informações relacionadas aos clientes e serviços.
- Desenvolver uma interface intuitiva e responsiva.
- Implementar uma estrutura de Back-end e banco de dados para gerenciar as informações da aplicação.

## 👥 Público-alvo

- **Clientes:** pessoas que desejam conhecer os serviços da barbearia e realizar agendamentos de maneira on-line.
- **Proprietários:** responsáveis pela administração do estabelecimento, interessados em organizar atendimentos, profissionais e informações do negócio.
- **Profissionais da barbearia:** pessoas que precisam consultar e organizar seus horários e atendimentos.

### Persona de referência

**Carlos Nunes de Assis, 42 anos** — persona fictícia de barbeiro e empreendedor, proprietário da Estilo-Barbearia.

Busca oferecer uma boa experiência aos clientes, manter preços competitivos, melhorar a visibilidade do estabelecimento e organizar agendamentos, equipe e rotina da barbearia.

## 🛠️ Funcionalidades e escopo

As funcionalidades estão divididas entre recursos previstos para a aplicação e funcionalidades que ainda dependem de desenvolvimento.

### Presença institucional

- Apresentação da barbearia e de sua identidade visual.
- Exibição de informações sobre serviços e produtos.
- Navegação entre as seções disponíveis.
- Apresentação das informações do estabelecimento.

### Funcionalidades implementadas e evoluções previstas

- Cadastro, login e gerenciamento de clientes.
- Consulta de serviços e profissionais, com vínculo entre profissionais e serviços.
- Agendamento, consulta do histórico e cancelamento pelo cliente.
- Painel administrativo com visão geral, clientes, agendamentos, serviços, profissionais e produtos.
- Catálogo administrativo de produtos com preço e indicação de retirada presencial.
- Loja autenticada com carrinho persistido por cliente, finalização transacional e consulta de pedidos pelo cliente e pela administração.
- Upload de imagens de perfil e de produtos com validação de formato e tamanho.

O sistema permite configurar múltiplos períodos de expediente por profissional, cadastrar folgas e bloqueios e selecionar múltiplos serviços por agendamento. Os pedidos registram snapshots dos produtos e seguem pagamento presencial na retirada, sem integração de pagamento on-line.


## 📋 Regras de negócio

Esta seção estabelece as diretrizes lógicas e funcionais que governam o comportamento do sistema, garantindo a integridade dos dados entre o **Front-end**, **Back-end (PHP)** e o **Banco de Dados (MySQL)**.

> 💡 **Padrão de Identificação:** As regras estão categorizadas por módulo (`CLI` = Clientes, `PRO` = Profissionais, `SER` = Serviços, `AGE` = Agendamentos, `SEG` = Segurança).

---

### 👤 1. Gestão de Clientes (`RN-CLI`)

| Código | Regra | Descrição Funcional |
| :--- | :--- | :--- |
| **`RN-CLI-01`** | **Cadastro Único** | Todo cliente deve possuir um registro único identificado por **e-mail** ou **CPF**, impedindo duplicidade de contas no banco. |
| **`RN-CLI-02`** | **Dados Obrigatórios** | O cadastro exige obrigatoriamente: *Nome completo*, *E-mail*, *Telefone/WhatsApp* e *Senha*. |
| **`RN-CLI-03`** | **Histórico de Atendimentos** | O sistema deve preservar o histórico completo de agendamentos do cliente (`Concluídos`, `Cancelados` e `Pendentes`). |

---

### 💈 2. Gestão de Profissionais (`RN-PRO`)

| Código | Regra | Descrição Funcional |
| :--- | :--- | :--- |
| **`RN-PRO-01`** | **Especialidades** | Cada barbeiro/profissional pode ser vinculado a um ou mais serviços específicos que está apto a realizar. |
| **`RN-PRO-02`** | **Grade de Expediente** | O profissional possui dias e horários de trabalho definidos; o sistema bloqueia agendamentos fora do expediente ou em folgas. |
| **`RN-PRO-03`** | **Inativação Lógica** | Profissionais com histórico ou agendamentos futuros não podem ser excluídos fisicamente do banco, devendo ter o status alterado para **Inativo**. |

---

### ✂️ 3. Catálogo de Serviços (`RN-SER`)

| Código | Regra | Descrição Funcional |
| :--- | :--- | :--- |
| **`RN-SER-01`** | **Atributos do Serviço** | Todo serviço cadastrado deve conter: *Nome*, *Descrição*, *Preço (R$)* e *Duração estimada (em minutos)*. |
| **`RN-SER-02`** | **Disponibilidade na Vitrine** | Apenas serviços com status **Ativo** ficam visíveis e selecionáveis para novos agendamentos pelos clientes. |

---

### 📅 4. Agendamentos e Horários (`RN-AGE`)

| Código | Regra | Descrição Funcional |
| :--- | :--- | :--- |
| **`RN-AGE-01`** | **Vínculo Obrigatório** | Todo agendamento deve associar obrigatoriamente: **1 Cliente** + **1 Profissional** + **1 ou mais Serviços** + **Data e Hora**. |
| **`RN-AGE-02`** | **Bloqueio de Conflitos** | O sistema **não permite** dois agendamentos simultâneos ou sobrepostos para o mesmo profissional no mesmo intervalo de tempo. |
| **`RN-AGE-03`** | **Cálculo de Término** | O horário de encerramento do atendimento é calculado automaticamente somando a duração dos serviços escolhidos ao horário de início. |
| **`RN-AGE-04`** | **Antecedência Mínima** | Não são permitidos agendamentos em datas/horários retroativos ou fora da janela mínima de antecedência configurada pela barbearia. |
| **`RN-AGE-05`** | **Cancelamento e Liberação** | Ao cancelar um agendamento, o status é atualizado e o horário volta a ficar imediatamente disponível na agenda do profissional. |

#### 🔄 Ciclo de Vida do Agendamento (`RN-AGE-06`)

```text
[ Pendente ] ──▶ [ Confirmado ] ──▶ [ Concluído ]
      │                 │
      └──▶ [ Cancelado ] ◀┘


### 🔐 Segurança

As diretrizes abaixo garantem a proteção dos dados dos clientes, o controle de acesso às rotas administrativas e a integridade das operações realizadas entre o **Front-end**, **Back-end (PHP)** e o **MySQL**.

| Código | Diretriz | Aplicação Técnica no Projeto |
| :--- | :--- | :--- |
| **`SEG-01`** | **Validação em Duas Camadas** | Validações feitas no navegador via **JavaScript** (foco em UX) devem ser obrigatoriamente revalidadas no **PHP** antes de qualquer operação no banco. |
| **`SEG-02`** | **Prevenção contra SQL Injection** | Todas as consultas e manipulações no MySQL devem utilizar **Prepared Statements** (`PDO` ou `MySQLi` parametrizado), proibindo concatenação direta de variáveis nas queries. |
| **`SEG-03`** | **Proteção contra XSS** | Dados inseridos por usuários devem ser sanitizados e escapados na exibição (`htmlspecialchars()`) para evitar execução de scripts maliciosos. |
| **`SEG-04`** | **Criptografia de Senhas** | Senhas nunca são armazenadas em texto puro; o sistema utiliza hash criptográfico seguro (`password_hash()` com `PASSWORD_DEFAULT` e verificação via `password_verify()`). |
| **`SEG-05`** | **Autenticação e Controle de Sessão** | O acesso às áreas restritas é controlado via sessões PHP (`$_SESSION`), verificando o perfil do usuário (`Cliente`, `Profissional` ou `Administrador`) antes de carregar páginas ou executar ações. |
| **`SEG-06`** | **Proteção de Credenciais** | Arquivos de configuração com senhas e chaves de conexão com o banco de dados não devem ser expostos no repositório público (controlados via `.gitignore`). |

<details>
<summary><b>🛡️ Boas práticas aplicadas na arquitetura</b></summary>
<br>

* **Princípio do Menor Privilégio:** Cada perfil de usuário acessa apenas os recursos e dados estritamente necessários para sua função.
* **Separação de Ambiente:** Credenciais locais do ambiente **XAMPP** são mantidas isoladas em arquivos de configuração dedicados dentro de `backend/config/`.
* **Integridade Referencial:** Chaves estrangeiras (`FOREIGN KEY`) e restrições (`UNIQUE`, `NOT NULL`) no **MySQL** atuam como última barreira de proteção dos dados.

</details>



## 🎨 Identidade visual

A identidade visual combina referências clássicas de barbearias com uma apresentação moderna e sofisticada.

### Diretrizes visuais

- **Paleta de cores:** preto e tons escuros como base, dourado/amarelo para destaques e branco para contraste.
- **Fotografia e ambientação:** referências a ambientes com tijolos aparentes e iluminação quente.
- **Elementos gráficos:** referências a caveiras, navalhas e tesouras.
- **Tipografia:** estilo vintage e serifado, conforme a proposta visual.
- **Componentes:** navegação escura e semitransparente, sobreposições escuras e botões arredondados com contornos dourados ou brancos.

O Figma é a principal referência visual para o desenvolvimento das interfaces.

🎨 [**Consultar o projeto no Figma**](https://www.figma.com/design/C1ESRfMM3zfXiVDauRHXTR/Estilo-Barbearia?node-id=52-29)

### Diretrizes de implementação visual

- Preservar a identidade visual definida no Figma.
- Manter consistência entre cores, tipografia e componentes.
- Priorizar a responsividade das interfaces.
- Evitar alterações visuais que descaracterizem o projeto.
- Reutilizar estilos e componentes sempre que possível.

## 🧰 Tecnologias e ferramentas

As tecnologias abaixo representam a stack definida ou planejada para o desenvolvimento da aplicação.

As versões exatas deverão ser registradas após a configuração dos respectivos ambientes.

| Tecnologia / Ferramenta | Versão | Finalidade |
| :--- | :--- | :--- |
| **Git** | `2.56.1` | Controle de versão do código-fonte, gerenciamento de alterações e colaboração entre os integrantes. |
| **GitHub** | Plataforma Web (Cloud) (Atualização contínua)| Hospedagem do repositório, acompanhamento de alterações e gerenciamento de Issues e Pull Requests. |
| **Figma** | Plataforma Web / Desktop (Atualização contínua) | Criação de protótipos, definição da identidade visual e planejamento das interfaces. |
| **Trello** | Plataforma Web (Atualização contínua) | Organização das tarefas, distribuição de atividades e acompanhamento do desenvolvimento. |
| **HTML5** | Living Standard (WHATWG) | Estruturação semântica do conteúdo e dos elementos que compõem as páginas da aplicação. |
| **CSS3** | CSS Snapshot (W3C) | Estilização, layout responsivo e adaptação das páginas a diferentes dispositivos. |
| **JavaScript** | ECMAScript 2026 (ES17) | Implementação de funcionalidades interativas e comportamentos dinâmicos na interface. |
| **PHP** | `8.5.x` | Processamento das informações, comunicação com o banco de dados e geração dinâmica das páginas. |
| **XAMPP** | `8.2.x` (ou superior) | Ambiente de desenvolvimento local para executar e testar a aplicação PHP e o servidor Apache/MariaDB. |
| **MySQL** | `8.4 LTS` | Sistema de gerenciamento de banco de dados responsável pelo armazenamento e consulta das informações. |
| **MySQL Workbench** | `8.0.x` | Ferramenta visual para modelagem (DER), administração e execução de scripts no banco de dados. |
| **OpenCode** | Atualização contínua (CLI) | Agente de programação com inteligência artificial utilizado como apoio à geração, análise e manutenção do código. |

### Stack de desenvolvimento

**Front-end**

- HTML5
- CSS3
- JavaScript

**Back-end**
- PHP

**Banco de dados**
- MySQL

**Ambiente local**
- XAMPP

**Modelagem e administração do banco**
- MySQL Workbench

**Apoio ao desenvolvimento**
- OpenCode


## 🏗️ Arquitetura da aplicação

A arquitetura utiliza uma estrutura web tradicional, separando as responsabilidades de interface, processamento e armazenamento de informações.


### Front-end

Responsável pela interface visual e interação com os usuários.

Tecnologias:

- HTML5: estrutura das páginas.
- CSS3: estilização e responsividade.
- JavaScript: interatividade e validações no navegador.

### Back-end

Responsável pelo processamento das solicitações, aplicação das regras de negócio e comunicação com o banco de dados.

Tecnologia: - PHP.

### Banco de dados

Responsável pelo armazenamento e gerenciamento das informações da aplicação.

Tecnologia: - MySQL.


### Fluxo geral de funcionamento

1. O usuário acessa a aplicação pelo navegador.
2. O Front-end apresenta a interface e recebe as interações.
3. As solicitações que exigem processamento são encaminhadas ao Back-end.
4. O PHP processa as informações e realiza as operações necessárias.
5. O banco de dados armazena ou retorna as informações solicitadas.
6. O Back-end devolve a resposta para apresentação ao usuário.
   

## 🗂️ Organização do projeto

O projeto está em desenvolvimento e sua estrutura de diretórios ainda será consolidada durante a integração do Front-end, Back-end e banco de dados.

### Estrutura atual

```text
estilo-barbearia/
│
├── frontend/
│   ├── assets/
│   │   ├── css/
│   │   ├── js/
│   │   └── img/
│   │
│   └── páginas HTML
│
├── backend/
│   ├── config/
│   ├── controllers/
│   ├── models/
│   └── views/
│
├── database/
│   ├── script.sql
│   └── modelo-der.png
│
├── docs/
│   ├── arquitetura.md
│   ├── regras-de-negocio.md
│   └── identidade-visual.md
│
├── README.md
└── .gitignore
```


### Organização e gerenciamento

O acompanhamento do desenvolvimento é realizado pelo Trello e pelas Issues do GitHub.

O quadro do Trello utiliza as seguintes etapas:

- **Backlog:** tarefas ainda não iniciadas.
- **Doing:** tarefas em andamento.
- **Blocking:** tarefas impedidas por alguma dependência ou problema.
- **Done:** tarefas concluídas.

Cada tarefa deverá possuir, sempre que possível, uma descrição clara, uma pessoa responsável e critérios para considerar o trabalho concluído.


## 🗄️ Banco de dados

A camada de persistência da aplicação será desenvolvida utilizando MySQL.

A modelagem deverá considerar as principais entidades necessárias para o funcionamento da barbearia.

### Entidades principais

| Entidade | Responsabilidade |
| --- | --- |
| **usuarios** | Cadastro, autenticação, CPF, perfil e status da conta. |
| **servicos** | Catálogo de serviços com preço, duração e disponibilidade. |
| **profissionais** | Equipe, especialidades e vínculo com serviços. |
| **profissional_expedientes** | Dias e horários de atendimento de cada profissional. |
| **agendamentos** | Atendimento reservado por cliente e profissional. |
| **agendamento_servicos** | Serviços associados a um agendamento e seus snapshots. |
| **produtos** | Produtos disponíveis para pedido e retirada. |
| **carrinho_itens** | Itens persistidos no carrinho por cliente. |
| **pedidos** | Pedido criado sem pagamento online e fluxo de retirada. |
| **pedido_itens** | Produtos, quantidades e valores registrados no pedido. |
| **usuario_enderecos** | Endereços cadastrados pelo cliente. |
| **usuario_preferencias** | Preferências de privacidade e uso de dados. |
| **usuario_notificacoes** | Notificações internas da conta. |
| **planos** | Planos Bronze, Prata e Ouro e seus benefícios. |
| **cliente_planos** | Plano atual associado ao cliente. |
| **pontos_saldo** | Saldo atual de pontos do cliente. |
| **pontos_historico** | Créditos, débitos e ajustes de pontos. |
| **planos_resgates** | Solicitações de mudança de plano por pontos. |


### Ferramentas de banco de dados

- **MySQL:** gerenciamento e armazenamento dos dados.
- **MySQL Workbench:** modelagem e administração do banco.
- **XAMPP:** ambiente local para execução dos serviços necessários ao desenvolvimento.


### Relacionamentos essenciais

- `usuarios` possui vários `agendamentos`, `pedidos`, `enderecos`, preferências e notificações.
- `profissionais` realiza vários `servicos`, com vínculo em `profissional_servicos`.
- `profissional_expedientes` define os horários por dia da semana.
- `agendamentos` possui um ou mais registros em `agendamento_servicos`.
- `pedidos` possui um ou mais `pedido_itens`.
- `usuarios` possui itens persistidos em `carrinho_itens`.
- Os produtos são removidos logicamente da venda ao serem marcados como inativos.

## 📐 Diretrizes de desenvolvimento
Esta seção estabelece orientações iniciais para manter a consistência do código durante o desenvolvimento.

### Front-end
- Utilizar HTML5 para estruturar as páginas.
- Utilizar CSS3 para estilização e responsividade.
- Utilizar JavaScript para funcionalidades interativas.
- Manter a identidade visual definida no Figma.
- Evitar duplicação desnecessária de código.
- Organizar imagens, folhas de estilo e scripts em diretórios específicos.

### Back-end
- Utilizar PHP como linguagem principal do servidor.
- Separar, sempre que possível, a lógica de processamento da apresentação das páginas.
- Centralizar as configurações de conexão com o banco.
- Validar os dados recebidos pelo servidor.
- Utilizar consultas preparadas para operações no banco de dados.
- Não armazenar senhas em texto puro.

### Banco de dados
- Utilizar nomes de tabelas e colunas consistentes.
- Definir chaves primárias e estrangeiras.
- Evitar duplicação desnecessária de informações.
- Garantir a integridade dos relacionamentos.
- Documentar alterações na estrutura do banco.

### Segurança
- Validar informações tanto no Front-end quanto no Back-end.
- Utilizar consultas preparadas para prevenir SQL Injection.
- Proteger páginas e operações administrativas por autenticação e autorização.
- Armazenar senhas utilizando mecanismos seguros de hash.
- Evitar publicar credenciais e informações sensíveis no GitHub.
- Manter arquivos de configuração e credenciais fora do controle de versão quando necessário.
- 

## 🤖 Desenvolvimento assistido por inteligência artificial

O projeto utiliza o **OpenCode** como ferramenta de apoio ao desenvolvimento.

A ferramenta poderá auxiliar nas seguintes atividades:

- Análise da estrutura de diretórios.
- Geração e manutenção de código.
- Identificação e correção de erros.
- Apoio à implementação de funcionalidades.
- Revisão de código e organização dos arquivos.
- Auxílio na documentação técnica.

### Diretrizes para utilização dos agentes

Os agentes de programação deverão:
1. Consultar a documentação e o arquivos AGENTS.MD, README.MD E RULES.MD do projeto antes de implementar novas funcionalidades.
2. Respeitar as tecnologias definidas na stack.
3. Preservar a identidade visual estabelecida no Figma.
4. Não introduzir frameworks ou bibliotecas sem autorização da equipe.
5. Não modificar regras de negócio sem validação.
6. Não presumir que funcionalidades planejadas já estão implementadas.
7. Priorizar código organizado, reutilizável e de fácil manutenção.
8. Informar quais arquivos foram modificados e explicar as alterações realizadas.
9. Não mexer no banco de dados.
10. Não expor credenciais, senhas ou informações sensíveis.

> As instruções específicas de cada agente serão documentadas posteriormente em arquivos próprios, utilizando o README como referência geral do projeto.

## 🧑‍💻 Equipe

| Integrante                  | Responsabilidade principal |
| --------------------------- | -------------------------- |
| Pedro Eduardo de Assunção   | Banco de dados e Front-end |
| João Pedro Ferreira Ribeiro | Back-end                   |
| José Leite Duarte Junior    | Gerenciamento do projeto   |
| Kauã Vieira Guedes          | Design de interfaces       |

> As responsabilidades deverão ser atualizadas conforme a divisão efetiva das atividades e a evolução do projeto.

## 🔗 Links do projeto

- 📦 **Repositório:** [senacpi-estilo-barbearia/estilo-barbearia](https://github.com/senacpi-estilo-barbearia/estilo-barbearia)
- 🎨 **Design no Figma:** [Estilo-Barbearia](https://www.figma.com/design/C1ESRfMM3zfXiVDauRHXTR/Estilo-Barbearia?node-id=52-29)
- 📋 **Quadro do Trello:** [Projeto Integrador — Estilo-Barbearia](https://trello.com/b/6IMP5kc8/estilo-barbearia-pi)
- 🐛 **Issues do GitHub:** [Acompanhar tarefas e problemas](https://github.com/senacpi-estilo-barbearia/estilo-barbearia/issues)
- 🔀 **Pull Requests:** [Revisar alterações propostas](https://github.com/senacpi-estilo-barbearia/estilo-barbearia/pulls)

## ⚙️ Como executar

As instruções definitivas de execução serão atualizadas após a conclusão da estrutura do Back-end e da integração com o banco de dados.

### 1. Pré-requisitos

Para o desenvolvimento atual do Front-end:
- Git instalado.
- Visual Studio Code ou outro editor de código.
- Navegador atualizado.

Para o backend:
- PHP.
- XAMPP ou ambiente equivalente.
- MySQL , para a criação e consulta ao banco de dados.
- MySQL Workbench, interface para gerenciar o banco e criar as regras de negócio.

### 2. Clonar o repositório
Inicie o Visual Studio Code, abra um novo terminal bash
git clone https://github.com/senacpi-estilo-barbearia/estilo-barbearia.git
Acesse a pasta: cd estilobarbearia. 

### 3. Abrir o projeto no Visual Studio Code
code .

### 4. Execução do sistema
1. Inicie o Apache e o MySQL pelo XAMPP.
2. Copie `.env.example` para `.env` na raiz do projeto e configure `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASSWORD`. Os padrões do XAMPP são `localhost`, `estilobarbearia`, `root` e senha vazia.
3. Crie o banco `estilobarbearia` no phpMyAdmin ou execute `CREATE DATABASE estilobarbearia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`.
4. Confirme que `backend/config/connection.database.php` existe e é versionado; não coloque credenciais reais nesse arquivo.
5. No terminal, a partir da raiz do projeto, aplique as migrações:

   ```powershell
   C:\xampp\php\php.exe backend\migrations\apply.php
   ```

   O script aplica todas as migrations de `000` até `012`, em ordem. Não execute migrations contra dados de produção sem uma cópia e validação prévia.

5. Acesse `http://localhost/estilobarbearia/frontend/pages/index.html` e entre com uma conta de cliente para abrir a loja. Na administração, produtos podem receber descrição, URL HTTPS ou uma imagem enviada. Clientes e administradores podem enviar uma foto no próprio perfil. Uploads aceitam JPG, PNG e WEBP de até 5 MB; conceda ao Apache permissão de escrita na pasta `frontend/uploads`.

Opcionalmente, crie um arquivo `.env` na raiz do projeto com `DB_HOST`, `DB_NAME`, `DB_USER` e `DB_PASSWORD`. Consulte `.env.example`. O arquivo `.env` não deve ser enviado ao Git.

### Agenda profissional

- O painel administrativo permite cadastrar múltiplos períodos de expediente por dia.
- Folgas e bloqueios são gerenciados em `frontend/pages/admin/agenda_profissional.php`.
- Alterações são bloqueadas pelo backend quando existem agendamentos confirmados em conflito.
- Agendamentos novos e reagendamentos pelo cliente respeitam o horizonte centralizado de 60 dias em `backend/config/agendamento.config.php`.
- Cancelamentos e reagendamentos pelo cliente exigem pelo menos duas horas de antecedência.
- Reagendamento administrativo não exige antecedência do cliente, mas continua limitado à disponibilidade real do profissional.

Para entrar no painel administrativo, crie uma conta pela tela de cadastro e, no phpMyAdmin, conceda o perfil administrativo somente a uma conta autorizada:

```sql
UPDATE usuarios SET tipo = 'admin' WHERE email = 'email_autorizado@exemplo.com';
```

Depois, entre em `http://localhost/estilobarbearia/frontend/pages/login.php`. A loja, o carrinho e os pedidos são exclusivos de clientes autenticados. Produtos inativos não podem ser adicionados nem finalizados. Pedidos ficam com pagamento pendente, para retirada presencial; não há pagamento on-line.

## 🤝 Contribuição e fluxo de trabalho

Para manter o desenvolvimento organizado, a equipe deverá seguir o fluxo de trabalho definido para o repositório.

### Etapas de contribuição

1. Registrar a tarefa como uma Issue, quando apropriado.
2. Criar uma branch específica para a alteração.
3. Implementar e testar a mudança.
4. Fazer commits com mensagens claras.
5. Enviar a branch para o GitHub.
6. Abrir um Pull Request para revisão.
7. Integrar a alteração após a revisão da equipe.

### Exemplos de branches

feature/pagina-servicos
feature/agendamento
feature/cadastro-clientes
fix/ajuste-navegacao
docs/atualiza-readme


### Exemplos de mensagens de commit

bash
git commit -m "docs: atualiza documentação do projeto"
git commit -m "feat: adiciona seção de serviços"
git commit -m "feat: implementa cadastro de clientes"
git commit -m "fix: corrige navegação entre páginas"
Evite trabalhar diretamente na branch `main` quando a equipe estiver utilizando o fluxo de Issues e Pull Requests.

## 🚧 Próximos passos

### Documentação

- [x] Revisar e validar as informações deste README.
- [x] Atualizar as informações principais das tecnologias utilizadas.
- [ ] Adicionar capturas de tela da interface atual antes da apresentação.
- [x] Documentar a arquitetura definitiva da aplicação.
- [x] Completar instruções locais básicas e documentar credenciais via `.env.example`.

### Front-end

- [x] Consolidar as principais estruturas das páginas.
- [x] Revisar a responsividade das interfaces principais.
- [x] Validar e corrigir links vazios das páginas integradas.
- [x] Organizar o CSS responsivo compartilhado.

### Back-end

- [x] Testar os fluxos de cadastro, agendamento e administração com Apache e MySQL.
- [x] Implementar expediente configurável por profissional e agendamento com múltiplos serviços.
- [x] Implementar pedidos para preparação e retirada presencial, sem pagamento online.

### Banco de dados

- [x] Atualizar a documentação dos registros, tabelas e vínculos principais.
- [x] Validar migrações em uma base com dados existentes.
- [x] Validar estrutura de banco em uma instalação limpa.

### Fidelidade

- [x] Criar planos Bronze, Prata e Ouro.
- [x] Associar um plano ao cadastro do cliente.
- [x] Conceder pontos por agendamentos e pedidos concluídos.
- [x] Permitir solicitação de plano com pontos.
- [x] Validar solicitações no painel administrativo.

### Inteligência artificial

- [ ] Criar o arquivo geral de instruções `AGENTS.md`.
- [ ] Definir os agentes especializados do OpenCode.
- [ ] Documentar as responsabilidades de cada agente.
- [ ] Estabelecer padrões de revisão e validação do código.

## 🎓 Contexto acadêmico

Projeto Integrador desenvolvido em 2026 no Centro Universitário Senac, com foco no desenvolvimento de uma solução digital para o segmento de barbearia e cuidados masculinos.

---

\<p align="center">
&#x20; \<strong>Estilo-Barbearia\</strong>\<br>
&#x20; Projeto Integrador • Centro Universitário Senac • São Paulo, SP • 2026
\</p>
