<?php
//include 'backend/check_auth.php';
include 'backend/crud.php';
//if (!$_GET['username']) {
//    header('Location: error.php');
//    exit;
//    //dodelat
//}

$user_arr = get_user_by_username($_GET['username']);
$projects = get_project_by_user_id($user_arr['id']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Профиль</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/profile.css">
</head>
<body>

<!-- ШАПКА -->
<?php
include 'header.php'
?>

<!-- ОСНОВНОЙ КОНТЕНТ -->
<div class="container">

    <div class="profile-page">

        <!-- ЛЕВЫЙ БЛОК: ФОТО -->
        <?php if($user_arr['profile_image']): ?>
            <div class="profile-photo">
                <img src="<?php echo htmlspecialchars($user_arr['profile_image']); ?>" alt="Profile image">
            </div>
        <?php else: ?>
            <div class="profile-photo">
                <img src="images/plug.jpg" alt="Profile image">
            </div>
        <?php endif; ?>

        <!-- ПРАВЫЙ БЛОК: ИНФОРМАЦИЯ -->
        <div class="profile-info">
            <div class="profile-info">
                <?php if($user_arr['first_name'] and $user_arr['last_name']): ?>
                <h2><?php echo htmlspecialchars($user_arr['first_name'] .' '. $user_arr['last_name']) ?></h2>
                <?php elseif($user_arr['first_name']): ?>
                    <h2><?php  echo htmlspecialchars($user_arr['first name']) ?></h2>
                <?php else: ?>
                    <h2><?php echo htmlspecialchars($user_arr['username']) ?></h2>
                <?php endif; ?>
            <div class="profile-stats">
                <span class="rating">⭐️ 4.9 / 5</span>
                <a href="edit_profile.php" class="btn-edit">Редактировать профиль</a>
            </div>
            <p>Студентка факультета программирования. Создаю полезные и красивые веб-проекты.</p>
            <p>Участвую в конкурсах, люблю чистый код и хорошую документацию.</p>
        </div>

    </div>
    </div>
    <!-- БЛОК С ПРОЕКТАМИ ПОЛЬЗОВАТЕЛЯ -->
        <?php if ($projects): ?>:
            <section class="user-projects">
                <h2>Мои проекты</h2>
                <div class="grid">
                    <?php foreach($projects as $project): ?>
                    <div class="work-card fade-in">
                        <h3><?php echo htmlspecialchars($project['name'])?></h3>
                        <p><?php echo htmlspecialchars($project['description'])?></p>
                        <div class="popularity">⭐️<?php echo htmlspecialchars($project['grade'])?></div>
                        <a href="project.php?id=<?php echo htmlspecialchars($project['id'])?>">Подробнее</a>

                    </div>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>



<!-- ФУТЕР -->
<footer>
    <p>&copy; 2025 Учебный Проект. Все права защищены.</p>
</footer>

<script src="script/gallery.js"></script>
</body>
</html>
