
<?php
include "backend/check_auth.php";
global $user;

?>
<header>
    <div class="nav-left">
        <ul>
            <li><a href="index.php">Главная</a></li>
            <?php if ($user): ?>
                <li><a href="gallery.php">Работы</a></li>
            <?php endif; ?>
            <li><a href="authors.php">Авторы</a></li>
            <li><a href="about.php">О нас</a></li>
        </ul>
    </div>
    <div class="nav-right">
        <ul>
            <?php
            if ($user):?>
                <li><a href="add_project.php">Добавить проект</a></li>
                <li><a href="profile.php?username=<?php echo htmlspecialchars($user)?>">Профиль</a></li>
                <li><a href="backend/logout.php">Выйти</a></li>
            <?php else: ?>
                <li><a href="login.php">Вход</a></li>
                <li><a href="register.php">Регистрация</a></li>
            <?php endif; ?>
        </ul>
    </div>
</header>
