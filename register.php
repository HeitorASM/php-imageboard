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
    <title><?= SITE_NAME ?> - Registro</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/register.css">
</head>
<body>
    <header>
        <h1><a href="index.php"><?= SITE_NAME ?></a> - Registro</h1>
    </header>
    <main>
        <form id="register-form" enctype="multipart/form-data">
            <label for="username">Usuário:</label>
            <input type="text" name="username" id="username" required>
            <label for="password">Senha:</label>
            <input type="password" name="password" id="password" required>
            <label for="avatar">Avatar (opcional):</label>
            <input type="file" name="avatar" id="avatar" accept="image/*">
            <button type="submit">Registrar</button>
        </form>
        <p>Já tem conta? <a href="login.php">Faça login</a></p>
    </main>
    <script src="assets/js/register.js"></script>
</body>
</html>