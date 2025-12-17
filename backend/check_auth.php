<?php
include 'db_con.php';

session_start();
function auth()
{
    global $pdo;
    if (isset($_SESSION['uid'])) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE session_id = ?");
        $stmt->execute([$_SESSION['uid']]);
        if ($user = $stmt->fetch()) {

            return $user['username'];
        }
    }
    else{
        return false;
    }
}

$user = auth()
?>
