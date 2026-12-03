<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Pontuação - Estilo Barbearia</title>
  
  <!-- Fontes do Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:ital,wght@0,400..700;1,400..700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">

  <style>
    /* Variáveis e Reset */
    :root {
      --bg-main: #0A0A0A;
      --bg-header: #0A0A0A;
      --bg-section: #121212;
      --bg-card: #161616;
      --bg-card-highlight: #1D1C19;
      --brand-primary: #E9C664;
      --brand-primary-light: rgba(233, 198, 100, 0.05);
      --brand-border: rgba(233, 198, 100, 0.27);
      --text-white: #FFFFFF;
      --text-muted: #999999;
      --border-subtle: rgba(255, 255, 255, 0.08);
    }

    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      background-color: var(--bg-main);
      color: var(--text-white);
      font-family: 'Instrument Sans', sans-serif;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
    }

    /* Cabeçalho / Navbar */
    .header {
      width: 100%;
      height: 84px;
      padding: 20px 80px;
      background-color: var(--bg-header);
      border-bottom: 1px solid var(--border-subtle);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .brand-logo {
      display: flex;
      align-items: center;
      gap: 12px;
    }

    .brand-icon {
      width: 40px;
      height: 40px;
      background-color: var(--brand-primary);
      border-radius: 8px;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .brand-name {
      font-family: 'Kadwa', serif;
      font-size: 22px;
      font-weight: 700;
      color: var(--text-white);
    }

    .nav-menu {
      display: flex;
      align-items: center;
      gap: 30px;
      list-style: none;
    }

    .nav-item {
      position: relative;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .nav-link {
      color: var(--text-muted);
      text-decoration: none;
      font-size: 15px;
      font-weight: 400;
      transition: color 0.2s ease;
    }

    .nav-link.active {
      color: var(--brand-primary);
      font-weight: 700;
    }

    .nav-underline {
      width: 100%;
      height: 2px;
      background-color: #D7B75C;
      position: absolute;
      top: 32px;
      left: 0;
    }

    .user-area {
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .points-badge {
      padding: 6px 12px;
      background-color: var(--brand-primary);
      border-radius: 8px;
      display: flex;
      align-items: center;
      gap: 6px;
      color: var(--bg-main);
      font-size: 13px;
      font-weight: 700;
    }

    .user-info {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 2px;
    }

    .user-name {
      font-size: 14px;
      font-weight: 700;
    }

    .user-role {
      font-size: 12px;
      font-weight: 600;
      color: var(--brand-primary);
    }

    .user-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      border: 2px solid var(--brand-primary);
      object-fit: cover;
    }

    /* Seção Hero de Pontuação */
    .hero-section {
      width: 100%;
      padding: 48px 80px 40px 80px;
      background-color: var(--bg-section);
      display: flex;
      flex-direction: column;
      gap: 32px;
    }

    .breadcrumb {
      font-size: 13px;
      color: var(--text-muted);
    }

    .breadcrumb span.current {
      color: var(--text-white);
    }

    .hero-content {
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 64px;
    }

    .hero-text {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 16px;
    }

    .hero-tag {
      font-size: 12px;
      font-weight: 700;
      color: var(--brand-primary);
    }

    .hero-title {
      font-family: 'Kadwa', serif;
      font-size: 46px;
      font-weight: 700;
      line-height: 1.25;
    }

    .hero-description {
      font-size: 17px;
      color: var(--text-muted);
      line-height: 1.6;
    }

    .hero-notice {
      display: flex;
      align-items: center;
      gap: 10px;
      color: var(--brand-primary);
      font-size: 14px;
      font-weight: 600;
    }

    .hero-banner {
      width: 432px;
      height: 230px;
      position: relative;
      border-radius: 16px;
      overflow: hidden;
      flex-shrink: 0;
    }

    .hero-banner img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .banner-badge {
      position: absolute;
      left: 18px;
      bottom: 18px;
      padding: 8px 12px;
      background: rgba(10, 10, 10, 0.87);
      border-radius: 6px;
      color: var(--brand-primary);
      font-size: 11px;
      font-weight: 700;
    }

    /* Cards de Período (Semana, Mês, Ano) */
    .periods-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      width: 100%;
    }

    .period-card {
      padding: 24px;
      background-color: var(--bg-card);
      border-radius: 16px;
      border: 1px solid var(--border-subtle);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .period-card.highlight {
      background-color: var(--bg-card-highlight);
      border-color: var(--brand-primary);
    }

    .period-info {
      display: flex;
      flex-direction: column;
      gap: 8px;
    }

    .period-title-group {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .period-title {
      font-family: 'Kadwa', serif;
      font-size: 20px;
      font-weight: 700;
    }

    .period-card.highlight .period-title {
      color: var(--brand-primary);
    }

    .period-tag {
      font-size: 10px;
      font-weight: 700;
      color: var(--brand-primary);
    }

    .period-date {
      font-size: 13px;
      color: var(--text-muted);
    }

    .period-stats {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 5px;
    }

    .period-position {
      font-size: 20px;
      font-weight: 700;
    }

    .period-card.highlight .period-position {
      color: var(--text-white);
    }

    .period-points {
      font-size: 13px;
      color: var(--text-muted);
    }

    /* Seção de Conteúdo / Pódio e Tabela */
    .content-section {
      width: 100%;
      padding: 56px 80px 64px 80px;
      display: flex;
      flex-direction: column;
      gap: 32px;
    }

    .section-header {
      display: flex;
      justify-content: space-between;
      align-items: flex-end;
      width: 100%;
    }

    .section-titles {
      display: flex;
      flex-direction: column;
      gap: 8px;
      max-width: 950px;
    }

    .section-subtitle {
      font-size: 12px;
      font-weight: 700;
      color: var(--brand-primary);
    }

    .section-title {
      font-family: 'Kadwa', serif;
      font-size: 34px;
      font-weight: 700;
      line-height: 1.25;
    }

    .section-meta {
      display: flex;
      flex-direction: column;
      align-items: flex-end;
      gap: 6px;
    }

    .illustrative-badge {
      padding: 5px 10px;
      background-color: var(--brand-primary-light);
      border-radius: 5px;
      border: 1px solid var(--brand-border);
      color: var(--brand-primary);
      font-size: 11px;
      font-weight: 700;
    }

    .meta-date {
      font-size: 12px;
      color: var(--text-muted);
    }

    /* Pódio (Top 3) */
    .podium-grid {
      display: flex;
      align-items: flex-end;
      gap: 24px;
      width: 100%;
    }

    .podium-card {
      flex: 1;
      padding: 28px;
      background-color: var(--bg-card);
      border-radius: 16px;
      border: 1px solid var(--border-subtle);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 14px;
      height: 318px;
    }

    .podium-card.first {
      background-color: var(--bg-card-highlight);
      border-color: var(--brand-border);
      height: 354px;
    }

    .podium-header-card {
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .podium-place {
      font-family: 'Kadwa', serif;
      font-size: 24px;
      font-weight: 700;
      color: var(--text-muted);
    }

    .podium-card.first .podium-place {
      color: var(--brand-primary);
    }

    .podium-avatar {
      width: 60px;
      height: 60px;
      background-color: var(--bg-main);
      border-radius: 999px;
      border: 1px solid var(--brand-border);
      display: flex;
      align-items: center;
      justify-content: center;
      font-family: 'Kadwa', serif;
      font-size: 21px;
      color: var(--brand-primary);
    }

    .podium-card.first .podium-avatar {
      width: 72px;
      height: 72px;
      font-size: 25px;
      border-color: var(--brand-primary);
    }

    .podium-name {
      font-family: 'Kadwa', serif;
      font-size: 21px;
      font-weight: 700;
      text-align: center;
    }

    .podium-score-group {
      display: flex;
      align-items: baseline;
      gap: 10px;
    }

    .podium-score {
      font-size: 26px;
      font-weight: 700;
    }

    .podium-card.first .podium-score {
      color: var(--brand-primary);
    }

    .podium-cuts {
      font-size: 13px;
      color: var(--text-muted);
    }

    .podium-reward {
      font-size: 12px;
      color: var(--brand-primary);
      text-align: center;
    }

    /* Tabela do 4º ao 10º Lugar */
    .ranking-table-container {
      width: 100%;
      background-color: var(--bg-card);
      border-radius: 16px;
      border: 1px solid var(--border-subtle);
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    .table-header-title {
      padding: 24px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .table-title {
      font-family: 'Kadwa', serif;
      font-size: 22px;
      font-weight: 700;
    }

    .table-subtitle {
      font-size: 12px;
      color: var(--text-muted);
    }

    .table-col-headers {
      padding: 14px 24px;
      background-color: var(--bg-section);
      display: flex;
      align-items: center;
      gap: 16px;
      font-size: 11px;
      color: var(--text-muted);
    }

    .col-pos { width: 64px; }
    .col-client { flex: 1; }
    .col-cuts { width: 100px; text-align: center; }
    .col-points { width: 110px; text-align: right; }

    .table-row {
      height: 66px;
      padding: 0 24px;
      background-color: var(--bg-card);
      border-bottom: 1px solid var(--border-subtle);
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .table-row.user-highlight {
      background-color: var(--brand-primary-light);
      border-left: 2px solid var(--brand-border);
      border-top: 1px solid var(--brand-border);
      border-bottom: 1px solid var(--brand-border);
    }

    .row-pos {
      font-family: 'Kadwa', serif;
      font-size: 20px;
      font-weight: 700;
      color: var(--text-muted);
    }

    .table-row.user-highlight .row-pos {
      color: var(--brand-primary);
    }

    .client-info {
      display: flex;
      align-items: center;
      gap: 12px;
      flex: 1;
    }

    .client-avatar-small {
      width: 34px;
      height: 34px;
      background-color: #242424;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 11px;
      color: var(--text-muted);
    }

    .client-avatar-small img {
      width: 100%;
      height: 100%;
      border-radius: 50%;
      object-fit: cover;
    }

    .client-name {
      font-size: 15px;
      font-weight: 500;
    }

    .table-row.user-highlight .client-name {
      font-weight: 700;
    }

    .you-badge {
      padding: 5px 10px;
      background-color: var(--brand-primary-light);
      border-radius: 5px;
      border: 1px solid var(--brand-border);
      color: var(--brand-primary);
      font-size: 11px;
      font-weight: 700;
    }

    .row-cuts {
      width: 100px;
      text-align: center;
      color: var(--text-muted);
      font-size: 14px;
    }

    .row-points {
      width: 110px;
      text-align: right;
      font-size: 15px;
      font-weight: 700;
    }

    .table-row.user-highlight .row-points {
      color: var(--brand-primary);
    }

    .table-footer-note {
      padding: 18px 24px;
      font-size: 12px;
      color: var(--text-muted);
    }

    /* Responsividade Básica */
    @media (max-width: 1024px) {
      .header, .hero-section, .content-section {
        padding-left: 24px;
        padding-right: 24px;
      }
      .hero-content, .periods-grid, .podium-grid {
        flex-direction: column;
        display: flex;
      }
      .hero-banner {
        width: 100%;
      }
    }

    @media (max-width: 768px) {
      .header {
        height: auto;
        flex-direction: column;
        align-items: stretch;
        gap: 16px;
        padding: 18px 20px;
      }

      .brand-logo,
      .user-area {
        justify-content: center;
      }

      .nav-menu {
        flex-wrap: wrap;
        justify-content: center;
        gap: 12px 16px;
      }

      .nav-item {
        gap: 4px;
      }

      .nav-underline {
        top: 26px;
      }

      .hero-section,
      .content-section {
        padding-left: 20px;
        padding-right: 20px;
      }

      .hero-content {
        gap: 24px;
      }

      .hero-title {
        font-size: clamp(32px, 8vw, 42px);
      }

      .hero-banner {
        height: min(230px, 55vw);
        min-height: 160px;
      }

      .periods-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
      }

      .period-card {
        gap: 16px;
      }

      .section-header {
        align-items: flex-start;
        flex-direction: column;
        gap: 12px;
      }

      .podium-grid {
        display: grid;
        grid-template-columns: minmax(0, 1fr);
        align-items: stretch;
      }

      .podium-card {
        height: auto;
        min-height: 220px;
      }

      .ranking-table-container {
        overflow-x: auto;
      }

      .table-header-title,
      .table-col-headers,
      .table-row,
      .table-footer-note {
        min-width: 600px;
      }
    }

    @media (max-width: 480px) {
      .header {
        padding: 16px;
      }

      .brand-name {
        font-size: 18px;
      }

      .nav-menu {
        justify-content: flex-start;
        gap: 10px 14px;
      }

      .hero-section,
      .content-section {
        padding-left: 16px;
        padding-right: 16px;
      }

      .hero-banner {
        height: 180px;
      }

      .period-card {
        padding: 18px;
      }

      .section-title {
        font-size: 28px;
      }

      .table-header-title,
      .table-col-headers,
      .table-row,
      .table-footer-note {
        min-width: 560px;
      }
    }
  </style>
    <link rel="stylesheet" href="../css/navegacao.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>
<body>

  <!-- Cabeçalho -->
  <script>EstiloNavegacao.topo()</script>

  <!-- Seção Hero -->
  <section class="hero-section">
    <div class="breadcrumb">
      <span>Início &nbsp;/&nbsp; </span><span class="current">Pontuação</span>
    </div>

    <div class="hero-content">
      <div class="hero-text">
        <div class="hero-tag">FIDELIDADE QUE GANHA DESTAQUE</div>
        <h1 class="hero-title">Seu estilo merece estar no topo.</h1>
        <p class="hero-description">Cada corte conta. Acumule pontos na Estilo Barbearia, acompanhe sua colocação e dispute um lugar entre os melhores da semana, do mês e do ano.</p>
        <div class="hero-notice">
          <span>Os 3 primeiros de cada período ganham desconto.</span>
        </div>
      </div>

      <div class="hero-banner">
        <img src="https://placehold.co/432x230" alt="Banner Fidelidade" />
        <div class="banner-badge">SEU CORTE. SUA CONQUISTA.</div>
      </div>
    </div>

    <!-- Cards de Período -->
    <div class="periods-grid">
      <!-- Semana -->
      <div class="period-card">
        <div class="period-info">
          <div class="period-title-group">
            <div class="period-title">Semana</div>
          </div>
          <div class="period-date">14 a 20 set. 2026</div>
        </div>
        <div class="period-stats">
          <div class="period-position">8º lugar</div>
          <div class="period-points">55 pts • você</div>
        </div>
      </div>

      <!-- Mês (Destaque) -->
      <div class="period-card highlight">
        <div class="period-info">
          <div class="period-title-group">
            <div class="period-title" style="color: #E9C664;">Mês</div>
            <div class="period-tag">EM DESTAQUE</div>
          </div>
          <div class="period-date">Setembro de 2026</div>
        </div>
        <div class="period-stats">
          <div class="period-position" style="color: #FFFFFF;">5º lugar</div>
          <div class="period-points">100 pts • você</div>
        </div>
      </div>

      <!-- Ano -->
      <div class="period-card">
        <div class="period-info">
          <div class="period-title-group">
            <div class="period-title">Ano</div>
          </div>
          <div class="period-date">Janeiro a dezembro de 2026</div>
        </div>
        <div class="period-stats">
          <div class="period-position">12º lugar</div>
          <div class="period-points">890 pts • você</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Seção de Classificação e Pódio -->
  <section class="content-section">
    <div class="section-header">
      <div class="section-titles">
        <div class="section-subtitle">SETEMBRO DE 2026</div>
        <h2 class="section-title">Os nomes que fazem o mês.</h2>
      </div>
      <div class="section-meta">
        <div class="illustrative-badge">CLASSIFICAÇÃO ILUSTRATIVA</div>
        <div class="meta-date">Prévia em 18/09/2026 • 10 participantes</div>
      </div>
    </div>

    <!-- Pódio -->
    <div class="podium-grid">
      <!-- 2º Lugar -->
      <div class="podium-card">
        <div class="podium-header-card">
          <div class="podium-place">2º LUGAR</div>
        </div>
        <div class="podium-avatar">FO</div>
        <div class="podium-name">Felipe Oliveira</div>
        <div class="podium-score-group">
          <span class="podium-score" style="color: #FFFFFF;">175</span>
          <span style="font-size: 13px; font-weight: 700;">pts</span>
          <span class="podium-cuts">• 4 cortes no mês</span>
        </div>
        <div class="podium-reward">Desconto no próximo corte ou produto</div>
      </div>

      <!-- 1º Lugar -->
      <div class="podium-card first">
        <div class="podium-header-card">
          <div class="podium-place" style="color: #E9C664;">1º LUGAR</div>
        </div>
        <div class="podium-avatar">RA</div>
        <div class="podium-name">Ricardo Almeida</div>
        <div class="podium-score-group">
          <span class="podium-score">210</span>
          <span style="font-size: 13px; font-weight: 700; color: #E9C664;">pts</span>
          <span class="podium-cuts">• 5 cortes no mês</span>
        </div>
        <div class="podium-reward">Desconto no próximo corte ou produto</div>
      </div>

      <!-- 3º Lugar -->
      <div class="podium-card">
        <div class="podium-header-card">
          <div class="podium-place">3º LUGAR</div>
        </div>
        <div class="podium-avatar">MS</div>
        <div class="podium-name">Marcos Souza</div>
        <div class="podium-score-group">
          <span class="podium-score" style="color: #FFFFFF;">140</span>
          <span style="font-size: 13px; font-weight: 700;">pts</span>
          <span class="podium-cuts">• 3 cortes no mês</span>
        </div>
        <div class="podium-reward">Desconto no próximo corte ou produto</div>
      </div>
    </div>

    <!-- Tabela 4º ao 10º -->
    <div class="ranking-table-container">
      <div class="table-header-title">
        <h3 class="table-title">Na disputa pelo pódio</h3>
        <span class="table-subtitle">4º ao 10º lugar</span>
      </div>

      <div class="table-col-headers">
        <div class="col-pos">POSIÇÃO</div>
        <div class="col-client">CLIENTE</div>
        <div class="col-cuts">CORTES NO MÊS</div>
        <div class="col-points">PONTOS</div>
      </div>

      <!-- 4º -->
      <div class="table-row">
        <div class="row-pos">4º</div>
        <div class="client-info">
          <div class="client-avatar-small">LF</div>
          <div class="client-name">Lucas Ferreira</div>
        </div>
        <div class="row-cuts">3</div>
        <div class="row-points">115 pts</div>
      </div>

      <!-- 5º (Você) -->
      <div class="table-row user-highlight">
        <div class="row-pos" style="color: #E9C664;">5º</div>
        <div class="client-info">
          <div class="client-avatar-small"><img src="../assets/images/logado/avatar-cliente.png" alt="Rafael Martins"></div>
          <div class="client-name">Rafael Martins</div>
          <div class="you-badge">VOCÊ</div>
        </div>
        <div class="row-cuts">2</div>
        <div class="row-points">100 pts</div>
      </div>

      <!-- 6º -->
      <div class="table-row">
        <div class="row-pos">6º</div>
        <div class="client-info">
          <div class="client-avatar-small">RC</div>
          <div class="client-name">Rafael Costa</div>
        </div>
        <div class="row-cuts">2</div>
        <div class="row-points">90 pts</div>
      </div>

      <!-- 7º -->
      <div class="table-row">
        <div class="row-pos">7º</div>
        <div class="client-info">
          <div class="client-avatar-small">BS</div>
          <div class="client-name">Bruno Santos</div>
        </div>
        <div class="row-cuts">2</div>
        <div class="row-points">85 pts</div>
      </div>

      <!-- 8º -->
      <div class="table-row">
        <div class="row-pos">8º</div>
        <div class="client-info">
          <div class="client-avatar-small">DM</div>
          <div class="client-name">Diego Martins</div>
        </div>
        <div class="row-cuts">2</div>
        <div class="row-points">80 pts</div>
      </div>

      <!-- 9º -->
      <div class="table-row">
        <div class="row-pos">9º</div>
        <div class="client-info">
          <div class="client-avatar-small">AL</div>
          <div class="client-name">André Lima</div>
        </div>
        <div class="row-cuts">2</div>
        <div class="row-points">75 pts</div>
      </div>

      <!-- 10º -->
      <div class="table-row" style="border-bottom: none;">
        <div class="row-pos">10º</div>
        <div class="client-info">
          <div class="client-avatar-small">GR</div>
          <div class="client-name">Gustavo Rocha</div>
        </div>
        <div class="row-cuts">2</div>
        <div class="row-points">70 pts</div>
      </div>

      <div class="table-footer-note">
        Pontuação obtida com os cortes realizados neste período.
      </div>
    </div>
  </section>

</body>
</html>