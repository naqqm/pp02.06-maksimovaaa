<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Страница не найдена (404) — Цитрус</title>
    <link rel="stylesheet" href="style/style.css">
    <style>
        .error-num {
            font-size: clamp(8rem, 15vw, 12rem);
            font-weight: 900;
            line-height: 1;
            background: linear-gradient(135deg, #1c2635 30%, #dc3545 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 1rem;
            letter-spacing: -0.05em;
        }
        .error-container {
            padding: 8rem 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }
    </style>
</head>
<body>

    <header class="header">
        <div class="container header-inner">
            <a href="index.php" class="logo-link">
                <img src="img/logo2.png" alt="Цитрус" class="logo">
            </a>
            <nav class="nav-menu">
                <a href="index.php#1c" class="nav-link">1С:Франчайзи</a>
                <a href="index.php#tax" class="nav-link">Налоговая консультация</a>
                <a href="HR.php" class="nav-link">Кадровый учет</a>
            </nav>
            <div class="header-cta">
                <a href="login.php" class="btn btn-header">Авторизация</a>
            </div>
        </div>
    </header>

    <section class="section bg-white">
        <div class="container">
            <div class="error-container">
                <div class="error-num">404</div>
                
                <span class="section-tag tag-red">Упс! Что-то пошло не так</span>
                
                <h1 class="section-title" style="margin-top: 1.5rem; margin-bottom: 1rem;">Страница не найдена</h1>
                
                <p class="hero-subtitle" style="max-width: 580px; margin: 0 auto 2.5rem auto; color: #475569; font-size: 1.1rem; line-height: 1.6;">
                    К сожалению, запрашиваемая страница перемещена, удалена или её никогда не существовало. Проверьте правильность ввода адреса или вернитесь на главную.
                </p>
                
                <a href="index.php" class="btn btn-hero" style="padding: 1rem 2.5rem;">Вернуться на главную</a>
            </div>
        </div>
    </section>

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

</body>
</html>