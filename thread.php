<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$id = $_GET['id'] ?? 0;
if (!$id) redirect('index.php');

// Carrega thread com usuário
$stmt = $pdo->prepare("
    SELECT t.*, u.username, u.avatar
    FROM threads t
    LEFT JOIN users u ON t.user_id = u.id
    WHERE t.id = ?
");
$stmt->execute([$id]);
$thread = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$thread) redirect('index.php');

// Carrega posts com usuário
$stmt = $pdo->prepare("
    SELECT p.*, u.username, u.avatar
    FROM posts p
    LEFT JOIN users u ON p.user_id = u.id
    WHERE p.thread_id = ?
    ORDER BY p.created_at
");
$stmt->execute([$id]);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= SITE_NAME ?> - <?= sanitize($thread['title']) ?></title>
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
        <h1><a href="index.php"><?= SITE_NAME ?></a> / <a href="board.php?slug=<?= $thread['board_slug'] ?>"><?= $thread['board_slug'] ?></a></h1>
    </header>
    <main>
        <article class="thread">
            <h2><?= sanitize($thread['title']) ?></h2>
            <p><?= nl2br(sanitize($thread['content'])) ?></p>
            <div class="post-meta">
                <img src="uploads/<?= $thread['avatar'] ?? 'default.png' ?>" alt="avatar" class="avatar">
                <span><?= $thread['username'] ?? 'Anônimo' ?></span>
                <small>Criado em <?= $thread['created_at'] ?></small>
            </div>
        </article>

        <h3>Respostas</h3>
        <div id="posts">
            <?php foreach ($posts as $post): ?>
                <div class="post">
                    <p><?= nl2br(sanitize($post['content'])) ?></p>
                    <div class="post-meta">
                        <img src="uploads/<?= $post['avatar'] ?? 'default.png' ?>" alt="avatar" class="avatar">
                        <span><?= $post['username'] ?? 'Anônimo' ?></span>
                        <small><?= $post['created_at'] ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <h3>Responder</h3>
        <form id="new-post-form">
            <textarea name="content" placeholder="Sua resposta" required></textarea>
            <input type="hidden" name="thread_id" value="<?= $thread['id'] ?>">
            <button type="submit">Enviar</button>
        </form>
    </main>
    <script src="assets/js/main.js"></script>
</body>
</html>