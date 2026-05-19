<?php

require_once __DIR__ . '/config.php';

$stmt = $pdo->prepare("SELECT name, login, email FROM users WHERE id = ?");
$stmt->execute([$_SESSION['user_id']]);
$user = $stmt->fetch();

$stmt = $pdo->prepare("SELECT * FROM product");
$stmt->execute();
$products = $stmt->fetchAll();

?>

<!DOCTYPE html>
<html lang="en">

<p>Привет мир</p>

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  <link rel="stylesheet" href="style.css">
</head>

<body>
  <div class="container">
    <header class="header">
      <p><?= htmlspecialchars($user['name']);  ?></p>
      <p><?= htmlspecialchars($user['login']); ?></p>
      <p><?= htmlspecialchars($user['email']); ?></p>
      <input type="date">
    </header>
    <main class="main">
      <div class="slider-container">
        <div class="slider-cont">
          <div class="slider">
            <?php foreach ($products as $index => $slide) : ?>
              <div class="slide <?= $index === 0 ? 'active' : ''; ?>">
                <p class="name"><?= htmlspecialchars($slide['name']) ?></p>
                <p class="price"><?= htmlspecialchars($slide['price']) ?></p>
                <p class="description"><?= htmlspecialchars($slide['description']) ?></p>
              </div>
            <?php endforeach; ?>
          </div>
          <button class="button next">Вперед</button>
          <button class="button prev">Назад</button>
        </div>
      </div>
    </main>
  </div>


  <script src="app.js"></script>

</body>

</html>