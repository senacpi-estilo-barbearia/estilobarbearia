/** Comportamentos compartilhados das páginas do cliente. */
(() => {
  'use strict';

  const paginas = {
    'minha rotina': 'rotine.html', 'meu perfil': 'meuPerfil.html',
    'meus agendamentos': 'meusAgendamentos.html',
    'segurança': 'seguranca.html', 'notificações': 'notificacao.html',
    'privacidade e conta': 'privacidadeConta.html',
    'meu plano': 'meu-plano.html', 'pontuação': 'pontuacao.html'
  };
  const nomes = Object.keys(paginas).sort((a, b) => b.length - a.length);
  const texto = (el) => (el.textContent || '').trim().toLocaleLowerCase('pt-BR');

  document.querySelectorAll('nav a, .navigation a, .menu a').forEach((link) => {
    const label = texto(link).replace(/^[^a-záàâãéêíóôõúç]+/i, '').trim();
    const destino = nomes.find((nome) => label.includes(nome));
    if (destino) {
      link.href = paginas[destino];
    }
  });

  // "Voltar ao início" da área logada leva ao início do cliente logado.
  document.querySelectorAll('.home-button, .back-button, .footer-button:not(.logout)').forEach((el) => {
    if (el.tagName === 'A') el.href = 'inicio-logado.html';
    else el.addEventListener('click', () => { window.location.href = 'inicio-logado.html'; });
  });

  // Leva à tela de confirmação de saída (simulação: não há sessão real a encerrar).
  document.querySelectorAll('.logout, .logout-button').forEach((el) => {
    if (el.tagName === 'A') el.href = 'sair-da-conta.html';
    else el.addEventListener('click', () => { window.location.href = 'sair-da-conta.html'; });
  });

  // Botões que levam a outra tela: <button data-href="pagina.html">.
  document.querySelectorAll('button[data-href]').forEach((botao) => {
    botao.addEventListener('click', () => { window.location.href = botao.dataset.href; });
  });

  // Agendar sempre começa pelo fluxo de escolha de serviço.
  document.querySelectorAll('.new-appointment, .schedule-button').forEach((botao) => {
    botao.addEventListener('click', () => { window.location.href = 'escolha-serviço.html'; });
  });

  // Login e cadastro simulados: sem autenticação real, apenas abre o início do cliente logado.
  document.querySelectorAll('form.login-form, form.register-form').forEach((formulario) => {
    formulario.addEventListener('submit', (event) => {
      event.preventDefault();
      if (formulario.reportValidity()) window.location.href = 'inicio-logado.html';
    });
  });

  const notificar = (mensagem) => window.alert(mensagem);
  const botoes = (seletor, mensagem) => document.querySelectorAll(seletor).forEach((botao) => {
    if (botao.dataset.href) return;
    botao.addEventListener('click', (event) => { event.preventDefault(); notificar(mensagem); });
  });

  botoes('.save-button, .btn-primary', 'Preferências registradas nesta demonstração.');
  botoes('.secondary-button', 'A solicitação de dados estará disponível quando o serviço de conta for implementado.');
  botoes('.danger-zone button', 'A exclusão de conta requer confirmação e integração com o serviço de conta.');
  botoes('.details-button, .card-button, .details-link', 'Os detalhes serão exibidos quando houver dados conectados à conta.');
  botoes('.reschedule-button, .cancel-button', 'Esta ação estará disponível quando o agendamento estiver conectado ao sistema.');
  botoes('.shop-button', 'A loja ainda não está conectada.');
  botoes('.resgatar-button', 'O resgate de recompensas estará disponível quando a pontuação estiver conectada ao sistema.');

  const busca = document.querySelector('.search-button');
  if (busca) busca.addEventListener('click', () => {
    const campo = document.querySelector('.search-bar input');
    const resultado = document.querySelector('.no-results');
    if (resultado) resultado.textContent = campo && campo.value.trim()
      ? 'Consulta indisponível: os pedidos ainda não estão conectados ao sistema.'
      : 'Digite o número do pedido para consultar.';
  });

  document.querySelectorAll('.quantity').forEach((grupo) => {
    const botoesQuantidade = grupo.querySelectorAll('button');
    const valor = grupo.querySelector('span');
    if (!valor || botoesQuantidade.length < 2) return;
    botoesQuantidade.forEach((botao, indice) => botao.addEventListener('click', () => {
      const atual = Number.parseInt(valor.textContent, 10) || 1;
      valor.textContent = String(Math.max(1, atual + (indice === 0 ? -1 : 1)));
    }));
  });

  const copiar = document.querySelector('.copy-button');
  if (copiar) copiar.addEventListener('click', async () => {
    const codigo = document.querySelector('.code-box')?.innerText.trim();
    if (!codigo) return;
    try {
      await navigator.clipboard.writeText(codigo);
      copiar.textContent = 'Código demonstrativo copiado';
    } catch {
      notificar('Não foi possível acessar a área de transferência neste navegador.');
    }
  });
})();
