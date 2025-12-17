<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Проект — Учебный Проект</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/project.css">


</head>

<body>

<!-- ШАПКА -->
<?php
include 'backend/crud.php';
include 'header.php';
global $user;
if (!$user) {
    header('Location: login.php');
    exit;
}
$project = get_project_by_id($_GET['id']);
$author = get_user_by_id($project['user_id']);
$user_data = get_user_by_uid();
$user_rating = get_user_rating_by_id($project['id'],$project['user_id']);

?>
    <!-- ОСНОВНОЙ КОНТЕНТ -->
    <div class="container">

        <div class="project-page">

            <!-- ЛЕВЫЙ БЛОК: КАРТИНКА И ТЕКСТ -->
            <div class="project-content">
                <?php if($project['image_url']): ?>
                    <img src="<?php echo htmlspecialchars($project['image_url'])?>" alt="Проект" class="project-image">
                <?php else: ?>
                    <img src="images/project-plug.jpg" alt="Проект" class="project-image">
                <?php endif; ?>
                <h2><?php echo htmlspecialchars($project['name'])?></h2>
                <p><?php echo htmlspecialchars($project['description'])?></p>
            </div>

            <!-- ПРАВЫЙ БЛОК: АВТОР, ГИТ, ОЦЕНКА -->
            <div class="project-sidebar">
                <div class="author-info">
                    <?php if($author['profile_image']): ?>
                        <div class="author-photo">
                            <img src="<?php echo htmlspecialchars($author['profile_image']); ?>" alt="Автор">
                        </div>
                    <?php else: ?>
                        <div class="author-photo">
                            <img src="images/plug.jpg" alt="Автор">
                        </div>
                    <?php endif; ?>
                    <?php if($author['first_name'] and $author['last_name']): ?>
                        <h2><?php echo htmlspecialchars($author['first_name'] .' '. $author['last_name']) ?></h2>
                    <?php elseif($author['first_name']): ?>
                        <h2><?php  echo htmlspecialchars($author['first name']) ?></h2>
                    <?php else: ?>
                        <h2><?php echo htmlspecialchars($author['username']) ?></h2>
                    <?php endif; ?>
                </div>

                <div class="project-links">
                    <a href="<?php echo htmlspecialchars($project['github_url'])?>" target="_blank" class="btn-github">GitHub</a>
                </div>

                <div class="rating-section">
                    <p>Оцените проект:</p>

                    <!-- Если оценка уже поставлена — показываем это -->
                    <?php if ($user_rating): ?>
                        <div class="already-rated">
                            🟢 Уже оценено: <strong><?php echo htmlspecialchars($user_rating['rate']); ?></strong> / 5
                        </div>
                    <?php else: ?>

                    <form method="POST" action="backend/views.php?action=rate_project">
                        <input type="hidden" name="project_id" value="<?php echo (int)$project['id']; ?>">
                        <input type="hidden" name="user_id" value="<?php echo (int)$user_data['id']; ?>">


                        <button type="button" class="btn-rating-select" data-value="1">1</button>
                        <button type="button" class="btn-rating-select" data-value="2">2</button>
                        <button type="button" class="btn-rating-select" data-value="3">3</button>
                        <button type="button" class="btn-rating-select" data-value="4">4</button>
                        <button type="button" class="btn-rating-select" data-value="5">5</button>


                        <input type="hidden" name="rating" id="selected-rating" value="">


                        <button type="submit" id="submit-rating-btn" class="btn-rate-link" disabled>💬 Отправить отзыв</button>
                    </form>


                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>

    </div>

    <!-- ФУТЕР -->
    <footer>
        <p>&copy; 2025 Учебный Проект. Все права защищены.</p>
    </footer>

</body>
<script src="script/project.js"></script>
</html>