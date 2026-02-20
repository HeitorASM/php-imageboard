<?php
require_once '../includes/config.php';
require_once '../includes/functions.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';
$avatar = $_FILES['avatar'] ?? null;

if (!$username || !$password) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Usuário e senha obrigatórios']);
    exit;
}

// Verifica se usuário já existe
$stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
$stmt->execute([$username]);
if ($stmt->fetch()) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Usuário já existe']);
    exit;
}

// Hash da senha uiii segredos
$hashed = password_hash($password, PASSWORD_DEFAULT);

// Upload do avatar
$avatarPath = 'default.png';
if ($avatar && $avatar['error'] === UPLOAD_ERR_OK) {
    $ext = pathinfo($avatar['name'], PATHINFO_EXTENSION);
    $filename = uniqid() . '.' . $ext;
    $destination = UPLOAD_DIR . $filename;
    if (move_uploaded_file($avatar['tmp_name'], $destination)) {
        $avatarPath = $filename;
    }
}

// Insere usuário
$stmt = $pdo->prepare("INSERT INTO users (username, password, avatar) VALUES (?, ?, ?)");
$success = $stmt->execute([$username, $hashed, $avatarPath]);

if ($success) {
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Erro ao criar usuário']);
}