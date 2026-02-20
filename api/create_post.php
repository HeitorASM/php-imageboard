<?php
require_once '../includes/config.php';

$data = json_decode(file_get_contents('php://input'), true);
$thread_id = (int)($data['thread_id'] ?? 0);
$content = trim($data['content'] ?? '');

if (!$thread_id || !$content) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Dados incompletos']);
    exit;
}

$stmt = $pdo->prepare("INSERT INTO posts (thread_id, content) VALUES (?, ?)");
$success = $stmt->execute([$thread_id, $content]);

if ($success) {
    $post_id = $pdo->lastInsertId();
    // Atualiza updated_at da thread
    $pdo->prepare("UPDATE threads SET updated_at = NOW() WHERE id = ?")->execute([$thread_id]);
    echo json_encode(['success' => true, 'post_id' => $post_id]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erro ao criar post']);
}