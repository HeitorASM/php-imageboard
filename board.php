<?php
require_once 'includes/config.php';
require_once 'includes/functions.php';

$slug = $_GET['slug'] ?? '';
if (!$slug) redirect('index.php');

// Verifica se board existe
$stmt = $pdo->prepare("SELECT * FROM boards WHERE slug = ?");
$stmt->execute([$slug]);
$board = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$board) redirect('index.php');

// Carrega threads com informações do usuário
$stmt = $pdo->prepare("
    SELECT t.*, 
           (SELECT COUNT(*) FROM posts WHERE thread_id = t.id) as reply_count,
           u.username, u.avatar
    FROM threads t
    LEFT JOIN users u ON t.user_id = u.id
    WHERE t.board_slug = ?
    ORDER BY t.updated_at DESC
");
$stmt->execute([$slug]);
$threads = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <title><?= SITE_NAME ?> - /<?= $board['slug'] ?>/</title>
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
        <h1><a href="index.php"><?= SITE_NAME ?></a> - /<?= $board['slug'] ?>/</h1>
        <p><?= $board['description'] ?></p>
    </header>
    <main>
        <h2>Criar nova thread</h2>
        <form id="new-thread-form">
            <input type="text" name="title" placeholder="Título" required>
            <textarea name="content" placeholder="Conteúdo" required></textarea>
            <input type="hidden" name="board_slug" value="<?= $board['slug'] ?>">
            <button type="submit">Criar thread</button>
        </form>

        <h2>Threads</h2>
        <div id="thread-list">
            <?php foreach ($threads as $thread): ?>
                <div class="thread">
                    <h3><a href="thread.php?id=<?= $thread['id'] ?>"><?= sanitize($thread['title']) ?></a></h3>
                    <p><?= nl2br(sanitize($thread['content'])) ?></p>
                    <div class="post-meta">
                        <img src="uploads/<?= htmlspecialchars($thread['avatar'] ?? 'default.png') ?>" alt="avatar" class="avatar">
                        <span><?= $thread['username'] ?? 'Anônimo' ?></span>
                        <small><?= $thread['reply_count'] ?> respostas - Criado em <?= $thread['created_at'] ?></small>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </main>
    <script src="assets/js/main.js"></script>
</body>
</html>