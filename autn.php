<?php

require_once __DIR__ . '/config.php';

$errors = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $login = trim($_POST['login']);
  $password = $_POST['password'];

  if (empty($login) || empty($password)) {
    $errors = 'Заполните все поля';
  }

  $stmt = $pdo->prepare("SELECT id, login, password_hash, role FROM users WHERE login = ?");
  $stmt->execute([$login]);
  $user = $stmt->fetch();
  if ($user && password_verify($password, $user['password_hash'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['login'];
    $_SESSION['role'] = $user['role'];
    if ($user['role'] === 'admin') {
      header("Location: admin.php");
    } else {
      header("Location: lk.php");
      exit;
    }
  } else {
    header("Location: authorization.php");
    exit;
  }
}
