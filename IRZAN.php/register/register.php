
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up Form</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: linear-gradient(
                135deg, #667eea, #764ba2, #ff758c
            );
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 480px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0,0,0,0.2);
        }

        h2 {
            text-align: center;
            color: white;
            font-size: 32px;
            margin-bottom: 10px;
        }

        .subtitle {
            text-align: center;
            color: #eee;
            margin-bottom: 30px;
        }

        .input-group {
            margin-bottom: 18px;
        }

        .input-group label {
            display: block;
            color: white;
            margin-bottom: 8px;
            font-size: 14px;
            font-weight: 600;
        }

        .input-group input {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid transparent;
            outline: none;
            border-radius: 10px;
            background: rgba(255,255,255,0.9);
            font-size: 15px;
            transition: 0.3s ease;
        }

        .input-group input:focus {
            border-color: #ff758c;
            background: white;
            box-shadow: 0 0 12px rgba(255,117,140,0.5);
            transform: translateY(-2px);
        }

        .register-btn {
            width: 100%;
            padding: 15px;
            margin-top: 10px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #ff758c, #ff416c);
            color: white;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .register-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255,65,108,0.4);
        }

        .login-link {
            text-align: center;
            margin-top: 22px;
            color: white;
            font-size: 14px;
        }

        .login-link a {
            color: #fff;
            font-weight: bold;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .container {
                padding: 25px 20px;
            }

            h2 {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

    <div class="container">

        <h2>Create Account</h2>
        <p class="subtitle">Join us today! It only takes a minute.</p>

        <form action="connect.php" method="POST">
        <!-- ye sara name ke attribute ahm ha q ka ye aga connect.php aur table sa connect hona ha -->
            <div class="input-group">
                <label for="name">First Name</label>
                <input type="text" id="name" name="firstname"
                    placeholder="Enter your first name" required>
            </div>

            <div class="input-group">
                <label for="lastname">Last Name</label>
                <input type="text" id="lastname" name="lastname"
                    placeholder="Enter your last name" required>
            </div>

            <div class="input-group">
                <label for="email">Email Address</label>
                <input type="email" id="email" name="email"
                    placeholder="Enter your email" required>
            </div>

            <div class="input-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password"
                    placeholder="Create a password" required>
            </div>

            <div class="input-group">
                <label for="phone">Phone Number</label>
                <input type="tel" id="phone" name="number"
                    placeholder="Enter your phone number" required>
            </div>

            <button type="submit" class="register-btn" name="btn">
                Register Now
            </button>

        </form>

        <p class="login-link">
            Already have an account?
            <a href="#">Login</a>
        </p>

    </div>

</body>
</html>
