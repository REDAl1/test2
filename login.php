<?php
session_start();
require_once('db/db.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login = $_POST['login'];
    $pass = $_POST['pass'];
    $repass = $_POST['repass'];
    $role = '';
    if (empty($login) || empty($pass) || empty($repass)) {
        echo 'Заполните все поля';
    } else {
        if ($pass != $repass) {
            echo 'Пароли не совпадают';
        } else {
            $sql = "SELECT * FROM `users` WHERE login = '$login' AND pass = '$pass'";
            $result = $con->query($sql);
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    $_SESSION['user_id'] = $row['id'];
                    $_SESSION['user_role'] = $row['role'];
                    if ($row['role'] == 'admin') {
                        header('Location: admin.php');

                    } else {
                        header('Location: user.php');
                    }
                }
            } else {
                echo "нет такого пользователя";
            }
        }
    }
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
    <div class="container col-lg-3 text-center">
        <div class="align-items-start admin">
            <button type="submit" onclick="document.location='main.php'" class="btn btn-primary">Главная</button>
            <button type="submit" onclick="document.location='news.php'" class="btn btn-primary">Новости</button>
            <button type="submit" onclick="document.location='index.php'" class="btn btn-primary">Регистрация</button>
            <button type="submit" onclick="document.location='login.php'" class="btn btn-primary">Вход</button>
        </div>
    </div>
    <div class="container col-lg-3 text-center">
        <div class="align-items-start admin">
            <h1>Вход</h1>
            <form method="post" action="" class="row form-gap">
                <input type="text" name="login" id="login" placeholder="login">
                <input type="password" name="pass" id="pass" placeholder="Пароль">
                <input type="password" name="repass" id="repass" placeholder="Повторите пароль">
                <button type="submit" class="btn btn-primary">Войти</button>
            </form>
        </div>
    </div>
</body>

</html>