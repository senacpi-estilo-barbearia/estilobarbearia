<header class="conta-topo">
            <a class="marca" href="agendamentos.php" aria-label="Estilo Barbearia — painel administrativo">
                <span class="marca-emblema"><span class="icone i-admin-tesoura" style="--tamanho:20px" aria-hidden="true"></span></span>
                <span class="marca-nome">ESTILO<br>BARBEARIA</span>
            </a>
            <button class="botao-menu" type="button" aria-controls="menu-admin" aria-expanded="false">
                <span></span><span class="sr-only">Abrir menu</span>
            </button>
        </header>

        <aside class="conta-barra" id="menu-admin">
            <a class="marca" href="agendamentos.php" aria-label="Estilo Barbearia — painel administrativo">
                <span class="marca-emblema"><span class="icone i-admin-tesoura" style="--tamanho:20px" aria-hidden="true"></span></span>
                <span class="marca-nome">ESTILO<br>BARBEARIA</span>
            </a>
            <p class="admin-secao">PAINEL ADMINISTRATIVO</p>
            <nav class="conta-nav" aria-label="Navegação administrativa">
                <a href="agendamentos.php"<?= ($menuAdminAtivo ?? null) === 'agendamentos' ? ' aria-current="page"' : '' ?>><span class="icone i-admin-agendamentos" style="--tamanho:18px" aria-hidden="true"></span>Agendamentos</a>
                <a href="profissionais.php"<?= ($menuAdminAtivo ?? null) === 'profissionais' ? ' aria-current="page"' : '' ?>><span class="icone i-admin-profissionais" style="--tamanho:18px" aria-hidden="true"></span>Profissionais</a>
            </nav>
            <div class="espaco"></div>
            <div class="unidade">
                <strong>ESTILO BARBEARIA</strong>
                <span>Unidade principal</span>
                <span class="aberta">●&nbsp;&nbsp;Aberta até as 20h</span>
            </div>
            <div class="conta-barra-acoes">
                <a class="barra-botao" href="../index.php"><span class="icone i-voltar-18" style="--tamanho:18px" aria-hidden="true"></span>Ver site da barbearia</a>
                <a class="barra-botao barra-botao--ouro" href="login.php"><span class="icone i-sair-dourado" style="--tamanho:18px" aria-hidden="true"></span>Sair da conta</a>
            </div>
        </aside>
        <div class="conta-fundo" aria-hidden="true"></div>
