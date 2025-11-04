<?php
require_once('db/db.php');
$result = $con->query("SELECT id, lname , fname , mname , login, number , email , role FROM `users`");
$information = $result->fetch_all(MYSQLI_ASSOC);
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
                <h1 class="hello">Привет, Администратор</h1>
            </div>
        </div>
        <div class="container admin text-center col-lg-6">
            <div class="row align-items-center">
                <h1>Список пользователей</h1>
                <table class="table">
                    <tr>
                        <th>Фамилия</th>
                        <th>Имя</th>
                        <th>Отчество</th>
                        <th>Логин</th>
                        <th>Номер</th>
                        <th>Email</th>
                        <th>Роль</th>
                        <th>Изменить роль</th>
                    </tr>
                    <?php foreach ($information as $info): ?>
                        <tr>
                            <td><?php echo $info['lname']; ?></td>
                            <td><?php echo $info['fname']; ?></td>
                            <td><?php echo $info['mname']; ?></td>
                            <td><?php echo $info['login']; ?></td>
                            <td><?php echo $info['number']; ?></td>
                            <td><?php echo $info['email']; ?></td>
                            <td><?php echo $info['role']; ?></td>
                            <td>
                                <form action="php/change_role.php" method="POST">
                                    <input type="hidden" name="user_id" value="<?php echo $info['id'] ?>">
                                    <select name="editrole">
                                        <option value="admin">admin</option>
                                        <option value="user">user</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary">Изменить роль</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </table>
            </div>
        </div>
    </div>
</body>
</html>
