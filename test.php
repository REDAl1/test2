<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <div class="main">
        <div class="container">
            <div class="wrapper">
                <div class="form-header">
                    <h1>Регистрация</h1>
                </div>
                <form method="post" action="" class="form-input" id="registrationForm">
                    <input type="text" name="lname" id="lname" placeholder="Фамилия">
                    <input type="text" name="fname" id="fname" placeholder="Имя">
                    <input type="text" name="mname" id="mname" placeholder="Отчество">
                    <input type="date" name="bday" id="bday" placeholder="День рождения">
                    <input type="email" name="email" id="email" placeholder="email">
                    <input type="password" name="pass" id="pass" placeholder="Пароль">
                    <input type="password" name="repass" id="repass" placeholder="Повторите пароль">
                    <button type="submit" class="form-input-button-reg">Зарегистрирвоаться</button>
                    <a href="login.php" class="form-input-button-log">Есть аккаунт?</a>
                </form>
            </div>
        </div>
    </div>
    <script>
        function validateForm() {
            const lname = document.getElementById('lname').value;
            const fname = document.getElementById('fname').value;
            const mname = document.getElementById('mname').value;
            const bday = document.getElementById('bday').value;
            const email = document.getElementById('email').value;
            const pass = document.getElementById('pass').value;
            const repass = document.getElementById('repass').value;
            if (!lname || !fname || !mname || !bday || !email || !pass || !repass) {
                alert('Заполните все поля');
                return false;
            }
            else if (pass !== repass) {
                alert('Пароли не совпадают');
                return false;
            }
            else if (pass.length < 8) {
                alert('Пароль должен быть не менее 8 символов');
                return false;
            }
            else if (!/[A-Z]/.test(pass)) {
                alert('Пароль должен содержать хотя бы одну заглавную букву');
                return false;
            }
            else if (!/[a-z]/.test(pass)) {
                alert('Пароль должен содержать хотя бы одну строчную букву');
                return false;
            }
            else if (!/[0-9]/.test(pass)) {
                alert('Пароль должен содержать хотя бы одну цифру');
                return false;
            }
            return true;
        }
        document.getElementById('registrationForm').addEventListener('submit', function (event) {
            if (!validateForm()) {
                event.preventDefault();
            }
        });
    </script>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    registerUser();
}
function registerUser() {
    require_once('db/db.php');
    $lname = $_POST['lname'];
    $fname = $_POST['fname'];
    $mname = $_POST['mname'];
    $bday = $_POST['bday'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $repass = $_POST['repass'];

   $check_email_sql = "SELECT id FROM `users` WHERE email = '$email'";
    $result = $con->query($check_email_sql);
    if ($result->num_rows > 0) {
        echo '<script>';
        echo 'alert("Этот email уже зарегистрирован")';
        echo '</script>';
    } else {
        $sql = "INSERT INTO `users` (lname,fname,mname,bday,email,pass) VALUES ('$lname', '$fname', '$mname', '$bday', '$email', '$pass')";
        if ($con->query($sql) === TRUE) {
            echo '<script>';
            echo 'alert("Регистрация успешна!")';
            echo '</script>';
        } else {
            echo '<script>';
            echo 'alert("Ошибка: ")' . $con->error;
            echo '</script>';
        } 
    }
}
?>