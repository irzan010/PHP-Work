<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $username = "admin";
    $password = "password";

    if($_SERVER["REQUEST_METHOD"]=="POST"){
        $inputUsername=$_POST["username"];
        $inputPassword=$_POST["password"];
        if($inputUsername==$username && $inputPassword == $password){
            echo "<h2> Welcome, $username!</h2>";
        } else{
                echo "<h2> Invalid Username or Password. Please try Again. </h2>";
        }

    }
    ?>
<form method="POST">
    <label>Username:</label>
    <input type="text" id="username" name="username" required> <br> <br>

    <label>Password</label>
    <input type="password" id="password" name="password" required> <br> <br>

    <button type="submit">Login</button>
</form>
</body>
</html>