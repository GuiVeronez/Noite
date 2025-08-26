<?php
// config.php
// Ajuste conforme seu ambiente
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'noite_mais_escura');
define('DB_USER', 'root');
define('DB_PASS', 'root'); // coloque sua senha se houver

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];

try {
    $pdo = new PDO(
        "mysql:host=".DB_HOST.";dbname=".DB_NAME.";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        $options
    );
} catch (PDOException $e) {
    // Em produção, logar; não exibir detalhes sensíveis.
    exit("Falha ao conectar ao banco de dados: " . $e->getMessage());
}
