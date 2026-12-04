<?php

require_once __DIR__ . '/_bootstrap.php';
require_once __DIR__ . '/../../../backend/models/agendamento.php';
require_once __DIR__ . '/../../../backend/models/servico.php';
require_once __DIR__ . '/../../../backend/models/produto.php';

$nomeAdmin = $adminName;
$inicial = $adminInitial;
$agendamentosHoje = (new Agendamento())->contarConfirmadosHoje();
$clientesAtivos = $adminModel->contarClientesAtivos();
$servicosAtivos = (new Servico())->contarAtivos();
$produtosAtivos = (new Produto())->contarAtivos();

function escapar(string $valor): string
{
    return htmlspecialchars($valor, ENT_QUOTES, 'UTF-8');
}

admin_render_header('Painel administrativo', 'inicio', 'Aqui você poderá acompanhar e gerenciar a Estilo Barbearia.'); ?>

        <section class="welcome-card">

            <div class="welcome-content">

                <span class="welcome-label">ESTILO BARBEARIA</span>

                <h2>Olá, <?= escapar($nomeAdmin) ?>!</h2>

                <p>
                    O ambiente administrativo está preparado. As ferramentas de gestão
                    serão disponibilizadas conforme os módulos forem implementados.
                </p>

            </div>

            <div class="welcome-icon" aria-hidden="true">✂</div>

        </section>

        <section class="section-heading">

            <div>
                <h2>Resumo do sistema</h2>
                <p>Indicadores que farão parte do painel.</p>
            </div>

        </section>

        <section class="summary-grid" aria-label="Indicadores administrativos">

            <article class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-icon">▣</span>
                    <span class="summary-status">Hoje</span>
                </div>

                <p class="summary-label">Agendamentos</p>
                <strong class="summary-value"><?= $agendamentosHoje ?></strong>

                <span class="summary-description">
                    Atendimentos confirmados para hoje
                </span>

            </article>

            <article class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-icon">♙</span>
                    <span class="summary-status">Cadastrados</span>
                </div>

                <p class="summary-label">Clientes</p>
                <strong class="summary-value"><?= $clientesAtivos ?></strong>

                <span class="summary-description">
                    Clientes com cadastro no sistema
                </span>

            </article>

            <article class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-icon">✂</span>
                    <span class="summary-status">Disponíveis</span>
                </div>

                <p class="summary-label">Serviços</p>
                <strong class="summary-value"><?= $servicosAtivos ?></strong>

                <span class="summary-description">
                    Serviços ativos para agendamento
                </span>

            </article>

            <article class="summary-card">

                <div class="summary-card-top">
                    <span class="summary-icon">▤</span>
                    <span class="summary-status">Disponíveis</span>
                </div>

                <p class="summary-label">Produtos</p>
                <strong class="summary-value"><?= $produtosAtivos ?></strong>

                <span class="summary-description">
                    Produtos ativos para retirada na loja
                </span>

            </article>

        </section>

        <section class="development-card">

            <div class="development-indicator"></div>

            <div>
                <h2>Painel operacional</h2>

                <p>
                    Use o menu para atualizar a agenda, os cadastros da equipe,
                    os serviços e o catálogo de produtos disponíveis para retirada.
                </p>
            </div>

        </section>

<?php admin_render_footer(); ?>