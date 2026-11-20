<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Finalização de Agendamento</title>
  
  <!-- Fontes do Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;700&family=Kadwa:wght@700&display=swap" rel="stylesheet">

  <style>
    /* 1. Variáveis de Cores e Temas */
    :root {
      --bg-color: #000000;
      --card-bg: #161616;
      --brand-primary: #E9C664;
      --brand-primary-light: rgba(233, 198, 100, 0.10);
      --text-secondary: #999999;
      --text-white: #FFFFFF;
      --button-bg: #131313;
      --button-border: rgba(255, 255, 255, 0.39);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: var(--bg-color);
      color: var(--text-white);
      font-family: 'Instrument Sans', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 20px;
      position: relative;
    }

    /* Botão de Voltar (Topo Superior Esquerdo) */
    .back-arrow-btn {
      position: absolute;
      top: 40px;
      left: 40px;
      background: transparent;
      border: none;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 8px;
      border-radius: 50%;
      transition: background-color 0.2s ease;
    }

    .back-arrow-btn:hover {
      background-color: rgba(255, 255, 255, 0.1);
    }

    .back-arrow-btn svg {
      width: 32px;
      height: 32px;
      stroke: var(--text-white);
    }

    /* Container Principal */
    .page-container {
      width: 100%;
      max-width: 882px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 34px;
    }

    /* 2. Resumo da Seleção (Badges do Topo) */
    .selection-summary {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 16px;
      width: 100%;
    }

    .badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      flex-wrap: wrap;
      gap: 12px;
      padding: 14px 28px;
      background-color: var(--brand-primary-light);
      border-radius: 100px;
      border: 1px solid var(--brand-primary);
      font-size: 14px;
      text-align: center;
    }

    .badge-label {
      color: var(--text-secondary);
      font-weight: 400;
    }

    .badge-value {
      color: var(--brand-primary);
      font-family: 'Kadwa', serif;
      font-size: 18px;
      font-weight: 700;
    }

    .badge-details {
      color: var(--brand-primary);
      font-weight: 400;
    }

    /* 3. Card Principal de Sucesso */
    .success-card {
      width: 100%;
      background-color: var(--card-bg);
      border-radius: 20px;
      padding: 60px 24px;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      gap: 32px;
    }

    .success-title {
      text-align: center;
      color: var(--text-white);
      font-size: 32px;
      font-family: 'Kadwa', serif;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 4px;
      line-height: 1.3;
    }

    /* Ícone de Check */
    .check-icon {
      width: 48px;
      height: 48px;
      stroke: var(--text-white);
      stroke-width: 2.5;
    }

    /* Badge de Data/Hora */
    .date-badge {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      padding: 14px 24px;
      background-color: var(--brand-primary-light);
      border-radius: 100px;
      border: 1px solid var(--brand-primary);
      color: var(--brand-primary);
      font-family: 'Kadwa', serif;
      font-size: 16px;
      font-weight: 700;
      text-align: center;
    }

    .date-badge .icon-clock {
      width: 18px;
      height: 18px;
      stroke: var(--brand-primary);
      flex-shrink: 0;
    }

    /* Botão de Ação */
    .btn-primary {
      background-color: var(--button-bg);
      color: var(--brand-primary);
      font-family: 'Instrument Sans', sans-serif;
      font-size: 15px;
      font-weight: 700;
      text-transform: uppercase;
      padding: 16px 36px;
      border-radius: 12px;
      border: 1px solid var(--button-border);
      cursor: pointer;
      transition: all 0.2s ease;
      text-decoration: none;
      display: inline-block;
      text-align: center;
    }

    .btn-primary:hover {
      background-color: #222222;
      border-color: var(--brand-primary);
      transform: translateY(-2px);
    }

    /* Responsividade para Telas Maiores */
    @media (min-width: 768px) {
      .success-title {
        font-size: 44px;
      }

      .badge {
        font-size: 15px;
      }
    }
  </style>
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>
<body>

  <!-- Botão Voltar (Seta) -->
  <a class="back-arrow-btn" href="escolha-horario.php" aria-label="Voltar">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
      <line x1="19" y1="12" x2="5" y2="12"></line>
      <polyline points="12 19 5 12 12 5"></polyline>
    </svg>
  </a>

  <div class="page-container">
    
    <!-- Resumo dos Serviços -->
    <div class="selection-summary">
      <div class="badge">
        <span class="badge-label">Serviço selecionado</span>
        <span class="badge-value">Corte Simples</span>
        <span class="badge-details">R$ 35,00 • 30 minutos</span>
      </div>

      <div class="badge">
        <span class="badge-label">Profissional selecionado</span>
        <span class="badge-value">Lucas 'Razor' Silva</span>
      </div>
    </div>

    <!-- Card de Confirmação -->
    <div class="success-card">
      <h1 class="success-title">Agendamento<br>concluído</h1>

      <!-- Ícone de Confirmação (Check) -->
      <svg class="check-icon" viewBox="0 0 24 24" fill="none" stroke-linecap="round" stroke-linejoin="round">
        <polyline points="20 6 9 17 4 12"></polyline>
      </svg>

      <!-- Data e Hora -->
      <div class="date-badge">
        <svg class="icon-clock" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <circle cx="12" cy="12" r="10"></circle>
          <polyline points="12 6 12 12 16 14"></polyline>
        </svg>
        <span>Sexta-feira, 28 de Agosto às 14:30</span>
      </div>

      <!-- Botão para Voltar -->
      <a class="btn-primary" href="index.php" data-href-cliente="inicio-logado.php">
        Voltar à página inicial
      </a>
    </div>

  </div>

</body>
</html>