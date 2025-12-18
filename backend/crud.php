<?php
include 'db_con.php';

function get_user_by_uid(){
    try {

        global $pdo;
        $id = decode_data($_SESSION['uid']);
        $stmt = $pdo->prepare("SELECT id,username,email,role,first_name,last_name,profile_image,rating FROM users WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $user = $stmt->fetch();

        return $user;
    }
    catch (Exception $e) {
        header('HTTP/1.0 403 Forbidden');
    }

}
function get_user_by_id($id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT username,first_name,last_name,profile_image  FROM users WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $user = $stmt->fetch();
    return $user;
}
function get_user_by_username($username){
    try {

        global $pdo;
        $stmt = $pdo->prepare("SELECT id,username,email,first_name,last_name,profile_image FROM users WHERE username = :username");
        $stmt->execute(['username' => $username]);
        $user = $stmt->fetch();

        return $user;
    }
    catch (Exception $e) {
        header('HTTP/1.0 404 Not Found');
    }

}
function get_project_by_id($id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM projects WHERE id = :id");
    $stmt->execute(['id' => $id]);
    $project = $stmt->fetch();
    return $project;
}
function get_six_authors()
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM users  WHERE users.username != 'root' ORDER BY rating ASC LIMIT 6 ");
    $stmt->execute();
    $authors = $stmt->fetchAll();
    return $authors;
}

function add_project(){
    global $pdo;
    $id = decode_data($_SESSION['uid']);

    $user = get_user_by_uid();
    $params = [];
    $params_data = [];
    $params[] = "user_id";
    $params_data[] = $user['id'];
    $params_v=[];
    foreach ($_POST as $key => $value) {
        if($value){
            $params[] = "$key";
            $params_data[] = ":$key";
            $params_v[$key] = $value;
        }
    }

    $query = "INSERT INTO projects (" .implode(',',$params) .") VALUES(" .implode(',',$params_data) . ")";

    $stmt = $pdo->prepare($query);
    $stmt->execute($params_v);
    $new_id = $pdo->lastInsertId();
    if ($_FILES['project-image']){
            $upload_dir = '/projects-avatars/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            $allowedTypes = ['jpeg', 'png'];
            $ext = pathinfo($_FILES['project-image']['name'], PATHINFO_EXTENSION);
            if(!in_array($ext, $allowedTypes)){
                exit;
            }
            $filename = 'projects-avatars/' . $new_id . '-avatar'. '.' .$ext;
            move_uploaded_file($_FILES['project-image']['tmp_name'], ('../' . $filename));
            $query = "UPDATE projects SET image_url=:image_url WHERE id=:id";
            $stmt = $pdo->prepare($query);
            $stmt->execute(['image_url' => $filename, 'id' => $new_id]);
    }
}
function get_limit_projects($limit , $random){

    global $pdo;
    if(!$random){
        $query = "SELECT * FROM projects ORDER BY grade DESC LIMIT :limit ";
    }
    else{
        $query = "SELECT * FROM projects ORDER BY RAND() ASC LIMIT :limit ";
    }
    $stmt = $pdo->prepare($query);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->execute();
    $projects = $stmt->fetchAll();
    return $projects;
}

function get_project_by_user_id($user_id)
{
    global $pdo;
    $query = "SELECT * FROM projects WHERE user_id = :user_id ";
    $stmt = $pdo->prepare($query);
    $stmt->execute(['user_id' => $user_id]);
    $project = $stmt->fetchAll();
    return $project;
}
function get_grade_by_id($project_id,$user_id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT grade FROM projects WHERE id = :id");
    $stmt->execute(['id' => $project_id]);
    $grade = $stmt->fetch();
    return $grade;
}
function get_user_rating_by_id($project_id,$user_id)
{
    global $pdo;
    $stmt = $pdo->prepare("SELECT rate FROM reviews WHERE project_id = :project_id AND user_id = :user_id");
    $stmt->execute(['project_id' => $project_id, 'user_id' => $user_id]);
    $rate = $stmt->fetch();
    return $rate;

}
?>
