
<?php
require_once "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] != "admin") {
    die("Access denied. Only admin can access this page.");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $note_id = isset($_POST["note_id"]) ? intval($_POST["note_id"]) : 0;
    $action = isset($_POST["action"]) ? $_POST["action"] : "";

    if ($note_id > 0 && ($action == "approved" || $action == "rejected")) {

        $stmt = mysqli_prepare($conn,
            "UPDATE notes SET status = ? WHERE note_id = ? AND status = 'pending'"
        );

        mysqli_stmt_bind_param($stmt, "si", $action, $note_id);

        if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
            $message = "Note " . $action . " successfully!";
        } else {
            $message = "Unable to update note. Please check its status.";
        }

        mysqli_stmt_close($stmt);

    } else {
        $message = "Invalid request.";
    }
}

$sql = "SELECT notes.note_id, notes.title, notes.description,
        notes.file_path, notes.uploaded_at,
        users.name, subjects.subject_name, subjects.semester
        FROM notes
        INNER JOIN users ON notes.user_id = users.user_id
        INNER JOIN subjects ON notes.subject_id = subjects.subject_id
        WHERE notes.status = 'pending'
        ORDER BY notes.uploaded_at DESC";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Approval Panel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f5fb;
        }

        nav {
            background: #173f7a;
            color: white;
            padding: 20px 7%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav a {
            color: white;
            text-decoration: none;
            background: #e74c3c;
            padding: 10px 17px;
            border-radius: 6px;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 35px auto;
        }

        h1 {
            color: #173f7a;
        }

        .message {
            background: #e3f2fd;
            color: #174b91;
            padding: 14px;
            border-radius: 7px;
            margin: 20px 0;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            margin: 20px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        .card h3 {
            color: #173f7a;
        }

        .card p {
            color: #666;
            line-height: 1.6;
        }

        .actions {
            display: flex;
            gap: 12px;
            margin-top: 20px;
        }

        button {
            border: none;
            padding: 11px 22px;
            color: white;
            border-radius: 6px;
            cursor: pointer;
        }

        .approve {
            background: #218838;
        }

        .reject {
            background: #dc3545;
        }

        .view {
            display: inline-block;
            color: #2168bb;
            margin-top: 10px;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 10px;
            color: #777;
        }

        @media(max-width: 500px) {
            .actions {
                flex-direction: column;
            }
        }
    </style>
</head>

<body>

<nav>
    <h2>📚 Admin Panel</h2>
    <a href="logout.php">Logout</a>
</nav>

<div class="container">

    <h1>Notes Approval Panel</h1>
    <p>Review student-uploaded notes before publishing them.</p>

    <?php if ($message != "") { ?>
        <div class="message">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <?php if ($result && mysqli_num_rows($result) > 0) { ?>

        <?php while ($note = mysqli_fetch_assoc($result)) { ?>

            <div class="card">

                <h3>
                    <?php echo htmlspecialchars($note["title"]); ?>
                </h3>

                <p>
                    <b>Uploaded by:</b>
                    <?php echo htmlspecialchars($note["name"]); ?>
                </p>

                <p>
                    <b>Subject:</b>
                    <?php echo htmlspecialchars($note["subject_name"]); ?>
                </p>

                <p>
                    <b>Semester:</b>
                    <?php echo htmlspecialchars($note["semester"]); ?>
                </p>

                <p>
                    <b>Description:</b>
                    <?php echo htmlspecialchars($note["description"]); ?>
                </p>

                <a class="view"
                   href="<?php echo htmlspecialchars($note["file_path"]); ?>"
                   target="_blank">View PDF</a>

                <div class="actions">

                    <form method="POST">
                        <input type="hidden" name="note_id"
                               value="<?php echo $note["note_id"]; ?>">

                        <button class="approve" type="submit"
                                name="action" value="approved">
                            Approve
                        </button>
                    </form>

                    <form method="POST">
                        <input type="hidden" name="note_id"
                               value="<?php echo $note["note_id"]; ?>">

                        <button class="reject" type="submit"
                                name="action" value="rejected">
                            Reject
                        </button>
                    </form>

                </div>

            </div>

        <?php } ?>

    <?php } else { ?>

        <div class="empty">
            No pending notes available for approval.
        </div>

    <?php } ?>

    <p><a href="dashboard.php">← Back to Dashboard</a></p>

</div>

</body>
</html>
