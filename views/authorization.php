<?php
session_start();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Вход - Система учета книг</title>
    <link rel = "stylesheet" href = "../public/css/style.css">
</head>
<body  class="body_registration">


<form action="../handle_authorization.php" method="POST">
    <div class="form_registration">
        <h1>Вход</h1>
        <br>
        <div>
            <label for="login">Логин:</label><br>
            <input type="text" id="login" name="login">
        </div>
        <br>
        <div>
            <label for="password">Пароль:</label><br>
            <input type="password" id="password" name="password">
        </div>
        <br>
        <br>
        <div>
            <button type="submit">Зарегистрироваться</button>
        </div>
        <?php
        if (isset($_SESSION['error_message'])) {
            echo '<p style="color: red;">' . ($_SESSION['error_message']) . '</p>';
            unset($_SESSION['error_message']);
        }
        if (isset($_SESSION['success_message'])) {
            echo '<p style="color: green;">' . ($_SESSION['success_message']) . '</p>';
            unset($_SESSION['success_message']);
        }
        ?>
    </div>
</form>

</body>
</html>