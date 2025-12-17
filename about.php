<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>О нас — Учебный Проект</title>
    <link rel="stylesheet" href="css/about.css">
    <link rel="stylesheet" href="css/style.css">

</head>



<body>

<!-- ШАПКА -->
<?php
include 'header.php'
?>

    <!-- ОСНОВНОЙ КОНТЕНТ -->
    <div class="container">

        <!-- БОЛЬШАЯ КАРТИНКА -->
        <img src="images/tehnology.jpg" alt="О нас" class="hero-image">

        <!-- ТЕКСТ О НАС -->
        <section class="about-text">
            <h2>О проекте</h2>
            <p>Учебный Проект — это платформа для демонстрации и обмена учебными работами студентов. Здесь вы найдёте примеры проектов по программированию, веб-разработке, дизайну и другим дисциплинам.</p>
            <p>Цель проекта — помочь студентам делиться опытом, получать обратную связь и вдохновляться работами других.</p>
            <p>Мы верим, что обучение становится эффективнее, когда оно открытое и совместное.</p>
        </section>

        <!-- КОНТАКТЫ -->
        <section class="contacts-section">
            <h2>Свяжитесь с нами</h2>
            <div class="contact-item">
                📧 <strong>Email:</strong> <a href="mailto:info@учебныйпроект.рф">info@учебныйпроект.рф</a>
            </div>
            <div class="contact-item">
                📞 <strong>Телефон:</strong> +7 (999) 123-45-67
            </div>
            <div class="contact-item">
                💼 <strong>Telegram:</strong> <a href="https://t.me/uchebny_proekt">@uchebny_proekt</a>
            </div>
            <div class="contact-item">
                🌐 <strong>GitHub:</strong> <a href="https://github.com/uchebny-proekt">github.com/uchebny-proekt</a>
            </div>
        </section>

    </div>

    
    <footer>
        <p>&copy; 2025 Учебный Проект. Все права защищены.</p>
    </footer>

</body>
</html>