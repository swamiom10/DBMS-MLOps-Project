
<?php
require_once "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

$sql = "SELECT notes.*, subjects.subject_name
        FROM notes
        LEFT JOIN subjects
        ON notes.subject_id = subjects.subject_id
        WHERE notes.user_id = ?
        ORDER BY notes.uploaded_at DESC";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result(
    $stmt,
    $note_id,
    $note_user_id,
    $subject_id,
    $title,
    $description,
    $file_path,
    $status,
    $uploaded_at,
    $subject_name
);

$notes = array();

while (mysqli_stmt_fetch($stmt)) {
    $notes[] = array(
        "note_id" => $note_id,
        "title" => $title,
        "description" => $description,
        "file_path" => $file_path,
        "status" => $status,
        "uploaded_at" => $uploaded_at,
        "subject_name" => $subject_name
    );
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Uploads</title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
        }

        .container {
            width: 85%;
            margin: 40px auto;
        }

        h1 {
            color: #173b70;
        }

        .note {
            background: white;
            padding: 22px;
            margin: 18px 0;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            font-weight: bold;
            text-transform: capitalize;
        }

        .pending {
            background: #fff1c9;
            color: #9a6700;
        }

        .approved {
            background: #d8f5df;
            color: #16733a;
        }

        .rejected {
            background: #ffe0e0;
            color: #b42318;
        }

        a {
            color: #1764c0;
            text-decoration: none;
            font-weight: bold;
        }

        .back {
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
<div class="container">

    <a class="back" href="dashboard.php">← Back to Dashboard</a>

    <h1>My Uploaded Notes</h1>
    <p>View your uploaded notes and their approval status.</p>

    <?php if (count($notes) == 0) { ?>

        <div class="note">
            <h3>No notes uploaded yet.</h3>
            <a href="upload.php">Upload Your First Note</a>
        </div>

    <?php } else { ?>

        <?php foreach ($notes as $note) { ?>

            <div class="note">
                <h2><?php echo htmlspecialchars($note["title"]); ?></h2>

                <p>
                    <strong>Subject:</strong>
                    <?php echo htmlspecialchars($note["subject_name"]); ?>
                </p>

                <p>
                    <strong>Description:</strong>
                    <?php echo htmlspecialchars($note["description"]); ?>
                </p>

                <p>
                    <strong>Uploaded:</strong>
                    <?php echo htmlspecialchars($note["uploaded_at"]); ?>
                </p>

                <p>
                    <strong>Status:</strong>

                    <span class="status <?php echo htmlspecialchars($note["status"]); ?>">
                        <?php echo htmlspecialchars($note["status"]); ?>
                    </span>
                </p>

                <?php if ($note["status"] == "approved") { ?>
                    <a href="download.php?id=<?php echo (int)$note["note_id"]; ?>">
                        Download Note
                    </a>
                <?php } ?>

            </div>

        <?php } ?>

    <?php } ?>

</div>
</body>
</html>
