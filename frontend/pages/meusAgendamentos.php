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
      <p>Nenhum agendamento no momento.</p>
      <a class="btn-outline" href="escolha-serviço.php">Novo agendamento</a>
    </div>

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
              <td colspan="4" class="vazio">Nenhum atendimento realizado ainda.</td>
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
