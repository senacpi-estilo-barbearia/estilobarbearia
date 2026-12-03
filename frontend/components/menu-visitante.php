<header class="conta-topo">
            <a class="marca" href="index.php" aria-label="Estilo Barbearia — início">
                <span class="marca-emblema"><span class="icone i-tesoura" style="--tamanho:20px" aria-hidden="true"></span></span>
                <span class="marca-nome">ESTILO<br>BARBEARIA</span>
            </a>
            <button class="botao-menu" type="button" aria-controls="menu-conta" aria-expanded="false">
                <span></span><span class="sr-only">Abrir menu</span>
            </button>
        </header>

        <aside class="conta-barra" id="menu-conta">
            <a class="marca" href="index.php" aria-label="Estilo Barbearia — início">
                <span class="marca-emblema"><span class="icone i-tesoura" style="--tamanho:20px" aria-hidden="true"></span></span>
                <span class="marca-nome">ESTILO<br>BARBEARIA</span>
            </a>
            <nav class="conta-nav" aria-label="Navegação da conta">
                <a href="visitante-minha-rotina.php"<?= ($menuVisitanteAtivo ?? null) === 'minha-rotina' ? ' aria-current="page"' : '' ?>><span class="icone i-rotina" aria-hidden="true"></span>Minha rotina</a>
                <a href="visitante-meu-perfil.php"<?= ($menuVisitanteAtivo ?? null) === 'meu-perfil' ? ' aria-current="page"' : '' ?>><span class="icone i-perfil" aria-hidden="true"></span>Meu perfil</a>
                <a href="visitante-meus-agendamentos.php"<?= ($menuVisitanteAtivo ?? null) === 'meus-agendamentos' ? ' aria-current="page"' : '' ?>><span class="icone i-agendamentos" aria-hidden="true"></span>Meus agendamentos</a>
                <a href="visitante-enderecos.php"<?= ($menuVisitanteAtivo ?? null) === 'enderecos' ? ' aria-current="page"' : '' ?>><span class="icone i-enderecos" aria-hidden="true"></span>Endereços</a>
                <a href="index.php#planos"><span class="icone i-planos" aria-hidden="true"></span>Conhecer planos</a>
                <a href="visitante-seguranca.php"<?= ($menuVisitanteAtivo ?? null) === 'seguranca' ? ' aria-current="page"' : '' ?>><span class="icone i-seguranca" aria-hidden="true"></span>Segurança</a>
                <a href="visitante-notificacoes.php"<?= ($menuVisitanteAtivo ?? null) === 'notificacoes' ? ' aria-current="page"' : '' ?>><span class="icone i-notificacoes" aria-hidden="true"></span>Notificações</a>
                <a href="visitante-privacidade.php"<?= ($menuVisitanteAtivo ?? null) === 'privacidade' ? ' aria-current="page"' : '' ?>><span class="icone i-privacidade" aria-hidden="true"></span>Privacidade e conta</a>
            </nav>
            <div class="conta-barra-acoes">
                <a class="barra-botao barra-botao--voltar" href="index.php"><span class="icone i-voltar" style="--tamanho:20px" aria-hidden="true"></span>Voltar ao início</a>
                <a class="barra-botao barra-botao--ouro" href="login.php"><span class="icone i-entrar" style="--tamanho:14px" aria-hidden="true"></span><span>Entrar / Criar conta</span></a>
            </div>
        </aside>
        <div class="conta-fundo" aria-hidden="true"></div>
