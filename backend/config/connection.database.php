<?php

$timezoneFile = __DIR__ . DIRECTORY_SEPARATOR . 'timezone.php';
require_once $timezoneFile;

$envPath = dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . '.env';
if (is_file($envPath)) {
    foreach (file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $linha) {
        $linha = trim($linha);
        if ($linha === '' || str_starts_with($linha, '#') || !str_contains($linha, '=')) {
            continue;
        }
        // Permite prefixo opcional "export ".
        if (str_starts_with($linha, 'export ')) {
            $linha = trim(substr($linha, 7));
        }
        [$chave, $valor] = array_map('trim', explode('=', $linha, 2));
        // Remove aspas opcionais ao redor do valor.
        if (
            strlen($valor) >= 2 &&
            (($valor[0] === '"' && substr($valor, -1) === '"') ||
             ($valor[0] === "'" && substr($valor, -1) === "'"))
        ) {
            $valor = substr($valor, 1, -1);
        }
        if ($chave !== '' && getenv($chave) === false) {
            putenv($chave . '=' . $valor);
        }
    }
}

$host = getenv('DB_HOST') ?: 'localhost';
$dbname = getenv('DB_NAME') ?: 'estilobarbearia';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

try {
    // Codificação UTF-8 da mensagem/saída.
    ini_set('default_charset', 'UTF-8');

    $pdo = new PDO(
        "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Garante UTF-8 na conexão (charset + collation) mesmo sem DSN no servidor.
    $pdo->exec("SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci");
    // Coerência de fuso com PHP (America/Sao_Paulo): sem DST no Brasil atual, -03:00.
    // Offset numérico evita dependência das tabelas de timezone do MySQL.
    $pdo->exec("SET time_zone = '-03:00'");
} catch (PDOException $e) {
    error_log('Erro de conexão com o banco de dados: ' . $e->getMessage());
    throw new RuntimeException('Não foi possível conectar ao banco de dados. Verifique a configuração local.');
}