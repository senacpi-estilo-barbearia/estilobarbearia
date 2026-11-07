# AGENTS.md — Estilo-Barbearia

Instruções para agentes de código (opencode) que trabalham neste repositório.

## Visão geral do projeto

**Estilo-Barbearia** é um Projeto Integrador (Centro Universitário Senac, 2026) que propõe uma presença digital para uma barbearia, com possibilidade de evoluir para uma plataforma de apoio ao atendimento e à gestão do negócio.

- Repositório: https://github.com/senacpi-estilo-barbearia/estilo-barbearia
- Design (Figma): https://www.figma.com/design/C1ESRfMM3zfXiVDauRHXTR/Estilo-Barbearia?node-id=52-29
- Gestão (Trello): https://trello.com/b/6IMP5kc8/estilo-barbearia-pi

### Estado atual (importante)

O README descreve a **proposta e funcionalidades planejadas**. Nem todos os recursos citados estão implementados. Antes de assumir que algo existe:

1. Inspecione a estrutura real do repositório (arquivos, pastas, `index.html`, scripts SQL etc.).
2. Não presuma stack, dependências, banco de dados ou variáveis de ambiente que não estejam nos arquivos.
3. Não invente credenciais, configurações de banco ou arquivos de entrada.

## Stack

A stack real **ainda não foi confirmada** na documentação. A disciplina tem orientação para PHP e MySQL, mas só considere como parte do projeto o que de fato existir no repositório (HTML, CSS, JavaScript, PHP, MySQL, Bootstrap, XAMPP etc.).

- Se você identificar a stack real, atualize o README e este arquivo.
- Siga as convenções e bibliotecas já presentes no código; não adicione frameworks ou dependências novas sem necessidade e sem avisar.

## Como executar (a confirmar)

```bash
git clone https://github.com/senacpi-estilo-barbearia/estilo-barbearia.git
cd estilo-barbearia
```

Conforme o que existir no repositório:

- **Versão estática (HTML):** abrir `index.html` no navegador ou usar um servidor local simples.
- **PHP com XAMPP:** colocar o projeto em `C:\xampp\htdocs`, iniciar o Apache e acessar `http://localhost/estilo-barbearia/`.
- **MySQL:** iniciar o serviço e seguir o script de criação do banco e a configuração de conexão, se existirem.

Não há comandos de build, lint ou teste confirmados. Não os invente: se precisar de algum, verifique primeiro e proponha antes de adicionar.

## Escopo e funcionalidades

**Presença institucional (base do projeto):**
- Apresentação da barbearia e da identidade visual.
- Exibição de serviços e produtos.
- Navegação clara entre as seções.

**Planejadas para evolução (não assumir como prontas):**
- Consulta de profissionais e horários disponíveis.
- Agendamento e organização de atendimentos.
- Cadastro e gerenciamento de clientes.
- Controle de estoque.
- Acompanhamento de vendas e indicadores.
- Área administrativa.

## Público-alvo e persona

- **Clientes:** conhecer serviços, consultar informações e, no futuro, agendar on-line.
- **Proprietários/gestores:** organizar atendimentos, equipe, produtos e resultados.
- **Profissionais:** consultar e organizar seus horários.

Persona de referência: **Carlos Nunes de Assis, 42 anos**, barbeiro e empreendedor, dono da Estilo-Barbearia (persona fictícia).

## Identidade visual (siga ao criar ou alterar UI)

- **Paleta:** preto/tons escuros como base, dourado/amarelo para destaques, branco para contraste.
- **Ambientação:** tijolos aparentes e iluminação quente.
- **Elementos gráficos:** caveira, navalha e tesoura.
- **Tipografia:** estilo vintage/serifado.
- **Componentes:** navegação escura e semitransparente, sobreposições escuras, botões arredondados com contornos dourados ou brancos.

Em caso de dúvida visual, a referência é o protótipo no Figma. Mantenha navegação e estilo consistentes entre as páginas e cuide de acessibilidade (contraste, texto alternativo em imagens, HTML semântico).

## Convenções de código

- Escreva código simples, legível e adequado ao nível de um projeto acadêmico.
- Use HTML semântico, CSS organizado e layout responsivo (mobile first quando possível).
- Prefira nomes de arquivos, classes e variáveis claros e consistentes com o que já existe.
- Textos da interface, comentários e documentação em **português do Brasil**, salvo indicação contrária.
- Faça mudanças pequenas e focadas; evite refatorações amplas não solicitadas.
- Nunca versione credenciais, senhas ou dados sensíveis.

## Fluxo de trabalho com Git

1. Registrar a tarefa como Issue, quando apropriado.
2. Criar uma branch específica para a alteração.
3. Implementar e testar.
4. Fazer commits com mensagens claras.
5. Enviar a branch ao GitHub.
6. Abrir um Pull Request para revisão.
7. Integrar após revisão da equipe.

**Não trabalhe diretamente na `main`** e não faça push/merge sem que o usuário peça.

Nomes de branch:

```text
feature/pagina-servicos
feature/agendamento
fix/ajuste-navegacao
docs/atualiza-readme
```

Mensagens de commit (Conventional Commits):

```bash
git commit -m "docs: melhora o README do projeto"
git commit -m "feat: adiciona seção de serviços"
git commit -m "fix: corrige navegação entre páginas"
```

## Organização das tarefas (Trello)

Etapas do quadro: **Backlog**, **Doing**, **Blocking**, **Done**. Cada tarefa deve ter descrição clara, responsável e critérios de conclusão.

## Equipe

| Integrante | Responsabilidade |
|---|---|
| Pedro Eduardo de Assunção | Front-end |
| João Pedro Ferreira Ribeiro | Back-end |
| José (sobrenome a completar) | Gerenciamento do projeto |
| Kauã (sobrenome a completar) | Design |

Respeite as áreas de responsabilidade: mudanças grandes em back-end ou design devem ser sinalizadas ao usuário para alinhamento com a equipe.

## Regras para o agente

- Leia o código existente antes de editar; confirme a estrutura real em vez de supor.
- Não declare funcionalidades planejadas como implementadas ao atualizar documentação.
- Se uma informação (stack, script SQL, arquivo inicial) não estiver confirmada, pergunte ou sinalize, em vez de inventar.
- Ao concluir uma alteração, descreva brevemente o que mudou e como testar.
- Mantenha o README atualizado quando a stack, as instruções de execução ou as funcionalidades implementadas mudarem.

## Pendências conhecidas

- [ ] Confirmar e documentar a stack tecnológica real.
- [ ] Atualizar as instruções de execução após verificar o repositório.
- [ ] Adicionar capturas de tela da interface atual com texto alternativo.
- [ ] Identificar quais funcionalidades já foram implementadas e testadas.
- [ ] Completar os sobrenomes dos integrantes.
- [ ] Documentar a configuração do banco de dados, se houver MySQL.
