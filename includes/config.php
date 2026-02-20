<?php
session_start(); // Inicia sessão

$host = 'localhost';
$dbname = ''; //projeto NÃO contém banco de dados caso queira usar, crie um banco de dados e coloque o nome aqui
$user = 'root';
$pass = ''; 

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erro na conexão: " . $e->getMessage());
}

define('SITE_NAME', 'Orehão');//para mudanças de nomes rapidas ^W^
define('SITE_VERSION', 'v1.0.0 Public'); 
define('SITE_URL', 'http://localhost/chan'); // Ajuste conforme seu caminho
define('UPLOAD_DIR', __DIR__ . '/../uploads/'); // Diretório para avatares