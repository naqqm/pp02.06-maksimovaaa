<?php
session_start();
require_once 'db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('HTTP/1.1 403 Forbidden');
    echo "<div style='text-align:center; margin-top:50px; font-family: sans-serif;'>
            <h1 style='color: #dc3545;'>Доступ запрещен (403)</h1>
            <p>У вас нет прав для просмотра этой страницы.</p>
            <a href='login.php' style='color: #2563eb;'>Войти под другой учетной записью</a>
          </div>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $request_id = intval($_POST['request_id']);
    $new_status = trim($_POST['status'] ?? '');
    
    $allowed_statuses = ['new', 'in_progress', 'email_sent', 'awaiting_call', 'closed'];

    if (in_array($new_status, $allowed_statuses)) {
        try {
            $u_stmt = $pdo->prepare("UPDATE contact_requests SET status = ? WHERE id = ?");
            $u_stmt->execute([$new_status, $request_id]);
            
            header("Location: " . $_SERVER['PHP_SELF'] . "?success=1");
            exit;
        } catch (\PDOException $e) {
            die("Ошибка при обновлении статуса: " . $e->getMessage());
        }
    }
}

try {
    $stmt = $pdo->query("SELECT id, username, email, phone, message, status, created_at FROM contact_requests ORDER BY created_at DESC");
    $all_requests = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("Ошибка загрузки заявок: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора — Цитрус</title>
    <link rel="stylesheet" href="style/login.css">
    <link rel="stylesheet" href="style/profile.css">
    <style> 
        .admin-table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            color: #333; 
            margin-top: 20px;
        }
        .admin-table th, .admin-table td {
            padding: 14px 18px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
        }
        .admin-table th {
            background-color: #1c2635;
            color: #fff;
            font-weight: 600;
            border: 1px solid #8f8f8f;
        }
        .admin-table tr:hover {
            background-color: #f8fafc;
        }
        .client-contacts {
            font-size: 13px;
            color: #64748b;
            margin-top: 4px;
            line-height: 1.4;
        }
        .message-box {
            max-height: 120px;
            overflow-y: auto;
            font-size: 14px;
            white-space: pre-line;
        }
        
        .status-select {
            padding: 6px 10px;
            border-radius: 4px;
            border: 1px solid #9fa7b1;
            background-color: #fff;
            font-size: 13px;
            color: #1e293b;
            cursor: pointer;
        }
        .btn-save-status {
            background-color: #ff0000;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 13px;
            cursor: pointer;
            margin-left: 6px;
            font-weight: bold;
            transition: background 0.2s;
        }
        .btn-save-status:hover {
            background-color: #bb0000;
        }
        .alert-notify {
            background-color: #bbf7d0;
            color: #15803d;
            padding: 12px 20px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-weight: 500;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container header-inner">
            <span class="logo" style="color: #fff; font-weight: bold;">ЦИТРУС.АДМИНКА</span>
            <nav class="nav-menu">
                <a href="#" class="nav-link" style="border-bottom: 2px solid #ff9900;">Управление заявками</a>
                <a href="profile.php" class="nav-link">Личный кабинет ЛК</a>
            </nav>
            <div class="header-cta">
                <a href="logout.php" class="btn btn-header">Выйти</a>
            </div>
        </div>
    </header>

    <main style="padding: 20px 40px; max-width: 1250px; margin: 110px auto 40px auto; color: #fff;">
        
        <h1>Приветствуем в панели управления, <?= htmlspecialchars($_SESSION['user_login']) ?>!</h1>
        <p style="color: #cbd5e1; margin-bottom: 30px;">Ниже представлен актуальный список входящих обращений с сайта.</p>
        
        <div class="login-card" style="max-width: 100%; margin-bottom: 30px;">
            <h3 style="color: #ffffff;">Системная информация</h3>
            <p style="color: #c4c4c4;">Ваша роль: <strong style="color: #00be46;"><?= htmlspecialchars($_SESSION['user_role']) ?></strong></p>
        </div>

        <?php if (isset($_GET['success'])): ?>
            <div class="alert-notify">✓ Статус заявки успешно изменен и обновлен в личных кабинетах клиентов!</div>
        <?php endif; ?>

        <?php if (empty($all_requests)): ?>
            <div class="login-card" style="max-width: 100%; text-align: center;">
                <h3 style="color: #333;">Новых заявок пока нет</h3>
                <p style="color: #666;">Как только кто-то заполнит форму обратной связи, она появится здесь.</p>
            </div>
        <?php else: ?>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 7%;">ID</th>
                        <th style="width: 15%;">Дата подачи</th>
                        <th style="width: 23%;">Данные клиента</th>
                        <th style="width: 35%;">Текст сообщения</th>
                        <th style="width: 20%;">Изменить статус</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_requests as $req): ?>
                        <tr>
                            <td><strong>#<?= $req['id'] ?></strong></td>
                            <td><?= date('d.m.Y H:i', strtotime($req['created_at'])) ?></td>
                            <td>
                                <strong><?= htmlspecialchars($req['username']) ?></strong>
                                <div class="client-contacts">
                                    <?= htmlspecialchars($req['phone']) ?><br>
                                    <?= htmlspecialchars($req['email']) ?>
                                </div>
                            </td>
                            <td>
                                <div class="message-box"><?= htmlspecialchars($req['message']) ?></div>
                            </td>
                            <td>
                                <form method="POST" style="margin: 0; display: flex; align-items: center;">
                                    <input type="hidden" name="request_id" value="<?= $req['id'] ?>">
                                    
                                    <select name="status" class="status-select">
                                        <option value="new" <?= $req['status'] === 'new' ? 'selected' : '' ?>>Новая</option>
                                        <option value="in_progress" <?= $req['status'] === 'in_progress' ? 'selected' : '' ?>>В работе</option>
                                        <option value="email_sent" <?= $req['status'] === 'email_sent' ? 'selected' : '' ?>>Проверьте почту </option>
                                        <option value="awaiting_call" <?= $req['status'] === 'awaiting_call' ? 'selected' : '' ?>>Ожидает созвона</option>
                                        <option value="closed" <?= $req['status'] === 'closed' ? 'selected' : '' ?>>Обработана</option>
                                    </select>
                                    
                                    <button type="submit" name="update_status" class="btn-save-status">ОК</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
        
    </main>
</body>
</html>