<?php
session_start();
require_once('db/db.php');
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];
$sql = "SELECT * FROM `users` WHERE id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("s", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();
if (!$row) {
    echo "Пользователь не найден";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="main">
        <div class="offset-lg-2 exit">
            <button class="btn btn-primary" onclick="document.location='main.php'">Выход</button>
        </div>
        <div class="container admin col-lg-6">
            <div class="row align-items-center">
                <h1 class="hello">Привет, <?php echo $row['fname']; ?></h1>
            </div>
        </div>
        <div class="container admin text-center col-lg-6">
            <div class="row align-items-center">
            </div>
        </div>
    </div>
</body>
</html>
