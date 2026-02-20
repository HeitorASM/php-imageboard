<?php
require_once '../includes/config.php';

$thread_id = (int)($_GET['thread_id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM posts WHERE thread_id = ? ORDER BY created_at");
$stmt->execute([$thread_id]);
$posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode(['success' => true, 'data' => $posts]);