
<?php
require_once "config/db.php";

$message = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    $stmt = mysqli_prepare($conn,
        "SELECT user_id, name, email, password, role FROM users WHERE email = ?"
    );

    if (!$stmt) {
        die("Query error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    mysqli_stmt_bind_result(
        $stmt,
        $user_id,
        $name,
        $db_email,
        $hashed_password,
        $role
    );

    if (mysqli_stmt_fetch($stmt)) {

        if (password_verify($password, $hashed_password)) {

            session_regenerate_id(true);

            $_SESSION["user_id"] = $user_id;
            $_SESSION["name"] = $name;
            $_SESSION["role"] = $role;

            mysqli_stmt_close($stmt);

            header("Location: dashboard.php");
            exit();

        } else {
            $message = "Incorrect password.";
        }

    } else {
        $message = "Email not registered.";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Notes - Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }

        body {
            background: #eef3fb;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-container {
            width: 900px;
            max-width: 100%;
            min-height: 520px;
            display: flex;
            background: white;
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 10px 35px rgba(0,0,0,0.12);
        }

        .left-panel {
            width: 45%;
            background: linear-gradient(135deg, #123c80, #2878d0);
            color: white;
            padding: 55px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left-panel h1 {
            font-size: 32px;
            margin-bottom: 20px;
        }

        .left-panel p {
            line-height: 1.7;
            color: #e5efff;
        }

        .right-panel {
            width: 55%;
            padding: 55px 45px;
        }

        .right-panel h2 {
            color: #173b70;
            font-size: 30px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 30px;
        }

        label {
            display: block;
            margin: 18px 0 8px;
            color: #333;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #d5dce8;
            border-radius: 8px;
            outline: none;
            font-size: 15px;
        }

        input:focus {
            border-color: #2878d0;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #2168bb;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: bold;
            margin-top: 25px;
            cursor: pointer;
        }

        button:hover {
            background: #164c91;
        }

        .message {
            margin-top: 15px;
            color: #c62828;
            text-align: center;
        }

        .register-link {
            text-align: center;
            margin-top: 25px;
            color: #666;
        }

        .register-link a {
            color: #2168bb;
            text-decoration: none;
            font-weight: bold;
        }

        @media(max-width: 650px) {
            .login-container {
                flex-direction: column;
            }

            .left-panel, .right-panel {
                width: 100%;
            }

            .left-panel {
                padding: 35px;
            }

            .right-panel {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="login-container">

    <div class="left-panel">
        <h1>Student Notes Sharing System</h1>
        <p>
            Welcome back! Access your study materials,
            share knowledge and learn together with
            other students.
        </p>
    </div>

    <div class="right-panel">

        <h2>Welcome Back!</h2>
        <p class="subtitle">Login to your student account</p>

        <form method="POST" action="login.php">

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email"
                   required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Enter your password"
                   required>

            <button type="submit">Login</button>

        </form>

        <?php if ($message != "") { ?>
            <p class="message">
                <?php echo htmlspecialchars($message); ?>
            </p>
        <?php } ?>

        <div class="register-link">
            Don't have an account?
            <a href="register.php">Register Now</a>
        </div>

    </div>

</div>

</body>
</html>
