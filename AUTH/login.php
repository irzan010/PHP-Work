<?php
require 'db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            header("Location: dashboard.php");
            exit();
        }
        else {
            $error = "Invalid email or password.";
        }
    }
    else {
        $error = "Invalid email or password.";
    }
    $stmt->close();
}
?>
 




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Welcome Back</h2>
        <p class="subtitle">Login to view your dynamic dashboard</p>

        <?php if (isset($_GET['registered'])): ?>
            <div class="alert" style="background: rgba(34,197,94,0.2); border-color:#22c55e; color:#bbf7d0;">
                Registration successful! Please login.
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="ali@example.com" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <button type="submit">Login</button>
        </form>

        <div class="link-text">
            Don't have an account? <a href="signup.php">Sign up</a>
        </div>
    </div>
</body>
</html>