<?php

require_once __DIR__ . '/config.php';

$errors = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name']);
  $login = trim($_POST['login']);
  $email = trim($_POST['email']);
  $password = $_POST['password'];
  $confirm = $_POST['confirm'];

  if (empty($name) || empty($login) || empty($email) || empty($password) || empty($confirm)) {
    $errors = 'Заполните все поля';
  }

  if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors = 'Введите корректный email';
  }

  if (strlen($password) < 8) {
    $errors = 'Введите пароль больше 8 символов';
  }

  if ($password !== $confirm) {
    $errors = 'Пароли не совпадают';
  }



  if (empty($errors)) {
    $stmt = $pdo->prepare("SELECT id FROM users WHERE login = ? OR email = ?");
    $stmt->execute([$login, $email]);
    if ($stmt->fetch()) {
      $errors = 'Пользователь с таким логином и паролем существует';
    }
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (name, login, email, password_hash) VALUES (?,?,?,?)");

    if ($stmt->execute([$name, $login, $email, $hash])) {
      header("Location: lk.php");
      exit;
    } else {
      header("Location: registration.php");
      exit;
    }
  }
}
