<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
</head>

<body>

  <form action="reg.php" method="POST">
    <input type="text" placeholder="Введите имя" name="name">
    <input type="text" placeholder="Введите логин" name="login">
    <input type="email" placeholder="Введите email" name="email">
    <input type="password" placeholder="Введите пароль" name="password">
    <input type="password" placeholder="Повторите пароль" name="confirm">
    <button type="submit">Зарегистрироваться</button>
    <p><a href="authorization.php">Есть аккаунт? Войти</a></p>


  </form>
</body>

</html>