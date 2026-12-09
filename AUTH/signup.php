<?php
require 'db.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = trim($_POST['full_name']);
    $email     = trim($_POST['email']);
    $password  = $_POST['password'];

    // File upload handling
    $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
    $file_name   = $_FILES['profile_pic']['name'];
    $file_tmp    = $_FILES['profile_pic']['tmp_name'];
    $file_ext    = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

    if (!in_array($file_ext, $allowed_ext)) {
        $error = "Only JPG, JPEG, PNG, and WEBP images are allowed.";
    } else {
        // Generate unique filename so files never overwrite each other
        $new_file_name = uniqid("user_", true) . "." . $file_ext;
        $upload_path   = "uploads/" . $new_file_name;

        // Hash password securely
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert into DB using Prepared Statement
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, profile_pic) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $full_name, $email, $hashed_password, $new_file_name);

        if ($stmt->execute()) {
            move_uploaded_file($file_tmp, $upload_path);
            header("Location: login.php?registered=1");
            exit();
        } else {
            $error = "Email already registered or database error.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Create Account</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="card">
        <h2>Create Account</h2>
        <p class="subtitle">Register with your profile picture</p>

        <?php if ($error): ?>
            <div class="alert"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <!-- enctype is mandatory for file uploads -->
        <form method="POST" enctype="multipart/form-data">
            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="full_name" placeholder="Ali Raza" required>
            </div>
            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email" placeholder="ali@example.com" required>
            </div>
            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="••••••••" required>
            </div>
            <div class="input-group">
                <label>Profile Picture</label>
                <input type="file" name="profile_pic" accept="image/*" required>
            </div>
            <button type="submit">Sign Up</button>
        </form>

        <div class="link-text">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
</body>
</html>