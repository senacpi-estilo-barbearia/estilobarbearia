<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
    <script src="../js/navegacao.js"></script>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Meus Agendamentos | Estilo Barbearia</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600;700&family=Kadwa:wght@400;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../css/meusAgendamentos.css">
    <link rel="stylesheet" href="../css/navegacao.css">
    <link rel="stylesheet" href="../css/animacoes.css">
    <script src="https://cdn.jsdelivr.net/npm/motion@12.23.24/dist/motion.js" integrity="sha384-nBgsjHMooWkZSws+BwZCIUfFVZTogsEqtZPFOlTYB/0EAQ2VEKdgw1WsP9A90HER" crossorigin="anonymous" defer></script>
    <script src="../js/animacoes.js"></script>
</head>

<body>

<div class="dashboard">

  <script>EstiloNavegacao.menuConta('agendamentos')</script>

  <main class="main-content">

    <header class="topbar">
      <span class="breadcrumb">[ SUA CONTA ]</span>
      <div class="user">
        <div class="avatar-small" aria-hidden="true">R</div>
        <span>Rafael</span>
      </div>
    </header>

    <section class="page-heading">
      <h1>Meus agendamentos</h1>
      <p>Seu próximo encontro com o estilo e os atendimentos que já fizeram parte da sua rotina.</p>
    </section>

    <div class="summary">
      <p>1 próximo agendamento · 3 no histórico</p>
      <a class="btn-outline" href="escolha-serviço.php">Novo agendamento</a>
    </div>

    <section class="panel next-appointment" aria-labelledby="proximo-titulo">
      <div class="appointment-card">
        <div class="date-box" aria-hidden="true">
          <span class="month">AGO</span>
          <span class="day">28</span>
          <span class="weekday">SEXTA-FEIRA</span>
        </div>

        <div class="appointment-details">
          <span class="label">PRÓXIMO AGENDAMENTO</span>
          <h2 id="proximo-titulo">Sex, 28 Ago · 14:30</h2>
          <p>Corte + Barba · Lucas “Razor”</p>
        </div>

        <img class="barber-photo" src="../assets/images/profissionais/lucas-rotina.jpg" alt="Lucas “Razor”, profissional do atendimento" width="106" height="116">
      </div>

      <div class="panel-divider"></div>

      <div class="appointment-actions">
        <button class="btn-gold details-button" type="button">Ver detalhes</button>
        <button class="btn-secondary reschedule-button" type="button">
          <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
          Reagendar
        </button>
        <button class="btn-secondary cancel-button" type="button">Cancelar</button>
      </div>
    </section>

    <section class="panel history" aria-labelledby="historico-titulo">
      <h2 id="historico-titulo">Histórico de atendimentos</h2>

      <div class="table-scroll">
        <table class="history-table">
          <thead>
            <tr>
              <th scope="col">DATA</th>
              <th scope="col">SERVIÇO</th>
              <th scope="col">PROFISSIONAL</th>
              <th scope="col">CONSULTA</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td class="date">30 JUL</td>
              <td>Degradê baixo</td>
              <td class="muted">Felipe</td>
              <td><a href="#" class="details-link">Ver detalhes →<span class="sr-only"> do atendimento de 30 de julho</span></a></td>
            </tr>
            <tr>
              <td class="date">02 JUL</td>
              <td>Corte + Barba</td>
              <td class="muted">Lucas</td>
              <td><a href="#" class="details-link">Ver detalhes →<span class="sr-only"> do atendimento de 2 de julho</span></a></td>
            </tr>
            <tr>
              <td class="date">08 JUN</td>
              <td>Corte simples</td>
              <td class="muted">Rodrigo</td>
              <td><a href="#" class="details-link">Ver detalhes →<span class="sr-only"> do atendimento de 8 de junho</span></a></td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

  </main>
</div>

  <script src="../js/main.js" defer></script>
</body>
</html>
