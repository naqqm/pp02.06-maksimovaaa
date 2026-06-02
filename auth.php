<?php
session_start();
header('Content-Type: text/html; charset=utf-8');

$host = '127.0.0.1'; $db = 'citrus_db'; $user = 'root'; $pass = '';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    error_log($e->getMessage());
    die("Ошибка подключения к базе данных");
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';

if ($action === 'logout') {
    $_SESSION = [];
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $params["path"], $params["domain"], $params["secure"] ?? false, $params["httponly"] ?? true);
    }
    session_destroy();
    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Location: index.php');
    exit;
}

if ($action === 'login') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (!$login || !$password) {
        $_SESSION['error'] = "Заполните логин и пароль";
        header('Location: index.php#auth-modal');
        exit;
    }
    
    $stmt = $pdo->prepare("SELECT id, login, password, role FROM users WHERE login = ?");
    $stmt->execute([$login]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login']; 
        $_SESSION['role'] = $user['role'];
        
        $redirect = ($user['role'] === 'admin') ? 'index.php#admin-panel' : 'profile.php';
        header('Location: ' . $redirect);
        exit;
    }
    
    $_SESSION['error'] = "Неверный логин или пароль";
    header('Location: index.php#auth-modal');
    exit;
}

if ($action === 'register') {
    $login = trim($_POST['login'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    
    $errors = [];
    if (strlen($login) < 3) $errors[] = "Логин должен быть от 3 символов";
    if (strlen($password) < 6) $errors[] = "Пароль должен быть от 6 символов";
    if ($password !== $confirm) $errors[] = "Пароли не совпадают";
    
    if ($errors) {
        $_SESSION['error'] = implode('<br>', $errors);
        header('Location: index.php#auth-modal');
        exit;
    }
    
    $check = $pdo->prepare("SELECT id FROM users WHERE login = ?");
    $check->execute([$login]);
    if ($check->fetch()) {
        $_SESSION['error'] = "Пользователь с таким логином уже существует";
        header('Location: index.php#auth-modal');
        exit;
    }
    
    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare("INSERT INTO users (login, password, role) VALUES (?, ?, 'user')");
    
    if ($stmt->execute([$login, $hash])) {
        $_SESSION['success'] = "Регистрация успешна! Войдите в систему.";
    } else {
        $_SESSION['error'] = "Ошибка регистрации. Попробуйте позже.";
    }
    header('Location: index.php#auth-modal');
    exit;
}

header('Location: index.php');
exit;
?>