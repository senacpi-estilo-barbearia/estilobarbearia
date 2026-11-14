<?php
// Configurações de acesso ao banco de dados MySQL
$host = 'localhost';
$dbname = 'estilobarbearia';
$username = 'root'; // Altere conforme o seu usuário do MySQL
$password = 'root';     // Altere conforme a sua senha do MySQL

try {
    // Criação da instância PDO para conexão segura
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    
    // Configura o modo de erro do PDO para lançar exceções
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Conexão bem-sucedida (pode descomentar para testes rápidos)
    // echo "Conexão realizada com sucesso!";

} catch (PDOException $e) {
    // Interrompe a execução e exibe uma mensagem amigável caso falhe
    die("Erro na conexão com o banco de dados: " . $e->getMessage());
}
?>