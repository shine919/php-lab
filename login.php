<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Вход — Учебный Проект</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">

</head>

<body>

<!-- ШАПКА -->
<?php
include 'header.php'
?>

    <!-- ОСНОВНОЙ КОНТЕНТ -->
    <div class="container">

        <div class="auth-form">
            <h2>Вход</h2>

            <form action="backend/login.php" method="POST">
                <div class="form-group">
                    <label for="username">Логин</label>
                    <input
                            type="text"
                            id="username"
                            name="username"
                            required
                            minlength="3"
                            maxlength="30"
                            pattern="[A-Za-z0-9_]{3,30}"
                            title="Логин должен содержать от 3 до 30 символов: буквы, цифры и символ подчеркивания"
                    >
                </div>

                <div class="form-group">
                    <label for="password">Пароль</label>
                    <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            minlength="6"
                            maxlength="128"
                            title="Пароль должен содержать минимум 6 символов"
                    >
                </div>

                <button type="submit" class="btn-login">Войти</button>
            </form>

            <div class="auth-links">
                <p>Нет аккаунта?</p>
                <a href="register.php" class="btn-register">Зарегистрироваться</a>
            </div>
        </div>

    </div>

    <!-- ФУТЕР  -->
    <footer>
        <p>&copy; 2025 Учебный Проект. Все права защищены.</p>
    </footer>

</body>
</html>