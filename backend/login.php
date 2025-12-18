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
            $user_agent = $_SERVER['HTTP_USER_AGENT'];
            $encoded_data = encode_data($data_string);
            $stmt = $pdo->prepare("UPDATE users SET session_id =:session_id,user_agent =:user_agent WHERE id = :id");
            $stmt->execute(['session_id'=>$encoded_data,'user_agent'=>$user_agent,'id'=> $user['id']]);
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