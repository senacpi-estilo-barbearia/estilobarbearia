<?php
require_once __DIR__ . '/_bootstrap.php';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    <meta name="description" content="Painel administrativo: equipe de profissionais.">
    <title>Profissionais | Painel Estilo Barbearia</title>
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
        <?php $menuAdminAtivo = 'profissionais'; require __DIR__ . '/../../components/menu-admin.php'; ?>

        <div class="admin-principal">
            <header class="admin-topo">
                <nav aria-label="Trilha de navegação">
                    <ol>
                        <li>Administração</li>
                        <li aria-current="page">Profissionais</li>
                    </ol>
                </nav>
                <p class="data-hoje"><time datetime="2026-08-28">Sexta-feira, 28 de agosto de 2026</time></p>
                <p class="admin-usuario"><strong>Administrador</strong><span>Acesso de gestão</span></p>
            </header>

            <main class="admin-conteudo" id="conteudo">
                <div class="admin-cabecalho">
                    <div>
                        <p class="rotulo">[ GESTÃO DA BARBEARIA ]</p>
                        <h1>Profissionais</h1>
                        <p>Cuide da equipe que cuida do estilo dos seus clientes.</p>
                    </div>
                    <button class="btn-admin" type="button" data-aviso="Esta ação estará disponível quando o painel estiver conectado ao sistema de agendamentos.">+&nbsp;&nbsp;Novo profissional</button>
                </div>

                <ul class="indicadores" role="list" aria-label="Indicadores da equipe">
                    <li class="indicador">
                        <h2>Profissionais cadastrados</h2>
                        <strong>4</strong>
                        <p>Equipe completa</p>
                    </li>
                    <li class="indicador">
                        <h2>Em atendimento</h2>
                        <strong>3</strong>
                        <p>1 profissional disponível</p>
                    </li>
                    <li class="indicador">
                        <h2>Ocupação da equipe</h2>
                        <strong>75%</strong>
                        <p>Agora · 3 de 4 cadeiras</p>
                    </li>
                    <li class="indicador">
                        <h2>Avaliação média</h2>
                        <strong>4,9 / 5</strong>
                        <p>Qualidade dos atendimentos</p>
                    </li>
                </ul>

                <div class="filtros">
                    <div class="busca">
                        <label class="sr-only" for="busca-profissionais">Buscar profissional por nome</label>
                        <input id="busca-profissionais" type="search" placeholder="Buscar profissional por nome" autocomplete="off">
                        <span class="icone i-admin-busca" style="--tamanho:18px" aria-hidden="true"></span>
                    </div>
                    <div class="seletor">
                        <label class="sr-only" for="filtro-status">Status</label>
                        <select id="filtro-status">
                            <option value="todos">Todos os status</option>
                            <option value="atendimento">Em atendimento</option>
                            <option value="disponivel">Disponível</option>
                        </select>
                    </div>
                    <p class="contagem" id="contagem-profissionais" aria-live="polite">4 profissionais cadastrados</p>
                </div>

                <ul class="equipe" id="lista-equipe" role="list">
                    <li class="cartao-profissional" data-status="atendimento">
                        <img src="../../assets/images/profissionais/lucas-razor-silva.jpg" alt="Retrato de Lucas ‘Razor’ Silva" width="270" height="190" loading="lazy">
                        <h2>Lucas ‘Razor’ Silva</h2>
                        <p class="especialidade">Fundador &amp; Master Barber</p>
                        <span class="selo selo--atendimento">Em atendimento</span>
                        <p class="agenda-hoje"><span>Agenda de hoje</span><strong>7 / 8 horários</strong></p>
                        <div class="capacidade" role="progressbar" aria-label="Ocupação da agenda de Lucas ‘Razor’ Silva" aria-valuemin="0" aria-valuemax="8" aria-valuenow="7"><span style="width:87.5%"></span></div>
                        <p class="proximo-livre">Próximo livre às 15:00</p>
                        <div class="cartao-acoes">
                            <a class="ver-agenda" href="agenda.php">Ver agenda&nbsp;&nbsp;→<span class="sr-only"> de Lucas ‘Razor’ Silva</span></a>
                            <button class="editar" type="button" data-aviso="Esta ação estará disponível quando o painel estiver conectado ao sistema de agendamentos.">Editar<span class="sr-only"> Lucas ‘Razor’ Silva</span></button>
                        </div>
                    </li>
                    <li class="cartao-profissional" data-status="atendimento">
                        <img src="../../assets/images/profissionais/felipe-santos.jpg" alt="Retrato de Felipe Santos" width="270" height="190" loading="lazy">
                        <h2>Felipe Santos</h2>
                        <p class="especialidade">Especialista em Degradê</p>
                        <span class="selo selo--atendimento">Em atendimento</span>
                        <p class="agenda-hoje"><span>Agenda de hoje</span><strong>6 / 8 horários</strong></p>
                        <div class="capacidade" role="progressbar" aria-label="Ocupação da agenda de Felipe Santos" aria-valuemin="0" aria-valuemax="8" aria-valuenow="6"><span style="width:75.0%"></span></div>
                        <p class="proximo-livre">Próximo livre às 15:00</p>
                        <div class="cartao-acoes">
                            <a class="ver-agenda" href="agenda.php">Ver agenda&nbsp;&nbsp;→<span class="sr-only"> de Felipe Santos</span></a>
                            <button class="editar" type="button" data-aviso="Esta ação estará disponível quando o painel estiver conectado ao sistema de agendamentos.">Editar<span class="sr-only"> Felipe Santos</span></button>
                        </div>
                    </li>
                    <li class="cartao-profissional" data-status="atendimento">
                        <img src="../../assets/images/profissionais/rodrigo-lima.jpg" alt="Retrato de Rodrigo Lima" width="270" height="190" loading="lazy">
                        <h2>Rodrigo Lima</h2>
                        <p class="especialidade">Especialista em Barboterapia</p>
                        <span class="selo selo--atendimento">Em atendimento</span>
                        <p class="agenda-hoje"><span>Agenda de hoje</span><strong>6 / 8 horários</strong></p>
                        <div class="capacidade" role="progressbar" aria-label="Ocupação da agenda de Rodrigo Lima" aria-valuemin="0" aria-valuemax="8" aria-valuenow="6"><span style="width:75.0%"></span></div>
                        <p class="proximo-livre">Próximo livre às 15:30</p>
                        <div class="cartao-acoes">
                            <a class="ver-agenda" href="agenda.php">Ver agenda&nbsp;&nbsp;→<span class="sr-only"> de Rodrigo Lima</span></a>
                            <button class="editar" type="button" data-aviso="Esta ação estará disponível quando o painel estiver conectado ao sistema de agendamentos.">Editar<span class="sr-only"> Rodrigo Lima</span></button>
                        </div>
                    </li>
                    <li class="cartao-profissional" data-status="disponivel">
                        <img src="../../assets/images/profissionais/arthur-souza.jpg" alt="Retrato de Arthur Souza" width="270" height="190" loading="lazy">
                        <h2>Arthur Souza</h2>
                        <p class="especialidade">Especialista em Visagismo</p>
                        <span class="selo selo--disponivel">Disponível</span>
                        <p class="agenda-hoje"><span>Agenda de hoje</span><strong>5 / 8 horários</strong></p>
                        <div class="capacidade" role="progressbar" aria-label="Ocupação da agenda de Arthur Souza" aria-valuemin="0" aria-valuemax="8" aria-valuenow="5"><span style="width:62.5%"></span></div>
                        <p class="proximo-livre">Disponível agora</p>
                        <div class="cartao-acoes">
                            <a class="ver-agenda" href="agenda.php">Ver agenda&nbsp;&nbsp;→<span class="sr-only"> de Arthur Souza</span></a>
                            <button class="editar" type="button" data-aviso="Esta ação estará disponível quando o painel estiver conectado ao sistema de agendamentos.">Editar<span class="sr-only"> Arthur Souza</span></button>
                        </div>
                    </li>
                </ul>
                <p class="sem-resultado" id="sem-profissionais" hidden>Nenhum profissional encontrado com os filtros selecionados.</p>

                <div class="equipe-notas">
                    <span>Atendimento: 08h–20h&nbsp;&nbsp;·&nbsp;&nbsp;Intervalo: 13h–14h</span>
                    <span>Disponibilidade atualizada pela agenda</span>
                </div>

                <?php require __DIR__ . '/../../components/rodape-admin.php'; ?>
            </main>
        </div>
    </div>

    <script src="../../js/conta.js" defer></script>
    <script src="../../js/admin.js" defer></script>
</body>
</html>
