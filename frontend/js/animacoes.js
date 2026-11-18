/**
 * Animações de entrada das páginas com a biblioteca Motion (https://motion.dev).
 *
 * - Hero da home: título, slogan e botão em sequência, com zoom discreto da imagem de fundo.
 * - Blocos das páginas: fade-in com leve subida ao entrarem na área visível.
 * - Grupos de cartões: aparecem em sequência; fotos dos cartões com zoom suave.
 * - Plano recomendado (Figma: Ouro na home, "Mais popular" em Meu plano): destaque sutil.
 *
 * Também coordena a transição entre páginas (View Transition API, efeito "cortina"
 * definido em css/animacoes.css): sentido inverso ao voltar no histórico, sem
 * transição em envio de formulário, e sem repetir a entrada do que já está na tela.
 *
 * Carregue este arquivo no <head> SEM defer, depois da Motion (com defer): os
 * eventos pageswap/pagereveal precisam estar registrados antes da primeira pintura.
 * Respeita "reduzir movimento" do sistema e, se a Motion não carregar, a página
 * aparece normalmente. Hover, clique e foco ficam em css/animacoes.css.
 */
(() => {
    'use strict';

    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    const html = document.documentElement;

    /* ---------- Transição entre páginas (View Transition API, MPA) ---------- */
    // Nenhum clique é interceptado: os links navegam normalmente e o navegador
    // anima a troca de documento quando os dois lados declaram @view-transition.
    const ativacao = window.navigation && window.navigation.activation;
    const tipoNavegacao = ativacao ? ativacao.navigationType : '';
    // A página atual chegou de outra página do site por link, script ou histórico.
    const veioDeTransicao = 'onpagereveal' in window
        && Boolean(ativacao && ativacao.from)
        && ['push', 'replace', 'traverse'].includes(tipoNavegacao);

    // Envio de formulário (GET ou POST) não recebe transição. O ouvinte fica na
    // janela, então roda depois dos scripts do formulário: se algum deles cancelou
    // o envio (ex.: login simulado que navega por script), a navegação segue normal.
    let pularProxima = false;
    window.addEventListener('submit', (evento) => {
        pularProxima = !evento.defaultPrevented;
    });
    window.addEventListener('pageswap', (evento) => {
        if (evento.viewTransition && pularProxima) evento.viewTransition.skipTransition();
    });

    // Ao voltar no histórico, a cortina abre no sentido contrário.
    window.addEventListener('pagereveal', (evento) => {
        if (!evento.viewTransition) return;
        html.classList.remove('motion-entrada');
        const de = ativacao && ativacao.from;
        const para = ativacao && ativacao.entry;
        const voltando = tipoNavegacao === 'traverse' && de && para && de.index > para.index;
        if (evento.viewTransition.types) evento.viewTransition.types.add(voltando ? 'voltar' : 'avancar');
    });

    // Quem chega pela cortina já vê a página pronta: sem esconder o conteúdo.
    if (!veioDeTransicao) html.classList.add('motion-entrada');
    const mostrarPagina = () => html.classList.remove('motion-entrada');
    // Segurança: nunca deixa a página escondida se algo falhar.
    const limite = setTimeout(mostrarPagina, 1800);

    const SUAVE = [0.22, 1, 0.36, 1];

    // Contêineres cujos filhos entram em sequência.
    const GRUPOS = [
        '.servicos-grade', '.passos', '.planos-grade', '.equipe-grade',
        '.pontos-grade', '.recompensas-grade', '.indicadores-logado', '.cortes-grade',
        '.indicadores', '.equipe', '.local-grade', '.local-info',
        '.grade-3', '.profissionais', '.linha', '.cartao-central',
        '.services-row', '.professionals-grid', '.plans-grid', '.metrics-grid',
        '.stats-grid', '.content-grid', '.professionals-grid', '.periods-grid', '.podium-grid',
        '.notification-list', '.time-grid', '.chamada'
    ].join(',');

    // Hero: filhos em sequência, mais lentos, sem esperar a rolagem.
    const SEQUENCIAS = '.hero';

    // Áreas fixas ou de navegação que não animam.
    const IGNORAR = [
        'script', 'style', 'template', 'body > header', 'body > nav', 'body > footer', 'aside',
        '.site-topo', '.conta-topo', '.conta-barra', '.conta-fundo', '.mc-topo', '.mc-barra', '.mc-fundo', '.whatsapp-flutuante',
        '.dialogo-fundo', '.aviso-flutuante', '[hidden]'
    ].join(',');

    // Raízes extras fora do <main> (painel de apresentação do login do admin).
    const RAIZES_EXTRAS = '.login-apresentacao';

    // Plano recomendado no Figma.
    const RECOMENDADO = '.plano--ouro, .plan-card.featured';

    const visivel = (el) => el.getClientRects().length > 0;

    // Opacidade final respeita o CSS (ex.: plano atual com 0.65).
    const opacidadeFinal = (el) => Number.parseFloat(getComputedStyle(el).opacity) || 1;

    const esconder = (el, y) => {
        el.dataset.motionOpacidade = String(opacidadeFinal(el));
        el.style.opacity = '0';
        el.style.transform = `translateY(${y}px)`;
    };

    // Ao terminar, devolve o controle ao CSS (hover e estados dependem disso).
    // Ao fim da animação a Motion grava os valores finais no estilo inline do elemento.
    // A limpeza espera o quadro seguinte para acontecer depois dessa gravação; caso
    // contrário, "transform: none" pode ficar preso e anular o hover dos cartões.
    const devolverAoCss = (elementos, props = ['opacity', 'transform']) => {
        elementos.forEach((el) => { delete el.dataset.motionOpacidade; });
        requestAnimationFrame(() => requestAnimationFrame(() => {
            elementos.forEach((el) => props.forEach((p) => el.style.removeProperty(p)));
        }));
    };

    const aoTerminar = (controle, callback) => {
        const fim = controle && (controle.finished || controle);
        if (fim && typeof fim.then === 'function') fim.then(callback, callback);
        else callback();
    };

    // Fotos só recebem zoom quando o recorte do contêiner esconde o excesso.
    const fotoRecortada = (img) => {
        const pai = img.parentElement;
        return pai && getComputedStyle(pai).overflow !== 'visible';
    };

    function iniciar() {
        clearTimeout(limite);
        const M = window.Motion;
        if (!M || typeof M.animate !== 'function' || typeof M.inView !== 'function') {
            mostrarPagina();
            return;
        }
        const { animate, inView, stagger } = M;

        const blocos = [];
        const grupos = [];
        const sequencias = [];

        // Chegando pela cortina, o que já está na tela não repete a entrada;
        // ao voltar/avançar no histórico, nada é escondido.
        const jaRevelado = (el) => veioDeTransicao
            && (tipoNavegacao === 'traverse' || el.getBoundingClientRect().top < window.innerHeight);

        const visitar = (el) => {
            if (el.matches(IGNORAR) || !visivel(el)) return;
            const posicao = getComputedStyle(el).position;
            if (posicao === 'fixed' || posicao === 'sticky') return;
            if (el.matches(SEQUENCIAS)) { if (!jaRevelado(el)) sequencias.push(el); return; }
            if (el.matches(GRUPOS)) { if (!jaRevelado(el)) grupos.push(el); return; }
            if (el.querySelector(GRUPOS) || el.querySelector(SEQUENCIAS)) {
                [...el.children].forEach(visitar);
                return;
            }
            if (!jaRevelado(el)) blocos.push(el);
        };

        const raiz = document.querySelector('main') || document.body;
        [...raiz.children].forEach(visitar);
        document.querySelectorAll(RAIZES_EXTRAS).forEach((extra) => [...extra.children].forEach(visitar));

        // Executa só uma vez quando o elemento entra na tela.
        const umaVez = (alvo, callback, amount = 0.15) => {
            const parar = inView(alvo, () => {
                callback();
                if (typeof parar === 'function') parar();
            }, { amount });
        };

        /* ---------- Hero ---------- */
        sequencias.forEach((hero) => {
            const itens = [...hero.children].filter(visivel);
            itens.forEach((el) => esconder(el, 28));
            hero.style.setProperty('--hero-zoom', '1.06');

            aoTerminar(
                animate(hero, { '--hero-zoom': [1.06, 1] }, { duration: 2.4, ease: SUAVE }),
                () => hero.style.removeProperty('--hero-zoom')
            );
            const controle = animate(
                itens,
                { opacity: [0, 1], y: [28, 0] },
                { duration: 0.8, delay: stagger(0.18, { startDelay: 0.15 }), ease: SUAVE }
            );
            aoTerminar(controle, () => devolverAoCss(itens));
        });

        /* ---------- Blocos isolados ---------- */
        blocos.forEach((bloco) => {
            esconder(bloco, 20);
            umaVez(bloco, () => {
                const alvo = Number(bloco.dataset.motionOpacidade) || 1;
                aoTerminar(
                    animate(bloco, { opacity: [0, alvo], y: [20, 0] }, { duration: 0.7, ease: SUAVE }),
                    () => devolverAoCss([bloco])
                );
            });
        });

        /* ---------- Grupos de cartões ---------- */
        grupos.forEach((grupo) => {
            const itens = [...grupo.children].filter((el) => visivel(el) && !el.matches(IGNORAR));
            if (!itens.length) return;
            itens.forEach((el) => esconder(el, 24));

            const fotos = itens.flatMap((item) => [...item.querySelectorAll('img')].filter(fotoRecortada));
            fotos.forEach((img) => { img.style.transform = 'scale(1.06)'; });

            const passo = itens.length > 6 ? 0.05 : 0.09;

            umaVez(grupo, () => {
                itens.forEach((item, indice) => {
                    const alvo = Number(item.dataset.motionOpacidade) || 1;
                    aoTerminar(
                        animate(item, { opacity: [0, alvo], y: [24, 0] }, { duration: 0.65, delay: indice * passo, ease: SUAVE }),
                        () => {
                            devolverAoCss([item]);
                            if (item.matches(RECOMENDADO)) destacar(item);
                        }
                    );
                });
                if (fotos.length) {
                    aoTerminar(
                        animate(fotos, { scale: [1.06, 1] }, { duration: 1.2, delay: stagger(passo), ease: SUAVE }),
                        () => devolverAoCss(fotos, ['transform'])
                    );
                }
            }, 0.1);
        });

        /* ---------- Destaque do plano recomendado ---------- */
        function destacar(cartao) {
            const sombra = getComputedStyle(cartao).boxShadow;
            const controle = sombra === 'none'
                ? animate(cartao, {
                    boxShadow: [
                        '0 0 0 0px rgba(233, 198, 100, 0)',
                        '0 0 0 6px rgba(233, 198, 100, 0.22)',
                        '0 0 0 0px rgba(233, 198, 100, 0)'
                    ]
                }, { duration: 1.6, ease: 'easeInOut' })
                : animate(cartao, { scale: [1, 1.025, 1] }, { duration: 1.1, ease: 'easeInOut' });
            aoTerminar(controle, () => devolverAoCss([cartao], ['box-shadow', 'transform', 'opacity']));
        }

        /* ---------- Segurança para pulos de rolagem ---------- */
        // Tecla End, âncoras (#planos) ou rolagem muito rápida podem pular um elemento
        // inteiro: o que já ficou acima da tela aparece direto, sem animação.
        let agendado = false;
        const revelarPulados = () => {
            agendado = false;
            const pendentes = [...document.querySelectorAll('[data-motion-opacidade]')];
            if (!pendentes.length) { window.removeEventListener('scroll', aoRolar); return; }
            pendentes.forEach((el) => {
                if (el.getBoundingClientRect().bottom >= 0) return;
                devolverAoCss([el]);
                el.querySelectorAll('img').forEach((img) => img.style.removeProperty('transform'));
            });
        };
        const aoRolar = () => {
            if (!agendado) { agendado = true; requestAnimationFrame(revelarPulados); }
        };
        window.addEventListener('scroll', aoRolar, { passive: true });

        mostrarPagina();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', iniciar, { once: true });
    } else {
        iniciar();
    }
})();
