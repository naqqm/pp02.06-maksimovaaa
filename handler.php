<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Ошибка: Прямой доступ к скрипту запрещен.");
}

$username = trim($_POST['username'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$email    = trim($_POST['email'] ?? '');
$message  = trim($_POST['message'] ?? '');
$source   = $_GET['source'] ?? 'unknown';
$errors   = [];

if (mb_strlen($username) < 2) {
    $errors[] = "Имя должно содержать не менее 2 символов.";
}

$digitsOnly = preg_replace('/\D/', '', $phone);
if (strlen($digitsOnly) < 11) {
    $errors[] = "Неверный формат номера телефона.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Указан некорректный E-mail.";
}

if (empty($message)) {
    $errors[] = "Текст сообщения не может быть пустым.";
}

if (!empty($errors)) {
    echo "<div style='color: #dc3545; font-family: sans-serif; padding: 20px; max-width: 500px; margin: 50px auto; background: #fff8f8; border: 1px solid #fecaca; border-radius: 8px;'>";
    echo "<h3>Ошибка отправки формы:</h3><ul>";
    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul><a href='javascript:history.back()' style='color: #2563eb;'>Вернуться назад</a></div>";
    exit;
}

$user_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : null;

try {
    $sql = "INSERT INTO contact_requests (user_id, username, phone, email, message, status) 
            VALUES (:user_id, :username, :phone, :email, :message, 'new')";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':user_id'  => $user_id,
        ':username' => $username,
        ':phone'    => $phone,
        ':email'    => $email,
        ':message'  => $message
    ]);

    if ($user_id) {
        header("Location: profile.php?success=1");
    } else {
        echo "
        <div style='text-align: center; font-family: sans-serif; margin-top: 100px;'>
            <h2 style='color: #28a745;'>Спасибо! Ваша заявка успешно принята.</h2>
            <p style='color: #475569;'>Наши менеджеры свяжутся с вами в ближайшее время по телефону: <strong>" . htmlspecialchars($phone) . "</strong></p>
            <p style='color: #94a3b8;'>Через 5 секунд вы будете перенаправлены на главную страницу...</p>
            <a href='index.php' style='color: #2563eb; font-weight: bold; text-decoration: none;'>Вернуться немедленно</a>
        </div>
        <meta http-equiv='refresh' content='5;url=index.php'>";
    }
    exit;

} catch (\PDOException $e) {
    die("Критическая ошибка базы данных: " . $e->getMessage());
}
?>