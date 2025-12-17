<?php
global $pdo;
include 'db_con.php';
include 'helper.php';

session_start();

$error  = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];


    if (empty($username) || empty($password)) {
        $error = "Логин и пароль обязательны!";
    }

    elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $username)) {
        $error = "Неверный формат логина. Используйте от 3 до 30 символов: буквы, цифры и _";
    }

    elseif (strlen($password) < 6) {
        $error = "Пароль должен быть не менее 6 символов.";
    }
    else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $data_string = $user['id'];
            $encoded_data = encode_data($data_string);
            $stmt = $pdo->prepare("UPDATE users SET session_id = ? WHERE id = ?");
            $stmt->execute([$encoded_data, $user['id']]);
            $_SESSION['uid'] = $encoded_data;
            header('Location: ../index.php');
            exit;
        } else {
            $error = 'Неверный пароль или логин';
        }
    }
}

if ($error) {
    header('Location: ../login.php?error=' . urlencode($error));  // urlencode!
    exit;
}
?>