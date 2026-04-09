<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT u.*, r.role_name 
                           FROM asm_users u 
                           JOIN asm_user_role ur ON u.user_id = ur.user_id 
                           JOIN asm_role r ON ur.role_id = r.role_id 
                           WHERE u.email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role_name'];

        if ($user['role_name'] == 'Admin') {
            header("Location: admin_dashboard.php");
        } elseif ($user['role_name'] == 'Restaurant Owner') {
            header("Location: merchant_dashboard.php");
        } else {
            header("Location: index.php");
        }
    } else {
        $error = "Invalid credentials.";
    }
}
?>
<!-- HTML giữ nguyên -->

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Foodies - Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="auth-container">
        <h2>Login to Foodies</h2>
        <?php if(isset($_GET['msg'])) echo "<p class='success'>Account created! Please login.</p>"; ?>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit">Login</button>
        </form>
        <p>New user? <a href="register.php">Register now</a></p>
    </div>
</body>
</html>