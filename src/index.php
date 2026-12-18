<?php
require __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name'])) {
  $stmt = $pdo->prepare('INSERT INTO user (name) VALUES (:name)');
  $stmt->execute(['name' => trim($_POST['name'])]);
  header('Location: /');
  exit;
}

$users = $pdo->query('SELECT id, name FROM user ORDER BY id DESC')->fetchAll();
?>
<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <title>Users - de03</title>
</head>
<body>
  <h1>Danh sách user-ca 2</h1>
  <form method="post">
    <input type="text" name="name" placeholder="Nhập tên..." required>
    <button type="submit">Thêm</button>
  </form>
  <ul>
    <?php foreach ($users as $u): ?>
      <li>#<?= htmlspecialchars((string)$u['id']) ?> - <?= htmlspecialchars($u['name']) ?></li>
    <?php endforeach; ?>
  </ul>
</body>
</html>
