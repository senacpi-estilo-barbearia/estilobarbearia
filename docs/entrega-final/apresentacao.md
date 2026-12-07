# Roteiro da Apresentação Final

Roteiro sugerido, ajustável ao tempo definido pelo professor. Todos os integrantes devem falar e demonstrar domínio além da própria tarefa.

## 1. Abertura e equipe

- Nome do projeto, disciplina e integrantes.
- Divisão real de responsabilidades e uma evidência de colaboração por pessoa.

## 2. Problema, público e objetivo

- Como clientes conhecem os serviços e organizam um horário.
- Quem usa o sistema: clientes e administração.
- Qual parte do processo o projeto pretende facilitar.

## 3. Escopo

- Mostrar o que está implementado: autenticação, perfil, agendamento e gestão administrativa disponível.
- Dizer explicitamente que loja/pedidos e contas individuais de barbeiro não estão no schema atual.

## 4. Identidade visual

- Abrir o Figma do projeto e apontar cores, tipografia e componentes que aparecem na aplicação.
- Mostrar a página inicial e o painel, com capturas feitas pela equipe antes da apresentação.

## 5. Arquitetura e stack

- PHP multipágina, Apache/XAMPP, PDO e MariaDB/MySQL.
- Explicar o percurso: página PHP → controller/model → consulta preparada → HTML renderizado.
- Destacar sessão, hash de senha, CSRF e validação no servidor.

## 6. Banco de dados

- Apresentar o DER de cinco tabelas.
- Explicar a ligação usuário–agendamento, serviço–agendamento, profissional–agendamento e vínculo N:N profissional–serviço.
- Não apresentar tabelas de scripts legados como parte do schema ativo.

## 7. Demonstração prática

1. Abrir a página inicial.
2. Entrar com uma conta de demonstração preparada previamente.
3. Iniciar um agendamento e escolher serviço, profissional, data e horário.
4. Confirmar e mostrar o registro na área do cliente.
5. Demonstrar cancelamento de horário futuro confirmado, se houver um registro preparado.
6. Entrar como administrador e mostrar visão geral, cadastro/gestão de clientes e serviços.

Não exibir senhas reais nem dados pessoais reais durante a demonstração.

## 8. Desafios, resultados e evolução

- Relatar apenas desafios que a equipe realmente enfrentou e como foram resolvidos.
- Apresentar resultados observados na aplicação, sem atribuir métricas não medidas.
- Evoluções possíveis: completar artefatos de entrega, consolidar política de reagendamento e evoluir o schema mediante decisão da equipe.

## 9. Fechamento

- Repositório, Figma e canais públicos.
- Convidar perguntas e distribuir respostas entre integrantes.

## Checklist de ensaio

- [ ] Apache/MySQL iniciados e banco de demonstração preparado.
- [ ] Contas de demonstração testadas antes do horário.
- [ ] Sem dados pessoais/senhas visíveis na tela.
- [ ] Caminho de contingência preparado (capturas/vídeo local) caso a rede ou o servidor falhe.
- [ ] Cada integrante ensaiou sua parte e consegue explicar o fluxo completo.
