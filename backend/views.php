<?php
include 'db_con.php';
include 'crud.php';
session_start();
$action = $_GET['action'];
switch ($action) {
    case 'edit_profile':
        edit_profile();
        break;
    case 'add_project':
        add_project();
        break;
    case 'rate_project':
        rate_project();
        break;
}




function edit_profile() {
    global $pdo;
    $user = get_user_by_uid();
    $params = [];
   foreach ($_POST as $key => $value) {
       if($value){
           if($key == "password"){
               $params[] = "password_hash=:password_hash";
               $params_data['password_hash'] = password_hash($value, PASSWORD_DEFAULT);
               continue;
           }
           $params[] = "$key=:$key";
           $params_data[$key] = $value;
       }

   }

    if($_FILES['avatar']){
        $upload_dir = '/users-avatars/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        $allowedTypes = ['jpeg', 'png'];
        $ext = pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION);
        if(!in_array($ext, $allowedTypes)){
            exit;
        }
        $filename = 'users-avatars/' . $user['username'] . '-avatar'. '.' .$ext;
        move_uploaded_file($_FILES['avatar']['tmp_name'], ('../' . $filename));
        $params[] = "profile_image=:profile_image";
        $params_data['profile_image'] = $filename;

    }

    $query = "UPDATE users SET " .implode(',',$params)  . " WHERE id = :id";
    $stmt = $pdo->prepare($query);
    $params_data['id'] = $user['id'];
    $stmt->execute($params_data);
}

function rate_project() {
    global $pdo;

    $rate = (int)$_POST['rating'];
    $user_id = $_POST['user_id'];
    $project_id = $_POST['project_id'];
    if( (0 > $rate) or ($rate>5) ){
        return 'error';
    }
    $query = "SELECT * FROM reviews WHERE user_id = :user_id AND project_id = :project_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['user_id' => $user_id, 'project_id' => $project_id]);
    $res = $stmt->fetchAll();
    if(count($res) > 0){
        return 'error';
    }
    $query = "INSERT INTO reviews (user_id,project_id,rate) VALUES(:user_id,:project_id,:rate)";
    $stmt = $pdo->prepare($query);
    $params_data = ['user_id' => $user_id,'project_id' => $project_id,'rate' => $rate];
    $stmt->execute($params_data);

    $query = "SELECT COALESCE(SUM(rate), 0) AS total,COALESCE(COUNT(rate), 0) AS coun FROM reviews WHERE project_id = :project_id";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['project_id' => $project_id]);
    $res = $stmt->fetch();
    $sum = $res['total'];
    $count = $res['coun'];
    $avg = $sum / $count;

    $query = "UPDATE projects SET grade = :grade WHERE id = :project_id";
    $stmt = $pdo->prepare($query);
    $params_data = ['grade' => $avg, 'project_id' => $project_id];
    $stmt->execute($params_data);


}

?>