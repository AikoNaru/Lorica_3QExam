<?php
session_start();

$error   = '';
$success = '';

if (isset($_GET['registered'])) {
    $success = 'Account created! You can now log in.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === $_SESSION['registered_user'] && $password === $_SESSION['registered_pass']) {
        $_SESSION['logged_in']   = true;
        $_SESSION['current_user'] = $username;
        header('Location: homepage.php');
        exit;
    } else {
        $error = 'Invalid credentials, please try again.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Login – Aiko-Anime</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

<nav>
  <a href="index.php" class="logo">&#9670; Aiko-Anime</a>
  <div class="nav-links">
    <a href="login.php" class="active">Login</a>
    <a href="register.php">Register</a>
  </div>
</nav>

<div class="auth-wrapper">
  <div class="auth-card">
    <h2>Welcome Back</h2>
    <p class="subtitle">Sign in to your Aiko-Anime account</p>

    <?php if ($error): ?>
      <div class="error-msg"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="success-msg"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
      <div class="form-group">
        <label for="username">Username</label>
        <input type="text" id="username" name="username" placeholder="Enter your username" required />
      </div>
      <div class="form-group">
        <label for="password">Password</label>
        <input type="password" id="password" name="password" placeholder="Enter your password" required />
      </div>
      <button type="submit" class="form-submit">Sign In</button>
    </form>

    <div class="auth-footer">
      Don't have an account? <a href="register.php">Register</a>
    </div>
  </div>
</div>

</body>
</html>
