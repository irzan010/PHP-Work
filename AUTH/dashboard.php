<!-- <!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="card">
        <div class="avatar-wrapper">
            <img src="uploads/<?= htmlspecialchars($user['profile_pic'])?>" alt="Profile Picture" class="avatar">
   
        </div>

      

        <div class="badge">
            
        </div>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</body>

</html> -->



<?php
require 'db.php';

// Protect the route: kick out unauthenticated users
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user details & image filename dynamically from DB
$stmt = $conn->prepare("SELECT full_name, email, profile_pic, created_at FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="card">
        <div class="avatar-wrapper">
            <img src="uploads/<?= htmlspecialchars($user['profile_pic']) ?>" alt="Profile Picture" class="avatar">
        </div>

        <h2><?= htmlspecialchars($user['full_name']) ?></h2>
        <p class="subtitle" style="margin-bottom: 12px;"><?= htmlspecialchars($user['email']) ?></p>

        <div class="badge">
            Member since <?= date("M Y", strtotime($user['created_at'])) ?>
        </div>

        <a href="logout.php" class="logout-btn">Logout</a>
    </div>
</body>

</html>