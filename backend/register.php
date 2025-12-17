<?php
global $pdo;
include 'db_con.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm-password'];


    if (empty($username) || empty($email) || empty($password) || empty($confirm_password)) {
        $error = 'Все поля обязательны!';
    }

    elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        $error = 'Логин должен содержать от 3 до 30 символов: только буквы, цифры и символ подчеркивания';
    }

    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Некорректный email';
    }

    elseif (strlen($password) < 6) {
        $error = 'Пароль должен быть не короче 6 символов';
    }

    elseif ($password !== $confirm_password) {
        $error = 'Пароли не совпадают';
    }
    else {

        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->fetch()) {
            $error = 'Пользователь с таким логином или email уже существует!';
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash) VALUES (?, ?, ?)");
            $stmt->execute([$username, $email, $hashed_password]);
            $success = 'Регистрация успешна!';
        }
    }

    if ($success) {
        header('Location: ../login.php');
        exit;
    } else {
        header('Location: ../register.php?error=' . urlencode($error));
        exit;
    }
}
?>