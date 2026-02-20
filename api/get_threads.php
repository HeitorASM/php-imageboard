<?php
require_once '../includes/config.php';

$board_slug = $_GET['slug'] ?? '';
$page = (int)($_GET['page'] ?? 1);
$offset = ($page - 1) * 10;

$stmt = $pdo->prepare("
    SELECT t.*, 
           (SELECT COUNT(*) FROM posts WHERE thread_id = t.id) as reply_count 
    FROM threads t 
    WHERE board_slug = ? 
    ORDER BY updated_at DESC 
    LIMIT 10 OFFSET ?
");
$stmt->execute([$board_slug, $offset]);
$threads = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode(['success' => true, 'data' => $threads]);