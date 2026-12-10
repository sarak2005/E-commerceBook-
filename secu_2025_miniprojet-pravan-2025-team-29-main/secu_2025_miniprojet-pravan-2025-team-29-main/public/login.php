<?php

require_once "../src/auth.php";
require_once "../src/db.php";


$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if (!$email || !$password) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT user_id, email, password_hash, role FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];

            if ($user['role'] === 'admin') {
                header("Location: admin/admin.php");
            } else {
                header("Location: index.php");
            }
            exit;
        } else {
            $error = "Email ou mot de passe incorrect.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion - Librairie en ligne</title>
<link rel="stylesheet" href="assets/login.css">
</head>
<body>
<div class="container">
  <div class="login-box">
    <h2>Login</h2>
    <form method="POST" action="login.php">
        <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>

        <div class="input-box">
            <input type="email" name="email" required>
            <label>Email</label>
        </div>
        <div class="input-box">
            <input type="password" name="password" required>
            <label>Password</label>
        </div>

        <button class="btn" type="submit">Login</button>
        <div class="signup-link">
            <a href="register.php">Sign Up</a>
        </div>
    </form>
  </div>

  <?php for($i=0;$i<=49;$i++): ?>
    <span style="--i:<?=$i?>;"></span>
  <?php endfor; ?>
</div>
</body>
</html>
