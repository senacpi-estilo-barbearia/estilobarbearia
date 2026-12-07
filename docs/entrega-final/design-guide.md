# Design Guide — Estilo Barbearia

Resumo técnico derivado dos estilos existentes. O Figma é a referência visual oficial: [Estilo-Barbearia](https://www.figma.com/design/C1ESRfMM3zfXiVDauRHXTR/Estilo-Barbearia?node-id=52-29). Validar os tokens com o Design System no Figma antes de tratá-los como normas finais.

## Direção visual

Barbearia de referência clássica com interface escura, contrastes claros e dourado para ações e estados de destaque.

## Tokens observados no código

| Uso | Token/cor observada |
|---|---|
| Fundo do site | `#0A0A0A` |
| Fundo de rodapé | `#050505` |
| Fundo do painel | `#080808` |
| Superfície lateral/cartão | `#151515` |
| Ouro de destaque | `#E9C664` |
| Texto principal | `#FFFFFF` |
| Texto secundário | `#999999` |
| Texto discreto | `#696969` |
| Borda clara | branco com opacidade baixa |

## Tipografia

- **Kadwa:** títulos e chamadas com aparência serifada.
- **Instrument Sans:** corpo e controles.
- **Inter:** menus em folhas que definem esse token.

As fontes são carregadas por Google Fonts em algumas páginas; considerar essa dependência ao demonstrar sem internet.

## Componentes e estados

- Navegação escura; item ativo destacado por fundo quente e texto dourado.
- Botões primários com contraste alto, bordas arredondadas e realce dourado.
- Cards e formulários em superfícies escuras com divisórias sutis.
- Estados de agendamento usam rótulos visuais para confirmado, cancelado e concluído.
- Foco de teclado, labels, mensagens de erro/sucesso e alvos responsivos devem ser mantidos.

## Orientações de aplicação

- Reutilizar tokens e CSS existentes em vez de criar cores paralelas.
- Preservar hierarquia, legibilidade e contraste em telas estreitas.
- Revisar em 360, 390, 768, 1024 e 1440 px conforme o guia do repositório.
- Não inferir cores oficiais apenas de uma tela: revisar paleta e componentes no Figma.

## Manual de identidade visual

Este arquivo é uma síntese de implementação, não substitui o Manual de Identidade Visual em PDF pedido pela rubrica. Confirmar logotipo, área de proteção, versões, usos incorretos e referências oficiais com o Figma/equipe.
