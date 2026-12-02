<?php
session_start();
$db = mysqli_connect("localhost", "root", "", "students");

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query = "SELECT * FROM 26-05b WHERE email = ?";

    $stmt = mysqli_prepare($db, $query);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) == 1){
        $row = mysqli_fetch_assoc($result);

        if($password ==$row['Password']){
            $_SESSION['id'] = $row['ID'];
            $_SESSION['firstname'] = $row['Name'];
            $_SESSION['email'] = $row['Email'];

            header("Location: dashboard.php");
            exit();
        } else{
            echo"<script>
            alert('Incorrect Password!');
            window.location='login_process.php';
            </script>";
        }
    } else{
        echo "<script>
        alert('Email Not Found!');
        window.location = 'login_process.php';
        </script>";
    }

}
?>

<!DOCTYPE html>
<html>

<head>
    <title>User Login</title>
    <link rel="stylesheet" href="css/bootstrap.css">

    <style>
        body {
            background: linear-gradient(135deg, #141e30, #243b55);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial;
        }

        .login-box {
            background: white;
            padding: 35px;
            border-radius: 15px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 10px 35px rgba(0, 0, 0, 0.3);
        }

        .login-box h2 {
            text-align: center;
            font-weight: bold;
            color: #243b55;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: gray;
            margin-bottom: 30px;
        }

        .form-control {
            height: 45px;
            border-radius: 7px;
        }

        .btn-login {
            width: 100%;
            background: #243b55;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 7px;
            font-size: 16px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #141e30;
            color: white;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
        }

        .register-link a {
            color: #243b55;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="login-box">

        <h2>Welcome Back!</h2>

        <p class="subtitle">Login to your account</p>

        <form action="login_process.php" method="POST">

            <div class="form-group">
                <label>Email Address</label>
                <input
                    type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter your email"
                    required>
            </div>

            <br>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    required>
            </div>

            <br>

            <button type="submit" name="login" class="btn-login">
                Login Now
            </button>

        </form>

        <div class="register-link">
            Don't have an account?
            <a href="register.php">Sign Up</a>
        </div>

    </div>

</body>

</html>