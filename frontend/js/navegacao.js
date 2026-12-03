/**
 * Navegação compartilhada do site: estado de demonstração (visitante × cliente),
 * proteção das páginas da área do cliente e modelos únicos das navbars.
 *
 * ATENÇÃO — SIMULAÇÃO DE FRONTEND:
 * o "login" deste projeto acadêmico é só uma marcação no localStorage do navegador.
 * Não existe autenticação, sessão nem segurança real: qualquer pessoa pode alterar
 * esse valor pelo DevTools. A integração real (PHP + sessão) fica para o backend.
 *
 * Como usar:
 * - Carregue no <head>, SEM defer, antes dos demais scripts (as proteções precisam
 *   agir antes da primeira pintura da página).
 * - Navbar superior:      <script>EstiloNavegacao.topo()</script>  (item ativo = página atual)
 * - Menu lateral da conta: <script>EstiloNavegacao.menuConta('meus-agendamentos')</script>
 *   (o script insere o componente no lugar em que está, antes da página ser exibida)
 * - Links que mudam com o estado: data-href-cliente="pagina.html" (o href normal vale
 *   para o visitante; o atributo vale para o cliente).
 * - Botão que encerra a demonstração: data-sair-demo.
 */
(() => {
    'use strict';

    const CHAVE = 'estilo-barbearia:sessao-demo';

    // Identidade fictícia única do cliente de demonstração (a mesma em todas as páginas).
    const CLIENTE = {
        nome: 'Rafael Martins',
        primeiroNome: 'Rafael',
        pontos: '1.250',
        nivel: 'Membro Gold',
        avatar: 'avatar-cliente.png'
    };

    // Páginas que exigem o cliente de demonstração. Visitante é levado ao login.
    const SOMENTE_CLIENTE = new Set([
        'inicio-logado.php', 'pontuacao.php', 'meu-plano.php', 'rotine.php', 'meuPerfil.php',
        'meusAgendamentos.php', 'notificacao.php', 'seguranca.php', 'privacidadeConta.php',
        'privacidadeContaConfirmar.php', 'sair-da-conta.php'
    ]);

    // Telas "não logado": quem já entrou vê a versão da própria conta.
    const SOMENTE_VISITANTE = {
        'visitante-minha-rotina.php': 'rotine.php',
        'visitante-meu-perfil.php': 'meuPerfil.php',
        'visitante-alterar-foto.php': 'meuPerfil.php',
        'visitante-meus-agendamentos.php': 'meusAgendamentos.php',
        'visitante-enderecos.php': 'rotine.php',
        'visitante-seguranca.php': 'seguranca.php',
        'visitante-notificacoes.php': 'notificacao.php',
        'visitante-privacidade.php': 'privacidadeConta.php',
        'sessao-encerrada.php': 'inicio-logado.php'
    };

    const html = document.documentElement;
    const caminho = decodeURIComponent(window.location.pathname);
    const pagina = caminho.split('/').pop() || 'index.php';
    // O painel administrativo tem contexto e login próprios.
    const areaAdmin = /\/admin\//.test(caminho);

    const ler = () => {
        try { return window.localStorage.getItem(CHAVE) === 'cliente'; } catch { return false; }
    };
    const gravar = (valor) => {
        try {
            if (valor) window.localStorage.setItem(CHAVE, 'cliente');
            else window.localStorage.removeItem(CHAVE);
        } catch { /* armazenamento bloqueado: segue como visitante */ }
    };

    // Páginas que só o servidor entrega a quem tem (ou não tem) login real declaram esse estado em
    // data-sessao-real ("cliente" ou "nenhuma"): a demonstração acompanha o login real, para a
    // área do cliente continuar navegável. Sem o atributo, vale o estado demonstrativo.
    if (html.dataset.sessaoReal === 'cliente') gravar(true);
    else if (html.dataset.sessaoReal === 'nenhuma') gravar(false);

    const logado = ler();
    html.dataset.sessao = logado ? 'cliente' : 'visitante';

    const redirecionar = (destino) => {
        html.style.visibility = 'hidden';
        window.location.replace(destino);
    };

    /* ---------- Proteção das páginas ---------- */
    if (!areaAdmin) {
        if (!logado && SOMENTE_CLIENTE.has(pagina)) {
            redirecionar(`login.php?destino=${encodeURIComponent(pagina)}`);
        } else if (logado && SOMENTE_VISITANTE[pagina]) {
            redirecionar(SOMENTE_VISITANTE[pagina]);
        }
    }

    // Voltar/avançar pode restaurar uma página do cache com o estado antigo
    // (ex.: voltar para a área do cliente depois de sair): confere de novo.
    window.addEventListener('pageshow', (evento) => {
        if (evento.persisted && ler() !== logado) window.location.reload();
    });

    /* ---------- API usada pelos formulários demonstrativos ---------- */
    const destinoSeguro = (destino) => (destino && SOMENTE_CLIENTE.has(destino) && destino !== 'sair-da-conta.php'
        ? destino : 'inicio-logado.php');

    window.SessaoDemo = Object.freeze({
        logado,
        cliente: CLIENTE,
        // Login/cadastro demonstrativo: marca o cliente e segue o fluxo do projeto
        // (página pedida antes do login, ou o início do cliente).
        entrar() {
            gravar(true);
            const destino = new URLSearchParams(window.location.search).get('destino');
            window.location.href = destinoSeguro(destino);
        },
        // Encerra a demonstração e também a sessão real, caso exista (logout.php responde com um
        // redirecionamento; o resultado não é usado).
        sair() {
            gravar(false);
            try { window.fetch('logout.php', { credentials: 'same-origin', keepalive: true }).catch(() => {}); } catch { /* sem rede */ }
        }
    });

    /* ---------- Modelos das navbars ---------- */
    const esc = (texto) => String(texto).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const raizAssets = areaAdmin ? '../../assets/' : '../assets/';

    // Item ativo = página atual (links com âncora, como "Resgatar", nunca ficam ativos).
    const paginaDo = (href) => (href.includes('#') ? '' : href.split('?')[0]);
    const link = (item, ativo) => `<li><a href="${item.href}"${ativo ? ' aria-current="page"' : ''}>${esc(item.texto)}</a></li>`;

    // Navbar pública (Figma › wireframe › "Estilo-Barbearia" › Home).
    function topoVisitante() {
        const naHome = pagina === 'index.php';
        const itens = [
            { id: 'inicio', texto: 'Início', href: naHome ? '#inicio' : 'index.php' },
            { id: 'servicos', texto: 'Serviços', href: naHome ? '#servicos' : 'index.php#servicos' },
            { id: 'portfolio', texto: 'Portfólio', href: 'portfolio.php' },
            { id: 'planos', texto: 'Meu Plano', href: naHome ? '#planos' : 'index.php#planos' }
        ];
        return `
<header class="site-topo site-topo--visitante">
    <div class="site-menu">
        <a class="site-marca" href="${naHome ? '#inicio' : 'index.php'}" aria-label="Estilo Barbearia — início">
            <img src="${raizAssets}logos/mini-logo.png" alt="" width="40" height="40">
            ESTILO
        </a>
        <button class="site-alternar" type="button" aria-expanded="false" aria-controls="site-navegacao">
            <span aria-hidden="true"></span><span class="sr-only">Abrir menu</span>
        </button>
        <div class="site-navegacao" id="site-navegacao">
            <nav aria-label="Navegação principal">
                <ul class="site-links">${itens.map((i) => link(i, (i.id === 'inicio' && naHome) || paginaDo(i.href) === pagina)).join('')}</ul>
            </nav>
            <a class="site-cta" href="login.php">Entrar/Registrar</a>
        </div>
    </div>
</header>`;
    }

    // Navbar da área do cliente (Figma › "estilo-barbearia-logado-usuario-comum" › Header-Section).
    function topoCliente() {
        const itens = [
            { id: 'inicio', texto: 'Início', href: 'inicio-logado.php' },
            { id: 'servicos', texto: 'Serviços', href: 'escolha-serviço.php' },
            { id: 'pontuacao', texto: 'Pontuação', href: 'pontuacao.php' },
            // No Figma, "Resgatar" leva à troca de pontos: seção "Resgate suas recompensas".
            { id: 'resgatar', texto: 'Resgatar', href: 'inicio-logado.php#recompensas' },
            { id: 'portfolio', texto: 'Portfólio', href: 'portfolio.php' },
            { id: 'planos', texto: 'Meu Plano', href: 'meu-plano.php' }
        ];
        return `
<header class="site-topo site-topo--logado">
    <div class="site-menu">
        <a class="site-marca" href="inicio-logado.php" aria-label="Estilo Barbearia — início">
            <span class="marca-icone"><img src="${raizAssets}icons/logado/logo-circulo-x.svg" alt="" width="24" height="24"></span>
            ESTILO BARBEARIA
        </a>
        <button class="site-alternar" type="button" aria-expanded="false" aria-controls="site-navegacao">
            <span aria-hidden="true"></span><span class="sr-only">Abrir menu</span>
        </button>
        <div class="site-navegacao" id="site-navegacao">
            <nav aria-label="Navegação principal">
                <ul class="site-links">${itens.map((i) => link(i, paginaDo(i.href) === pagina)).join('')}</ul>
            </nav>
            <div class="usuario">
                <span class="pontos-selo">
                    <img src="${raizAssets}icons/logado/estrela-topo.svg" alt="" width="14" height="14">
                    ${esc(CLIENTE.pontos)} PTS
                </span>
                <a class="usuario-dados" href="rotine.php" aria-label="Minha conta: ${esc(CLIENTE.nome)}, ${esc(CLIENTE.nivel)}">
                    <strong>${esc(CLIENTE.nome)}</strong>
                    <span>${esc(CLIENTE.nivel.toUpperCase())}</span>
                </a>
                <a class="usuario-foto" href="rotine.php" aria-hidden="true" tabindex="-1">
                    <img src="${raizAssets}images/logado/${CLIENTE.avatar}" alt="" width="40" height="40">
                </a>
            </div>
        </div>
    </div>
</header>`;
    }

    // Menu lateral da conta do cliente (mesmo padrão visual do menu de visitante e do
    // frame "Meus agendamentos" do Figma), com gaveta em telas menores.
    function menuCliente(ativo) {
        const itens = [
            { id: 'rotina', texto: 'Minha rotina', href: 'rotine.php', icone: 'rotina' },
            { id: 'perfil', texto: 'Meu perfil', href: 'meuPerfil.php', icone: 'perfil' },
            { id: 'agendamentos', texto: 'Meus agendamentos', href: 'meusAgendamentos.php', icone: 'agendamentos' },
            { id: 'enderecos', texto: 'Endereços', href: null, icone: 'enderecos' },
            { id: 'plano', texto: 'Meu plano', href: 'meu-plano.php', icone: 'planos' },
            { id: 'pontuacao', texto: 'Pontuação', href: 'pontuacao.php', icone: 'beneficios' },
            { id: 'seguranca', texto: 'Segurança', href: 'seguranca.php', icone: 'seguranca' },
            { id: 'notificacoes', texto: 'Notificações', href: 'notificacao.php', icone: 'notificacoes' },
            { id: 'privacidade', texto: 'Privacidade e conta', href: 'privacidadeConta.php', icone: 'privacidade' }
        ];
        const item = (i) => {
            const icone = `<span class="mc-icone mc-i-${i.icone}" aria-hidden="true"></span>`;
            // Sem tela correspondente na área logada: aparece no menu, mas não navega.
            if (!i.href) return `<span class="mc-link mc-link--indisponivel" aria-disabled="true" title="Indisponível nesta demonstração">${icone}${esc(i.texto)}</span>`;
            return `<a class="mc-link" href="${i.href}"${i.id === ativo ? ' aria-current="page"' : ''}>${icone}${esc(i.texto)}</a>`;
        };
        const marca = `
        <a class="mc-marca" href="inicio-logado.php" aria-label="Estilo Barbearia — início">
            <span class="mc-emblema"><span class="mc-icone mc-i-tesoura" aria-hidden="true"></span></span>
            <span class="mc-marca-nome">ESTILO<br>BARBEARIA</span>
        </a>`;
        return `
<header class="mc-topo">${marca}
    <button class="mc-botao-menu" type="button" aria-controls="menu-conta" aria-expanded="false">
        <span></span><span class="sr-only">Abrir menu da conta</span>
    </button>
</header>
<aside class="mc-barra" id="menu-conta">${marca}
    <nav class="mc-nav" aria-label="Navegação da conta">${itens.map(item).join('')}</nav>
    <div class="mc-acoes">
        <a class="mc-botao" href="inicio-logado.php"><span class="mc-icone mc-i-voltar" aria-hidden="true"></span>Voltar ao início</a>
        <a class="mc-botao mc-botao--ouro" href="sair-da-conta.php"><span class="mc-icone mc-i-sair" aria-hidden="true"></span>Sair da conta</a>
    </div>
</aside>
<div class="mc-fundo" aria-hidden="true"></div>`;
    }

    // Insere o componente no lugar do <script> que o chamou (antes da primeira pintura).
    const inserir = (marcacao) => {
        const alvo = document.currentScript;
        if (alvo) alvo.insertAdjacentHTML('beforebegin', marcacao.trim());
        else document.body.insertAdjacentHTML('afterbegin', marcacao.trim());
    };

    window.EstiloNavegacao = Object.freeze({
        topo() { inserir(logado ? topoCliente() : topoVisitante()); },
        menuConta(ativo) {
            const script = document.currentScript;
            inserir(menuCliente(ativo));
            if (script && script.parentElement) script.parentElement.classList.add('mc-layout');
        }
    });

    /* ---------- Comportamentos (após a montagem da página) ---------- */
    const motion = () => (window.Motion && !window.matchMedia('(prefers-reduced-motion: reduce)').matches ? window.Motion : null);

    function iniciarMenuSuperior() {
        const topo = document.querySelector('.site-topo');
        const alternar = topo && topo.querySelector('.site-alternar');
        const painel = topo && topo.querySelector('.site-navegacao');
        if (!topo || !alternar || !painel) return;

        const aberto = () => alternar.getAttribute('aria-expanded') === 'true';
        const definir = (abrir) => {
            alternar.setAttribute('aria-expanded', String(abrir));
            alternar.querySelector('.sr-only').textContent = abrir ? 'Fechar menu' : 'Abrir menu';
            const M = motion();
            if (abrir) {
                topo.classList.add('aberto');
                if (M) M.animate(painel, { opacity: [0, 1], y: [-10, 0] }, { duration: 0.28, ease: [0.22, 1, 0.36, 1] });
                return;
            }
            if (!M || !topo.classList.contains('aberto')) { topo.classList.remove('aberto'); return; }
            const saida = M.animate(painel, { opacity: [1, 0], y: [0, -8] }, { duration: 0.18, ease: 'easeIn' });
            const fechar = () => {
                if (!aberto()) topo.classList.remove('aberto');
                painel.style.removeProperty('opacity');
                painel.style.removeProperty('transform');
            };
            (saida.finished || saida).then(fechar, fechar);
        };

        alternar.addEventListener('click', () => definir(!aberto()));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && aberto()) { definir(false); alternar.focus(); }
        });
        document.addEventListener('click', (e) => { if (aberto() && !topo.contains(e.target)) definir(false); });
        painel.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => { if (aberto()) definir(false); }));
    }

    function iniciarMenuConta() {
        const layout = document.querySelector('.mc-layout');
        const botao = layout && layout.querySelector('.mc-botao-menu');
        const fundo = layout && layout.querySelector('.mc-fundo');
        if (!layout || !botao) return;
        const definir = (abrir) => {
            layout.classList.toggle('mc-aberto', abrir);
            botao.setAttribute('aria-expanded', String(abrir));
            botao.querySelector('.sr-only').textContent = abrir ? 'Fechar menu da conta' : 'Abrir menu da conta';
            document.body.classList.toggle('mc-sem-rolagem', abrir);
            if (abrir) { const primeiro = layout.querySelector('.mc-barra a'); if (primeiro) primeiro.focus(); }
        };
        botao.addEventListener('click', () => definir(!layout.classList.contains('mc-aberto')));
        if (fundo) fundo.addEventListener('click', () => definir(false));
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && layout.classList.contains('mc-aberto')) { definir(false); botao.focus(); }
        });
        window.matchMedia('(min-width: 1101px)').addEventListener('change', (e) => { if (e.matches) definir(false); });
    }

    function iniciar() {
        // Links que dependem do estado (ex.: "Voltar à página inicial", "Assinar").
        if (logado) {
            document.querySelectorAll('[data-href-cliente]').forEach((a) => { a.href = a.dataset.hrefCliente; });
        }
        document.querySelectorAll('[data-sair-demo]').forEach((el) => {
            el.addEventListener('click', () => window.SessaoDemo.sair());
        });
        iniciarMenuSuperior();
        iniciarMenuConta();
    }

    if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', iniciar, { once: true });
    else iniciar();
})();
