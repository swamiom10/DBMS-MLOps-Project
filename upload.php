
<?php
require_once "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "error";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = isset($_POST["title"]) ? trim($_POST["title"]) : "";
    $subject_id = isset($_POST["subject_id"]) ? (int)$_POST["subject_id"] : 0;
    $description = isset($_POST["description"]) ? trim($_POST["description"]) : "";
    $user_id = (int)$_SESSION["user_id"];

    if ($title == "" || $subject_id <= 0) {

        $message = "Please enter the title and select a subject.";

    } elseif (!isset($_FILES["notes_file"]) ||
              $_FILES["notes_file"]["error"] != 0) {

        $message = "Please select a PDF file.";

    } else {

        $file_name = $_FILES["notes_file"]["name"];
        $file_tmp = $_FILES["notes_file"]["tmp_name"];
        $file_size = $_FILES["notes_file"]["size"];

        $extension = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if ($extension != "pdf") {

            $message = "Only PDF files are allowed.";

        } elseif ($file_size > 5 * 1024 * 1024) {

            $message = "File size must be less than 5 MB.";

        } else {

            // Check selected subject exists
            $check = mysqli_prepare(
                $conn,
                "SELECT subject_id FROM subjects WHERE subject_id = ?"
            );

            mysqli_stmt_bind_param($check, "i", $subject_id);
            mysqli_stmt_execute($check);
            mysqli_stmt_store_result($check);

            if (mysqli_stmt_num_rows($check) == 0) {

                $message = "Please select a valid subject.";

            } else {

                $folder = "storage/notes/";

                if (!is_dir($folder)) {
                    mkdir($folder, 0777, true);
                }

                $new_file_name = "note_" . time() . "_" .
                                 mt_rand(1000, 9999) . ".pdf";

                $destination = $folder . $new_file_name;

                if (move_uploaded_file($file_tmp, $destination)) {

                    $sql = "INSERT INTO notes
                            (user_id, subject_id, title, description,
                             file_path, status)
                            VALUES (?, ?, ?, ?, ?, 'pending')";

                    $stmt = mysqli_prepare($conn, $sql);

                    if ($stmt) {

                        mysqli_stmt_bind_param(
                            $stmt,
                            "iisss",
                            $user_id,
                            $subject_id,
                            $title,
                            $description,
                            $destination
                        );

                        if (mysqli_stmt_execute($stmt)) {

                            $message = "Notes uploaded successfully! Waiting for admin approval.";
                            $message_type = "success";

                        } else {

                            unlink($destination);
                            $message = "Database error: " . mysqli_stmt_error($stmt);
                        }

                        mysqli_stmt_close($stmt);

                    } else {

                        unlink($destination);
                        $message = "Database error: " . mysqli_error($conn);
                    }

                } else {

                    $message = "File upload failed. Check storage/notes folder permissions.";
                }
            }

            mysqli_stmt_close($check);
        }
    }
}

// Fetch all subjects dynamically
$subjects = mysqli_query(
    $conn,
    "SELECT subject_id, subject_name, semester
     FROM subjects
     ORDER BY semester, subject_name"
);

if (!$subjects) {
    die("Unable to load subjects: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Upload Notes</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f0f4fb;
            color: #26364b;
        }

        .container {
            width: 90%;
            max-width: 850px;
            margin: 45px auto;
            background: white;
            padding: 40px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        h1 {
            color: #173b70;
            margin-top: 0;
        }

        .subtitle {
            color: #64748b;
            font-size: 18px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-top: 22px;
            margin-bottom: 10px;
        }

        input, select, textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #d0d9e8;
            border-radius: 9px;
            font-size: 16px;
        }

        textarea {
            height: 110px;
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 16px;
            margin-top: 28px;
            background: #2167bd;
            color: white;
            border: none;
            border-radius: 9px;
            font-size: 17px;
            cursor: pointer;
        }

        button:hover {
            background: #174d91;
        }

        .message {
            padding: 14px;
            border-radius: 8px;
            margin: 20px 0;
        }

        .success {
            background: #e1f5e7;
            color: #176b35;
        }

        .error {
            background: #ffe5e5;
            color: #b42318;
        }

        .back {
            display: inline-block;
            margin-bottom: 25px;
            color: #1764c0;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="container">

    <a class="back" href="dashboard.php">← Back to Dashboard</a>

    <h1>📚 Upload Your Notes</h1>

    <p class="subtitle">
        Share your study materials with other students.
    </p>

    <?php if ($message != "") { ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <form method="POST" action="upload.php" enctype="multipart/form-data">

        <label>Notes Title</label>

        <input type="text"
               name="title"
               placeholder="Enter notes title"
               required>

        <label>Select Subject</label>

        <select name="subject_id" required>
            <option value="">Choose Subject</option>

            <?php while ($row = mysqli_fetch_assoc($subjects)) { ?>

                <option value="<?php echo (int)$row["subject_id"]; ?>">
                    <?php
                    echo htmlspecialchars($row["subject_name"]);
                    echo " - Semester " . (int)$row["semester"];
                    ?>
                </option>

            <?php } ?>

        </select>

        <label>Description</label>

        <textarea name="description"
                  placeholder="Enter notes description..."></textarea>

        <label>Select PDF File (Maximum 5 MB)</label>

        <input type="file"
               name="notes_file"
               accept=".pdf,application/pdf"
               required>

        <button type="submit">Upload Notes</button>

    </form>

</div>

</body>
</html>
