
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Редактировать профиль — Учебный Проект</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/edit_profile.css">

</head>
<body>

<!-- ШАПКА -->
<?php
include 'header.php'
?>
<?php
global $user;
if (!$user) {
    header('Location: login.php');
    exit;
}
?>
<!-- ОСНОВНОЙ КОНТЕНТ -->
<div class="container">

    <div class="auth-form">
        <h2>Редактировать профиль</h2>

        <form action="backend/views.php?action=edit_profile" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="first-name">Имя</label>
                <input type="text" id="first-name" name="first_name" value="Анна" required>
            </div>

            <div class="form-group">
                <label for="last-name">Фамилия</label>
                <input type="text" id="last-name" name="last_name" value="Иванова" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="anna@example.com" required>
            </div>

            <div class="form-group">
                <label for="username">Логин</label>
                <input type="text" id="username" name="username" value="annai" required>
            </div>

            <div class="form-group">
                <label for="password">Пароль (оставьте пустым, чтобы не менять)</label>
                <input type="password" id="password" name="password">
            </div>

            <div class="form-group">
                <label for="confirm-password">Подтвердите пароль</label>
                <input type="password" id="confirm-password" name="confirm_password">
            </div>

            <div class="form-group">
                <label for="avatar">Загрузить фото</label>
                <input type="file" id="avatar" name="avatar" accept="image/*">
            </div>

            <button type="submit" class="btn-submit">Сохранить изменения</button>
        </form>

    </div>

</div>

<!-- ФУТЕР -->
<footer>
    <p>&copy; 2025 Учебный Проект. Все права защищены.</p>
</footer>

</body>
</html>
