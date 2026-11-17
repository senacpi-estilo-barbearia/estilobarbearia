/**
 * Site público — menu responsivo e filtros da galeria do portfólio.
 */
(() => {
    'use strict';

    /* ---------- Menu superior (celular) ---------- */
    const topo = document.querySelector('.site-topo');
    const alternar = document.querySelector('.site-alternar');
    if (topo && alternar) {
        const definir = (aberto) => {
            topo.classList.toggle('aberto', aberto);
            alternar.setAttribute('aria-expanded', String(aberto));
            alternar.querySelector('.sr-only').textContent = aberto ? 'Fechar menu' : 'Abrir menu';
        };
        alternar.addEventListener('click', () => definir(!topo.classList.contains('aberto')));
        document.addEventListener('keydown', (evento) => {
            if (evento.key === 'Escape' && topo.classList.contains('aberto')) {
                definir(false);
                alternar.focus();
            }
        });
        document.addEventListener('click', (evento) => {
            if (topo.classList.contains('aberto') && !topo.contains(evento.target)) definir(false);
        });
        topo.querySelectorAll('.site-navegacao a').forEach((link) => link.addEventListener('click', () => definir(false)));
    }

    /* ---------- Filtros da galeria ---------- */
    const filtros = [...document.querySelectorAll('[data-categoria-filtro]')];
    const itens = [...document.querySelectorAll('.galeria-grade [data-categoria]')];
    const vazio = document.querySelector('.galeria-vazia');
    const estado = document.querySelector('#estado-galeria');

    filtros.forEach((filtro) => {
        filtro.addEventListener('click', () => {
            filtros.forEach((f) => f.setAttribute('aria-pressed', String(f === filtro)));
            const categoria = filtro.dataset.categoriaFiltro;
            let visiveis = 0;
            itens.forEach((item) => {
                const mostra = categoria === 'todos' || item.dataset.categoria.split(' ').includes(categoria);
                item.hidden = !mostra;
                if (mostra) visiveis += 1;
            });
            if (vazio) vazio.hidden = visiveis > 0;
            if (estado) {
                estado.textContent = visiveis
                    ? `${visiveis} ${visiveis === 1 ? 'trabalho exibido' : 'trabalhos exibidos'} em ${filtro.textContent.trim()}.`
                    : `Nenhum trabalho publicado em ${filtro.textContent.trim()} ainda.`;
            }
        });
    });
})();
