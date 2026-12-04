/** Comportamentos compartilhados das páginas do cliente. */
(() => {
  'use strict';

  const paginas = {
    'minha rotina': 'rotine.php', 'meu perfil': 'meuPerfil.php',
    'meus agendamentos': 'meusAgendamentos.php', 'meus pedidos': 'meusPedidos.php',
    'segurança': 'seguranca.php', 'notificações': 'notificacao.php',
    'privacidade e conta': 'privacidadeConta.php',
    'endereços': 'enderecos.php', 'meu plano': 'meu-plano.php',
    'pontuação': 'pontuacao.php'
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

  document.querySelectorAll('.home-button, .back-button, .footer-button:not(.logout)').forEach((el) => {
    if (el.tagName === 'A') el.href = 'rotine.php';
    else el.addEventListener('click', () => { window.location.href = 'rotine.php'; });
  });

  document.querySelectorAll('.logout, .logout-button').forEach((el) => {
    if (el.tagName === 'A') {
      el.href = 'logout.php';
    } else {
      el.addEventListener('click', () => { window.location.href = 'logout.php'; });
    }
  });

  const notificar = (mensagem) => window.alert(mensagem);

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
