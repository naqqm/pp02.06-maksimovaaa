<?php
session_start();

require_once 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$user_login = $_SESSION['login'] ?? $_SESSION['user_login'] ?? 'Пользователь';
$user_role = $_SESSION['role'] ?? $_SESSION['user_role'] ?? 'user';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel_id'])) {
    $cancel_id = intval($_POST['cancel_id']);
    try {
        $u_stmt = $pdo->prepare("UPDATE contact_requests SET status = 'closed' WHERE id = ? AND user_id = ? AND status = 'new'");
        $u_stmt->execute([$cancel_id, $user_id]);

        header("Location: profile.php?success=cancelled");
        exit;
    } catch (\PDOException $e) {
        die("Ошибка при изменении статуса: " . $e->getMessage());
    }
}

try {
    $stmt = $pdo->prepare("SELECT id, username, email, phone, message, status, created_at FROM contact_requests WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$user_id]);
    $requests = $stmt->fetchAll();
} catch (\PDOException $e) {
    die("Ошибка при загрузке заявок: " . $e->getMessage());
}

function getStatusBadge($status) {
    $s = strtolower(trim($status));
    if ($s === 'new' || $s === 'новая') {
        return '<span class="status-badge badge-new">Новая</span>';
    } elseif ($s === 'email_sent' || $s === 'просмотрите почту') {
        return '<span class="status-badge badge-email">Проверьте почту ✉️</span>';
    } elseif ($s === 'closed' || $s === 'закрыта') {
        return '<span class="status-badge badge-closed">Обработана</span>';
    } elseif ($s === 'in_progress' || $s === 'в работе') {
        return '<span class="status-badge badge-progress">В работе</span>';
    } else {
        return '<span class="status-badge badge-default">' . htmlspecialchars($status) . '</span>';
    }
}
?>
<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет — Цитрус</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        .profile-wrapper {
            min-height: 100vh;
            background: var(--color-bg-light, #f8fafc);
            padding-top: 100px;
            padding-bottom: 4rem;
        }

        .profile-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
            margin-bottom: 2rem;
        }

        .profile-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .role-badge {
            display: inline-block;
            padding: 0.35rem 1rem;
            border-radius: 999px;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .role-badge.admin {
            background: var(--color-red);
            color: white;
        }

        .role-badge.user {
            background: var(--color-blue);
            color: white;
        }

        .requests-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 0.75rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .requests-table th {
            background: var(--color-dark);
            color: white;
            text-align: left;
            padding: 1rem;
            font-weight: 600;
            font-size: 0.9rem;
        }

        .requests-table td {
            padding: 1rem;
            border-bottom: 1px solid #e2e8f0;
            vertical-align: top;
            font-size: 0.9rem;
            color: var(--color-text-main);
        }

        .requests-table tr:last-child td {
            border-bottom: none;
        }

        .requests-table tr:hover {
            background: #f8fafc;
        }

        .contact-details {
            margin-top: 0.5rem;
            font-size: 0.85rem;
            color: var(--color-text-muted);
            line-height: 1.4;
        }

        .status-badge {
            display: inline-block;
            padding: 0.3rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.025em;
        }

        .badge-new {
            background: #fee2e2;
            color: #991b1b;
        }

        .badge-progress {
            background: #dbeafe;
            color: #1e40af;
        }

        .badge-email {
            background: #fef3c7;
            color: #92400e;
        }

        .badge-call {
            background: #ffedd5;
            color: #9a3412;
        }

        .badge-closed {
            background: #f1f5f9;
            color: #475569;
        }

        .badge-default {
            background: #e2e8f0;
            color: #475569;
        }

        .btn-cancel {
            background: transparent;
            color: var(--color-red);
            border: 1px solid var(--color-red);
            padding: 0.4rem 0.8rem;
            border-radius: 0.5rem;
            font-size: 0.8rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-cancel:hover {
            background: var(--color-red);
            color: white;
        }

        .btn-admin {
            display: inline-block;
            margin-top: 1rem;
            background: var(--color-dark);
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 1.5em;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.9rem;
            transition: background 0.2s;
        }

        .btn-admin:hover {
            background: var(--color-dark-accent);
        }

        .no-requests {
            text-align: center;
            padding: 3rem;
            background: white;
            border-radius: 1rem;
            color: var(--color-text-muted);
        }

        .no-requests a {
            color: var(--color-red);
            font-weight: 600;
            text-decoration: none;
        }

        .no-requests a:hover {
            text-decoration: underline;
        }

        .alert-success {
            background: #dcfce7;
            color: #166534;
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            text-align: center;
            font-weight: 500;
        }

        @media (max-width: 768px) {

            .requests-table,
            .requests-table thead,
            .requests-table tbody,
            .requests-table th,
            .requests-table td,
            .requests-table tr {
                display: block;
            }

            .requests-table thead {
                display: none;
            }

            .requests-table tr {
                margin-bottom: 1rem;
                border: 1px solid #e2e8f0;
                border-radius: 0.75rem;
                padding: 1rem;
                background: white;
            }

            .requests-table td {
                padding: 0.5rem 0;
                border: none;
                position: relative;
                padding-left: 40%;
            }

            .requests-table td::before {
                content: attr(data-label);
                position: absolute;
                left: 0;
                width: 35%;
                font-weight: 700;
                color: var(--color-text-muted);
                font-size: 0.8rem;
                text-transform: uppercase;
            }
        }
    </style>
</head>

<body>

     <header class="header">
        <div class="container header-inner">
            <a href="index.php" class="logo-link">
                <img src="img/logo2.png" alt="Цитрус Кадровый Аутсорсинг" class="logo">
            </a>

            <nav class="nav-menu">
                <a href="#kdp" class="nav-link">Аутсорсинг КДП</a>
                <a href="#voen-uchet" class="nav-link">Воинский учет</a>
                <a href="#audit-git" class="nav-link">Аудит и Риски</a>

                               <div class="header-cta">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="profile.php" class="btn btn-header"> Личный кабинет</a>
                        
                        <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                            <button class="btn btn-header" style="margin-left: 0.5rem; background: var(--color-red);" onclick="toggleAdminPanel()">🛠 Админка</button>
                        <?php endif; ?>
                        
                        <a href="auth.php?action=logout" class="btn" style="margin-left:0.5rem; border:1px solid #e2e8f0;">Выход</a>
                    <?php else: ?>
                        <a href="#auth-modal" class="btn btn-header" onclick="openAuthModal('login')">Авторизация</a>
                    <?php endif; ?>
                </div>
            </nav>
        </div>
    </header>


    <div class="container profile-wrapper">

        <!-- Уведомление об успешной отмене -->
        <?php if (isset($_GET['success']) && $_GET['success'] === 'cancelled'): ?>
            <div class="alert-success">Заявка успешно отменена.</div>
        <?php endif; ?>

        <div class="profile-card">
            <div class="profile-header">
                <div>
                    <h1 style="margin:0; font-size:1.5rem; color:var(--color-dark);">Личный кабинет</h1>
                    <p style="margin:0.5rem 0 0; color:var(--color-text-muted);">Добро пожаловать,
                        <strong><?= htmlspecialchars($user_login) ?></strong>!</p>
                </div>
                <span class="role-badge <?= $user_role === 'admin' ? 'admin' : 'user' ?>">
                    <?= $user_role === 'admin' ? 'Администратор' : 'Пользователь' ?>
                </span>
            </div>

            <?php if ($user_role === 'admin'): ?>
                <a href="index.php#admin-panel" class="btn-admin">⚙️ Перейти в панель администратора</a>
            <?php endif; ?>
        </div>

        <div class="profile-card" style="padding: 0; overflow: hidden;">
            <h2 style="padding: 1.5rem 1.5rem 0; margin:0; color:var(--color-dark);">История ваших заявок</h2>

            <?php if (empty($requests)): ?>
                <div class="no-requests">
                    <p style="font-size: 1.1rem; margin-bottom: 0.5rem;">📭 Вы еще не оставляли заявок на обратную связь.
                    </p>
                    <p><a href="index.php#contact">Оставить первую заявку</a></p>
                </div>
            <?php else: ?>
                <div style="overflow-x: auto;">
                    <table class="requests-table">
                        <thead>
                            <tr>
                                <th style="width: 15%;">Дата</th>
                                <th style="width: 25%;">Данные для связи</th>
                                <th style="width: 35%;">Сообщение</th>
                                <th style="width: 15%;">Статус</th>
                                <th style="width: 10%;">Действие</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($requests as $request): ?>
                                <tr>
                                    <td data-label="Дата"><?= date('d.m.Y H:i', strtotime($request['created_at'])) ?></td>

                                    <td data-label="Контакты">
                                        <strong><?= htmlspecialchars($request['username']) ?></strong>
                                        <div class="contact-details">
                                            <?= htmlspecialchars($request['phone']) ?><br>
                                            <?= htmlspecialchars($request['email']) ?>
                                        </div>
                                    </td>

                                    <td data-label="Сообщение"><?= nl2br(htmlspecialchars($request['message'])) ?></td>
                                    <td data-label="Статус"><?= getStatusBadge($request['status']) ?></td>

                                    <td data-label="Действие">
                                        <?php if ($request['status'] === 'new'): ?>
                                            <form method="POST" style="margin:0;"
                                                onsubmit="return confirm('Вы уверены, что хотите отозвать эту заявку? Это действие нельзя отменить.');">
                                                <input type="hidden" name="cancel_id" value="<?= $request['id'] ?>">
                                                <button type="submit" class="btn-cancel">Отменить</button>
                                            </form>
                                        <?php else: ?>
                                            <span style="color: #94a3b8; font-size: 0.8rem;">—</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const headerInner = document.querySelector('.header-inner');
            const navMenu = document.querySelector('.nav-menu');
            if (window.innerWidth <= 992 && headerInner && navMenu) {
                let burger = document.querySelector('.burger-menu');
                if (!burger) {
                    burger = document.createElement('div');
                    burger.className = 'burger-menu';
                    burger.innerHTML = '<span class="burger-line"></span><span class="burger-line"></span><span class="burger-line"></span>';
                    headerInner.appendChild(burger);
                }
                burger.addEventListener('click', function (e) {
                    e.stopPropagation();
                    this.classList.toggle('active');
                    navMenu.classList.toggle('active');
                });
                document.addEventListener('click', function (e) {
                    if (!e.target.closest('.header-inner') && navMenu.classList.contains('active')) {
                        burger.classList.remove('active');
                        navMenu.classList.remove('active');
                    }
                });
            }
        });
    </script>
</body>

</html>