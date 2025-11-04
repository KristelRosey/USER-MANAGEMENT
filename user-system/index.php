<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
$user = $_SESSION['user'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"/>
  <style>
    body {
      background: linear-gradient(135deg, #222, #444);
      color: #ffc107;
      font-family: 'Poppins', sans-serif;
    }
    .container {
      margin-top: 40px;
    }
    .card {
      background: rgba(0,0,0,0.7);
      border-radius: 15px;
      padding: 20px;
    }
  </style>
</head>
<body>
<div class="container">
  <h2>Hello there, <span class="text-warning"><?= htmlspecialchars($user['username']) ?></span></h2>
  <div class="card mt-4">
    <h4>Profile</h4>
    <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
    <p><strong>First Name:</strong> <?= htmlspecialchars($user['firstname']) ?></p>
    <p><strong>Last Name:</strong> <?= htmlspecialchars($user['lastname']) ?></p>
    <p><strong>Admin:</strong> <?= $user['is_admin'] ? '✔️' : '❌' ?></p>
  </div>

  <?php if($user['is_admin']): ?>
  <div class="card mt-4">
      <h4>Admin Panel</h4>
      <p>Welcome, you have full admin privileges!</p>
      <a href="all_users.php" class="btn btn-warning">Manage Users</a>
  </div>
  <?php endif; ?>

  <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
</div>
</body>
</html>
