
<?php
require_once "config/db.php";

$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = isset($_POST["name"]) ? trim($_POST["name"]) : "";
    $email = isset($_POST["email"]) ? trim($_POST["email"]) : "";
    $password = isset($_POST["password"]) ? $_POST["password"] : "";
    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)
        || strlen($password) < 8) {
        $message = "Please enter valid details. Password must be at least 8 characters.";
    } else {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $conn,
            "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $hashedPassword);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Account created successfully! You can now log in.";
            $success = true;
        } else {
            $message = mysqli_stmt_errno($stmt) == 1062
                ? "This email is already registered."
                : "Registration failed. Please try again.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create Account | Student Notes</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, sans-serif;
}

body {
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 30px 15px;
    background: linear-gradient(135deg, #eaf2ff, #dce8ff);
}

.container {
    width: 100%;
    max-width: 950px;
    min-height: 570px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    background: white;
    border-radius: 22px;
    overflow: hidden;
    box-shadow: 0 15px 45px rgba(30, 64, 120, 0.15);
}

.left-panel {
    background: linear-gradient(145deg, #123b80, #2878dc);
    color: white;
    padding: 55px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.logo {
    font-size: 25px;
    font-weight: bold;
    margin-bottom: 45px;
}

.left-panel h1 {
    font-size: 34px;
    line-height: 1.3;
    margin-bottom: 18px;
}

.left-panel p {
    font-size: 15px;
    line-height: 1.8;
    color: #e0ecff;
}

.features {
    margin-top: 35px;
    line-height: 2.5;
    font-size: 14px;
}

.right-panel {
    padding: 55px 45px;
}

.right-panel h2 {
    color: #172b4d;
    font-size: 28px;
    margin-bottom: 10px;
}

.subtitle {
    color: #78869a;
    font-size: 14px;
    margin-bottom: 28px;
}

label {
    display: block;
    color: #344563;
    font-size: 13px;
    font-weight: bold;
    margin-bottom: 8px;
}

.input-group {
    margin-bottom: 20px;
}

input {
    width: 100%;
    padding: 14px;
    border: 1px solid #d9e1ee;
    border-radius: 9px;
    outline: none;
    font-size: 14px;
    transition: 0.2s;
}

input:focus {
    border-color: #2878dc;
    box-shadow: 0 0 0 3px rgba(40,120,220,0.1);
}

.password-box {
    position: relative;
}

.password-box input {
    padding-right: 65px;
}

.password-box button {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translateY(-50%);
    border: none;
    background: transparent;
    color: #2878dc;
    cursor: pointer;
    font-size: 12px;
    font-weight: bold;
}

.register-btn {
    width: 100%;
    padding: 15px;
    background: #246bd1;
    color: white;
    border: none;
    border-radius: 9px;
    font-size: 15px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.2s;
}

.register-btn:hover {
    background: #164fa8;
    transform: translateY(-1px);
}

.message {
    margin-bottom: 18px;
    padding: 12px;
    border-radius: 8px;
    font-size: 13px;
    background: #fff0f0;
    color: #b42318;
}

.message.success {
    background: #e9f8ef;
    color: #18743a;
}

.login-link {
    margin-top: 25px;
    text-align: center;
    color: #78869a;
    font-size: 14px;
}

.login-link a {
    color: #246bd1;
    text-decoration: none;
    font-weight: bold;
}

@media(max-width: 700px) {
    .container {
        grid-template-columns: 1fr;
    }

    .left-panel {
        padding: 30px;
    }

    .left-panel h1 {
        font-size: 26px;
    }

    .logo {
        margin-bottom: 20px;
    }

    .right-panel {
        padding: 35px 25px;
    }
}
</style>
</head>

<body>

<div class="container">

    <div class="left-panel">
        <div class="logo">📚 Student Notes</div>

        <h1>Learn Better.<br>Share Knowledge.</h1>

        <p>
            Join our student community and make learning
            easier by sharing notes, resources and knowledge.
        </p>

        <div class="features">
            ✓ Access study materials<br>
            ✓ Share your notes<br>
            ✓ Explore different subjects<br>
            ✓ Learn together
        </div>
    </div>

    <div class="right-panel">

        <h2>Create Account</h2>
        <p class="subtitle">Sign up to get started with your student account.</p>

        <?php if ($message): ?>
            <div class="message <?php echo $success ? 'success' : ''; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <div class="input-group">
                <label>Full Name</label>
                <input type="text" name="name"
                       placeholder="Enter your full name"
                       value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                       maxlength="100" required>
            </div>

            <div class="input-group">
                <label>Email Address</label>
                <input type="email" name="email"
                       placeholder="Enter your email"
                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                       maxlength="254" required>
            </div>

            <div class="input-group">
                <label>Password</label>
                <div class="password-box">
                    <input type="password" name="password" id="password"
                           placeholder="Minimum 8 characters"
                           minlength="8" required>
                    <button type="button" onclick="togglePassword()">SHOW</button>
                </div>
            </div>

            <button type="submit" class="register-btn">
                Create Account →
            </button>

        </form>

        <div class="login-link">
            Already have an account? <a href="login.php">Login</a>
        </div>

    </div>
</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const button = document.querySelector(".password-box button");

    if (password.type === "password") {
        password.type = "text";
        button.textContent = "HIDE";
    } else {
        password.type = "password";
        button.textContent = "SHOW";
    }
}
</script>

</body>
</html>
