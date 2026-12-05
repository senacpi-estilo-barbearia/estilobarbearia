# 💈 Estilo-Barbearia

**Projeto Integrador • Centro Universitário Senac • 2026**

Uma aplicação web de várias páginas (MPA) para uma barbearia, com site institucional, área do cliente, agendamento on-line, loja de produtos e painel administrativo.

[![GitHub](https://img.shields.io/badge/GitHub-Repositório-181717?logo=github)](https://github.com/senacpi-estilo-barbearia/estilo-barbearia) [![Figma](https://img.shields.io/badge/Design-Figma-A259FF?logo=figma&logoColor=white)](https://www.figma.com/design/C1ESRfMM3zfXiVDauRHXTR/Estilo-Barbearia?node-id=52-29) [![Trello](https://img.shields.io/badge/Gestão-Trello-0052CC?logo=trello&logoColor=white)](https://trello.com/b/6IMP5kc8/estilo-barbearia-pi)

---

## 📚 Sumário

- [Sobre o projeto](#-sobre-o-projeto)
- [Estado atual](#-estado-atual)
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
- [Testes e validação](#-testes-e-validação)
- [Contribuição e fluxo de trabalho](#-contribuição-e-fluxo-de-trabalho)
- [Pendências conhecidas](#-pendências-conhecidas)
- [Próximos passos](#-próximos-passos)
- [Contexto acadêmico](#-contexto-acadêmico)

---

## 📌 Sobre o projeto

O **Estilo-Barbearia** é um projeto acadêmico desenvolvido no Centro Universitário Senac. A proposta é criar uma solução digital para uma barbearia, reunindo presença on-line, informações do estabelecimento, agendamento de serviços e recursos de gestão.

A aplicação atual é uma **MPA em PHP tradicional com MySQL/MariaDB**, executada no XAMPP, sem framework, sem etapa de build e sem front-end separado. Cada URL é uma página PHP que monta o HTML no servidor; os formulários enviam `POST` para a própria página ou para uma página PHP próxima. Grande parte do CSS e do JavaScript fica em arquivos próprios, embora algumas telas ainda usem blocos `<style>` internos. O JavaScript é clássico, sem módulos ES.

O projeto reúne:

- site institucional com serviços, profissionais, portfólio e localização;
- cadastro, login, logout e área do cliente;
- agendamento real de serviços;
- loja de produtos com carrinho, checkout e pedidos;
- painel administrativo com visão geral, clientes, serviços, produtos e pedidos;
- upload de foto de perfil e de imagem de produto.

## 📦 Estado atual

O núcleo de autenticação, perfil, agendamento real, loja/carrinho/pedidos e parte do painel administrativo está integrado ao PHP/MySQL. Ainda existem telas demonstrativas, um fluxo antigo de agendamento e telas administrativas legadas.

| Área | Situação atual |
|---|---|
| **Site institucional** (`index.php`, `portfolio.php`) | Conteúdo estático montado em PHP, com componentes compartilhados. Os botões de agendamento ainda levam ao fluxo antigo. |
| **Autenticação e sessão** | Cadastro, login e logout integrados para `cliente` e `admin`; o perfil `barbeiro` tem acesso restrito à própria agenda. |
| **Perfil e uploads** | Perfil de cliente e de administrador integrados, com foto. Upload de imagem de produto também integrado. |
| **Agendamento real** (`agendamento.php`) | Fluxo em quatro etapas, um serviço por agendamento, validação do vínculo profissional-serviço e bloqueio de conflito. Ainda não está linkado na navegação pública. |
| **Área do cliente** (`rotine.php`, `notificacao.php`, `seguranca.php`, `privacidadeConta.php`, `privacidadeContaConfirmar.php`, `meusAgendamentos.php`) | Telas demonstrativas com dados fictícios; a navegação usa o estado de demonstração do `localStorage`. |
| **Loja e pedidos** (`loja.php`, `produto.php`, `carrinho.php`, `checkout.php`, `meusPedidos.php`) | Integrados, exclusivos de clientes autenticados. Em uma base limpa, o catálogo de produtos começa vazio. |
| **Painel administrativo real** (`admin/index.php`, `admin/agenda.php`, `admin/agenda-profissional.php`, `admin/acessos_barbeiros.php`, `clientes.php`, `cliente.php`, `editar_cliente.php`, `excluir_cliente.php`, `servicos.php`, `produtos.php`, `pedidos.php`, `meuPerfil.php`) | Agenda filtrável por barbeiro, agenda dedicada por profissional com resumo do dia, cancelamento/conclusão com CSRF e criação de contas individuais de barbeiro. A agenda por profissional não exibe faturamento ou lucro. |
| **Painel do barbeiro** (`barbeiro/agenda.php`) | Lista somente os agendamentos associados ao próprio cadastro profissional; permite cancelar horários confirmados. |
| **Telas de pontuação** (`admin/pontuacao.php`, `admin/resgatar.php`) | Mantidas sem links de navegação por decisão da equipe; não fazem parte do sistema ativo. |
| **Painel administrativo legado** (`admin/agendamentos.php`, `admin/profissionais.php`) | Mantido como demonstração e protegido para administradores; os links de agenda levam à página real. `admin/login.php` redireciona ao login único. |
| **Fluxo antigo de agendamento** (`escolha-serviço.php` → `Finalização-de-agendamento.php`) | Estático, ainda linkado pelo site público. |
| **Navbar e menu da conta** | Gerados por `navegacao.js` com estado demonstrativo no `localStorage`. `login.php` e `meuPerfil.php` declaram `data-sessao-real` para sincronizar a demonstração com a sessão real. |
| **Páginas de visitante** (`visitante-*.php`, `sessao-encerrada.php`, `sair-da-conta.php`) | Demonstrativas. |
| **Documentação** (`docs/01` a `docs/12`) | Registro histórico de decisões e auditorias; pode divergir do código atual. |

> **Fonte de verdade:** o código atual é a referência mais confiável sobre o que está implementado. Os documentos em `docs/` registram decisões e o histórico do projeto, mas não substituem a leitura das páginas, models e scripts SQL.

## 🧩 Problema e proposta de solução

Barbearias podem enfrentar desafios relacionados à organização dos atendimentos, como:

- filas e superlotação em determinados horários;
- dificuldade para prever a demanda de serviços;
- conflitos de horários entre profissionais;
- pouca visibilidade dos serviços e produtos oferecidos;
- dificuldade de organização das informações dos clientes;
- falta de ferramentas centralizadas para acompanhar a rotina do estabelecimento.

A proposta da Estilo-Barbearia é fortalecer a presença digital do estabelecimento, facilitar o acesso às informações e oferecer uma plataforma que organize agendamentos, clientes, profissionais, serviços e pedidos.

## 🎯 Objetivos

### Objetivo geral

Desenvolver uma aplicação web para uma barbearia, proporcionando uma experiência digital moderna aos clientes e oferecendo recursos que auxiliem na organização dos processos internos do estabelecimento.

### Objetivos específicos

- Ampliar a presença digital e a visibilidade da barbearia.
- Apresentar os serviços e produtos de maneira clara.
- Facilitar a consulta de informações sobre profissionais e horários.
- Desenvolver uma experiência de agendamento on-line.
- Apoiar a organização da agenda e da equipe.
- Centralizar informações relacionadas aos clientes, serviços e pedidos.
- Desenvolver uma interface intuitiva e responsiva.
- Manter uma estrutura de Back-end e banco de dados para gerenciar as informações da aplicação.

## 👥 Público-alvo

- **Clientes:** pessoas que desejam conhecer os serviços da barbearia, agendar atendimentos e comprar produtos para retirada no local.
- **Proprietários:** responsáveis pela administração do estabelecimento, interessados em organizar atendimentos, profissionais, catálogos e pedidos.
- **Profissionais da barbearia:** aparecem no catálogo e podem ser escolhidos no agendamento; nesta versão não possuem login próprio.

### Persona de referência

**Carlos Nunes de Assis, 42 anos** — persona fictícia de barbeiro e empreendedor, proprietário da Estilo-Barbearia.

Busca oferecer uma boa experiência aos clientes, manter preços competitivos, melhorar a visibilidade do estabelecimento e organizar agendamentos, equipe e rotina da barbearia.

## 🛠️ Funcionalidades e escopo

As funcionalidades estão divididas entre o que já está integrado ao PHP/MySQL, o que ainda é demonstrativo e o que está previsto como evolução.

### Integradas ao PHP/MySQL

- Cadastro de cliente com nome, e-mail e senha; telefone e data de nascimento são opcionais.
- Login com verificação de hash, regeneração do ID da sessão e logout.
- Controle de acesso por perfil: `cliente`, `admin` e `barbeiro`; barbeiros acessam somente a própria agenda.
- Perfil de cliente e de administrador, com edição de dados e foto.
- Agendamento real em quatro etapas: serviço → profissional → data → horário.
- Validação de vínculo entre profissional e serviço, bloqueio de conflitos e gravação transacional.
- Catálogo administrativo de serviços, com criação, edição e ativação/inativação.
- Catálogo administrativo de produtos, com descrição, imagem, preço e ativação/inativação.
- Loja autenticada com carrinho persistido por cliente.
- Checkout transacional com chave de idempotência e snapshot dos itens do pedido.
- Consulta de pedidos pelo cliente e pela administração, com filtros e transições de status.
- Painel administrativo com visão geral, clientes, serviços, produtos, pedidos e perfil.
- Administrador pode criar um acesso individual para cada barbeiro e consultar, cancelar ou concluir agendamentos de qualquer profissional na agenda geral e na agenda por profissional.
- O barbeiro consulta apenas os próprios agendamentos por data e pode cancelar os horários confirmados da sua agenda.
- Upload de imagens de perfil e de produtos com validação de MIME, tamanho e dimensões.
- CSRF nos formulários que alteram estado e escape de saída com `htmlspecialchars()`.

### Ainda demonstrativas ou estáticas

- Páginas da área do cliente com dados fictícios: rotina, notificações, segurança, privacidade e meus agendamentos.
- Fluxo antigo de agendamento (`escolha-serviço.php`, `escolha-profissional.php`, `escolha-data.php`, `escolha-horario.php` e `Finalização-de-agendamento.php`).
- Telas administrativas de agendamentos e profissionais, além do login do painel.
- Páginas de visitante e a página de sessão encerrada.
- Página estática de analytics (`anallise.php`).
- Navbar e menu da conta, que ainda dependem do estado demonstrativo do `localStorage`.
- Conteúdo institucional de serviços e profissionais no site público, que é estático.

### Evoluções previstas

- Linkar o fluxo real de agendamento (`agendamento.php`) na navegação pública e aposentar o fluxo antigo.
- Integrar a área do cliente (rotina, notificações, segurança, privacidade e histórico de agendamentos) aos dados reais.
- Integrar as telas administrativas de agendamentos e profissionais aos models existentes.
- Unificar o login do painel com o login único.
- Avaliar a configuração de expediente por profissional.
- Avaliar o agendamento com múltiplos serviços.
- Avaliar recuperação de senha, “lembrar de mim” e pagamento on-line, caso entrem no escopo.

> **Fora do escopo atual:** pagamento on-line, entrega de produtos e login próprio para profissionais. Os pedidos registram snapshot dos produtos e ficam para retirada presencial.

## 📋 Regras de negócio

Esta seção registra as regras efetivamente implementadas ou previstas no código atual. As regras estão categorizadas por módulo (`CLI` = Clientes, `PRO` = Profissionais, `SER` = Serviços, `AGE` = Agendamentos, `PED` = Pedidos, `SEG` = Segurança).

### 👤 1. Gestão de Clientes (`RN-CLI`)

| Código | Regra | Descrição funcional |
| :--- | :--- | :--- |
| **`RN-CLI-01`** | **Cadastro único** | Todo cliente deve possuir um registro único identificado por **e-mail**. Não existe campo de CPF no schema atual. |
| **`RN-CLI-02`** | **Dados obrigatórios** | O cadastro exige **nome completo**, **e-mail** e **senha** com pelo menos 8 caracteres. Telefone e data de nascimento são opcionais. |
| **`RN-CLI-03`** | **Histórico de atendimentos** | Os agendamentos são vinculados ao usuário. O model possui listagem e cancelamento, mas a tela `meusAgendamentos.php` ainda é demonstrativa. |
| **`RN-CLI-04`** | **Exclusão de cliente** | A exclusão feita pelo painel é física. Agendamentos e carrinho são removidos em cascata; pedidos vinculados impedem a exclusão (`ON DELETE RESTRICT`). |
| **`RN-CLI-05`** | **Perfis de acesso** | Os perfis válidos são `cliente`, `admin` e `barbeiro`. A conta do barbeiro é vinculada ao cadastro profissional e só acessa a própria agenda. |

### 💈 2. Gestão de Profissionais (`RN-PRO`)

| Código | Regra | Descrição funcional |
| :--- | :--- | :--- |
| **`RN-PRO-01`** | **Especialidades** | Cada profissional pode ser vinculado a um ou mais serviços por meio da tabela `profissional_servicos`. |
| **`RN-PRO-02`** | **Expediente** | O expediente atual é fixo no código: segunda a sexta, das 09:00 às 19:00, com intervalos de 30 minutos. Ainda não há grade configurável por profissional. |
| **`RN-PRO-03`** | **Inativação lógica** | O campo `ativo` existe e profissionais inativos não devem ser selecionados. A tela administrativa real de profissionais ainda não foi integrada. |

### ✂️ 3. Catálogo de Serviços (`RN-SER`)

| Código | Regra | Descrição funcional |
| :--- | :--- | :--- |
| **`RN-SER-01`** | **Atributos do serviço** | Todo serviço deve conter **nome**, **preço** e **duração em minutos**. A descrição é opcional. O preço deve ser maior ou igual a zero e a duração deve ficar entre 1 e 480 minutos. |
| **`RN-SER-02`** | **Disponibilidade na vitrine** | Apenas serviços com status **ativo** são listados no fluxo real de agendamento. O site institucional ainda exibe um catálogo estático. |
| **`RN-SER-03`** | **Catálogo administrativo** | O painel permite criar, editar e ativar/inativar serviços. Não há exclusão física pela interface. |

### 📅 4. Agendamentos e Horários (`RN-AGE`)

| Código | Regra | Descrição funcional |
| :--- | :--- | :--- |
| **`RN-AGE-01`** | **Vínculo obrigatório** | Todo agendamento associa **1 cliente**, **1 profissional**, **1 serviço** e **data/hora**. O schema atual permite apenas um serviço por agendamento. |
| **`RN-AGE-02`** | **Bloqueio de conflitos** | O sistema não permite dois agendamentos sobrepostos para o mesmo profissional. A criação usa transação e `SELECT ... FOR UPDATE`. |
| **`RN-AGE-03`** | **Cálculo de término** | O horário de encerramento é calculado somando a duração do serviço ao horário de início. O atendimento precisa terminar até as 19:00. |
| **`RN-AGE-04`** | **Janela de atendimento** | Só são aceitos horários futuros, de segunda a sexta, entre 09:00 e 19:00, em intervalos de 30 minutos. |
| **`RN-AGE-05`** | **Cancelamento e liberação** | O model permite cancelar somente um agendamento do próprio cliente com status `confirmado`, alterando o status para `cancelado`. A tela que usa esse método ainda precisa ser integrada. |
| **`RN-AGE-06`** | **Ciclo de vida** | O status inicial é `confirmado`; a partir dele o agendamento pode ser `concluido` ou `cancelado`. Não existe status `pendente` no schema atual. |

#### 🔄 Ciclo de vida do agendamento

```text
[ confirmado ] ──▶ [ concluido ]
       │
       └──▶ [ cancelado ]
```

### 🛍️ 5. Loja e Pedidos (`RN-PED`)

| Código | Regra | Descrição funcional |
| :--- | :--- | :--- |
| **`RN-PED-01`** | **Acesso autenticado** | A loja, o carrinho, o checkout e os pedidos são exclusivos de clientes autenticados. |
| **`RN-PED-02`** | **Carrinho persistido** | O carrinho é gravado por cliente no banco. Cada produto aceita quantidade de 1 a 99; produtos inativos não podem ser adicionados nem finalizados. |
| **`RN-PED-03`** | **Checkout idempotente** | A finalização usa chave de idempotência, transação e snapshot de nome, preço, quantidade e subtotal. O carrinho é esvaziado após a criação do pedido. |
| **`RN-PED-04`** | **Status do pedido** | Os status são `pendente`, `em_preparacao`, `pronto_retirada`, `concluido` e `cancelado`. As transições são validadas no model. |
| **`RN-PED-05`** | **Pagamento e retirada** | Não há pagamento on-line. O campo `status_pagamento` existe, mas permanece `pendente`; a retirada é presencial. |

### 🔐 6. Segurança (`SEG`)

| Código | Diretriz | Aplicação técnica no projeto |
| :--- | :--- | :--- |
| **`SEG-01`** | **Validação em duas camadas** | Validações de interface podem existir no navegador, mas toda operação é revalidada no PHP antes de chegar ao banco. |
| **`SEG-02`** | **Prevenção contra SQL Injection** | As consultas usam **prepared statements** com PDO. Não há concatenação de entrada de usuário em SQL. |
| **`SEG-03`** | **Proteção contra XSS** | Dados dinâmicos são escapados na saída com `htmlspecialchars($valor, ENT_QUOTES, 'UTF-8')` ou helper equivalente. |
| **`SEG-04`** | **Criptografia de senhas** | As senhas usam `password_hash()` com `PASSWORD_DEFAULT` e verificação com `password_verify()`. |
| **`SEG-05`** | **Autenticação e sessão** | O acesso é controlado por sessão PHP. O login regenera o ID da sessão; barbeiros são limitados à própria agenda e administradores acessam o painel. |
| **`SEG-06`** | **CSRF** | Formulários que alteram estado enviam `csrf_token`, validado com `hash_equals()`. |
| **`SEG-07`** | **Uploads** | O upload usa `ImageUploadService`, que valida MIME real, tamanho de até 5 MB e dimensões, e gera nome aleatório. |
| **`SEG-08`** | **Credenciais** | A configuração local fica em `backend/config/connection.database.php`. O tratamento definitivo das credenciais é acompanhado como pendência `S-01` em `docs/08-pendencias-e-decisoes.md`. |

<details>
<summary><b>🛡️ Boas práticas aplicadas na arquitetura</b></summary>
<br>

* **Princípio do menor privilégio:** cada perfil acessa apenas os recursos necessários à sua função.
* **Separação de camadas:** páginas, controllers, models e services têm responsabilidades distintas.
* **Integridade referencial:** chaves estrangeiras, restrições `UNIQUE` e `NOT NULL` atuam como última barreira de proteção dos dados.
* **Sessão administrativa:** as telas administrativas integradas exigem `tipo === 'admin'`; as telas mais novas usam `frontend/pages/admin/_bootstrap.php`, que centraliza guarda de sessão, CSRF, mensagens flash e layout.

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
- Validar as telas em 360, 390, 768, 1024 e 1440 px.

## 🧰 Tecnologias e ferramentas

As versões abaixo foram registradas no ambiente local de desenvolvimento em dezembro de 2026.

| Tecnologia / Ferramenta | Versão | Finalidade |
| :--- | :--- | :--- |
| **Git** | `2.53.0` | Controle de versão do código-fonte, gerenciamento de alterações e colaboração entre os integrantes. |
| **GitHub** | Plataforma web | Hospedagem do repositório, acompanhamento de alterações e gerenciamento de Issues e Pull Requests. |
| **Figma** | Plataforma web/desktop | Criação de protótipos, definição da identidade visual e planejamento das interfaces. |
| **Trello** | Plataforma web | Organização das tarefas, distribuição de atividades e acompanhamento do desenvolvimento. |
| **HTML5** | Living Standard (WHATWG) | Estruturação semântica do conteúdo e dos elementos que compõem as páginas. |
| **CSS3** | CSS Snapshot (W3C) | Estilização, layout responsivo e adaptação das páginas a diferentes dispositivos. |
| **JavaScript** | ECMAScript 2020+ (clássico) | Funcionalidades interativas e comportamentos dinâmicos na interface, sem módulos ES. |
| **PHP** | `8.5.12` | Processamento das informações, comunicação com o banco de dados e geração dinâmica das páginas. |
| **Apache** | `2.4.65` | Servidor web local do XAMPP. |
| **MariaDB** | `10.11.16` | Banco de dados local do XAMPP, compatível com MySQL. O projeto usa o driver `mysql` do PDO. |
| **phpMyAdmin** | Incluído no XAMPP | Interface web para administração do banco local. |
| **XAMPP** | PHP 8.5.12 + Apache 2.4.65 + MariaDB 10.11.16 | Ambiente de desenvolvimento local. |
| **MySQL Workbench** | Opcional | Modelagem e administração visual do banco; não é necessário para executar o projeto. |
| **OpenCode** | CLI | Agente de programação com inteligência artificial utilizado como apoio à geração, análise e manutenção do código. |
| **Motion** | `12.23.24` via CDN | Animações já utilizadas em algumas páginas. |
| **Google Fonts** | Plataforma web | Tipografia carregada externamente. |

### Stack de desenvolvimento

**Front-end**

- HTML5
- CSS3
- JavaScript clássico

**Back-end**

- PHP com PDO

**Banco de dados**

- MySQL/MariaDB

**Ambiente local**

- XAMPP (Apache + PHP + MariaDB)

**Apoio ao desenvolvimento**

- OpenCode

> O projeto **não usa** Composer, npm, bundler ou framework PHP. A única biblioteca de front-end carregada externamente é o Motion 12.23.24 via CDN (com SRI), além do Google Fonts e de imagens de exemplo do `placehold.co`. Sem internet, as páginas continuam abrindo, mas fontes, animações e imagens externas podem falhar.

## 🏗️ Arquitetura da aplicação

A aplicação segue uma arquitetura web tradicional de várias páginas. Não há SPA, API REST, roteador central, front controller ou etapa de build.

### Camadas

| Camada | Caminho | Responsabilidade |
| :--- | :--- | :--- |
| **Apresentação** | `frontend/pages/` | Páginas PHP que montam o HTML, iniciam a sessão, validam o acesso e processam `POST`. |
| **Componentes** | `frontend/components/` | Blocos compartilhados incluídos por `require`/`__DIR__`, como menus, rodapé e localização. |
| **Estilo e interação** | `frontend/css/`, `frontend/js/` | CSS por página/área e JavaScript clássico para navegação, menus, animações e validações de interface. |
| **Back-end** | `backend/controllers/`, `backend/models/`, `backend/services/` | Orquestração, acesso ao banco e serviços reutilizáveis, como upload e autenticação. |
| **Configuração** | `backend/config/` | Conexão PDO com o banco local. |
| **Banco e migrações** | `backend/database/`, `backend/migrations/` | Scripts SQL numerados e aplicação em ordem. |

### Fluxo geral de uma requisição

1. O navegador pede uma página PHP ao Apache.
2. A página inicia a sessão, verifica login/perfil, carrega models/controllers/services e processa o `POST`, quando houver.
3. O model consulta o MySQL/MariaDB com PDO e prepared statements.
4. A página monta o HTML e inclui componentes compartilhados.
5. O JavaScript melhora a navegação, os menus, as animações e as validações de interface.
6. Depois de um `POST`, a página normalmente redireciona e usa uma mensagem flash na sessão.

### Autenticação e sessão

- O login real fica em `frontend/pages/login.php` e usa `AuthController`.
- A sessão guarda `$_SESSION['usuario']` com `id`, `nome`, `email` e `tipo`.
- Os tipos válidos são `cliente`, `admin` e `barbeiro`.
- Contas de barbeiro são vinculadas a um cadastro em `profissionais`; o login não libera o restante do painel administrativo.
- O login usa `password_verify()` e regenera o ID da sessão com `session_regenerate_id(true)`.
- O logout fica em `frontend/pages/logout.php` e destrói a sessão.
- Páginas do cliente redirecionam visitantes para `login.php`.
- Páginas administrativas integradas exigem `tipo === 'admin'`; as telas mais novas usam `admin/_bootstrap.php`.

### JavaScript e navegação demonstrativa

- `frontend/js/navegacao.js` deve continuar sendo carregado no `<head>`, **sem `defer` e antes dos demais scripts**, porque aplica a proteção demonstrativa antes da primeira pintura.
- O script mantém um estado de demonstração no `localStorage` e gera navbar/menu da conta.
- Páginas com sessão real podem declarar `data-sessao-real="cliente"` ou `"nenhuma"` no `<html>` para sincronizar a demonstração com o login real.
- Esse mecanismo **não é autenticação**; é apenas uma simulação de interface. A proteção real está no PHP.
- A substituição completa da navbar demonstrativa pela sessão real depende da decisão registrada como `Q-17`.

## 🗂️ Organização do projeto

A árvore abaixo lista os diretórios principais. Nem todos os arquivos aparecem.

```text
estilobarbearia/
├── frontend/
│   ├── pages/                 → páginas públicas, da área do cliente e do painel
│   │   └── admin/             → páginas administrativas
│   ├── components/            → componentes PHP compartilhados
│   ├── css/                   → folhas de estilo por página/área
│   ├── js/                    → JavaScript clássico
│   ├── assets/                → imagens, ícones e logos
│   ├── uploads/               → fotos de perfil e imagens de produtos enviadas
│   ├── legacy/                → placeholder antigo; não é tela do sistema
│   └── template_inicial.php   → modelo antigo; não é usado pelas telas reais
├── backend/
│   ├── config/                → conexão PDO com o banco
│   ├── controllers/           → orquestração de autenticação e operações
│   ├── models/                → acesso ao banco e regras de persistência
│   ├── services/              → upload e autenticação
│   ├── database/              → scripts SQL 000 a 004
│   └── migrations/            → aplicação das migrações
├── docs/                      → arquitetura, fluxos, testes e decisões
├── .github/                   → templates de Issue/PR e CODEOWNERS
├── AGENTS.md                  → guia de atuação dos agentes de IA
├── README.md
└── .gitignore
```

### Pastas públicas e internas

| Caminho | Papel |
| :--- | :--- |
| `frontend/pages/` e `frontend/pages/admin/` | Páginas acessadas pelo navegador. |
| `frontend/css/`, `frontend/js/`, `frontend/assets/` | Recursos estáticos públicos. |
| `frontend/uploads/` | Imagens enviadas por usuários; o Apache precisa de permissão de escrita. |
| `frontend/components/` | Componentes incluídos pelo servidor; não são páginas do site. |
| `backend/`, `docs/`, `.github/`, `.git/` | Código interno, documentação e configuração; não fazem parte da navegação pública. |
| `frontend/legacy/`, `frontend/template_inicial.php` | Arquivos históricos; não são telas do sistema. |

### Organização e gerenciamento

O acompanhamento do desenvolvimento é realizado pelo Trello e pelas Issues do GitHub.

O quadro do Trello utiliza as seguintes etapas:

- **Backlog:** tarefas ainda não iniciadas.
- **Doing:** tarefas em andamento.
- **Blocking:** tarefas impedidas por alguma dependência ou problema.
- **Done:** tarefas concluídas.

Cada tarefa deve possuir, sempre que possível, uma descrição clara, uma pessoa responsável e critérios para considerar o trabalho concluído.

## 🗄️ Banco de dados

O banco local se chama `estilobarbearia`, usa InnoDB e `utf8mb4_unicode_ci`. A conexão fica em `backend/config/connection.database.php` e usa PDO com o driver `mysql`.

### Tabelas atuais

| Tabela | Função | Observações |
| :--- | :--- | :--- |
| `usuarios` | Contas de clientes, administradores e barbeiros. | `email` único; `tipo` `cliente`/`admin`/`barbeiro`; senha com hash. |
| `profissional_usuarios` | Vínculo entre uma conta de barbeiro e seu cadastro profissional. | Relação 1:1; necessária para autenticar e limitar a agenda exibida. |
| `servicos` | Catálogo de serviços. | Nome, descrição, preço, duração e status ativo. |
| `profissionais` | Equipe da barbearia. | Nome, especialidade, foto e status ativo. |
| `profissional_servicos` | Vínculo N:N entre profissionais e serviços. | Permite filtrar profissionais por serviço. |
| `agendamentos` | Atendimentos solicitados. | Um serviço por registro; status `confirmado`, `cancelado` ou `concluido`. |
| `produtos` | Catálogo da loja. | Nome, preço, descrição, imagem e status ativo. |
| `carrinho_itens` | Carrinho persistido por cliente. | Chave primária composta por usuário e produto; quantidade. |
| `pedidos` | Pedidos criados no checkout. | Total, status, status de pagamento e chave de idempotência. |
| `pedido_itens` | Itens do pedido. | Snapshot de nome, preço unitário, quantidade e subtotal. |

### Scripts e migrações

Os scripts ficam em `backend/database/` e são aplicados em ordem por `backend/migrations/apply.php`:

- `000_usuarios.sql` — tabela `usuarios`.
- `001_agendamentos.sql` — tabelas `servicos`, `profissionais` e `agendamentos`, com dados iniciais de seis serviços e quatro profissionais.
- `002_admin_catalogos.sql` — vínculo `profissional_servicos` e tabela `produtos`.
- `003_produtos_detalhes.sql` — adiciona `descricao` e `imagem` à tabela `produtos`, caso ainda não existam.
- `004_carrinho_pedidos.sql` — tabelas `carrinho_itens`, `pedidos` e `pedido_itens`.
- `005_acessos_barbeiros.sql` — perfil `barbeiro` e vínculo entre conta e profissional.
- `006_alinhamento_acessos.sql` — mantém os valores já existentes no enum de `usuarios.tipo`, garante o valor `barbeiro` e cria a tabela `profissional_usuarios` caso ainda não exista.

> **O script não cria o banco.** Crie o banco `estilobarbearia` antes de executar `apply.php`. O script aplica as migrações em sequência e interrompe com erro se não conseguir conectar.

### Dados iniciais

Em uma instalação limpa, os scripts criam:

- 6 serviços;
- 4 profissionais;
- os vínculos iniciais entre os quatro profissionais e os seis serviços;
- 0 usuários;
- 0 produtos.

Os produtos precisam ser cadastrados no painel administrativo antes de aparecerem na loja.

### Cuidados com o banco

- Não altere estrutura ou dados sem autorização explícita.
- Não execute `DROP`, `DELETE` ou `UPDATE` em massa sem confirmação.
- Não edite uma migração já aplicada em ambiente compartilhado; crie uma nova migração numerada.
- Use transação ao implementar operações com várias tabelas.
- Nunca concatene entrada de usuário em SQL; use prepared statements.
- Os scripts usam `CREATE TABLE IF NOT EXISTS`. Reexecutar `apply.php` não altera colunas existentes; mudanças de coluna exigem migração própria.
- A configuração local está versionada em `backend/config/connection.database.php`. O `.gitignore` protege outro nome (`backend/config/database.php`), divergência registrada como `S-01`.

## 📐 Diretrizes de desenvolvimento

### Front-end

- Utilizar HTML5 para estruturar as páginas.
- Utilizar CSS3 para estilização e responsividade.
- Utilizar JavaScript clássico, sem `import`/`export` e sem bundler.
- Manter `navegacao.js` no `<head>`, sem `defer`, antes dos demais scripts.
- Preservar classes, IDs, atributos `aria-*`, `data-*`, posição no DOM e ganchos de JavaScript.
- Usar caminhos relativos (`../css/...`, `../../...` no admin); nunca caminhos absolutos como `/css/...`.
- Reutilizar o CSS existente antes de criar novo arquivo.
- Usar `textContent` para dados de usuário; evitar `innerHTML` com conteúdo não confiável.
- Preservar acessibilidade: labels, `aria-*`, `sr-only`, foco visível, navegação por teclado e contraste.
- Validar o layout em 360, 390, 768, 1024 e 1440 px.

### Back-end

- Utilizar PHP como linguagem principal do servidor.
- Separar, sempre que possível, a lógica de processamento da apresentação das páginas.
- Centralizar a conexão com o banco em `backend/config/connection.database.php`.
- Usar PDO com prepared statements.
- Validar os dados recebidos pelo servidor; não confiar apenas na validação do navegador.
- Usar `password_hash()` e `password_verify()` para senhas.
- Proteger formulários que alteram estado com CSRF.
- Manter mensagens de erro claras para o usuário, sem revelar detalhes técnicos.
- Não usar `eval`, `extract` ou includes dinâmicos com entrada de usuário.

### Banco de dados

- Utilizar nomes de tabelas e colunas consistentes.
- Definir chaves primárias e estrangeiras.
- Evitar duplicação desnecessária de informações.
- Garantir a integridade dos relacionamentos.
- Documentar alterações na estrutura do banco.
- Aplicar mudanças por migração numerada, com backup e transação quando necessário.

### Segurança

- Validar informações tanto no Front-end quanto no Back-end.
- Utilizar consultas preparadas para prevenir SQL Injection.
- Proteger páginas e operações administrativas por autenticação e autorização.
- Armazenar senhas utilizando mecanismos seguros de hash.
- Evitar publicar credenciais e informações sensíveis no GitHub.
- Manter arquivos de configuração e credenciais fora do controle de versão quando necessário.
- Não desabilitar CSRF, escaping, prepared statements ou verificação de sessão para facilitar testes.

### Git e documentação

- Trabalhar em branch; não commitar diretamente na `main` sem pedido.
- Usar mensagens claras no padrão do projeto: `feat:`, `fix:`, `docs:`, `refactor:`, `test:`, `chore:`.
- Não fazer commit, push ou PR sem autorização.
- Atualizar a documentação quando a mudança afetar o que ela descreve, preservando registros históricos.
- Se alterar comportamento documentado em `docs/`, registrar a data e a decisão; não reescrever o histórico como se ele nunca tivesse existido.

## 🤖 Desenvolvimento assistido por inteligência artificial

O projeto utiliza o **OpenCode** como ferramenta de apoio ao desenvolvimento.

A ferramenta pode auxiliar nas seguintes atividades:

- análise da estrutura de diretórios;
- geração e manutenção de código;
- identificação e correção de erros;
- apoio à implementação de funcionalidades;
- revisão de código e organização dos arquivos;
- auxílio na documentação técnica.

### Diretrizes para utilização dos agentes

O arquivo [`AGENTS.md`](AGENTS.md) é o guia geral de atuação dos agentes neste repositório. Ele deve ser lido antes de planejar, editar ou executar comandos.

Os agentes devem:

1. Ler `AGENTS.md`, o `README.md` e o documento de `docs/` mais próximo do assunto antes de começar.
2. Respeitar as tecnologias e a arquitetura definidas na stack.
3. Preservar a identidade visual estabelecida no Figma.
4. Não introduzir frameworks, bibliotecas, Composer, npm ou etapa de build sem autorização da equipe.
5. Não modificar regras de negócio, schema ou dados sem validação.
6. Não presumir que funcionalidades planejadas já estão implementadas.
7. Priorizar código organizado, reutilizável e de fácil manutenção.
8. Informar quais arquivos foram modificados e explicar as alterações realizadas.
9. Não executar migrações, `DROP`, `DELETE` ou `UPDATE` em massa sem autorização.
10. Não expor credenciais, senhas ou informações sensíveis.

## 🧑‍💻 Equipe

| Integrante | Responsabilidade principal |
| :--- | :--- |
| Pedro Eduardo de Assunção | Banco de dados e Front-end |
| João Pedro Ferreira Ribeiro | Back-end |
| José Leite Duarte Junior | Gerenciamento do projeto |
| Kauã Vieira Guedes | Design de interfaces |



## 🔗 Links do projeto

- 📦 **Repositório:** [senacpi-estilo-barbearia/estilo-barbearia](https://github.com/senacpi-estilo-barbearia/estilo-barbearia)
- 🎨 **Design no Figma:** [Estilo-Barbearia](https://www.figma.com/design/C1ESRfMM3zfXiVDauRHXTR/Estilo-Barbearia?node-id=52-29)
- 📋 **Quadro do Trello:** [Projeto Integrador — Estilo-Barbearia](https://trello.com/b/6IMP5kc8/estilo-barbearia-pi)
- 🐛 **Issues do GitHub:** [Acompanhar tarefas e problemas](https://github.com/senacpi-estilo-barbearia/estilo-barbearia/issues)
- 🔀 **Pull Requests:** [Revisar alterações propostas](https://github.com/senacpi-estilo-barbearia/estilo-barbearia/pulls)

## ⚙️ Como executar

### 1. Pré-requisitos

- Windows com XAMPP instalado (Apache, PHP e MySQL/MariaDB).
- Git instalado.
- Navegador atualizado.
- Visual Studio Code ou outro editor de código (opcional).

Versões registradas no ambiente local: PHP `8.5.12`, Apache `2.4.65`, MariaDB `10.11.16` e Git `2.53.0`.

### 2. Clonar o repositório

O caminho recomendado neste ambiente é `C:\xampp\htdocs\estilobarbearia`, porque as URLs abaixo usam esse diretório.

```bash
git clone https://github.com/senacpi-estilo-barbearia/estilo-barbearia.git estilobarbearia
```

Acesse a pasta:

```bash
cd estilobarbearia
```

Abra no Visual Studio Code, se desejar:

```bash
code .
```

Se o projeto for clonado em outro caminho ou configurado em um VirtualHost/porta diferente, ajuste as URLs de acesso.

### 3. Iniciar o ambiente

1. Abra o XAMPP Control Panel.
2. Inicie **Apache**.
3. Inicie **MySQL** (no XAMPP atual, o serviço é o MariaDB).
4. Abra o phpMyAdmin (`http://localhost/phpmyadmin`) para confirmar que o MySQL está ativo.

### 4. Criar o banco de dados

O `apply.php` **não cria o banco**. Crie o banco antes de aplicar as migrações.

Pelo phpMyAdmin (`http://localhost/phpmyadmin`), execute:

```sql
CREATE DATABASE IF NOT EXISTS estilobarbearia
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
```

Também é possível usar o cliente de linha de comando do XAMPP:

```powershell
C:\xampp\mysql\bin\mysql.exe -u root -e "CREATE DATABASE IF NOT EXISTS estilobarbearia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Se o usuário `root` tiver senha, informe-a com `-p` ou use o phpMyAdmin.

### 5. Conferir a conexão

Abra `backend/config/connection.database.php` e confira:

- host;
- nome do banco (`estilobarbearia`);
- usuário;
- senha.

Não versione credenciais reais. A configuração local atual e a divergência do `.gitignore` estão registradas como `S-01`.

### 6. Aplicar as migrações

No terminal, a partir da raiz do projeto:

```powershell
C:\xampp\php\php.exe backend\migrations\apply.php
```

O script aplica, em ordem:

- `000_usuarios.sql`;
- `001_agendamentos.sql`;
- `002_admin_catalogos.sql`;
- `003_produtos_detalhes.sql`;
- `004_carrinho_pedidos.sql`;
- `005_acessos_barbeiros.sql`.

Ao final, deve exibir uma mensagem de sucesso para cada arquivo. Se aparecer `Unknown database 'estilobarbearia'`, o banco ainda não foi criado. Se aparecer erro de acesso, confira usuário e senha em `backend/config/connection.database.php`.

### 7. Acessar o sistema

Com Apache e MySQL ativos:

```text
http://localhost/estilobarbearia/frontend/pages/index.php
http://localhost/estilobarbearia/frontend/pages/login.php
http://localhost/estilobarbearia/frontend/pages/cadastro.php
```

> Não abra arquivos `.php` por `file://`; o PHP não será executado.

### 8. Criar a primeira conta

Em uma base limpa, não há usuários cadastrados. Acesse `cadastro.php`, crie uma conta de cliente e faça login.

- O cliente é redirecionado para `meuPerfil.php`.
- O administrador é redirecionado para `admin/index.php`.
- O agendamento real fica em `agendamento.php` e exige login de cliente.
- A loja, o carrinho, o checkout e os pedidos também exigem login de cliente.

### 9. Criar um administrador

Crie uma conta normal pela tela de cadastro e, **com autorização**, conceda o perfil administrativo no phpMyAdmin:

```sql
UPDATE usuarios
SET tipo = 'admin'
WHERE email = 'email_autorizado@exemplo.com';
```

Depois, encerre a sessão e faça login novamente em `login.php`. O acesso ao painel começa em:

```text
http://localhost/estilobarbearia/frontend/pages/admin/index.php
```

> Não use `admin/login.php` como login real: essa tela é demonstrativa. O acesso administrativo é feito pelo login único com uma conta `admin`.

### 10. Uploads

O Apache precisa de permissão de escrita em:

- `frontend/uploads/perfis/`;
- `frontend/uploads/produtos/`.

O upload aceita JPG, PNG e WEBP de até 5 MB, com validação de MIME real e dimensões. Não envie PHP, HTML, SVG ou executáveis.

### 11. Observações de uso

- O catálogo de produtos começa vazio; cadastre produtos no painel antes de abrir a loja.
- O fluxo real de agendamento é `agendamento.php`, mas o site público ainda aponta para o fluxo antigo.
- Não há pagamento on-line; o pedido fica pendente e a retirada é presencial.
- Se as fontes, animações ou imagens externas não carregarem, verifique a conexão com a internet.
- Se o projeto estiver em outra pasta ou porta, ajuste a URL de acesso.

## 🧪 Testes e validação

Não há suíte automatizada versionada. A validação é manual e deve ser registrada no relatório da alteração.

### Verificações mínimas

- Sintaxe PHP nos arquivos alterados:

  ```powershell
  C:\xampp\php\php.exe -l caminho\do\arquivo.php
  ```

- Carregar a página alterada por HTTP, com Apache e MySQL ativos, sem warnings/erros do PHP.
- Verificar o console do navegador e a aba de rede (CSS, JS, imagens e fontes) sem erros novos.
- Testar o fluxo funcional afetado:
  - cadastro, login e logout;
  - perfil e upload de foto;
  - agendamento real;
  - loja → carrinho → checkout → pedido;
  - operações administrativas de serviços, produtos e pedidos;
  - menus, item ativo, gaveta mobile e navegação por teclado.
- Testar validações de erro e CSRF com submissão normal do formulário, sem desabilitar proteções.
- Verificar responsividade em 360, 390, 768, 1024 e 1440 px.
- Comparar mudanças visuais com o Figma e com o estado anterior.
- Conferir que nenhum arquivo temporário, log, upload de teste ou credencial entrou no diff.

> Não afirme que algo foi testado se não foi. Se um teste depende de MySQL, Apache, conta de admin ou internet, registre explicitamente o que ficou pendente.

## 🤝 Contribuição e fluxo de trabalho

Para manter o desenvolvimento organizado, a equipe deve seguir o fluxo de trabalho definido para o repositório.

### Etapas de contribuição

1. Registrar a tarefa como uma Issue, quando apropriado.
2. Criar uma branch específica para a alteração.
3. Implementar e testar a mudança.
4. Fazer commits com mensagens claras.
5. Enviar a branch para o GitHub.
6. Abrir um Pull Request para revisão.
7. Integrar a alteração após a revisão da equipe.

### Exemplos de branches

```text
feature/pagina-servicos
feature/agendamento
feature/cadastro-clientes
fix/ajuste-navegacao
docs/atualiza-readme
```

### Exemplos de mensagens de commit

```bash
git commit -m "docs: atualiza documentação do projeto"
git commit -m "feat: adiciona seção de serviços"
git commit -m "feat: implementa cadastro de clientes"
git commit -m "fix: corrige navegação entre páginas"
```

Evite trabalhar diretamente na branch `main` quando a equipe estiver utilizando o fluxo de Issues e Pull Requests.

## ⚠️ Pendências conhecidas

As pendências abaixo afetam a experiência atual ou a segurança do projeto. Consulte `docs/08-pendencias-e-decisoes.md` e `AGENTS.md` antes de alterá-las.

| Item | Situação |
| :--- | :--- |
| **`S-01`** | `backend/config/connection.database.php` está versionado com configuração local. O `.gitignore` protege outro nome (`backend/config/database.php`). |
| **`S-02`** | A mensagem técnica do erro de conexão é exibida ao usuário em `connection.database.php`. |
| **`Q-17`** | A navbar e o menu da conta ainda dependem do estado demonstrativo do `localStorage`. |
| **`Q-18` / `S-03`** | `admin/agendamentos.php` e `admin/profissionais.php` são telas legadas sem guarda de sessão no topo; `admin/login.php` é demonstrativo. |
| **Referências `.html`** | Ainda existem links para `privacidadeConta.html` em `cadastro.php`, `index.html` em `meusPedidos.php` e `../index.html` em `admin/_bootstrap.php`. |
| **`meusAgendamentos.css`** | O arquivo ainda contém marcadores de conflito de merge (`<<<<<<<` e `>>>>>>>`). |
| **Área do cliente** | Rotina, notificações, segurança, privacidade e meus agendamentos ainda usam dados fictícios. |
| **Painel legado** | Agendamentos e profissionais ainda não usam os models reais, embora os models existam. |

## 🚧 Próximos passos

### Integração das telas restantes

- [ ] Linkar `agendamento.php` na navegação pública e substituir o fluxo antigo.
- [ ] Integrar `meusAgendamentos.php` ao model real, com histórico e cancelamento.
- [ ] Integrar rotina, notificações, segurança e privacidade aos dados reais.
- [ ] Integrar as telas administrativas de agendamentos e profissionais.
- [ ] Unificar o login do painel com o login único.

### Segurança e consistência

- [ ] Resolver as pendências `S-01`, `S-02`, `Q-17` e `Q-18`.
- [ ] Remover referências `.html` remanescentes.
- [ ] Resolver os marcadores de conflito em `frontend/css/meusAgendamentos.css`.
- [ ] Revisar a proteção das telas legadas.
- [ ] Revisar a responsividade e a acessibilidade das páginas integradas.

### Banco de dados e documentação

- [ ] Atualizar e validar o MER/DER com as nove tabelas atuais.
- [ ] Validar as migrações em uma instalação limpa e em uma base com dados existentes.
- [ ] Atualizar os documentos de `docs/` que ainda descrevem o projeto como apenas demonstrativo.
- [ ] Adicionar capturas de tela da interface atual.

### Evoluções funcionais

- [ ] Avaliar expediente configurável por profissional.
- [ ] Avaliar agendamento com múltiplos serviços.
- [ ] Avaliar recuperação de senha e “lembrar de mim”.
- [ ] Avaliar pagamento on-line, caso entre no escopo.

## 🎓 Contexto acadêmico

Projeto Integrador desenvolvido em 2026 no Centro Universitário Senac, com foco no desenvolvimento de uma solução digital para o segmento de barbearia e cuidados masculinos.

---

<p align="center">
  <strong>Estilo-Barbearia</strong><br>
  Projeto Integrador • Centro Universitário Senac • São Paulo, SP • 2026
</p>
