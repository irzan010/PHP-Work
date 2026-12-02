<?php
session_start();

if(!isset($_SESSION['id'])){
    header("Location: login_process.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<body>
    <h1>welcome <?php echo htmlspecialchars($_SESSION['firstname']);?></h1>

    <p>You have successfully logged in!</p>

<a href="logout_process.php">Logout</a>
</body>
</html>