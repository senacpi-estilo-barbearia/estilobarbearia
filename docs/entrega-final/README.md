# Pacote da Entrega Final

Este diretório reúne materiais que podem ser preparados diretamente a partir do repositório. O conteúdo descreve o estado documentado do projeto; datas de trabalho, responsáveis e evidências externas precisam ser confirmadas pela equipe.

## Artefatos preparados

- [Escopo do projeto](escopo.md) e [versão em PDF](escopo.pdf).
- [Requisitos funcionais, não funcionais e regras de negócio](requisitos.md).
- [PRD](PRD.md), [TECH](TECH.md) e [TASKS](TASKS.md), referenciados também pelo `AGENTS.md`.
- [Design Guide](design-guide.md) e [versão em PDF](design-guide.pdf), com tokens lidos dos CSS do projeto e link do Figma.
- [Modelo de dados](modelo-dados.md), [dicionário de dados](dicionario-dados.md) e dump de estrutura sem dados em `backend/database/dump_schema_atual.sql`.
- Consultas DQL de referência em `backend/database/dql_consultas.sql`; DDL e DML de inicialização estão nas migrações ativas 000–002.
- [Cronograma proposto](cronograma.xlsx) e [roteiro da apresentação](apresentacao.md).
- [Rascunho da publicação no LinkedIn](post-linkedin.md), ainda sem publicação nem vídeo.

Os PDFs podem ser regenerados com `python docs/entrega-final/build_artifacts.py` em Windows com Microsoft Edge instalado. O script também recria `cronograma.xlsx`; os arquivos HTML ao lado dos PDFs são fontes de impressão.

## Confirmações pendentes da equipe

- Conferir o conteúdo técnico e aprovar escopo, requisitos, design e cronograma.
- Preencher responsáveis e datas reais no cronograma.
- Confirmar acesso público ao GitHub, posição do repositório fora da organização institucional e vínculo dos perfis dos integrantes.
- Incluir evidências de participação individual (commits, PRs, revisões e tarefas) sem inventar registros.
- Exportar/confirmar os diagramas no MySQL Workbench se esse formato for exigido pelo professor.
- Capturar imagens e vídeo da aplicação durante uma demonstração real; os PDFs e o roteiro não comprovam que o ambiente está funcionando.
- Publicar a divulgação no LinkedIn e inserir o link do vídeo.

O arquivo `cronograma.xlsx` é um plano de preparação sugerido, não o histórico real do semestre. O dump é schema-only: não contém dados de usuários ou de clientes.
