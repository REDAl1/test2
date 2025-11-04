<?php
session_start();    
require_once('../db/db.php');
if($_SERVER['REQUEST_METHOD'] == "POST") {
    $user_id = $_POST['user_id'];
    $editedRole = $_POST['editrole'];
    $sql = "UPDATE `users` SET role = '$editedRole' WHERE id = '$user_id' ";
    if($con->query($sql) === TRUE){
        header("Location: ../admin.php");
        exit();
    } else {
        echo "Ошибка при изменении роли!";
    }
}
?>