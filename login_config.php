
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body><header><h1>Портал «Конференции.РФ»</h1></header>
    <form action="login_config.php" method="POST">
     
    <div class="container">
        <h2>Вход в систему</h2>
        <form method="POST">
            <input name="login" placeholder="Логин" required>
            <input name="pass" type="password" placeholder="Пароль" required>
            <button name="go">Войти</button>
        </form>
        <a href="register.php">Еще не зарегистрированы? Регистрация</a>
    </div>
</form>
</body>
</html>