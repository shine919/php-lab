<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Учебный Проект</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/index.css">

    
</head>

<body>

<!-- ШАПКА -->
<?php
include 'backend/crud.php';
include 'header.php';
$popular_projects = get_limit_projects(6,false);
?>

    <!-- ОСНОВНОЙ КОНТЕНТ -->
    <div class="container">

        <!-- БЛОК С КАРТИНКОЙ И ТЕКСТОМ -->
        <section class="hero-section">
            <div class="hero-image">
                <img src="images/index.jpg" alt="Проект">
            </div>
            <div class="hero-text">
                <h2>Добро пожаловать в «Учебный Проект»</h2>
                <p>Здесь собраны работы по программированию и разработке. Каждый проект — это шаг к новым знаниям.</p>
                <p>Изучайте, комментируйте, вдохновляйтесь!</p>
            </div>
        </section>

        <!-- БЛОК С ПРИМЕРАМИ / ПРОЕКТАМИ -->
        <section class="popular-section">
            <h2>🔥 Самые популярные</h2>
            <div class="grid">
                <?php foreach ($popular_projects as $project): ?>
                    <div class="work-card fade-in">
                        <h3><?php echo htmlspecialchars($project['name'])?></h3>
                        <p><?php echo htmlspecialchars($project['description'])?></p>
                        <div class="popularity">⭐️<?php echo htmlspecialchars($project['grade'])?></div>
                        <a href="project.php?id=<?php echo htmlspecialchars($project['id'])?>">Подробнее</a>
                    </div>
                <?php endforeach; ?>
            </div>

        </section>

    </div>

    <!-- ФУТЕР -->
    <footer>
        <p>&copy; 2025 Учебный Проект. Все права защищены.</p>
    </footer>

</body>
</html>