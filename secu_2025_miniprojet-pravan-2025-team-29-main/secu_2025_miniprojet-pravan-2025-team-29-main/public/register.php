<?php


require_once "../src/auth.php";
require_once "../src/db.php";

$error   = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName       = trim($_POST['first_name']);
    $lastName        = trim($_POST['last_name']);
    $email           = trim($_POST['email']);
    $password        = $_POST['password'];
    $passwordConfirm = $_POST['password_confirm'];

    if (!$firstName || !$lastName || !$email || !$password || !$passwordConfirm) {
        $error = "Veuillez remplir tous les champs.";
    } elseif ($password !== $passwordConfirm) {
        $error = "Les mots de passe ne correspondent pas.";
    } else {
        $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        if ($stmt->fetch()) {
            $error = "Un compte existe déjà avec cet email.";
        } else {
            
            $stmtPerson = $pdo->prepare("INSERT INTO person (first_name, last_name, email) VALUES (:first_name, :last_name, :email)");
            $stmtPerson->execute([
                ':first_name' => $firstName,
                ':last_name'  => $lastName,
                ':email'      => $email
            ]);
            $personId = $pdo->lastInsertId();

            
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmtUser = $pdo->prepare("INSERT INTO users (person_id, email, password_hash, role) VALUES (:person_id, :email, :password_hash, 'client')");
            $stmtUser->execute([
                ':person_id' => $personId,
                ':email'     => $email,
                ':password_hash' => $hash
            ]);

            $success = "Compte créé. Vous pouvez maintenant vous connecter.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Inscription - Librairie en ligne</title>
<link rel="stylesheet" href="assets/register.css">
</head>
<body>
    <form class="form" method="POST" action="register.php">
        <p class="title">Register</p>
        <p class="message">Signup now and get full access to our app.</p>

        <?php if ($error) echo "<p style='color:red;'>$error</p>"; ?>
        <?php if ($success) echo "<p style='color:green;'>$success</p>"; ?>

        <div class="flex">
            <label>
                <input class="input" type="text" name="first_name" required>
                <span>Firstname</span>
            </label>
            <label>
                <input class="input" type="text" name="last_name" required>
                <span>Lastname</span>
            </label>
        </div>

        <label>
            <input class="input" type="email" name="email" required>
            <span>Email</span>
        </label>
        <label>
            <input class="input" type="password" name="password" required>
            <span>Password</span>
        </label>
        <label>
            <input class="input" type="password" name="password_confirm" required>
            <span>Confirm password</span>
        </label>

        <button class="submit" type="submit">Submit</button>
        <p class="signin">Already have an account? <a href="login.php">Signin</a></p>
    </form>
</body>
</html>
