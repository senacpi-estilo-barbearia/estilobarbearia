# Modelo de Dados Atual

O modelo abaixo representa as cinco tabelas informadas pela equipe e criadas pelas migrações ativas 000–002. A relação entre profissional e serviço é muitos-para-muitos; agendamento referencia uma linha de cada uma das três entidades centrais.

## DER (Mermaid)

```mermaid
erDiagram
    USUARIOS ||--o{ AGENDAMENTOS : realiza
    SERVICOS ||--o{ AGENDAMENTOS : reservado_em
    PROFISSIONAIS ||--o{ AGENDAMENTOS : atende
    PROFISSIONAIS ||--o{ PROFISSIONAL_SERVICOS : oferece
    SERVICOS ||--o{ PROFISSIONAL_SERVICOS : vinculado

    USUARIOS {
        int id PK
        varchar nome_completo
        varchar email UK
        varchar senha_hash
        enum tipo
    }
    SERVICOS {
        int id PK
        varchar nome UK
        decimal preco
        int duracao_minutos
        boolean ativo
    }
    PROFISSIONAIS {
        int id PK
        varchar nome UK
        varchar especialidade
        varchar foto
        boolean ativo
    }
    PROFISSIONAL_SERVICOS {
        int profissional_id PK, FK
        int servico_id PK, FK
    }
    AGENDAMENTOS {
        int id PK
        int usuario_id FK
        int servico_id FK
        int profissional_id FK
        date data_agendamento
        time hora_agendamento
        enum status
    }
```

## MER em texto

- **Usuário** 1:N **Agendamento**: uma conta pode possuir vários agendamentos; cada agendamento pertence a um usuário.
- **Serviço** 1:N **Agendamento**: um serviço pode estar em vários agendamentos.
- **Profissional** 1:N **Agendamento**: um profissional pode atender vários agendamentos.
- **Profissional** N:N **Serviço**, resolvida pela entidade associativa `profissional_servicos`.

## Integridade referencial

- `agendamentos.usuario_id` referencia `usuarios.id` com exclusão em cascata.
- `agendamentos.servico_id` referencia `servicos.id`.
- `agendamentos.profissional_id` referencia `profissionais.id`.
- `profissional_servicos` tem chave primária composta e referências para profissional e serviço, com exclusão em cascata.

O diagrama é uma fonte Mermaid para renderização no GitHub/Markdown. Não substitui a exportação específica do MySQL Workbench caso ela seja exigida.
