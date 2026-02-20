<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$stmt = $pdo->query("SELECT * FROM boards ORDER BY id");
$boards = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= SITE_NAME ?> - Boards</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header>
    <div class="user-info">
        <?php if (isLoggedIn()): 
            $user = getCurrentUser(); ?>
            <span>Olá, <?= sanitize($user['username']) ?></span>
            <a href="api/logout.php">Sair</a>
        <?php else: ?>
            <a href="login.php">Login</a> | <a href="register.php">Registrar</a>
        <?php endif; ?>
    </div>
    <h1><?= SITE_NAME ?></h1>
    <small class="version"><?= SITE_VERSION ?></small>
    <p>Um mini chan simples</p>
    </header>
    <main>
        <h2>Boards</h2>
        <ul class="board-list">
            <?php foreach ($boards as $board): ?>
                <li>
                    <a href="board.php?slug=<?= $board['slug'] ?>">
                        <strong>/<?= $board['slug'] ?>/</strong> - <?= $board['name'] ?>
                    </a>
                    <p><?= $board['description'] ?></p>
                </li>
            <?php endforeach; ?>
        </ul>
    </main>
    <script src="assets/js/main.js"></script>
</body>
</html>