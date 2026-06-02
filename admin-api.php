<?php
session_start();
header('Content-Type: application/json; charset=utf-8');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Доступ запрещён']);
    exit;
}

$host = '127.0.0.1'; $db = 'citrus_db'; $user = 'root'; $pass = '';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$pdo = new PDO($dsn, $user, $pass, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);

$action = $_GET['action'] ?? $_POST['action'] ?? '';

if ($action === 'requests') {
    $filter = $_GET['filter'] ?? 'all';
    $sql = "SELECT cr.*, u.login as user_login FROM contact_requests cr LEFT JOIN users u ON cr.user_id = u.id";
    if ($filter === 'new') {
        $sql .= " WHERE cr.status IN ('new', 'новая')";
    }
    $sql .= " ORDER BY cr.created_at DESC LIMIT 50";
    
    $stmt = $pdo->query($sql);
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($action === 'update_request_status') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = (int)($data['id'] ?? 0);
    $status = $data['status'] ?? '';
    
    if ($id && !empty($status)) {
        $stmt = $pdo->prepare("UPDATE contact_requests SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
        echo json_encode(['success' => true]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Неверные данные']);
    }
    exit;
}

if ($action === 'users') {
    $stmt = $pdo->query("SELECT id, login, role, created_at FROM users ORDER BY created_at DESC");
    echo json_encode($stmt->fetchAll());
    exit;
}

if ($action === 'update_user_role') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = (int)($data['id'] ?? 0);
    $role = $data['role'] ?? '';
    
    if ($id && in_array($role, ['user', 'admin']) && $id !== $_SESSION['user_id']) {
        $stmt = $pdo->prepare("UPDATE users SET role = ? WHERE id = ?");
        $stmt->execute([$role, $id]);
        echo json_encode(['success' => true]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Неверные данные или нельзя изменить себя']);
    }
    exit;
}

if ($action === 'delete_user') {
    $data = json_decode(file_get_contents('php://input'), true);
    $id = (int)($data['id'] ?? 0);
    
    if ($id && $id !== $_SESSION['user_id']) {
        $pdo->prepare("UPDATE contact_requests SET user_id = NULL WHERE user_id = ?")->execute([$id]);
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Неверные данные или нельзя удалить себя']);
    }
    exit;
}

http_response_code(400);
echo json_encode(['error' => 'Неизвестное действие']);
?>