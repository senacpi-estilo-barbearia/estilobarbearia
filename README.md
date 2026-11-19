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

A aplicação está sendo desenvolvida utilizando tecnologias web tradicionais, com HTML, CSS e JavaScript no Front-end. A implementação do Back-end em PHP e a integração com o banco de dados ainda fazem parte das próximas etapas do desenvolvimento.

> **Estado atual do projeto:** o Front-end está em desenvolvimento. A implementação do Back-end em PHP, a estruturação do banco de dados e a integração entre essas camadas ainda estão pendentes.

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

### Funcionalidades previstas para evolução

- Consulta de profissionais disponíveis.
- Consulta de horários para atendimento.
- Agendamento e organização dos serviços.
- Cadastro e gerenciamento de clientes.
- Cadastro e gerenciamento de profissionais.
- Gerenciamento de serviços.
- Área administrativa.
- Indicadores e informações sobre o negócio.

> A disponibilidade de cada funcionalidade deverá ser atualizada conforme sua implementação e validação no projeto.

## 📋 Regras de negócio

1. Gestão de Clientes (RN-CLI)
RN-CLI-01 (Cadastro Único): Todo cliente deve possuir um cadastro único no sistema identificado preferencialmente por e-mail ou CPF, evitando duplicidade de contas.

RN-CLI-02 (Obrigatoriedade de Dados): O cadastro do cliente exige obrigatoriamente: Nome completo, E-mail, Telefone/WhatsApp e Senha.

RN-CLI-03 (Histórico do Cliente): O sistema deve manter o registro histórico de todos os agendamentos realizados pelo cliente (concluídos, cancelados ou pendentes).

2. Gestão de Profissionais (RN-PRO)
RN-PRO-01 (Associação de Especialidades): Cada profissional cadastrado na barbearia pode estar associado a um ou mais serviços que ele está apto a realizar.

RN-PRO-02 (Expediente e Disponibilidade): O profissional possui horários de expediente definidos (ex: terça a sábado, das 09:00 às 19:00), e o sistema não deve permitir agendamentos fora dessa faixa horária ou em seus dias de folga/férias.

RN-PRO-03 (Exclusão Lógica): Um profissional que possua agendamentos futuros vinculados não pode ser excluído diretamente do sistema; seu perfil deve ser desativado (inativo).

3. Catálogo de Serviços (RN-SER)
RN-SER-01 (Atributos Obrigatórios): Todo serviço oferecido deve conter obrigatoriamente: Nome, Descrição, Preço (em formato monetário R$) e Duração estimada (em minutos).

RN-SER-02 (Status de Atendimento): Apenas serviços com status Ativo podem ser selecionados pelos clientes no momento de realizar um novo agendamento.

4. Agendamentos e Horários (RN-AGE)
RN-AGE-01 (Composição do Agendamento): Todo agendamento deve estar obrigatoriamente vinculado a:

Um Cliente (quem solicitou).

Um Profissional (quem irá executar).

Pelo menos um Serviço (o que será feito).

Uma Data e Horário de início.

RN-AGE-02 (Prevenção de Conflito de Horários): O sistema não pode permitir que o mesmo profissional possua dois agendamentos confirmados no mesmo intervalo de tempo (calculado com base na soma da duração dos serviços).

RN-AGE-03 (Cálculo Automático de Término): O horário de término do agendamento deve ser calculado automaticamente pelo sistema somando a duração estimada do serviço escolhido ao horário de início.

RN-AGE-04 (Antecedência Mínima para Agendamento): Não será permitido realizar agendamentos retroativos (em datas/horários passados) ou com menos de X minutos de antecedência (conforme regra de conforto do estabelecimento).

RN-AGE-05 (Política de Cancelamento):

O cliente poderá solicitar o cancelamento do seu agendamento através da plataforma.

Agendamentos cancelados liberam imediatamente o horário na agenda do profissional correspondente.

RN-AGE-06 (Ciclo de Vida do Agendamento): Um agendamento deve transitar pelos seguintes status no sistema: Pendente (ou Agendado), Confirmado, Concluído e Cancelado.

5. Segurança, Acessos e Usuários (RN-SEG)
RN-SEG-01 (Níveis de Acesso / Perfis): O sistema deve diferenciar os usuários por papéis (Roles):

Cliente: Acessa a vitrine, realiza agendamentos e visualiza o próprio histórico.

Barbeiro/Profissional: Visualiza sua própria agenda e status dos atendimentos.

Administrador / Proprietário: Possui controle total sobre o cadastro de serviços, profissionais, relatórios e todos os agendamentos da barbearia.

RN-SEG-02 (Proteção de Senhas): Nenhuma senha de usuário poderá ser armazenada em texto plano no banco de dados MySQL; obrigatoriamente deve ser utilizada criptografia de mão única com funções seguras de hash em PHP (como password_hash() e password_verify()).

RN-SEG-03 (Validação em Duas Camadas): Toda validação crítica de regras de negócio (como checagem de conflito de horários e unicidade de e-mail) realizada no Front-end com JavaScript deve ser revalidada obrigatoriamente no Back-end (PHP) para garantir a integridade dos dados e evitar burlas.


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

| Tecnologia / Ferramenta | Versão               | Finalidade                                                                                                                                        |
| ----------------------- | -------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------- |
| **Git**                 | A definir            | Controle de versão do código-fonte, gerenciamento de alterações e colaboração entre os integrantes.                                               |
| **GitHub**              | Plataforma on-line   | Hospedagem do repositório, acompanhamento de alterações e gerenciamento de Issues e Pull Requests.                                                |
| **Figma**               | Atualização contínua | Criação de protótipos, definição da identidade visual e planejamento das interfaces.                                                              |
| **Trello**              | Atualização contínua | Organização das tarefas, distribuição de atividades e acompanhamento do desenvolvimento.                                                          |
| **HTML5**               | Padrão HTML          | Estruturação do conteúdo e dos elementos que compõem as páginas da aplicação.                                                                     |
| **CSS3**                | Padrões CSS          | Estilização, organização dos elementos e adaptação das páginas a diferentes dispositivos.                                                         |
| **JavaScript**          | ECMAScript           | Implementação de funcionalidades interativas e comportamentos dinâmicos na interface.                                                             |
| **PHP**                 | A definir            | Processamento das informações, comunicação com o banco de dados e geração dinâmica do conteúdo das páginas.                                       |
| **XAMPP**               | A definir            | Ambiente de desenvolvimento local para executar e testar a aplicação PHP e seus serviços associados.                                              |
| **MySQL**               | A definir            | Sistema de gerenciamento de banco de dados responsável pelo armazenamento e consulta das informações da aplicação.                                |
| **MySQL Workbench**     | A definir            | Ferramenta para modelagem, administração e gerenciamento do banco de dados.                                                                       |
| **OpenCode**            | A definir            | Agente de programação com inteligência artificial utilizado como ferramenta de apoio à geração, análise, manutenção e otimização do código-fonte. |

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

A arquitetura planejada utiliza uma estrutura web tradicional, separando as responsabilidades de interface, processamento e armazenamento de informações.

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

### Estrutura de referência planejada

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

**Observação:** essa estrutura é uma proposta de organização. Ela não representa necessariamente os diretórios já existentes no repositório.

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

### Entidades previstas

| Entidade          | Responsabilidade                                               |
| ----------------- | -------------------------------------------------------------- |
| **Clientes**      | Armazenar os dados cadastrais dos clientes.                    |
| **Profissionais** | Armazenar as informações dos profissionais da barbearia.       |
| **Serviços**      | Registrar os serviços oferecidos pelo estabelecimento.         |
| **Agendamentos**  | Armazenar os atendimentos solicitados pelos clientes.          |
| **Usuários**      | Gerenciar os acessos ao sistema, conforme os perfis definidos. |

### Ferramentas de banco de dados

- **MySQL:** gerenciamento e armazenamento dos dados.
- **MySQL Workbench:** modelagem e administração do banco.
- **XAMPP:** ambiente local para execução dos serviços necessários ao desenvolvimento.


> A estrutura definitiva do banco deverá ser documentada após a validação da modelagem pela equipe.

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

1. Consultar a documentação do projeto antes de implementar novas funcionalidades.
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
Acesse a pasta:
cd estilobarbearia. 

### 3. Abrir o projeto no Visual Studio Code
code .

### 4. Execução do sistema

A execução definitiva dependerá da estrutura de arquivos e da configuração do ambiente PHP.

Após a implementação do Back-end, deverão ser documentados:

- Diretório de instalação do projeto.
- Inicialização do Apache.
- Inicialização do serviço de banco de dados.
- Importação do script SQL.
- Configuração da conexão PHP.
- Endereço local de acesso pelo navegador.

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

- [ ] Revisar e validar as informações deste README.
- [ ] Atualizar as versões das tecnologias utilizadas.
- [ ] Adicionar capturas de tela da interface atual.
- [ ] Documentar a arquitetura definitiva da aplicação.
- [ ] Criar instruções completas de instalação e execução.

### Front-end

- [ ] Consolidar a estrutura das páginas.
- [ ] Revisar a responsividade das interfaces.
- [ ] Validar a navegação entre as páginas.
- [ ] Revisar a organização dos arquivos CSS e JavaScript.

### Back-end

- [ ] Configurar o ambiente PHP.
- [ ] Definir a arquitetura do Back-end.
- [ ] Desenvolver a conexão com o banco de dados.
- [ ] Implementar as funcionalidades de cadastro e gerenciamento.
- [ ] Implementar as regras de negócio.

### Banco de dados

- [ ] Finalizar a modelagem MER e DER.
- [ ] Definir as entidades, atributos e relacionamentos.
- [ ] Criar o banco de dados.
- [ ] Desenvolver o script SQL.
- [ ] Integrar o banco de dados ao PHP.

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
