/**
 * Site público — filtros da galeria do portfólio.
 */
(() => {
    'use strict';

    // O menu superior (inclusive no celular) fica em js/navegacao.js.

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
