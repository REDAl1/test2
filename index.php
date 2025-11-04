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
            <h1>Регистрация</h1>
            <form method="post" action="" class="row form-gap">
                <input type="text" name="lname" id="lname" placeholder="Фамилия">
                <input type="text" name="fname" id="fname" placeholder="Имя">
                <input type="text" name="mname" id="mname" placeholder="Отчество">
                <input type="text" name="login" id="bday" placeholder="login">
                <input type="number" name="number" id="bday" placeholder="number">
                <input type="email" name="email" id="email" placeholder="email">
                <input type="password" name="pass" id="pass" placeholder="Пароль">
                <input type="password" name="repass" id="repass" placeholder="Повторите пароль">
                <button type="submit" class="btn btn-primary">Зарегистрирвоаться</button>
            </form>
        </div>
    </div>
</body>
</html>
<?php
require_once('db/db.php');
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $lname = $_POST['lname'];
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $login = $_POST['login'];
    $number = $_POST['number'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $repass = $_POST['repass'];
    if (empty($lname) || empty($fname) || empty($mname) || empty($login) || empty($number) || empty($email) || empty($pass) || empty($repass)) {
        echo '<script>';
        echo 'alert("Заполните все поля")';
        echo '</script>';
    } else {
        if ($pass != $repass) {
            echo 'Пароли не совпадают';
        } else {
            if (strlen($pass) < 8) {
                echo 'Пароль должен быть не менее 8 символов';
            } elseif (!preg_match_all('/[А-Я]/', $lname)) {
                echo 'ФИО должно быть кирилицей';
            } elseif (!preg_match_all('/[А-Я]/', $fname)) {
                echo 'ФИО должно быть кирилицей';
            } elseif (!preg_match_all('/[А-Я]/', $mname)) {
                echo 'ФИО должно быть кирилицей';
            } elseif (!preg_match('/[A-Z]/', $pass)) {
                echo 'Пароль должен содержать хотя бы одну заглавную букву';
            } elseif (!preg_match('/[a-z]/', $pass)) {
                echo 'Пароль должен содержать хотя бы одну строчную букву';
            } elseif (!preg_match('/[0-9]/', subject: $pass)) {
                echo 'Пароль должен содержать хотя бы одну цифру';
            } else {
                $check_email_sql = "SELECT id FROM `users` WHERE email = '$email'";
                $result = $con->query($check_email_sql);
                if ($result->num_rows > 0) {
                    echo 'Этот email уже зарегистрирован';
                } else {
                    $sql = "INSERT INTO `users` (lname,fname,mname,login,number,email,pass) VALUES ('$lname', '$fname', '$mname', '$login', '$number', '$email', '$pass')";
                    if ($con->query($sql) === TRUE) {
                        echo 'ЗАЕБИСЬ';
                    } else {
                        echo 'Ошибка' . $con->error;
                    }
                }
            }
        }
    }
}

?>