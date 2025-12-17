<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавить проект — Учебный Проект</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/add_project.css">

</head>
<body>

<?php
include 'header.php';
global $user;
if (!$user) {
    header('Location: login.php');
    exit;
}
?>

<!-- ОСНОВНОЙ КОНТЕНТ -->
<div class="container">

    <div class="auth-form">
        <h2>Добавить новый проект</h2>

        <form action="backend/views.php?action=add_project" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="project-name">Название проекта</label>
                <input type="text" id="project-name" name="name" placeholder="Калькулятор, Таймер, Список дел..." required>
            </div>

            <div class="form-group">
                <label for="project-description">Описание</label>
                <textarea id="project-description" name="description" rows="5" placeholder="Опишите проект, технологии, особенности..." required></textarea>
            </div>

            <div class="form-group">
                <label for="github-url">Ссылка на GitHub</label>
                <input type="url" id="github-url" name="github_url" placeholder="https://github.com/ваш-проект" required>
            </div>

            <div class="form-group">
                <label for="project-image">Изображение проекта</label>
                <input type="file" id="project-image" name="project-image" accept="image/*">
            </div>



            <button type="submit" class="btn-submit">Добавить проект</button>
        </form>

    </div>

</div>


<footer>
    <p>&copy; 2025 Учебный Проект. Все права защищены.</p>
</footer>

</body>
</html>
