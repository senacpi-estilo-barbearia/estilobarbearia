# 06 — Regras de interface e validações

Regras de comportamento da interface. A validação no navegador melhora a experiência,
**mas não substitui a validação do servidor**.

## 1. Situação atual

| Ponto | Situação |
|---|---|
| Padrão visual de erro por campo | Existe em `frontend/pages/admin/login.php` (`.erro-campo`, `aria-invalid`, mensagem com `aria-live` e animação suave) |
| Login do cliente | Usa a validação nativa do navegador (`required`, `type="email"`) |
| Cadastro | Nenhum campo obrigatório; o envio passa vazio |
| Meu perfil | Data de nascimento em campo de texto, sem validação |
| Segurança | Sem verificação de confirmação de senha; mensagem de sucesso inadequada |
| Ações demonstrativas | `alert()` nativo em `frontend/js/main.js` |
| Aviso visual | `aviso-flutuante` em `frontend/js/conta.js` (usado no painel e na área de visitante) |

## 2. Regras de validação (PROPOSTO)

| Tipo de campo | Regra no navegador | Mensagem sugerida | Pendência |
|---|---|---|---|
| Obrigatório | não vazio (após remover espaços) | "Preencha este campo." | quais campos são obrigatórios — `Q-05` |
| E-mail | formato `nome@dominio.ext` (o login do painel já usa essa regra) | "Digite um e-mail válido." | — |
| Senha (cadastro/troca) | tamanho mínimo | "A senha deve ter pelo menos N caracteres." | valor de N e outras regras — `Q-05` |
| Confirmação de senha | igual à nova senha | "As senhas não coincidem." | — |
| Telefone | dígitos com DDD | "Informe um telefone com DDD." | formato e obrigatoriedade — `Q-05` |
| Data de nascimento | data válida, não futura | "Informe uma data válida." | idade mínima? — `Q-05` |
| Foto de perfil | tipo e tamanho do arquivo | "Envie uma imagem JPG ou PNG de até N MB." | formatos e limite — `Q-09` |
| Seleção no agendamento | serviço, profissional, data e horário escolhidos antes de avançar | "Escolha um horário para continuar." | — |

As regras ficam no HTML sempre que possível (`required`, `type`, `minlength`, `maxlength`,
`pattern`) e são complementadas por JavaScript quando o HTML não basta (ex.: confirmação de senha).

## 3. Comportamento dos formulários (PROPOSTO)

1. Validar ao enviar e, depois do primeiro erro, ao digitar no campo com erro (padrão do login do painel).
2. Exibir a mensagem junto ao campo, marcar `aria-invalid="true"` e levar o foco ao primeiro campo com erro.
3. Durante o envio: desativar o botão, marcar `aria-busy="true"` e impedir envio duplicado.
4. Em caso de erro: **manter tudo o que foi digitado** (exceto senhas, se o Back-end recomendar).
5. Erros vindos do servidor por campo são exibidos no mesmo padrão dos erros do navegador.
6. Sucesso: aviso visual breve e, quando houver, navegação para a próxima tela.
7. Todo campo enviado precisa de `name` (hoje faltam nos interruptores de notificação e privacidade).

## 4. Tipos de erro e mensagens (PROPOSTO)

| Tipo | Situação | Comportamento | Mensagem sugerida |
|---|---|---|---|
| `dados_invalidos` | dados recusados | erros por campo e foco no primeiro | "Confira os campos destacados." |
| `sem_conexao` | rede indisponível | aviso persistente; permitir tentar de novo; não apagar o formulário | "Sem conexão. Verifique sua internet e tente novamente." |
| `servidor_indisponivel` | falha ou tempo esgotado | aviso; permitir tentar de novo | "Não foi possível concluir agora. Tente novamente em instantes." |
| `horario_indisponivel` | horário ocupado no momento da confirmação | aviso; recarregar horários; manter as outras escolhas | "Esse horário acabou de ser reservado. Escolha outro." |
| `sessao_expirada` | sessão vencida | aviso e ida ao login com retorno à página | "Sua sessão expirou. Entre novamente para continuar." |
| `acesso_negado` | sem permissão | tela ou aviso de acesso negado, sem redirecionar em sequência | "Você não tem permissão para acessar esta área." |
| `nao_encontrado` | item inexistente ou removido | estado vazio com caminho de volta | "Não encontramos o que você procurou." |
| `sucesso` | operação concluída | aviso breve | conforme a operação (ex.: "Agendamento confirmado.") |

Os textos são sugestões e podem ser ajustados ao tom do Figma.

## 5. Estados de interface (PROPOSTO)

| Estado | Quando | Regra |
|---|---|---|
| Carregando | aguardando dados | indicador discreto; manter o layout para não "pular" a tela |
| Vazio | lista sem itens | mensagem e ação sugerida (ex.: "Você ainda não tem agendamentos." + "Agendar") |
| Erro | falha ao carregar | mensagem do tipo de erro e opção de tentar novamente |
| Pronto | dados exibidos | conteúdo normal |

Os elementos de cada estado devem seguir os componentes visuais já existentes (painéis, avisos,
botões) para preservar a identidade do Figma.

## 6. Avisos

- **PROPOSTO:** substituir todos os `alert()` por aviso visual (o `aviso-flutuante` já existente).
- **NECESSÁRIO:** ações ainda não disponíveis devem continuar sendo apresentadas como
  demonstração, sem simular que foram concluídas.

## 7. Acessibilidade

- Mensagens dinâmicas com `role="status"` ou `aria-live="polite"`.
- Foco visível em todos os elementos interativos (já existe nas navbars).
- Botões de ação com texto ou `aria-label` descritivo.
- Respeito a `prefers-reduced-motion` (já existe nas animações).

## 8. Cancelamento de agendamento pelo cliente — 06/12/2026

| Ponto | Regra implementada |
|---|---|
| Onde | `frontend/pages/meusAgendamentos.php`, no card “Próximo agendamento” e na coluna “AÇÕES” da tabela “Outros agendamentos futuros” |
| Alcance | somente agendamentos `confirmado` com data/hora futuras; histórico não tem ação |
| Confirmação | `form[data-confirmar]` tratado em `frontend/js/main.js` com `window.confirm()` contendo serviço, data e hora |
| Servidor | `csrf_token` obrigatório, `acao=cancelar`, `agendamento_id` inteiro e `Agendamento::cancelar()` restrito ao dono, ao status e ao horário futuro |
| Sucesso | aviso “Agendamento cancelado com sucesso.” com `role="status"` e classe `.alert-sucesso`; a página é recarregada por `Location` para evitar reenvio |
| Erros | “Solicitação inválida. Atualize a página e tente novamente.”, “Agendamento inválido.” e “Não foi possível cancelar este agendamento. Ele pode já ter passado ou ter sido atualizado.”, com `role="alert"` |
| Acessibilidade | botão de ícone de lixeira com `aria-label` descritivo (serviço, data e hora), `title` e `:focus-visible` dourado; o `svg` é `aria-hidden="true"` |
| Responsividade | a coluna de ações vira a segunda linha da terceira coluna no layout empilhado (até 520 px) |
