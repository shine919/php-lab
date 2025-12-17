<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Авторы — Учебный Проект</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/authors.css">
    <style>
        

        
    </style>
</head>

<body>

<!-- ШАПКА -->
<?php
include 'header.php'
?>

    <!-- ОСНОВНОЙ КОНТЕНТ -->
    <div class="container">
        <?php
        include 'backend/crud.php';
        $authors = get_six_authors()
        ?>
        <h1>Авторы — Учебный Проект</h1>

        <section class="authors-grid">
            <!-- Автор 1 -->
            <?php foreach ($authors as $author): ?>
                <div class="author-card">
                        <div class="author-photo">
                            <?php if ($author['profile_image']): ?>
                                <img src="<?php echo $author['profile_image']?>" alt="Валерий Иванов">
                            <?php else: ?>
                                <img src="images/plug.jpg" alt="plug_image">
                    <?php endif; ?>
                        </div>
                    <div class="author-info">
                        <?php if($author['first_name'] and $author['last_name']): ?>
                        <div class="author-name"><?php echo htmlspecialchars($author['first_name'] .' '. $author['last_name']) ?></div>
                        <?php elseif($author['first_name']): ?>
                            <div class="author-name"><?php  echo htmlspecialchars($author['first_name']) ?></div>
                        <?php else: ?>
                            <div class="author-name"><?php echo htmlspecialchars($author['username']) ?> </div>
                        <?php endif; ?>
                        <div class="author-rating">⭐️ 4.9 / 5</div>
                        <a href="profile.php?username=<?php echo htmlspecialchars($author['username']) ?>" class="author-link">Посмотреть работы</a>
                    </div>
                </div>
            <?php endforeach; ?>


        </section>

    </div>

    <!-- ФУТЕР -->
    <footer>
        <p>&copy; 2025 Учебный Проект. Все права защищены.</p>
    </footer>

</body>
</html>