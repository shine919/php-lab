<?php
include 'db_con.php';
include 'helper.php';
session_start();
function auth()
{
    global $pdo;
    if (isset($_SESSION['uid'])) {
        $user_agent = $_SERVER['HTTP_USER_AGENT'];
        $stmt = $pdo->prepare("SELECT * FROM users WHERE session_id =:session_id and id =:id and user_agent =:user_agent");
        $stmt->execute(['session_id'=>$_SESSION['uid'],'id'=>decode_data($_SESSION['uid']),'user_agent'=>$user_agent]);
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
