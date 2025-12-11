<?php
// Simple JSON API for user management (delete/set_password)
// Expects JSON POST: { action: 'delete'|'set_password', id: <int>, new_password?: '...' }
// Validates CSRF token via X-CSRF-Token header or 'csrf_token' in body

require_once __DIR__ . '/../config.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success'=>false,'error'=>'Method not allowed']);
    exit;
}

$raw = file_get_contents('php://input');
$data = json_decode($raw, true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'Invalid JSON']);
    exit;
}

// CSRF: check header first, then body
$token = '';
if (!empty($_SERVER['HTTP_X_CSRF_TOKEN'])) {
    $token = $_SERVER['HTTP_X_CSRF_TOKEN'];
} elseif (!empty($data['csrf_token'])) {
    $token = $data['csrf_token'];
}
if (empty($token) || empty($_SESSION['csrf_token']) || !hash_equals($_SESSION['csrf_token'], $token)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'CSRF verification failed']);
    exit;
}

require_login();

$action = $data['action'] ?? '';
if ($action === 'delete') {
    $id = (int)($data['id'] ?? 0);
    if ($id === (int)$_SESSION['user_id']) {
        echo json_encode(['success'=>false,'error'=>'Cannot delete current user']);
        exit;
    }
    $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
    $stmt->execute([$id]);
    echo json_encode(['success'=>true]);
    exit;
} elseif ($action === 'set_password') {
    $id = (int)($data['id'] ?? 0);
    $new = $data['new_password'] ?? '';
    if ($new === '' || strlen($new) < 6) {
        echo json_encode(['success'=>false,'error'=>'Password must be at least 6 characters']);
        exit;
    }
    $hash = password_hash($new, PASSWORD_DEFAULT);
    $u = $pdo->prepare('UPDATE users SET password = ? WHERE id = ?');
    $u->execute([$hash, $id]);
    echo json_encode(['success'=>true]);
    exit;
} else {
    http_response_code(400);
    echo json_encode(['success'=>false,'error'=>'Unknown action']);
    exit;
}
