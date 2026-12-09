
<?php
require_once "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$name = htmlspecialchars($_SESSION["name"]);
$role = $_SESSION["role"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Notes Sharing System - Dashboard</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
            color: #26364b;
        }

        header {
            background: #173b70;
            color: white;
            padding: 22px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        header h2 {
            margin: 0;
        }

        .logout {
            background: white;
            color: #173b70;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 7px;
            font-weight: bold;
        }

        .container {
            width: 88%;
            max-width: 1150px;
            margin: 45px auto;
        }

        .welcome {
            margin-bottom: 30px;
        }

        .welcome h1 {
            color: #173b70;
            margin-bottom: 8px;
        }

        .welcome p {
            color: #64748b;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 22px;
        }

        .card {
            background: white;
            padding: 28px;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.07);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 22px rgba(0,0,0,0.12);
        }

        .emoji {
            font-size: 38px;
            margin-bottom: 12px;
        }

        .card h3 {
            color: #173b70;
            margin-bottom: 10px;
        }

        .card p {
            color: #64748b;
            line-height: 1.6;
            min-height: 48px;
        }

        .card a {
            display: inline-block;
            background: #1764c0;
            color: white;
            text-decoration: none;
            padding: 11px 18px;
            border-radius: 7px;
            margin-top: 10px;
            font-weight: bold;
        }

        .card a:hover {
            background: #104b91;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #64748b;
        }

        @media (max-width: 600px) {
            header {
                padding: 20px;
            }

            .container {
                width: 92%;
                margin: 30px auto;
            }
        }
    </style>
</head>

<body>

<header>
    <h2>📚 Student Notes Sharing System</h2>
    <a class="logout" href="logout.php">Logout</a>
</header>

<div class="container">

    <div class="welcome">
        <h1>Welcome, <?php echo $name; ?>! 👋</h1>
        <p>Manage your study notes and share knowledge with other students.</p>
        <p><strong>Account Type:</strong>
            <?php echo htmlspecialchars(ucfirst($role)); ?>
        </p>
    </div>

    <div class="cards">

        <div class="card">
            <div class="emoji">📤</div>
            <h3>Upload Notes</h3>
            <p>Upload your PDF notes and share useful study materials.</p>
            <a href="upload.php">Upload Now</a>
        </div>

        <div class="card">
            <div class="emoji">📖</div>
            <h3>Browse Notes</h3>
            <p>Explore and download approved notes shared by students.</p>
            <a href="browse.php">Browse Notes</a>
        </div>

        <div class="card">
            <div class="emoji">📁</div>
            <h3>My Uploads</h3>
            <p>Check your uploaded notes and approval status.</p>
            <a href="my_uploads.php">View My Uploads</a>
        </div>

        <div class="card">
            <div class="emoji">⭐</div>
            <h3>Rate Notes</h3>
            <p>Give ratings and reviews to help other students.</p>
            <a href="rate.php">Rate Notes</a>
        </div>

        <?php if ($role == "admin") { ?>

        <div class="card">
            <div class="emoji">🛡️</div>
            <h3>Admin Panel</h3>
            <p>Review student uploads and approve or reject notes.</p>
            <a href="admin.php">Open Admin Panel</a>
        </div>

        <?php } ?>

    </div>

</div>

<footer>
    Student Notes Sharing System | DBMS Mini Project
</footer>

</body>
</html>
