<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Регистрация — Учебный Проект</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/register.css">

</head>

<body>

<!-- ШАПКА -->
<?php
include 'header.php'
?>

<!-- ШАПКА -->

    <!-- ОСНОВНОЙ КОНТЕНТ -->
    <div class="container">

        <div class="auth-form">
            <h2>Регистрация</h2>

            <form action="backend/register.php" method="POST">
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
                            title="Логин должен содержать от 3 до 30 символов: только буквы, цифры и символ подчеркивания"
                    >
                </div>

                <div class="form-group">
                    <label for="email">Почта</label>
                    <input
                            type="email"
                            id="email"
                            name="email"
                            required
                            title="Введите корректный email"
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

                <div class="form-group">
                    <label for="confirm-password">Повторите пароль</label>
                    <input
                            type="password"
                            id="confirm-password"
                            name="confirm-password"
                            required
                            title="Пароли должны совпадать"
                    >
                </div>

                <button type="submit" class="btn-submit">Зарегистрироваться</button>
            </form>

            <div class="auth-links">
                <p>Уже зарегистрированы?</p>
                <a href="../login.php" class="btn-login">Войти</a>
            </div>
        </div>

    </div>

    <!-- ФУТЕР  -->
    <footer>
        <p>&copy; 2025 Учебный Проект. Все права защищены.</p>
    </footer>

</body>
</html>