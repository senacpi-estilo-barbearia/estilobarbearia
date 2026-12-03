# 11 — Execução no XAMPP

> **Decisão da equipe (E-06, revisada em 18/11/2026):** o projeto é executado pelo Apache do XAMPP
> **diretamente do repositório** (`<pasta do repositório>`),
> em um VirtualHost exclusivo na porta 8081, com acesso **somente local** por `http://localhost:8081/`.
> A raiz pública é `frontend/pages/`; por Alias, ficam disponíveis somente `frontend/css/`,
> `frontend/js/` e `frontend/assets/`. Os componentes PHP são carregados internamente por
> `require`/`__DIR__`. A versão anterior da E-06, que previa o repositório em
> `C:\xampp\htdocs\estilobarbearia\`, foi substituída (`08-pendencias-e-decisoes.md`, seção 5).
>
> **Situação (19/11/2026):** a configuração foi **aplicada e testada por HTTP** (seção 7). O primeiro teste
> de bloqueio de PHP nas pastas de recursos foi **reprovado** (o código-fonte era entregue ao navegador);
> a falha foi **corrigida** no mesmo dia e o novo teste foi **aprovado** (seção 7.8). Com todos os critérios
> da seção 7.7 atendidos, a `Q-16` está **CONCLUÍDA**. O acesso continua exclusivamente local, por
> `http://localhost:8081/`.
>
> **Escopo da decisão:** a E-06 define o **ambiente de execução local** do Front-end. Ela **não define a
> arquitetura do Back-end**, nem como os arquivos dele serão expostos no futuro (`Q-01`), e **não
> autoriza** a conversão das páginas para `.php` nem a criação de componentes.
>
> Desde 19/11/2026 as páginas são `.php` (conversão concluída — `10-conversao-para-php.md`) e são abertas
> pelo Apache nesses endereços. A conclusão da `Q-16` e a conversão **não autorizam** a criação de
> componentes compartilhados, que depende de autorização própria.

## 1. Estrutura aprovada

```
<pasta do repositório>\   ← repositório (fora do htdocs)
├── frontend\
│   ├── pages\                 → http://localhost:8081/          (raiz pública)
│   │   ├── index.php          → http://localhost:8081/
│   │   ├── ... (demais páginas)
│   │   └── admin\             → http://localhost:8081/admin/
│   ├── css\                   → http://localhost:8081/css/      (Alias)
│   ├── js\                    → http://localhost:8081/js/       (Alias)
│   ├── assets\                → http://localhost:8081/assets/   (Alias)
│   ├── components\            sem endereço (incluídos por require/__DIR__)
│   ├── legacy\                sem endereço (placeholder antigo de login)
│   └── template_inicial.php   sem endereço
├── backend\                   sem endereço (responsabilidade do Back-end)
├── docs\                      sem endereço
├── .git\  .github\            sem endereço
└── README.md  .gitignore      sem endereço
```

O projeto não usa mais `C:\xampp\htdocs\`. A cópia do repositório que existia em
`C:\xampp\htdocs\estilobarbearia\` foi removida intencionalmente.

### 1.1 Arquivos públicos e arquivos internos

Na configuração aprovada, **somente o que estiver mapeado** (raiz pública e Alias) pode ser pedido pelo
navegador. O restante do repositório não tem endereço:

| Tipo | O que é | Acessível por HTTP? |
|---|---|---|
| **Públicos (Front-end)** | Páginas de `frontend/pages/` (incluindo `admin/`), `frontend/css/`, `frontend/js/` e `frontend/assets/` | Sim: o navegador precisa baixá-los |
| **Internos** | `frontend/components/`, `frontend/legacy/`, `frontend/template_inicial.php`, `backend/` (em especial `backend/config/`), `docs/`, `.git/`, `.github/`, `.gitignore`, `README.md` e arquivos de configuração ou credenciais | Não: são usados pelo servidor, pela equipe ou pelo Git, nunca diretamente pelo navegador |

Observações:

- Os componentes de apresentação previstos em E-07 ficam em `frontend/components/`, **sem endereço
  público**, e são incluídos pelas páginas por `require` com `__DIR__` (caminho físico).
- `frontend/template_inicial.php` fica fora da raiz pública e **não tem endereço HTTP**; foi mantido no
  local, sem alteração (`Q-13`).
- O placeholder antigo, que ficava em `frontend/pages/login.php` (dentro da raiz pública), foi movido em
  19/11/2026 para `frontend/legacy/login.php`, fora da raiz pública (`Q-13`; testado: 404). O endereço
  `/login.php` passou a ser a tela real de login do cliente.
- As páginas `.php` do Back-end podem precisar **usar** arquivos internos (por exemplo, a conexão com o
  banco), mas isso é feito pelo PHP no servidor, por inclusão de arquivo — não por um endereço público.
  Como o Back-end vai expor seus próprios pontos de entrada no futuro não é definido por esta
  configuração (`Q-01`).
- As páginas do painel (`frontend/pages/admin/`) são públicas no sentido de serem entregues pela web;
  o **controle de quem pode vê-las** é outra questão, de responsabilidade do Back-end (`S-03`).

### 1.2 Riscos que motivaram a decisão

Os riscos abaixo valiam para a estrutura anterior (repositório inteiro na pasta pública do Apache) e
continuam valendo para qualquer configuração que mapeie arquivos internos:

| Pasta ou arquivo | Risco se estiver acessível por HTTP |
|---|---|
| `.git/` | Permitir baixar o conteúdo do repositório, **inclusive o histórico**: uma credencial removida da versão atual continua no histórico (`S-01`) |
| `backend/config/` e outros arquivos de configuração | Hoje um `.php` é executado pelo Apache, e o navegador recebe só a saída. Mas se o PHP falhar, for desativado ou se houver cópias com outra extensão (ex.: `.bak`, `.txt`, `.old`), o **conteúdo do arquivo**, com credenciais, pode ser entregue como texto. Mensagens técnicas de erro também podem expor detalhes (`S-02`) |
| `backend/` (demais arquivos) | Scripts internos podem ser executados diretamente pelo endereço, fora do fluxo previsto pela aplicação |
| `frontend/components/` | Um componente executado sozinho entrega um trecho de HTML sem contexto e, com `display_errors` ligado, pode exibir avisos do PHP com o caminho físico do servidor |
| `docs/` | Revela a estrutura interna, as pendências e os avisos de segurança do projeto |
| Listagem de pastas | Se a listagem automática de diretórios estiver ativa, qualquer pessoa vê os nomes dos arquivos de uma pasta sem página inicial |

**Ocultar links não é proteção.** Não ter um link para `backend/` ou `docs/` na interface não impede o
acesso: basta digitar o endereço. A proteção precisa estar **no servidor** — os arquivos internos não
devem poder ser pedidos diretamente por HTTP, independentemente do que a interface mostra.

Além disso, o Apache do XAMPP hoje escuta em todas as interfaces de rede e revela informações de versão
(`S-05`); a seção 7 restringe a escuta ao próprio computador.

### 1.3 Alternativas consideradas (histórico)

| Opção | Situação |
|---|---|
| **A — Repositório inteiro em `htdocs`** | Descartada: expunha arquivos internos (seção 1.2) |
| **B — Repositório fora de `htdocs`, só a parte pública exposta** | **Adotada**, com uma lista de permissão (raiz em `frontend/pages/` e Alias apenas para `css`, `js` e `assets`) em vez de expor `frontend/` inteiro, que também incluiria `components/` e `template_inicial.php` |
| **C — Repositório em `htdocs` com bloqueio das pastas internas por `.htaccess`** | Descartada: depende de uma regra negativa; se ela deixar de valer, o acesso é reaberto sem aviso |
| **D — Cópia dos arquivos públicos para `htdocs`** | Descartada: a cópia fica desatualizada em relação ao Git |

Os caminhos **relativos** das páginas (seção 4) funcionam na opção adotada sem nenhuma alteração.

### 1.4 Configuração aplicada (19/11/2026)

> **Aplicada no XAMPP em 19/11/2026.** O bloco abaixo é o que está em
> `C:\xampp\apache\conf\extra\httpd-vhosts.conf`, já com a correção de segurança aplicada no mesmo dia (os
> três `<FilesMatch>` dos diretórios de recursos — seção 7.8). Diferenças em relação à proposta original e
> resultados: seção 7.

Bloco aplicado em `C:\xampp\apache\conf\extra\httpd-vhosts.conf` (sintaxe do Apache 2.4):

```apache
# Estilo Barbearia - Front-end, somente acesso local (E-06)
Listen 127.0.0.1:8081
Listen [::1]:8081

Define ESTILO_REPO "<pasta do repositório>"

# Nada do repositório é servido, exceto o que for liberado abaixo
<Directory "${ESTILO_REPO}">
    Options None
    AllowOverride None
    Require all denied
</Directory>

<VirtualHost 127.0.0.1:8081 [::1]:8081>
    ServerName localhost
    DocumentRoot "${ESTILO_REPO}/frontend/pages"
    DirectoryIndex index.php index.html

    Alias /css    "${ESTILO_REPO}/frontend/css"
    Alias /js     "${ESTILO_REPO}/frontend/js"
    Alias /assets "${ESTILO_REPO}/frontend/assets"

    <Directory "${ESTILO_REPO}/frontend/pages">
        Options None
        AllowOverride None
        Require all granted
    </Directory>
    <Directory "${ESTILO_REPO}/frontend/css">
        Options None
        AllowOverride None
        Require all granted
        <FilesMatch "(?i)\.(php[0-9]?|pht|phtml|phps|phar)$">
            Require all denied
        </FilesMatch>
        <IfModule php_module>
            php_admin_flag engine off
        </IfModule>
    </Directory>
    <Directory "${ESTILO_REPO}/frontend/js">
        Options None
        AllowOverride None
        Require all granted
        <FilesMatch "(?i)\.(php[0-9]?|pht|phtml|phps|phar)$">
            Require all denied
        </FilesMatch>
        <IfModule php_module>
            php_admin_flag engine off
        </IfModule>
    </Directory>
    <Directory "${ESTILO_REPO}/frontend/assets">
        Options None
        AllowOverride None
        Require all granted
        <FilesMatch "(?i)\.(php[0-9]?|pht|phtml|phps|phar)$">
            Require all denied
        </FilesMatch>
        <IfModule php_module>
            php_admin_flag engine off
        </IfModule>
    </Directory>

    # Arquivos ocultos (.gitkeep etc.) e cópias de edição
    <FilesMatch "(^\.|~$|\.(bak|old|orig|swp|tmp|log|md|ini|conf|sql)$)">
        Require all denied
    </FilesMatch>

    # Aliases do servidor principal que não pertencem a este projeto
    <LocationMatch "^/(phpmyadmin|webalizer|licenses|cgi-bin|php-cgi|server-status|server-info)(/|$)">
        Require all denied
    </LocationMatch>

    ErrorLog "logs/estilobarbearia-error.log"
    CustomLog "logs/estilobarbearia-access.log" common
</VirtualHost>
```

Alterações aplicadas nos outros arquivos do XAMPP:

| Arquivo | Alteração aplicada |
|---|---|
| `C:\xampp\apache\conf\httpd.conf` | `Listen 80` → `Listen 127.0.0.1:80` e `Listen [::1]:80`; `TraceEnable Off`; `Include conf/extra/httpd-vhosts.conf` **movido para depois** de `Include "conf/extra/httpd-xampp.conf"` (diferença em relação à proposta original — seção 7.2) |
| `C:\xampp\apache\conf\extra\httpd-ssl.conf` | `Listen 443` → `Listen 127.0.0.1:443` e `Listen [::1]:443` |
| `C:\xampp\apache\conf\extra\httpd-default.conf` | `ServerTokens Prod` e `ServerSignature Off` |
| `C:\xampp\php\php.ini` | `expose_php=Off` |

Pontos da configuração:

- `Options None` desativa a listagem de pastas; a página inicial continua sendo servida pelo
  `DirectoryIndex`.
- `AllowOverride None` faz o Apache ignorar qualquer `.htaccess` dentro do repositório. Se o Back-end
  precisar de um no futuro, isso será combinado com ele.
- `php_admin_flag engine off` impede a **execução** de PHP nas pastas de recursos, mas o primeiro teste
  mostrou que, com o PHP desligado, o Apache entregava o arquivo `.php` como conteúdo estático, **com o
  código-fonte**. A correção acrescentou, em cada diretório de recursos, um `<FilesMatch>` com
  `Require all denied`, que **nega o acesso HTTP** a essas extensões independentemente do módulo PHP;
  o `php_admin_flag engine off` permanece como defesa adicional (seção 7.8).
- O bloqueio dos Alias herdados do XAMPP vale apenas para a porta 8081; em `http://localhost/`,
  `phpMyAdmin` e o painel do XAMPP continuam disponíveis localmente.
- `display_errors` continua **ligado** durante o desenvolvimento local, como está hoje. Com acesso
  somente local, as mensagens só aparecem no próprio computador. Isso **não é adequado para produção**,
  onde a configuração cabe ao Back-end.
- As regras de firewall existentes **não foram alteradas**: a escuta do Apache foi restringida ao próprio
  computador e testada (seção 7.4).

## 2. Papel de cada serviço do XAMPP

| Serviço | Papel | Quando iniciar |
|---|---|---|
| **Apache** | Servidor web: entrega as páginas, os estilos, os scripts e as imagens, e executa os arquivos `.php` com o PHP. Escuta somente em `127.0.0.1` e `::1` (verificado em 19/11/2026 — seção 7.4) | Sempre que o site for aberto |
| **PHP** (módulo do Apache) | Executa as páginas `.php` antes de enviá-las ao navegador | Automático com o Apache |
| **MySQL** | Banco de dados | **Somente quando** o Back-end passar a usar o banco. As páginas atuais não acessam banco de dados |

Os serviços são iniciados pelo **XAMPP Control Panel** (botões *Start* de Apache e, se necessário, MySQL).

## 3. Endereço local de acesso

Endereços da E-06, em funcionamento desde a aplicação da configuração (19/11/2026):

| Página | Endereço |
|---|---|
| Início | `http://localhost:8081/` (abre o `index.php` da raiz pública) |
| Demais páginas | `http://localhost:8081/<página>.php` (ex.: `http://localhost:8081/login.php`) |
| Painel administrativo | `http://localhost:8081/admin/login.php` |

- **Usar sempre `localhost`.** `http://localhost:8081` é uma **nova origem** no navegador: o estado de
  demonstração guardado no `localStorage` começa vazio e é separado do de outros endereços. Abrir por
  `http://127.0.0.1:8081` cria ainda outra origem, com armazenamento próprio.
- **As páginas `.php` precisam ser abertas pelo endereço `http://localhost:8081/...`.** Abrir o arquivo
  direto pelo Explorador (`file://`) não executa o PHP.
- A raiz `http://localhost:8081/` abre a página inicial do site, o que responde a `Q-15`; confirmado em
  teste real em 19/11/2026 com `index.html` (seção 7.4) e de novo depois da conversão, com `index.php`
  (`09-testes-de-integracao.md`, seção 7).

## 4. Caminhos de CSS, JavaScript e imagens

As páginas usam **caminhos relativos**, que funcionam com a raiz pública em `frontend/pages/`:

| Local da página | Estilos | Scripts | Imagens |
|---|---|---|---|
| `frontend/pages/` | `../css/arquivo.css` | `../js/arquivo.js` | `../assets/...` |
| `frontend/pages/admin/` | `../../css/arquivo.css` | `../../js/arquivo.js` | `../../assets/...` |

- A partir de `/` (páginas de `frontend/pages/`), `../css/` resolve para `/css/`; a partir de `/admin/`,
  `../../css/` também resolve para `/css/`. Os dois chegam ao Alias correspondente (confirmado em teste em
  19/11/2026 — seção 7.6).
- Dentro dos arquivos CSS, as imagens são relativas ao próprio CSS (`../assets/...`).
- `frontend/js/navegacao.js` calcula o caminho das imagens das navbars conforme a página esteja ou não
  em `/admin/`.
- **Não usar caminhos absolutos** como `/css/...` ou `/frontend/...`: só funcionariam nesta configuração
  local, enquanto os relativos funcionam em qualquer estrutura. Hoje não há nenhum caminho desse tipo.
- As 12 imagens de exemplo de `placehold.co`, em 6 páginas (`02-inventario-frontend.md`, seção 4), também
  vêm de um serviço externo: sem internet, podem não aparecer. Mantê-las ou substituí-las é uma decisão
  pendente.
- Dependências por CDN (Motion e Google Fonts) exigem internet. Sem internet, as páginas abrem, mas
  as animações de entrada e as fontes externas não carregam.

## 5. Cuidados com `frontend/pages/admin/`

- As páginas do painel estão um nível abaixo: recursos com `../../`, e links para o site com
  `../index.php`.
- O painel **não tem proteção** de acesso hoje; qualquer pessoa que saiba o endereço abre as páginas.
  A proteção é responsabilidade do Back-end (`S-03`).
- Não haver link para o painel a partir do site **não é proteção**: o acesso precisa ser verificado no
  servidor (seção 1.2).
- O login do painel e o login do cliente são independentes; a separação de sessões e permissões
  depende de `Q-07` e `Q-11`.
- `frontend/pages/admin/login.php` não conflita com nenhum arquivo existente.

## 6. Testes após a conversão (executados em 19/11/2026)

Resultados detalhados em `09-testes-de-integracao.md`, seção 7, comparados com a linha de base da seção 6.

| # | Teste | Resultado |
|---|---|---|
| 1 | As 33 páginas abrem pelo Apache sem erro e sem mensagens do PHP na tela | Executado — aprovado (200, saída idêntica ao arquivo) |
| 2 | Nenhum estilo, script ou imagem retorna "não encontrado" (inclusive no painel, com `../../`) | Executado — aprovado (420 referências, 0 falhas) |
| 3 | Nenhuma referência a `.html` permaneceu nas páginas e em `frontend/js/` | Executado — aprovado (restam só os 2 exemplos em comentários) |
| 4 | Links e botões levam às páginas `.php` corretas (navbars, menus, agendamento, login e cadastro) | Executado — aprovado |
| 5 | Proteção demonstrativa: páginas do cliente levam o visitante ao login com `?destino=<página>.php`; páginas de visitante levam o cliente à conta | Executado — aprovado (F2, F6; 100 redirecionamentos iguais à linha de base) |
| 6 | Login e cadastro demonstrativos, saída da conta e "Sessão encerrada" funcionam | Executado — iguais à linha de base (F2, F4, F5) |
| 7 | Painel: login, agendamentos, profissionais e "Ver site" | Executado — aprovado (F11, F12) |
| 8 | Páginas com acento no nome abrem corretamente pelo Apache (`Q-14`) | Executado — aprovado |
| 9 | O placeholder antigo de login não interfere na tela real (`Q-13`) | Executado — aprovado (placeholder em `legacy/`, sem endereço; `/login.php` é a tela real) |
| 10 | Animações e transição entre páginas continuam funcionando | Parcial — animações de entrada verificadas (nenhum elemento oculto); transição entre páginas não testada |
| 11 | Responsividade em 360, 390, 768, 1024 e 1440 px | Executado — capturas iguais à linha de base (173 idênticas; 2 com variação de renderização) |
| 12 | Console do navegador sem erros | Executado — aprovado (0 erros e 0 avisos) |
| 13 | Funcionamento em `http://localhost:8081/` por IPv4 (`127.0.0.1`) e IPv6 (`::1`) | Não repetido depois da conversão (testado na `Q-16`; testes feitos por `localhost`) |
| 14 | Arquivos internos continuam sem acesso pelo navegador (testes da seção 7.5) | Não repetido depois da conversão (configuração do Apache inalterada); `legacy/` verificado: 404 |

## 7. Aplicação da configuração e resultados da `Q-16`

> **Aplicada em 19/11/2026 e testada por HTTP.** O primeiro teste de bloqueio de PHP nas pastas de
> recursos foi **reprovado**; a falha foi corrigida e o novo teste foi **aprovado** no mesmo dia
> (seção 7.8). Todos os critérios da seção 7.7 estão atendidos: **`Q-16` CONCLUÍDA**.

### 7.1 Backup e reversão

Backup dos 5 arquivos em `C:\xampp\backup-q16-2026-11-18\`, com hashes SHA-256 conferidos antes da edição
(cópias idênticas aos originais) e registrados em `SHA256-originais.txt` e `SHA256-aplicados.txt`:

| Arquivo | SHA-256 original | SHA-256 aplicado |
|---|---|---|
| `apache\conf\httpd.conf` | `6FB3A369…31BA10` | `2A11D860…163B89` |
| `apache\conf\extra\httpd-ssl.conf` | `91473E6B…3AD685` | `08853175…A3DC27` |
| `apache\conf\extra\httpd-vhosts.conf` | `FD5470D4…8E1361` | `45B86D69…26633E` |
| `apache\conf\extra\httpd-default.conf` | `CB69FDE1…23E720` | `D39758B5…DFFCA1` |
| `php\php.ini` | `8570625C…C50A1C` | `1ADA3A6D…D34095` |

**Reversão:** parar o Apache no XAMPP Control Panel, copiar os 5 arquivos do backup para os locais
originais, conferir os hashes de `SHA256-originais.txt`, validar com `httpd -t` e iniciar o Apache.

**Correção de 19/11/2026 (seção 7.8).** Alterou somente `httpd-vhosts.conf`, com backup próprio em
`C:\xampp\backup-q16-correcao-2026-11-19\` (registros em `SHA256-antes.txt` e `SHA256-depois.txt`):

| Arquivo | SHA-256 antes da correção | SHA-256 depois da correção |
|---|---|---|
| `apache\conf\extra\httpd-vhosts.conf` | `45B86D6962FA013300806BD2701E369D4863324A29FC783BA3115EE04026633E` | `D4454880EFC5753E7D78401E298E5DDF69932907A7BD62488B52A744B8012B2F` |

Para desfazer só a correção, restaurar `httpd-vhosts.conf` a partir desse backup, conferir o hash
`45B86D69…26633E`, validar com `httpd -t` e reiniciar o Apache pelo Control Panel.

### 7.2 Aplicação e diferenças em relação à proposta original

| Item | Proposta original | Aplicado |
|---|---|---|
| Escutas | `127.0.0.1` e `::1` nas portas 80, 443 e 8081 | Igual |
| VirtualHost, Alias, `Directory`, `FilesMatch`, `LocationMatch`, logs | Seção 1.4 | Igual |
| `ServerTokens`, `ServerSignature`, `TraceEnable`, `expose_php` | `Prod`, `Off`, `Off`, `Off` | Igual |
| `display_errors` | Mantido `On` (desenvolvimento local) | Igual |
| Ordem dos `Include` em `httpd.conf` | Não prevista (vhosts antes do xampp) | **`httpd-xampp.conf` antes de `httpd-vhosts.conf`** |
| Reinício | `httpd -k restart` | Pelo XAMPP Control Panel (Stop/Start) |
| Bloqueio de PHP em `css/`, `js/` e `assets/` | Só `php_admin_flag engine off` | `engine off` mantido **e** `<FilesMatch "(?i)\.(php[0-9]?|pht|phtml|phps|phar)$">` com `Require all denied` em cada diretório (correção de 19/11/2026 — seção 7.8) |

- **Ordem dos `Include`:** o `httpd-vhosts.conf` era lido antes de `httpd-xampp.conf`, que carrega o
  `php_module`. Nessa ordem, o `<IfModule php_module>` do VirtualHost seria ignorado sem aviso. O
  `Include conf/extra/httpd-vhosts.conf` foi movido para logo depois de
  `Include "conf/extra/httpd-xampp.conf"`, por decisão do responsável pelo projeto. Ordem efetiva:
  `httpd-default.conf` → `httpd-xampp.conf` → `httpd-vhosts.conf` → `httpd-ssl.conf`.
- **Reinício:** `httpd -k restart` exige o Apache instalado como serviço do Windows; no XAMPP ele roda como
  processo do Control Panel. O comando foi recusado sem efeito, e o Apache foi reiniciado pelo Control Panel.

### 7.3 Validação

| Verificação | Resultado |
|---|---|
| `httpd -t` | Syntax OK |
| `httpd -S` | VirtualHost em `127.0.0.1:8081` e `[::1]:8081` (`httpd-vhosts.conf:59`); `*:443` do XAMPP; `ESTILO_REPO` apontando para o repositório no OneDrive |
| Ordem dos `Include` (`httpd -t -D DUMP_INCLUDES`) | `httpd-xampp.conf` (541) antes de `httpd-vhosts.conf` (543) |
| Configuração carregada (`/server-info?config`, acesso local) | `php_admin_flag engine off` presente nos 3 diretórios de recursos |
| Inicialização | "resuming normal operations"; apenas avisos já existentes (certificado de exemplo do XAMPP e encerramento forçado pelo Control Panel) |
| Correção (19/11/2026): `httpd -t` | Syntax OK |
| Correção: `httpd -S` | VirtualHost continua somente em `127.0.0.1:8081` e `[::1]:8081` |
| Correção: posição da regra | Nos blocos `<Directory>` de `frontend/css`, `frontend/js` e `frontend/assets`; ausente no bloco de `frontend/pages` |
| Correção: reinício | Pelo XAMPP Control Panel; Apache iniciado normalmente, escutas somente em `127.0.0.1` e `::1` |

A validação de sintaxe foi **necessária, mas não suficiente**: os resultados das seções 7.4 a 7.8 vêm de
testes reais por HTTP.

### 7.4 Acesso local, rede e compatibilidade

| Teste | Resultado |
|---|---|
| Escutas do Apache | 80, 443 e 8081 somente em `127.0.0.1` e `::1`; nenhuma em interface externa; nenhuma UDP — **APROVADO** |
| `http://localhost:8081/`, `http://127.0.0.1:8081/`, `http://[::1]:8081/` | 200, conteúdo idêntico a `index.html` (`Q-15` confirmada) — **APROVADO** |
| IP da rede Wi-Fi nas portas 80, 443 e 8081, a partir do próprio computador | Conexão recusada — **APROVADO** |
| Cabeçalho `Server` | `Apache`, sem versão; sem `X-Powered-By` — **APROVADO** |
| `TRACE` nas portas 80 e 8081 | 405 — **APROVADO** |
| `http://localhost/` → `/dashboard/`; `/dashboard/` por IPv4 e IPv6; `/phpmyadmin/`; `https://localhost/` | Funcionando — **APROVADO** |
| XAMPP Control Panel | Apache iniciado sem alertas (relato do responsável pelo projeto) — **APROVADO** |
| Acesso pelo celular na mesma rede (opcional) | **NÃO EXECUTADO** — fora do escopo: o acesso pretendido é exclusivamente local, por `localhost`; não é critério da `Q-16` |

### 7.5 Proteção dos diretórios internos

45 pedidos por HTTP na porta 8081. Em cada um foi verificado o **conteúdo** devolvido, e não só o código:
todos receberam a página de erro padrão do Apache, sem listagem, código PHP, conteúdo do Git, configuração
ou documento.

| Grupo | Resultado |
|---|---|
| `/backend/`, `/backend/config/`, `/docs/`, `/docs/README.md`, `/frontend/`, `/components/`, `/frontend/components/`, `/template_inicial.php` → 404; `/.git/`, `/.git/HEAD`, `/.git/config`, `/.github/`, `/README.md`, `/.gitignore` → 403 | **APROVADO** (14) |
| Arquivos ocultos e cópias: `/admin/.gitkeep`, `/assets/icons/.gitkeep`, `/assets/images/.gitkeep`, `/index.html.bak`, `/index.html~` → 403 | **APROVADO** (5) |
| Listagem de pastas: `/css/`, `/js/`, `/assets/`, `/assets/icons/`, `/admin/` → 403 | **APROVADO** (5) |
| Saída da raiz pública: 8 variações (`../`, `%2e%2e`, `%2f`, `%5c`, `\`) → 400 ou 404 | **APROVADO** (8) |
| `/login.php::$DATA` → 403 | **APROVADO** (1) |
| `/login.php.`, `/login.php%20`, `/LOGIN.PHP` → 200 com a mesma saída processada de `/login.php`, sem código-fonte | **APROVADO** (3), com observação |
| Recursos herdados do XAMPP na 8081: `/phpmyadmin/`, `/webalizer/`, `/licenses/`, `/cgi-bin/`, `/php-cgi/`, `/server-status`, `/server-info` → 403; `/dashboard/`, `/xampp/` → 404 | **APROVADO** (9) |

Observações:

- O sistema de arquivos do Windows ignora maiúsculas, ponto final e espaço final nos nomes. Por isso
  `/LOGIN.PHP` e `/login.php.` são nomes alternativos da mesma página pública; não há vazamento.
- Pelo mesmo motivo, as extensões do `FilesMatch` de arquivos ocultos e cópias (`bak`, `md` etc.)
  diferenciam maiúsculas: um `.BAK` não seria bloqueado. Não existe hoje nenhum arquivo assim nas pastas
  públicas. Tornar essa regra insensível a maiúsculas é uma melhoria pendente de autorização. (A regra de
  extensões PHP da correção, seção 7.8, já é insensível a maiúsculas.)
- **Repetição após a correção (19/11/2026):** os 45 pedidos desta seção foram executados de novo e
  mantiveram os resultados esperados.

### 7.6 Recursos, console e OneDrive

| Teste | Resultado |
|---|---|
| As 33 páginas | 200, conteúdo idêntico aos arquivos, incluindo `escolha-serviço` e `Finalização-de-agendamento` (`Q-14`) — **APROVADO** |
| Referências das páginas, `url()` dos CSS e imagens montadas por `navegacao.js` | 200 com o tipo correto (css, js, html, png, jpg, svg); a única pendência era um `src="..."` dentro de um comentário HTML de `portfolio.html`, que o navegador não pede — **APROVADO** |
| PHP nas páginas (`/login.php`) | HTML processado, sem código-fonte — **APROVADO** |
| Console do navegador (Edge sem janela, pelo protocolo de depuração, com controle negativo) | Nenhum erro novo; só o 404 de `/favicon.ico`, ausência já registrada — **APROVADO** |
| Logs do Apache | Só os bloqueios provocados pelos testes; nenhum erro de acesso a arquivo no OneDrive; nenhum erro do PHP — **APROVADO** |
| Arquivos do OneDrive disponíveis localmente | Todos os arquivos de `frontend/` locais (verificado por leitura em 18/11/2026) — **APROVADO** |
| Atualização de CSS pelo OneDrive (teste temporário, 19/11/2026) | Ver abaixo — **APROVADO** |

**Teste de atualização de CSS.** Em `frontend/css/site.css` foi acrescentada temporariamente a regra
`body { outline: 6px solid rgb(255, 0, 255) !important; }`. Com o cache do navegador desativado, o estilo
calculado do `body` em `http://localhost:8081/index.html` foi:

| Momento | `outline` do `body` | SHA-256 de `site.css` |
|---|---|---|
| Antes | `none 3px rgb(255, 255, 255)` | `3F7397E9…C21275` |
| Durante a alteração | `solid 6px rgb(255, 0, 255)` | `206B88FD…DF64CA` |
| Depois da restauração | `none 3px rgb(255, 255, 255)` | `3F7397E9…C21275` (idêntico ao original) |

O arquivo foi restaurado a partir de uma cópia feita fora do projeto, byte a byte, com o hash original
`3F7397E90A28704BA2696D34935D6302D5AFCA785BED017111F64052CEC21275`. A comparação de hashes de todos os
arquivos do projeto (fora `docs/`) antes e depois dos testes não mostrou nenhuma diferença.

**Repetição após a correção (19/11/2026):** as 33 páginas e as 466 verificações de referências das
páginas, `url()` dos CSS e imagens de `navegacao.js` passaram novamente (a única ocorrência continua sendo
o `src="..."` dentro do comentário HTML de `portfolio.html`).

### 7.7 Critérios para concluir a `Q-16`

| # | Critério | Situação |
|---|---|---|
| 1 | Configuração aplicada com backup e hashes registrados | Atendido |
| 2 | Validação de sintaxe aprovada e Apache iniciado sem erros | Atendido |
| 3 | Testes das seções 7.4 a 7.6 e 7.8 executados por HTTP, sem falhas | **Atendido após a correção.** O primeiro teste da seção 7.8 foi reprovado; depois da correção, o teste com arquivos reais em `assets/` e os pedidos representativos em `css/` e `js/` foram aprovados, e os testes de 7.4 a 7.6 mantiveram os resultados (cobertura e limitação: seção 7.8) |
| 4 | As 33 páginas abrem em `http://localhost:8081/` com recursos e sem erros novos no console | Atendido |
| 5 | Documentos 08, 09, 11 e 12 atualizados com o resultado | Atendido (19/11/2026, inclusive com o resultado da correção) |

**Situação: `Q-16` CONCLUÍDA em 19/11/2026.** O acesso pelo celular não é critério, porque o acesso
pretendido é exclusivamente local. A conclusão **não autoriza** a conversão das páginas para `.php` nem a
criação de componentes compartilhados.

O responsável pelo Back-end deve ser **informado** da estrutura (em especial de que `backend/` não tem
endereço no ambiente local), mas isso **não é pré-requisito** para configurar e testar o ambiente local do
Front-end.

A `Q-16` precisava ser concluída **antes** do registro da linha de base de testes, para que a linha de base
e a regressão usem o mesmo ambiente (`12-plano-implementacao-frontend.md`, seção 3). Com a conclusão, a
linha de base pode ser iniciada quando for autorizada.

### 7.8 Bloqueio de PHP nas pastas de recursos — REPROVADO, CORRIGIDO E APROVADO

**Primeiro teste (19/11/2026) — REPROVADO.** Foi criado temporariamente `frontend/assets/q16-teste-4f17e76e6d02.php`, com um
marcador aleatório inofensivo e sem nenhum dado do sistema, e pedido em
`http://localhost:8081/assets/q16-teste-4f17e76e6d02.php`.

| Verificação | Resultado |
|---|---|
| Resposta | `200 OK`, `Content-Type: text/html`, 42 bytes |
| Marcador de execução do PHP | Ausente: o PHP **não** foi executado |
| Código-fonte | **Entregue ao navegador**: o corpo era o conteúdo cru do arquivo, com `<?php` |
| Arquivo temporário | Removido logo após o pedido; confirmado que não existe mais |

**Causa.** Com `php_admin_flag engine off`, o PHP deixa de processar o arquivo, e o Apache o entrega como
arquivo comum. A diretiva impede a execução, mas não impede a exposição do código-fonte.

**Impacto na época.** Não havia nenhum arquivo `.php`, `.phtml`, `.phps` ou `.phar` em `frontend/css/`,
`frontend/js/` ou `frontend/assets/`, então nada estava exposto. A falha se manifestaria se um arquivo
desses fosse colocado ali.

**Correção proposta (registro histórico).** A proposta inicial foi negar no Apache os pedidos a arquivos
PHP nas três pastas de recursos com `<FilesMatch "(?i)\.(php[0-9]?|phtml|phps|phar)$">` e
`Require all denied`, repetindo o teste depois.

**Correção aplicada (19/11/2026).** Somente em `C:\xampp\apache\conf\extra\httpd-vhosts.conf`, dentro dos
blocos `<Directory>` de cada um dos três diretórios físicos — `frontend/css`, `frontend/js` e
`frontend/assets` —, fora do `<IfModule php_module>`:

```apache
<FilesMatch "(?i)\.(php[0-9]?|pht|phtml|phps|phar)$">
    Require all denied
</FilesMatch>
```

| Item | Registro |
|---|---|
| Efeito | Nega o acesso HTTP às extensões PHP contempladas, sem diferenciar maiúsculas, **independentemente da execução do módulo PHP** |
| Extensões | `php`, `php0`–`php9`, `pht`, `phtml`, `phps`, `phar`. Em relação à proposta, foi acrescentada `pht`; `phps` é incluída porque o XAMPP a associa ao handler que exibe o código-fonte |
| Defesa adicional | `php_admin_flag engine off` permanece nos três diretórios |
| Alteração | Somente 9 linhas acrescentadas, 3 por diretório |
| Backup | `C:\xampp\backup-q16-correcao-2026-11-19\` |
| SHA-256 do arquivo | Antes: `45B86D6962FA013300806BD2701E369D4863324A29FC783BA3115EE04026633E` · Depois: `D4454880EFC5753E7D78401E298E5DDF69932907A7BD62488B52A744B8012B2F` |
| Demais arquivos | `httpd.conf`, `httpd-ssl.conf`, `httpd-default.conf` e `php.ini` permaneceram inalterados |
| Validação | `httpd -t`: Syntax OK |
| Reinício | Pelo XAMPP Control Panel; Apache iniciado normalmente |

**Novo teste (19/11/2026) — APROVADO.** 24 testes novos, todos aprovados. Em cada pedido foram
verificados o código HTTP, os cabeçalhos e o corpo completo: em nenhum apareceu o marcador do arquivo, nem
executado nem como código-fonte.

| Teste | Resultado |
|---|---|
| Arquivos **reais** em `frontend/assets/` com `.php`, `.PHP`, `.phtml`, `.PHTML`, `.phps`, `.PHPS`, `.phar` e `.PHAR` | 403, página de erro padrão, sem marcador nem código-fonte — **APROVADO** (8) |
| Variantes de URL sobre o `.php` real: ponto final, espaço final codificado (`%20`), maiúsculas mistas (`.Php`) e ponto codificado (`%2e`) | 403 — **APROVADO** (4) |
| Variante `::$DATA` | 404 — **APROVADO** (1) |
| Pedidos representativos em `frontend/css/` (`.php`, `.PHTML`) e `frontend/js/` (`.PHP`, `.phar`, `.phps`) | 403 — **APROVADO** (5) |
| Página PHP legítima `/login.php` (em `frontend/pages/`) | 200, processada pelo PHP, sem código-fonte — **APROVADO** |
| Página inicial `/`, CSS `/css/site.css`, JS `/js/navegacao.js`, imagens `/assets/logos/logo.png` e `/assets/icons/conta/perfil.svg` | 200, conteúdo idêntico aos arquivos — **APROVADO** (5) |

**Limitação da cobertura.** Os testes com **arquivos reais** foram feitos somente em `frontend/assets/`. Em
`frontend/css/` e `frontend/js/` foram feitos **pedidos representativos, sem criar arquivos reais**: as
respostas 403 (e não 404, como seria esperado para um nome inexistente sem a regra) indicam que a regra
está associada a esses diretórios, mas não houve teste com arquivo real neles. Os critérios da `Q-16`
(seção 7.7) não exigem esse teste adicional.

**Limpeza e integridade.** Os 8 arquivos temporários de `frontend/assets/` foram removidos e nenhum arquivo
`q16c-*` permaneceu. A verificação dos 147 arquivos do projeto fora de `docs/` não identificou alterações.
O Git continuou mostrando apenas `?? docs/`, sem diferenças em arquivos rastreados.

**Resultado:** falha corrigida (`S-06` resolvido em `08-pendencias-e-decisoes.md`).
