/**
 * Área da conta — interações compartilhadas.
 * - Menu lateral em gaveta (telas menores).
 * - Diálogos (abrir/fechar, tecla Esc, foco preso, abertura por #hash).
 * - Aviso breve para ações que ainda dependem do back-end.
 * - Botões "voltar" que usam o histórico quando possível.
 */
(() => {
    'use strict';

    const conta = document.querySelector('.conta');
    const botaoMenu = document.querySelector('.botao-menu');
    const fundoMenu = document.querySelector('.conta-fundo');
    const focaveis = 'a[href], button:not([disabled]), input:not([disabled]), select, textarea, [tabindex]:not([tabindex="-1"])';

    /* ---------- Menu lateral ---------- */
    const definirMenu = (aberto) => {
        if (!conta || !botaoMenu) return;
        conta.classList.toggle('menu-aberto', aberto);
        botaoMenu.setAttribute('aria-expanded', String(aberto));
        document.body.classList.toggle('sem-rolagem', aberto);
        if (aberto) {
            const primeiro = conta.querySelector('.conta-barra a');
            if (primeiro) primeiro.focus();
        }
    };

    if (botaoMenu) {
        botaoMenu.addEventListener('click', () => definirMenu(!conta.classList.contains('menu-aberto')));
    }
    if (fundoMenu) fundoMenu.addEventListener('click', () => definirMenu(false));

    // Ao voltar para a largura de desktop, garante que a gaveta não fique presa aberta.
    const desktop = window.matchMedia('(min-width: 1101px)');
    desktop.addEventListener('change', (evento) => { if (evento.matches) definirMenu(false); });

    /* ---------- Aviso breve ---------- */
    let avisoAtual;
    let temporizador;
    const mostrarAviso = (mensagem) => {
        if (!avisoAtual) {
            avisoAtual = document.createElement('div');
            avisoAtual.className = 'aviso-flutuante';
            avisoAtual.setAttribute('role', 'status');
            avisoAtual.setAttribute('aria-live', 'polite');
            document.body.appendChild(avisoAtual);
        }
        avisoAtual.textContent = mensagem;
        requestAnimationFrame(() => avisoAtual.classList.add('visivel'));
        clearTimeout(temporizador);
        temporizador = setTimeout(() => avisoAtual.classList.remove('visivel'), 3600);
    };

    document.querySelectorAll('[data-aviso]').forEach((elemento) => {
        elemento.addEventListener('click', (evento) => {
            evento.preventDefault();
            mostrarAviso(elemento.dataset.aviso);
        });
    });

    /* ---------- Voltar ---------- */
    document.querySelectorAll('[data-voltar]').forEach((elemento) => {
        elemento.addEventListener('click', (evento) => {
            const origem = document.referrer ? new URL(document.referrer) : null;
            const veioDoSite = origem && origem.origin === window.location.origin && !origem.pathname.endsWith('/rotine.php');
            if (veioDoSite && window.history.length > 1) {
                evento.preventDefault();
                window.history.back();
            }
        });
    });

    /* ---------- Diálogos ---------- */
    let origemFoco = null;

    // Fade do fundo e entrada com escala (biblioteca Motion), quando disponível.
    const motion = () => (window.Motion && !window.matchMedia('(prefers-reduced-motion: reduce)').matches
        ? window.Motion : null);
    const quandoTerminar = (controle, callback) => (controle.finished || controle).then(callback, callback);

    const abrirDialogo = (fundo) => {
        if (!fundo || !fundo.hidden) return;
        origemFoco = document.activeElement;
        delete fundo.dataset.fechando;
        fundo.hidden = false;
        document.body.classList.add('sem-rolagem');
        const M = motion();
        const janela = fundo.querySelector('.dialogo');
        if (M) {
            M.animate(fundo, { opacity: [0, 1] }, { duration: 0.25, ease: 'easeOut' });
            if (janela) M.animate(janela, { opacity: [0, 1], scale: [0.96, 1], y: [8, 0] }, { duration: 0.32, ease: [0.22, 1, 0.36, 1] });
        }
        const alvo = fundo.querySelector('[data-foco-inicial]') || fundo.querySelector(focaveis);
        if (alvo) alvo.focus();
    };

    const fecharDialogo = (fundo) => {
        if (!fundo || fundo.hidden || fundo.dataset.fechando) return;
        const concluir = () => {
            delete fundo.dataset.fechando;
            fundo.hidden = true;
            ['opacity', 'transform'].forEach((p) => {
                fundo.style.removeProperty(p);
                const janela = fundo.querySelector('.dialogo');
                if (janela) janela.style.removeProperty(p);
            });
            document.body.classList.remove('sem-rolagem');
            if (window.location.hash === `#${fundo.id}`) {
                history.replaceState(null, '', window.location.pathname + window.location.search);
            }
            if (origemFoco && typeof origemFoco.focus === 'function') origemFoco.focus();
        };
        const M = motion();
        if (!M) { concluir(); return; }
        fundo.dataset.fechando = 'true';
        const janela = fundo.querySelector('.dialogo');
        if (janela) M.animate(janela, { opacity: 0, scale: 0.97, y: 6 }, { duration: 0.18, ease: 'easeIn' });
        quandoTerminar(M.animate(fundo, { opacity: 0 }, { duration: 0.22, ease: 'easeIn' }), concluir);
    };

    document.querySelectorAll('[data-abrir-dialogo]').forEach((gatilho) => {
        gatilho.addEventListener('click', (evento) => {
            evento.preventDefault();
            abrirDialogo(document.getElementById(gatilho.dataset.abrirDialogo));
        });
    });

    document.querySelectorAll('.dialogo-fundo').forEach((fundo) => {
        fundo.addEventListener('click', (evento) => {
            if (evento.target === fundo || evento.target.closest('[data-fechar-dialogo]')) {
                evento.preventDefault();
                fecharDialogo(fundo);
            }
        });

        // Mantém o foco do teclado dentro do diálogo aberto.
        fundo.addEventListener('keydown', (evento) => {
            if (evento.key !== 'Tab') return;
            const itens = [...fundo.querySelectorAll(focaveis)];
            if (!itens.length) return;
            const primeiro = itens[0];
            const ultimo = itens[itens.length - 1];
            if (evento.shiftKey && document.activeElement === primeiro) {
                evento.preventDefault();
                ultimo.focus();
            } else if (!evento.shiftKey && document.activeElement === ultimo) {
                evento.preventDefault();
                primeiro.focus();
            }
        });
    });

    const abrirPeloHash = () => {
        const id = window.location.hash.slice(1);
        if (!id) return;
        const alvo = document.getElementById(id);
        if (alvo && alvo.classList.contains('dialogo-fundo')) abrirDialogo(alvo);
    };
    abrirPeloHash();
    window.addEventListener('hashchange', abrirPeloHash);

    document.addEventListener('keydown', (evento) => {
        if (evento.key !== 'Escape') return;
        const aberto = document.querySelector('.dialogo-fundo:not([hidden])');
        if (aberto) {
            fecharDialogo(aberto);
        } else if (conta && conta.classList.contains('menu-aberto')) {
            definirMenu(false);
            if (botaoMenu) botaoMenu.focus();
        }
    });
})();
