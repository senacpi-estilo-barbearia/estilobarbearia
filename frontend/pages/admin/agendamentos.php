<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <meta name="description" content="Painel administrativo: agendamentos do dia.">
    <title>Agendamentos | Painel Estilo Barbearia</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../../css/conta.css">
    <link rel="stylesheet" href="../../css/admin-painel.css">
    <link rel="stylesheet" href="../../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../../js/animacoes.js"></script>
</head>
<body class="admin">
    <div class="conta">
        <?php $menuAdminAtivo = 'agendamentos'; require __DIR__ . '/../../components/menu-admin.php'; ?>

        <div class="admin-principal">
            <header class="admin-topo">
                <nav aria-label="Trilha de navegação">
                    <ol>
                        <li>Administração</li>
                        <li aria-current="page">Agendamentos</li>
                    </ol>
                </nav>
                <p class="data-hoje"><time datetime="2026-08-28">Sexta-feira, 28 de agosto de 2026</time></p>
                <p class="admin-usuario"><strong>Administrador</strong><span>Acesso de gestão</span></p>
            </header>

            <main class="admin-conteudo" id="conteudo">
                <div class="admin-cabecalho">
                    <div>
                        <p class="rotulo">[ GESTÃO DA BARBEARIA ]</p>
                        <h1>Agendamentos</h1>
                        <p>Organize os horários e acompanhe cada atendimento do dia.</p>
                    </div>
                    <button class="btn-admin" type="button" data-aviso="Esta ação estará disponível quando o painel estiver conectado ao sistema de agendamentos.">+&nbsp;&nbsp;Novo agendamento</button>
                </div>

                <ul class="indicadores" role="list" aria-label="Indicadores do dia">
                    <li class="indicador">
                        <h2>Agendamentos hoje</h2>
                        <strong>24</strong>
                        <p>Todos os profissionais</p>
                    </li>
                    <li class="indicador">
                        <h2>Concluídos</h2>
                        <strong>12</strong>
                        <p>50% dos horários do dia</p>
                    </li>
                    <li class="indicador">
                        <h2>Aguardando confirmação</h2>
                        <strong>2</strong>
                        <p>Confirme com os clientes</p>
                    </li>
                    <li class="indicador">
                        <h2>Ocupação da agenda</h2>
                        <strong>75%</strong>
                        <p>24 de 32 horários disponíveis</p>
                    </li>
                </ul>

                <section class="gestao" aria-label="Agenda do dia">
                    <div class="gestao-filtros">
                        <div class="filtros">
                            <div class="busca">
                                <label class="sr-only" for="busca-agendamentos">Buscar cliente ou serviço</label>
                                <input id="busca-agendamentos" type="search" placeholder="Buscar cliente ou serviço" autocomplete="off">
                                <span class="icone i-admin-busca" style="--tamanho:18px" aria-hidden="true"></span>
                            </div>
                            <div class="seletor">
                                <label class="sr-only" for="filtro-profissional">Profissional</label>
                                <select id="filtro-profissional">
                                    <option value="todos">Todos os profissionais</option>
                                    <option value="lucas">Lucas “Razor” Silva</option>
                                    <option value="felipe">Felipe Santos</option>
                                    <option value="rodrigo">Rodrigo Lima</option>
                                    <option value="arthur">Arthur Souza</option>
                                </select>
                            </div>
                            <div class="data-navegacao" role="group" aria-label="Data da agenda">
                                <output id="data-agenda" aria-live="polite">28 ago 2026</output>
                                <button type="button" data-mudar-dia="-1" aria-label="Dia anterior">‹</button>
                                <button type="button" data-mudar-dia="1" aria-label="Próximo dia">›</button>
                            </div>
                        </div>
                        <div class="abas">
                            <div role="tablist" aria-label="Filtrar por status">
                                <button class="aba" type="button" role="tab" aria-selected="true" tabindex="0" aria-controls="tabela-agendamentos" data-filtro="todos">Todos</button>
                                <button class="aba" type="button" role="tab" aria-selected="false" tabindex="-1" aria-controls="tabela-agendamentos" data-filtro="confirmado">Confirmados</button>
                                <button class="aba" type="button" role="tab" aria-selected="false" tabindex="-1" aria-controls="tabela-agendamentos" data-filtro="pendente">Pendentes</button>
                                <button class="aba" type="button" role="tab" aria-selected="false" tabindex="-1" aria-controls="tabela-agendamentos" data-filtro="concluido">Concluídos</button>
                                <button class="aba" type="button" role="tab" aria-selected="false" tabindex="-1" aria-controls="tabela-agendamentos" data-filtro="cancelado">Cancelados</button>
                            </div>
                            <p class="contagem" id="contagem-agendamentos" aria-live="polite">24 agendamentos</p>
                        </div>
                    </div>
                    <div class="tabela-rolagem">
                        <table class="tabela" id="tabela-agendamentos" data-total="24">
                            <caption class="sr-only">Agendamentos de 28 de agosto de 2026</caption>
                            <thead>
                                <tr>
                                    <th scope="col">Horário</th>
                                    <th scope="col">Cliente</th>
                                    <th scope="col">Serviço</th>
                                    <th scope="col">Profissional</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Valor</th>
                                    <th scope="col">Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                            <tr data-status="concluido" data-profissional="felipe">
                                <td class="horario"><time datetime="2026-08-28T14:00">14:00</time></td>
                                <td class="cliente">João Pedro</td>
                                <td class="servico">Corte simples</td>
                                <td class="profissional-col">Felipe Santos</td>
                                <td class="status"><span class="selo selo--concluido">Concluído</span></td>
                                <td class="valor">R$ 35,00</td>
                                <td class="acao"><a class="link-acao" href="#" data-aviso="Os detalhes de João Pedro serão exibidos quando a agenda estiver conectada.">Detalhes →<span class="sr-only"> do agendamento de João Pedro</span></a></td>
                            </tr>
                            <tr data-status="confirmado" data-profissional="lucas">
                                <td class="horario"><time datetime="2026-08-28T14:30">14:30</time></td>
                                <td class="cliente">Rafael Oliveira</td>
                                <td class="servico">Corte + barba</td>
                                <td class="profissional-col">Lucas “Razor”</td>
                                <td class="status"><span class="selo selo--confirmado">Confirmado</span></td>
                                <td class="valor">R$ 65,00</td>
                                <td class="acao"><a class="link-acao" href="#" data-aviso="Os detalhes de Rafael Oliveira serão exibidos quando a agenda estiver conectada.">Detalhes →<span class="sr-only"> do agendamento de Rafael Oliveira</span></a></td>
                            </tr>
                            <tr data-status="confirmado" data-profissional="rodrigo">
                                <td class="horario"><time datetime="2026-08-28T15:00">15:00</time></td>
                                <td class="cliente">Bruno Almeida</td>
                                <td class="servico">Barboterapia</td>
                                <td class="profissional-col">Rodrigo Lima</td>
                                <td class="status"><span class="selo selo--confirmado">Confirmado</span></td>
                                <td class="valor">R$ 45,00</td>
                                <td class="acao"><a class="link-acao" href="#" data-aviso="Os detalhes de Bruno Almeida serão exibidos quando a agenda estiver conectada.">Detalhes →<span class="sr-only"> do agendamento de Bruno Almeida</span></a></td>
                            </tr>
                            <tr data-status="pendente" data-profissional="arthur">
                                <td class="horario"><time datetime="2026-08-28T15:30">15:30</time></td>
                                <td class="cliente">Pedro Henrique</td>
                                <td class="servico">Visagismo</td>
                                <td class="profissional-col">Arthur Souza</td>
                                <td class="status"><span class="selo selo--pendente">Pendente</span></td>
                                <td class="valor">R$ 80,00</td>
                                <td class="acao"><a class="link-acao" href="#" data-aviso="Os detalhes de Pedro Henrique serão exibidos quando a agenda estiver conectada.">Detalhes →<span class="sr-only"> do agendamento de Pedro Henrique</span></a></td>
                            </tr>
                            <tr data-status="confirmado" data-profissional="felipe">
                                <td class="horario"><time datetime="2026-08-28T16:00">16:00</time></td>
                                <td class="cliente">Matheus Costa</td>
                                <td class="servico">Corte simples</td>
                                <td class="profissional-col">Felipe Santos</td>
                                <td class="status"><span class="selo selo--confirmado">Confirmado</span></td>
                                <td class="valor">R$ 35,00</td>
                                <td class="acao"><a class="link-acao" href="#" data-aviso="Os detalhes de Matheus Costa serão exibidos quando a agenda estiver conectada.">Detalhes →<span class="sr-only"> do agendamento de Matheus Costa</span></a></td>
                            </tr>
                            <tr data-status="cancelado" data-profissional="lucas">
                                <td class="horario"><time datetime="2026-08-28T16:30">16:30</time></td>
                                <td class="cliente">Gabriel Santos</td>
                                <td class="servico">Corte + barba</td>
                                <td class="profissional-col">Lucas “Razor”</td>
                                <td class="status"><span class="selo selo--cancelado">Cancelado</span></td>
                                <td class="valor">R$ 65,00</td>
                                <td class="acao"><a class="link-acao" href="#" data-aviso="Os detalhes de Gabriel Santos serão exibidos quando a agenda estiver conectada.">Detalhes →<span class="sr-only"> do agendamento de Gabriel Santos</span></a></td>
                            </tr>
                                <tr class="vazio" hidden><td colspan="7">Nenhum agendamento encontrado com os filtros selecionados.</td></tr>
                            </tbody>
                        </table>
                    </div>
                    <nav class="paginacao" aria-label="Paginação dos agendamentos">
                        <p id="exibindo-agendamentos" aria-live="polite">Exibindo 1–6 de 24 agendamentos</p>
                        <ol>
                            <li><button type="button" data-aviso="Você já está na primeira página.">‹&nbsp;&nbsp;Anterior</button></li>
                            <li><button type="button" aria-current="page">1</button></li>
                            <li><button type="button" data-aviso="As demais páginas serão carregadas quando a agenda estiver conectada ao sistema.">2</button></li>
                            <li><button type="button" data-aviso="As demais páginas serão carregadas quando a agenda estiver conectada ao sistema.">3</button></li>
                            <li><button type="button" data-aviso="As demais páginas serão carregadas quando a agenda estiver conectada ao sistema.">4</button></li>
                            <li><button class="proxima" type="button" data-aviso="As demais páginas serão carregadas quando a agenda estiver conectada ao sistema.">Próxima&nbsp;&nbsp;›</button></li>
                        </ol>
                    </nav>
                </section>

                <?php require __DIR__ . '/../../components/rodape-admin.php'; ?>
            </main>
        </div>
    </div>

    <script src="../../js/conta.js" defer></script>
    <script src="../../js/admin.js" defer></script>
</body>
</html>
