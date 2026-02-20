<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

if (isLoggedIn()) {
    redirect('index.php');
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= SITE_NAME ?> - Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/login.css">
</head>
<body>
    <header>
        <h1><a href="index.php"><?= SITE_NAME ?></a> - Login</h1>
    </header>
    <main>
        <form id="login-form">
            <label for="username">Usuário:</label>
            <input type="text" name="username" id="username" required>
            <label for="password">Senha:</label>
            <input type="password" name="password" id="password" required>
            <button type="submit">Entrar</button>
        </form>
        <p>Não tem conta? <a href="register.php">Registre-se</a></p>
    </main>
    <script src="assets/js/login.js"></script>
</body>
</html>