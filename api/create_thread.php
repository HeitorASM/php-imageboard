<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

// Log para depuração
$input = file_get_contents('php://input');
file_put_contents(__DIR__ . '/../debug.log', "[" . date('Y-m-d H:i:s') . "] INPUT: " . $input . "\n", FILE_APPEND);

$data = json_decode($input, true);
file_put_contents(__DIR__ . '/../debug.log', "[" . date('Y-m-d H:i:s') . "] DECODED: " . print_r($data, true) . "\n", FILE_APPEND);

$board_slug = trim($data['board_slug'] ?? '');
$title = trim($data['title'] ?? '');
$content = trim($data['content'] ?? '');

if (!$board_slug || !$title || !$content) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Dados incompletos']);
    exit;
}

$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;

$stmt = $pdo->prepare("INSERT INTO threads (board_slug, title, content, user_id) VALUES (?, ?, ?, ?)");
$success = $stmt->execute([$board_slug, $title, $content, $user_id]);

if ($success) {
    $thread_id = $pdo->lastInsertId();
    echo json_encode(['success' => true, 'thread_id' => $thread_id]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erro ao criar thread']);
}