
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Работы — Учебный Проект</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/gallery.css">

   
</head>

<body>

<!-- ШАПКА -->
<?php
include 'header.php';
include 'backend/crud.php';
global $user;
if (!$user) {
    header('Location: login.php');
    exit;

}
$popular_projects = get_limit_projects(3,false);
$random_projects = get_limit_projects(6,true);
?>

    <!-- ОСНОВНОЙ КОНТЕНТ -->
    <div class="container">

        <h1>Работы — Учебный Проект</h1>

        <!-- ПОПУЛЯРНЫЕ РАБОТЫ -->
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

        
        <section class="random-section">
            <h2>🎲 Случайные работы</h2>
            <div class="grid">
                <?php foreach ($random_projects as $project): ?>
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
    <script src="script/gallery.js"></script>
</body>
</html>