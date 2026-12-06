/** Comportamentos compartilhados das páginas do cliente. */
(() => {
  'use strict';

  // Menu lateral, "Voltar ao início" e "Sair da conta" ficam em js/navegacao.js.

  // Botões que levam a outra tela: <button data-href="pagina.html">.
  document.querySelectorAll('button[data-href]').forEach((botao) => {
    botao.addEventListener('click', () => { window.location.href = botao.dataset.href; });
  });

  // Formulários que pedem confirmação antes de enviar: <form data-confirmar="mensagem">.
  document.querySelectorAll('form[data-confirmar]').forEach((formulario) => {
    formulario.addEventListener('submit', (event) => {
      if (!window.confirm(formulario.dataset.confirmar)) event.preventDefault();
    });
  });

  // Agendar sempre começa pelo fluxo de escolha de serviço.
  document.querySelectorAll('.new-appointment, .schedule-button').forEach((botao) => {
    botao.addEventListener('click', () => { window.location.href = 'escolha-serviço.php'; });
  });

  // Formulários de login e cadastro demonstrativos (sem atributo action): marcam o cliente de
  // demonstração (js/navegacao.js). Os formulários com action são enviados ao servidor.
  document.querySelectorAll('form.login-form:not([action]), form.register-form:not([action])').forEach((formulario) => {
    formulario.addEventListener('submit', (event) => {
      event.preventDefault();
      if (!formulario.reportValidity()) return;
      if (window.SessaoDemo) window.SessaoDemo.entrar();
      else window.location.href = 'meuPerfil.php';
    });
  });

  const notificar = (mensagem) => window.alert(mensagem);
  const botoes = (seletor, mensagem) => document.querySelectorAll(seletor).forEach((botao) => {
    // Botões de formulários enviados ao servidor (com action) não são de demonstração.
    if (botao.dataset.href || botao.closest('form[action]')) return;
    botao.addEventListener('click', (event) => { event.preventDefault(); notificar(mensagem); });
  });

  botoes('.save-button, .btn-primary', 'Preferências registradas nesta demonstração.');
  botoes('.secondary-button', 'A solicitação de dados estará disponível quando o serviço de conta for implementado.');
  botoes('.danger-zone button', 'A exclusão de conta requer confirmação e integração com o serviço de conta.');
  botoes('.details-button, .card-button, .details-link', 'Os detalhes serão exibidos quando houver dados conectados à conta.');
  botoes('.reschedule-button, .cancel-button', 'Esta ação estará disponível quando o agendamento estiver conectado ao sistema.');
})();
