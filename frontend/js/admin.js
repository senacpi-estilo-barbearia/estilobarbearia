/**
 * Painel administrativo — interações das telas de login, agendamentos e profissionais.
 * Os dados exibidos são os do protótipo do Figma; a integração com o back-end (PHP/MySQL)
 * substituirá a filtragem local quando estiver disponível.
 * Depende de js/conta.js para o menu em gaveta e os avisos ([data-aviso]).
 */
(() => {
    'use strict';

    const normalizar = (texto) => (texto || '')
        .toLocaleLowerCase('pt-BR')
        .normalize('NFD')
        .replace(/[̀-ͯ]/g, '')
        .trim();

    /* ---------- Login ---------- */
    const formulario = document.querySelector('#form-login-admin');
    if (formulario) {
        const email = formulario.querySelector('#email-admin');
        const senha = formulario.querySelector('#senha-admin');
        const alternar = formulario.querySelector('.mostrar-senha');
        const status = formulario.querySelector('.status-login');
        const padraoEmail = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;

        // Mensagens novas surgem suavemente (biblioteca Motion), quando disponível.
        const surgir = (elemento) => {
            const M = window.Motion;
            if (!M || window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
            M.animate(elemento, { opacity: [0, 1], y: [-4, 0] }, { duration: 0.25, ease: 'easeOut' });
        };

        const marcarErro = (campo, mensagem) => {
            const grupo = campo.closest('.campo');
            const saida = grupo.querySelector('.erro-campo');
            const novaMensagem = Boolean(mensagem) && saida.textContent !== mensagem;
            grupo.classList.toggle('invalido', Boolean(mensagem));
            campo.setAttribute('aria-invalid', String(Boolean(mensagem)));
            saida.textContent = mensagem;
            if (novaMensagem) surgir(saida);
            return !mensagem;
        };

        const validarEmail = () => {
            const valor = email.value.trim();
            if (!valor) return marcarErro(email, 'Informe seu e-mail corporativo.');
            if (!padraoEmail.test(valor)) return marcarErro(email, 'Digite um e-mail válido, como nome@estilobarbearia.com.br.');
            return marcarErro(email, '');
        };

        const validarSenha = () => {
            if (!senha.value) return marcarErro(senha, 'Informe sua senha.');
            if (senha.value.length < 6) return marcarErro(senha, 'A senha deve ter pelo menos 6 caracteres.');
            return marcarErro(senha, '');
        };

        email.addEventListener('blur', () => { if (email.value) validarEmail(); });
        senha.addEventListener('blur', () => { if (senha.value) validarSenha(); });
        email.addEventListener('input', () => { if (email.closest('.campo').classList.contains('invalido')) validarEmail(); });
        senha.addEventListener('input', () => { if (senha.closest('.campo').classList.contains('invalido')) validarSenha(); });

        alternar.addEventListener('click', () => {
            const mostrar = senha.type === 'password';
            senha.type = mostrar ? 'text' : 'password';
            alternar.setAttribute('aria-pressed', String(mostrar));
            alternar.setAttribute('aria-label', mostrar ? 'Ocultar senha' : 'Mostrar senha');
        });

        formulario.addEventListener('submit', (evento) => {
            evento.preventDefault();
            const emailOk = validarEmail();
            const senhaOk = validarSenha();
            if (!emailOk || !senhaOk) {
                (emailOk ? senha : email).focus();
                status.textContent = '';
                return;
            }
            // Sem autenticação real ainda: segue para o painel de demonstração.
            status.textContent = 'Dados válidos. Abrindo o painel de demonstração…';
            surgir(status);
            setTimeout(() => { window.location.href = formulario.getAttribute('action'); }, 700);
        });
    }

    /* ---------- Agendamentos ---------- */
    const tabela = document.querySelector('#tabela-agendamentos');
    if (tabela) {
        const linhas = [...tabela.querySelectorAll('tbody tr[data-status]')];
        const vazio = tabela.querySelector('tbody .vazio');
        const abas = [...document.querySelectorAll('.aba')];
        const busca = document.querySelector('#busca-agendamentos');
        const profissional = document.querySelector('#filtro-profissional');
        const contagem = document.querySelector('#contagem-agendamentos');
        const exibindo = document.querySelector('#exibindo-agendamentos');
        const dataSaida = document.querySelector('#data-agenda');
        const dataBase = new Date(2026, 7, 28);
        let deslocamento = 0;
        const totalDia = Number(tabela.dataset.total || linhas.length);

        const formatarData = (data) => data
            .toLocaleDateString('pt-BR', { day: '2-digit', month: 'short', year: 'numeric' })
            .replace(/\./g, '').replace(/ de /g, ' ');

        const aplicar = () => {
            const abaAtiva = abas.find((a) => a.getAttribute('aria-selected') === 'true');
            const statusFiltro = abaAtiva ? abaAtiva.dataset.filtro : 'todos';
            const termo = normalizar(busca.value);
            const prof = profissional.value;
            const diaComDados = deslocamento === 0;
            let visiveis = 0;

            linhas.forEach((linha) => {
                const mostra = diaComDados
                    && (statusFiltro === 'todos' || linha.dataset.status === statusFiltro)
                    && (prof === 'todos' || linha.dataset.profissional === prof)
                    && (!termo || normalizar(linha.textContent).includes(termo));
                linha.hidden = !mostra;
                if (mostra) visiveis += 1;
            });

            vazio.hidden = visiveis > 0;
            vazio.querySelector('td').textContent = diaComDados
                ? 'Nenhum agendamento encontrado com os filtros selecionados.'
                : 'Nenhum agendamento carregado para esta data na demonstração.';

            const filtrado = statusFiltro !== 'todos' || termo || prof !== 'todos';
            if (!diaComDados) {
                contagem.textContent = '0 agendamentos';
                exibindo.textContent = 'Nenhum agendamento para exibir';
            } else if (filtrado) {
                contagem.textContent = `${visiveis} ${visiveis === 1 ? 'resultado' : 'resultados'} nesta página`;
                exibindo.textContent = `Exibindo ${visiveis} de ${linhas.length} agendamentos desta página`;
            } else {
                contagem.textContent = `${totalDia} agendamentos`;
                exibindo.textContent = `Exibindo 1–${linhas.length} de ${totalDia} agendamentos`;
            }
        };

        abas.forEach((aba, indice) => {
            aba.addEventListener('click', () => {
                abas.forEach((a) => {
                    a.setAttribute('aria-selected', String(a === aba));
                    a.tabIndex = a === aba ? 0 : -1;
                });
                aplicar();
            });
            aba.addEventListener('keydown', (evento) => {
                const passo = { ArrowRight: 1, ArrowLeft: -1 }[evento.key];
                if (!passo) return;
                evento.preventDefault();
                const proxima = abas[(indice + passo + abas.length) % abas.length];
                proxima.focus();
                proxima.click();
            });
        });

        busca.addEventListener('input', aplicar);
        profissional.addEventListener('change', aplicar);

        document.querySelectorAll('[data-mudar-dia]').forEach((botao) => {
            botao.addEventListener('click', () => {
                deslocamento += Number(botao.dataset.mudarDia);
                const data = new Date(dataBase);
                data.setDate(data.getDate() + deslocamento);
                dataSaida.textContent = formatarData(data);
                aplicar();
            });
        });

        aplicar();
    }

    /* ---------- Profissionais ---------- */
    const equipe = document.querySelector('#lista-equipe');
    if (equipe) {
        const cartoes = [...equipe.querySelectorAll('[data-status]')];
        const busca = document.querySelector('#busca-profissionais');
        const status = document.querySelector('#filtro-status');
        const contagem = document.querySelector('#contagem-profissionais');
        const semResultado = document.querySelector('#sem-profissionais');

        const aplicar = () => {
            const termo = normalizar(busca.value);
            let visiveis = 0;
            cartoes.forEach((cartao) => {
                const nome = normalizar(cartao.querySelector('h2').textContent);
                const mostra = (status.value === 'todos' || cartao.dataset.status === status.value)
                    && (!termo || nome.includes(termo));
                cartao.hidden = !mostra;
                if (mostra) visiveis += 1;
            });
            semResultado.hidden = visiveis > 0;
            const filtrado = termo || status.value !== 'todos';
            contagem.textContent = filtrado
                ? `${visiveis} de ${cartoes.length} profissionais`
                : `${cartoes.length} profissionais cadastrados`;
        };

        busca.addEventListener('input', aplicar);
        status.addEventListener('change', aplicar);
        aplicar();
    }
})();
