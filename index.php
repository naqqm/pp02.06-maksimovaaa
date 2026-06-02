<?php
session_start();

$host = '127.0.0.1';
$db = 'citrus_db';
$user = 'root';
$pass = '';
$dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
} catch (PDOException $e) {
}
?>

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Цитрус — Аутсорсинг кадрового делопроизводства и воинского учета</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        .form-group {
            margin-bottom: 1.2rem;
            position: relative;
        }

        .error-message {
            color: #dc3545;
            font-size: 12px;
            margin-top: 4px;
            display: none;
        }

        .form-input.invalid {
            border-color: #dc3545 !important;
            background-color: #fff8f8;
        }

        .form-box textarea.form-input {
            min-height: 100px;
            resize: vertical;
            font-family: inherit;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 2000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background: rgba(15, 23, 42, 0.9);
            align-items: center;
            justify-content: center;
            animation: fadeIn 0.2s ease;
        }

        .modal-content {
            background: var(--color-dark-accent, #1E293B);
            padding: 2rem;
            border-radius: 1rem;
            border: 1px solid #334155;
            width: 90%;
            max-width: 400px;
            position: relative;
        }

        .modal-close {
            position: absolute;
            right: 1rem;
            top: 0.5rem;
            font-size: 1.5rem;
            color: var(--color-text-light);
            cursor: pointer;
            transition: color 0.2s;
        }

        .modal-close:hover {
            color: var(--color-red);
        }

        .auth-tabs {
            display: flex;
            margin-bottom: 1.5rem;
            background: var(--color-dark);
            border-radius: 1.5em;
            padding: 0.25rem;
        }

        .auth-tab {
            flex: 1;
            text-align: center;
            padding: 0.75rem;
            color: var(--color-text-light);
            cursor: pointer;
            border-radius: 1.5em;
            font-weight: 500;
            transition: all 0.2s;
        }

        .auth-tab.active {
            background: var(--color-red);
            color: white;
            font-weight: 700;
        }

        .auth-form {
            display: none;
            animation: fadeIn 0.3s ease;
        }

        .auth-form.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #admin-panel {
            display: none;
            background: var(--color-dark);
            color: white;
            padding: 2rem;
            margin: 2rem 0;
            border-radius: 1rem;
            border: 1px solid #334155;
        }

        #admin-panel.active {
            display: block;
        }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .admin-table th,
        .admin-table td {
            padding: 0.75rem;
            border-bottom: 1px solid #334155;
            text-align: left;
        }

        .admin-table th {
            color: var(--color-yellow);
            font-weight: 700;
        }

        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 999px;
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
        }

        .status-new {
            background: #ff0000;
            color: #dbeafe;
        }

        .status-sent {
            background: #166534;
            color: #dcfce7;
        }

        .status-closed {
            background: #475569;
            color: #f1f5f9;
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

    <section class="hero">
        <div class="hero-pattern"></div>
        <div class="container hero-content">
            <span class="hero-badge">Удаленный отдел кадров для бизнеса</span>
            <h1 class="hero-title">Полный аутсорсинг <span>кадрового учета</span> и делопроизводства</h1>
            <p class="hero-subtitle">Заменим штатного кадровика, наведем идеальный порядок в приказах, табелях и базах
                1С, полностью защитив компанию от штрафов ГИТ.</p>
            <a href="#contact" class="btn btn-hero">Рассчитать стоимость обслуживания</a>
        </div>
    </section>

    <section id="kdp" class="section bg-white">
        <div class="container">
            <div class="text-center">
                <span class="section-tag tag-red">01. Сопровождение</span>
                <h2 class="section-title">Ведение КДП под ключ <br>(полная передача функций по учёту специлизированной
                    компании)</h2>
            </div>

            <div class="grid-3">
                <div class="card-1c">
                    <div class="card-icon">КДП</div>
                    <h3 class="card-title">Текущее ведение</h3>
                    <p class="card-desc">Оформление приема, переводов, отпусков и увольнений сотрудников в строгом
                        соответствии с ТК РФ. Заполнение трудовых книжек и личных карточек.</p>
                </div>
                <div class="card-1c">
                    <div class="card-icon">1С</div>
                    <h3 class="card-title">Учет в 1С:ЗУП</h3>
                    <p class="card-desc">Профессиональное ведение вашей кадровой базы. Формирование табелей учета
                        рабочего времени, на основе которых бухгалтерия начисляет зарплату.</p>
                </div>
                <div class="card-1c">
                    <div class="card-icon">ЕФС</div>
                    <h3 class="card-title">Обязательная отчетность</h3>
                    <p class="card-desc">Своевременная подготовка и отправка всех кадровых отчетов (ЕФС-1 и др.) в
                        Социальный фонд и контролирующие органы без просрочек.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="voen-uchet" class="section bg-dark">
        <div class="container grid-2">
            <div>
                <span class="section-tag tag-yellow">02. Актуально</span>
                <h2 class="section-title" style="margin-bottom: 1.5rem;">Ведение воинского учета в организациях</h2>
                <p class="tax-text">С 2023–2024 годов штрафы за отсутствие воинского учета выросли до 400 000–500 000
                    рублей за каждое нарушение. Мы берем на себя взаимодействие с военкоматами и защищаем руководство
                    компании от персональных рисков.</p>
                <div class="tax-quote">«Многие директора думают, что воинский учет ведет бухгалтерия. Но это узкая и
                    жесткая юридическая обязанность кадровой службы».</div>
            </div>

            <div class="task-box">
                <h3 class="task-box-title">Что мы делаем:</h3>
                <ul class="task-list">
                    <li class="task-item"><span class="bullet-red"></span> Постановка воинского учета в компании с нуля
                    </li>
                    <li class="task-item"><span class="bullet-red"></span> Своевременное уведомление комиссариатов о
                        приеме/увольнении</li>
                    <li class="task-item"><span class="bullet-red"></span> Сдача ежегодных отчетов и карточек учета
                        (Форма №18)</li>
                </ul>
            </div>
        </div>
    </section>

    <section id="audit-git" class="section bg-white">
        <div class="container">
            <div class="text-center" style="margin-bottom: 4rem;">
                <span class="section-tag tag-blue">03. Безопасность</span>
                <h2 class="section-title" style="margin-bottom: 0; margin-top: 0.5rem;">Кадровые аудиты и урегулирование
                    споров</h2>
            </div>

            <div class="grid-2">
                <div class="card-hr">
                    <div class="hr-check">✓</div>
                    <div>
                        <h3 class="hr-title">Проверка перед ГИТ</h3>
                        <p class="hr-desc">Проводим независимый аудит ваших кадровых документов. Находим скрытые ошибки,
                            отсутствие обязательных ПВТР или графиков отпусков до того, как придет инспекция.</p>
                    </div>
                </div>
                <div class="card-hr">
                    <div class="hr-check">✓</div>
                    <div>
                        <h3 class="hr-title">Сложные увольнения</h3>
                        <p class="hr-desc">Юридически безупречно оформляем увольнения по сокращению, соглашению сторон
                            или за дисциплинарные проступки, исключая суды и жалобы со стороны работников.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="section">
        <div class="contact">
            <h2 class="section-title" style="margin-bottom: 1.5rem;">Связаться с нами</h2>

            <form class="form-box" id="contactForm" action="handler.php?source=login_page_footer" method="POST"
                novalidate>

                <div class="form-group">
                    <label class="form-label">Ваше имя</label>
                    <input type="text" name="username" id="username" class="form-input" minlength="2" required>
                    <div class="error-message">Имя должно содержать не менее 2 символов.</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Телефон для связи</label>
                    <input type="tel" name="phone" id="phone" class="form-input" placeholder="+7 (___) ___-__-__"
                        required>
                    <div class="error-message">Пожалуйста, введите корректный номер телефона.</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Электронная почта (E-mail)</label>
                    <input type="email" name="email" id="email" class="form-input" placeholder="example@mail.ru"
                        required>
                    <div class="error-message">Введите корректный адрес электронной почты.</div>
                </div>

                <div class="form-group">
                    <label class="form-label">Ваш вопрос или описание задачи</label>
                    <textarea name="message" id="message" class="form-input" placeholder="Опишите кратко вашу задачу..."
                        required></textarea>
                    <div class="error-message">Пожалуйста, напишите текст вашего обращения.</div>
                </div>

                <button type="submit" class="btn btn-submit">Получить консультацию</button>
            </form>
        </div>
    </section>

    <!-- Админ-панель -->
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <section id="admin-panel">
        <div class="container">
            <h2 style="color:var(--color-white); margin-bottom:1.5rem;">🛠 Панель управления</h2>

            <div style="display:flex; gap:1rem; margin-bottom:1rem; flex-wrap:wrap">
                <button class="btn" style="background:var(--color-yellow); color: var(--color-dark);" onclick="loadRequests('all')">Все заявки</button>
                <button class="btn" style="background:var(--color-yellow); color: var(--color-dark);" onclick="loadRequests('new')">Только новые</button>
                <button class="btn" style="background:#64748B; color: white;" onclick="loadUsers()">Пользователи</button>
            </div>

            <div id="admin-content" style="background:var(--color-dark-accent); padding:1.5rem; border-radius:0.75rem">
                <p style="color:var(--color-text-light)">Выберите действие выше для загрузки данных.</p>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <footer class="footer">
        <div class="container footer-inner">
            <center>
                <div>
                    <a href="index.php">
                        <img src="img/logo.webp" alt="Цитрус" class="logo">
                    </a>
                    <p class="footer-desc">Официальный партнер Фирмы «1С». Экспертный аудит и автоматизация.</p>
                    <a class="contact-phone" href="tel:+74912517677">+7 (4912) 51-76-77</a><br>
                    <a href="mailto:office@citrzn.ru" class="contact-phone">office@citrzn.ru</a><br><br>
                    <div class="copyright">© 2026 ООО «Цитрус». Все права защищены.</div>
                </div>
            </center>
        </div>
    </footer>


    <div id="auth-modal" class="modal">
        <div class="modal-content">
            <span class="modal-close" onclick="closeAuthModal()">&times;</span>

            <div class="auth-tabs">
                <div class="auth-tab active" onclick="switchAuthTab('login')">Вход</div>
                <div class="auth-tab" onclick="switchAuthTab('register')">Регистрация</div>
            </div>

            <form id="login-form" class="auth-form active" action="auth.php" method="POST">
                <input type="hidden" name="action" value="login">
                <div class="form-group">
                    <label class="form-label">Логин</label>
                    <input type="text" name="login" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-input" required>
                </div>
                <button type="submit" class="btn btn-submit">Войти</button>
            </form>

            <form id="register-form" class="auth-form" action="auth.php" method="POST">
                <input type="hidden" name="action" value="register">
                <div class="form-group">
                    <label class="form-label">Логин</label>
                    <input type="text" name="login" class="form-input" required minlength="3">
                </div>
                <div class="form-group">
                    <label class="form-label">e-mail</label>
                    <input type="TEXT" name="e-mail" class="form-input" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Пароль</label>
                    <input type="password" name="password" class="form-input" required minlength="6">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Повтор пароля</label>
                    <input type="password" name="confirm_password" class="form-input" required>
                </div>
                <button type="submit" class="btn btn-submit">Зарегистрироваться</button>
            </form>
        </div>
    </div>


 <script>

function openAuthModal(tab = 'login') {
    const modal = document.getElementById('auth-modal');
    if (!modal) return;
    modal.style.display = 'flex';
    _switchAuthTab(tab);
    document.body.style.overflow = 'hidden';
}

function closeAuthModal() {
    const modal = document.getElementById('auth-modal');
    if (!modal) return;
    modal.style.display = 'none';
    document.body.style.overflow = '';
}

function _switchAuthTab(tab) {
    document.querySelectorAll('.auth-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
    if (tab === 'login') {
        document.querySelectorAll('.auth-tab')[0]?.classList.add('active');
        document.getElementById('login-form')?.classList.add('active');
    } else {
        document.querySelectorAll('.auth-tab')[1]?.classList.add('active');
        document.getElementById('register-form')?.classList.add('active');
    }
}

function loadRequests(filter) { _loadRequests(filter); }
function loadUsers() { _loadUsers(); }

if (window.location.hash === '#admin-panel') {
    const panel = document.getElementById('admin-panel');
    if (panel && !panel.classList.contains('active')) {
        panel.classList.add('active');
        setTimeout(() => {
            panel.scrollIntoView({behavior: 'smooth'});
            _loadRequests('all');
        }, 300);
    }
}

async function _loadRequests(filter = 'all') {
    const content = document.getElementById('admin-content');
    if (!content) return;
    content.innerHTML = '<p style="color:var(--color-text-light);text-align:center;padding:2rem">Загрузка заявок...</p>';
    
    try {
        const response = await fetch('admin-api.php?action=requests&filter=' + encodeURIComponent(filter));
        if (!response.ok) throw new Error('HTTP ' + response.status);
        const data = await response.json();
        
        if (data.error) {
            content.innerHTML = '<p style="color:#fca5a5;text-align:center;padding:2rem">' + escapeHtml(data.error) + '</p>';
            return;
        }
        if (!Array.isArray(data) || data.length === 0) {
            content.innerHTML = '<p style="color:var(--color-text-light);text-align:center;padding:2rem">Заявок не найдено</p>';
            return;
        }
        
        let html = '<div style="overflow-x:auto"><table class="admin-table"><thead><tr>' +
            '<th>ID</th><th>Клиент</th><th>Контакты</th><th>Сообщение</th><th>Статус</th><th>Действие</th></tr></thead><tbody>';
        data.forEach(function(req) {
            const shortMsg = req.message && req.message.length > 40 ? escapeHtml(req.message.substring(0, 40)) + '...' : escapeHtml(req.message || '');
            html += '<tr>' +
                '<td style="font-weight:600">#' + (req.id || '') + '</td>' +
                '<td>' + escapeHtml(req.username || '—') + '</td>' +
                '<td><small style="color:var(--color-text-light)">' + escapeHtml(req.email || '') + '<br>' + escapeHtml(req.phone || '') + '</small></td>' +
                '<td><small>' + shortMsg + '</small></td>' +
                '<td><span class="status-badge status-' + (req.status === 'new' ? 'new' : req.status === 'email_sent' ? 'sent' : 'closed') + '">' + 
                    escapeHtml(req.status === 'new' ? 'новая' : req.status === 'email_sent' ? 'отправлено' : 'закрыта') + '</span></td>' +
                '<td><select onchange="_updateRequestStatus(' + (req.id || 0) + ', this.value)" style="padding:0.4rem 0.6rem;border-radius:0.5rem;background:var(--color-dark);color:white;border:1px solid #334155;font-size:0.8rem">' +
                    '<option value="new"' + (req.status === 'new' ? ' selected' : '') + '>Новая</option>' +
                    '<option value="email_sent"' + (req.status === 'email_sent' ? ' selected' : '') + '>Отправлено</option>' +
                    '<option value="closed"' + (req.status === 'closed' ? ' selected' : '') + '>Закрыта</option>' +
                    '</select></td></tr>';
        });
        html += '</tbody></table></div>';
        content.innerHTML = html;
    } catch (e) {
        console.error('Load requests error:', e);
        content.innerHTML = '<p style="color:#fca5a5;text-align:center;padding:2rem">Ошибка загрузки</p>';
    }
}

async function _updateRequestStatus(id, status) {
    try {
        const response = await fetch('admin-api.php?action=update_request_status', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id: id, status: status})
        });
        if (!response.ok) throw new Error('HTTP ' + response.status);
        _loadRequests('all');
    } catch (e) {
        console.error('Update status error:', e);
        alert('Не удалось обновить статус');
    }
}

async function _loadUsers() {
    const content = document.getElementById('admin-content');
    if (!content) return;
    content.innerHTML = '<p style="color:var(--color-text-light);text-align:center;padding:2rem">Загрузка пользователей...</p>';
    
    try {
        const response = await fetch('admin-api.php?action=users');
        if (!response.ok) throw new Error('HTTP ' + response.status);
        const data = await response.json();
        
        if (data.error) {
            content.innerHTML = '<p style="color:#fca5a5;text-align:center;padding:2rem">' + escapeHtml(data.error) + '</p>';
            return;
        }
        if (!Array.isArray(data) || data.length === 0) {
            content.innerHTML = '<p style="color:var(--color-text-light);text-align:center;padding:2rem">Пользователей не найдено</p>';
            return;
        }
        
        let html = '<div style="overflow-x:auto"><table class="admin-table"><thead><tr>' +
            '<th>ID</th><th>Логин</th><th>Роль</th><th>Статус</th><th>Регистрация</th><th>Действия</th></tr></thead><tbody>';
        data.forEach(function(u) {
            const isAdmin = u.id == <?= json_encode($_SESSION['user_id'] ?? 0) ?>;
            html += '<tr>' +
                '<td>#' + (u.id || '') + '</td>' +
                '<td>' + escapeHtml(u.login || '—') + '</td>' +
                '<td><select onchange="_updateUserRole(' + u.id + ', this.value)" ' + (isAdmin ? 'disabled' : '') + ' style="padding:0.3rem 0.6rem;border-radius:0.5rem;background:var(--color-dark);color:white;border:1px solid #334155;font-size:0.8rem">' +
                    '<option value="user"' + (u.role === 'user' ? ' selected' : '') + '>Пользователь</option>' +
                    '<option value="admin"' + (u.role === 'admin' ? ' selected' : '') + '>Админ</option>' +
                    '</select></td>' +
                '<td><span style="color:' + (u.is_active ? '#22c55e' : '#ef4444') + ';font-weight:600">' + 
                    (u.is_active ? 'Активен' : 'Заблокирован') + '</span></td>' +
                '<td><small>' + (u.created_at ? new Date(u.created_at).toLocaleDateString('ru-RU') : '—') + '</small></td>' +
                '<td>' + (isAdmin ? '<small style="color:#64748b">—</small>' : 
                    '<button onclick="_toggleUserActive(' + u.id + ', ' + (u.is_active ? 0 : 1) + ')" style="padding:0.3rem 0.6rem;margin-right:0.3rem;border-radius:0.5rem;border:none;font-size:0.8rem;cursor:pointer;background:' + (u.is_active ? '#f59e0b' : '#22c55e') + ';color:white">' + 
                    (u.is_active ? 'Заблокировать' : 'Разблокировать') + '</button>' +
                    '<button onclick="_deleteUser(' + u.id + ')" style="padding:0.3rem 0.6rem;border-radius:0.5rem;border:none;font-size:0.8rem;cursor:pointer;background:#ef4444;color:white">Удалить</button>') +
                '</td></tr>';
        });
        html += '</tbody></table></div>';
        content.innerHTML = html;
    } catch (e) {
        console.error('Load users error:', e);
        content.innerHTML = '<p style="color:#fca5a5;text-align:center;padding:2rem">Ошибка загрузки</p>';
    }
}

async function _updateUserRole(id, role) {
    if (!confirm('Изменить роль пользователя?')) return;
    try {
        const response = await fetch('admin-api.php?action=update_user_role', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id: id, role: role})
        });
        const result = await response.json();
        if (result.error) throw new Error(result.error);
        _loadUsers();
    } catch (e) {
        console.error('Update role error:', e);
        alert('Ошибка: ' + (e.message || 'Не удалось изменить роль'));
    }
}

async function _toggleUserActive(id, active) {
    const action = active ? 'разблокировать' : 'заблокировать';
    if (!confirm('Вы действительно хотите ' + action + ' этого пользователя?')) return;
    try {
        const response = await fetch('admin-api.php?action=toggle_user_active', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id: id, active: active})
        });
        const result = await response.json();
        if (result.error) throw new Error(result.error);
        _loadUsers();
    } catch (e) {
        console.error('Toggle active error:', e);
        alert('Ошибка: ' + (e.message || 'Не удалось изменить статус'));
    }
}

async function _deleteUser(id) {
    if (!confirm('⚠️ Вы действительно хотите удалить этого пользователя? Все его заявки будут отвязаны.')) return;
    try {
        const response = await fetch('admin-api.php?action=delete_user', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({id: id})
        });
        const result = await response.json();
        if (result.error) throw new Error(result.error);
        _loadUsers();
    } catch (e) {
        console.error('Delete user error:', e);
        alert('Ошибка: ' + (e.message || 'Не удалось удалить пользователя'));
    }
}

function escapeHtml(text) {
    if (text === null || text === undefined) return '';
    const div = document.createElement('div');
    div.textContent = String(text);
    return div.innerHTML;
}

document.addEventListener('DOMContentLoaded', function () {
    
    // === Контактная форма ===
    const contactForm = document.getElementById('contactForm');
    const phoneInput = document.getElementById('phone');
    
    if (phoneInput) {
        phoneInput.addEventListener('input', function () {
            const matrix = "+7 (___) ___-__-__";
            let i = 0, def = matrix.replace(/\D/g, ""), val = this.value.replace(/\D/g, "");
            if (def.length >= val.length) val = def;
            this.value = matrix.replace(/./g, function (a) {
                return /[_\d]/.test(a) && i < val.length ? val.charAt(i++) : (i >= val.length ? "" : a);
            });
        });
    }
    
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            let isValid = true;
            document.querySelectorAll('.form-input').forEach(function(input) {
                input.classList.remove('invalid');
                const err = input.parentElement?.querySelector('.error-message');
                if (err) err.style.display = 'none';
            });
            const username = document.getElementById('username');
            if (username && username.value.trim().length < 2) { _showError(username); isValid = false; }
            if (phoneInput && phoneInput.value.replace(/\D/g, '').length < 11) { _showError(phoneInput); isValid = false; }
            if (!isValid) e.preventDefault();
        });
    }
    function _showError(el) {
        if (!el) return;
        el.classList.add('invalid');
        const err = el.parentElement?.querySelector('.error-message');
        if (err) err.style.display = 'block';
    }
    
    const headerInner = document.querySelector('.header-inner');
    const navMenu = document.querySelector('.nav-menu');
    if (headerInner && navMenu) {
        let burger = document.querySelector('.burger-menu');
        if (!burger) {
            burger = document.createElement('div');
            burger.className = 'burger-menu';
            burger.innerHTML = '<span class="burger-line"></span><span class="burger-line"></span><span class="burger-line"></span>';
            headerInner.appendChild(burger);
        }
        burger.addEventListener('click', function(e) {
            e.stopPropagation();
            this.classList.toggle('active');
            navMenu.classList.toggle('active');
        });
        document.querySelectorAll('.nav-link, .btn-header').forEach(function(link) {
            link.addEventListener('click', function() {
                burger.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
        document.addEventListener('click', function(e) {
            if (!e.target.closest('.header-inner') && navMenu.classList.contains('active')) {
                burger.classList.remove('active');
                navMenu.classList.remove('active');
            }
        });
    }

    const authModal = document.getElementById('auth-modal');
    const loginBtn = document.querySelector('.btn-header[href="#auth-modal"]');
    if (loginBtn && authModal) {
        loginBtn.addEventListener('click', function(e) {
            e.preventDefault();
            openAuthModal('login');
        });
    }
    const closeBtn = authModal?.querySelector('.modal-close');
    if (closeBtn) closeBtn.addEventListener('click', closeAuthModal);
    if (authModal) {
        authModal.addEventListener('click', function(e) {
            if (e.target === authModal) closeAuthModal();
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && authModal.style.display === 'flex') closeAuthModal();
        });
    }
    document.querySelectorAll('.auth-tab').forEach(function(tab, index) {
        tab.addEventListener('click', function() { _switchAuthTab(index === 0 ? 'login' : 'register'); });
    });
    
    document.querySelectorAll('#admin-panel .btn').forEach(function(btn) {
        btn.addEventListener('click', function() {
            if (this.textContent.includes('Все заявки')) _loadRequests('all');
            else if (this.textContent.includes('Только новые')) _loadRequests('new');
            else if (this.textContent.includes('Пользователи')) _loadUsers();
        });
    });
    
    <?php if (isset($_SESSION['error'])): ?>
        (function(){ const msg = '<?php echo addslashes($_SESSION['error']); unset($_SESSION['error']); ?>'; if (msg) alert(msg); })();
    <?php endif; ?>
    <?php if (isset($_SESSION['success'])): ?>
        (function(){ const msg = '<?php echo addslashes($_SESSION['success']); unset($_SESSION['success']); ?>'; if (msg) alert(msg); })();
    <?php endif; ?>
    <?php if (isset($_GET['auth_error']) || isset($_SESSION['auth_redirect'])): ?>
        (function(){ openAuthModal('login'); <?php unset($_SESSION['auth_redirect']); ?> })();
    <?php endif; ?>
});
</script>

</body>

</html>