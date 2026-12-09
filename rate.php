
<?php
require_once "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION["user_id"];
$message = "";
$message_type = "success";

// Submit rating
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $note_id = isset($_POST["note_id"]) ? (int)$_POST["note_id"] : 0;
    $rating = isset($_POST["rating"]) ? (int)$_POST["rating"] : 0;
    $review = isset($_POST["review"]) ? trim($_POST["review"]) : "";

    if ($note_id <= 0 || $rating < 1 || $rating > 5) {

        $message = "Please select a note and rating.";
        $message_type = "error";

    } else {

        // Check approved note
        $check = mysqli_prepare(
            $conn,
            "SELECT note_id FROM notes
             WHERE note_id = ? AND status = 'approved'"
        );

        if (!$check) {
            die("Database error: " . mysqli_error($conn));
        }

        mysqli_stmt_bind_param($check, "i", $note_id);
        mysqli_stmt_execute($check);
        mysqli_stmt_store_result($check);

        if (mysqli_stmt_num_rows($check) == 0) {

            $message = "Selected note is not approved.";
            $message_type = "error";

        } else {

            // Save or update rating
            $sql = "INSERT INTO ratings
                    (user_id, note_id, rating, review)
                    VALUES (?, ?, ?, ?)
                    ON DUPLICATE KEY UPDATE
                    rating = VALUES(rating),
                    review = VALUES(review)";

            $stmt = mysqli_prepare($conn, $sql);

            if (!$stmt) {
                die("Rating query error: " . mysqli_error($conn));
            }

            mysqli_stmt_bind_param(
                $stmt,
                "iiis",
                $user_id,
                $note_id,
                $rating,
                $review
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Your rating and review submitted successfully!";
                $message_type = "success";
            } else {
                $message = "Unable to submit rating: " . mysqli_stmt_error($stmt);
                $message_type = "error";
            }

            mysqli_stmt_close($stmt);
        }

        mysqli_stmt_close($check);
    }
}

// Fetch approved notes
$sql = "SELECT note_id, title FROM notes
        WHERE status = 'approved'
        ORDER BY title ASC";

$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Unable to load notes: " . mysqli_error($conn));
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Rate Notes</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f6fb;
        }

        .container {
            width: 90%;
            max-width: 600px;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }

        h1 {
            color: #173b70;
        }

        label {
            display: block;
            margin-top: 20px;
            font-weight: bold;
            color: #26364b;
        }

        select, textarea {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 15px;
        }

        textarea {
            height: 120px;
            resize: vertical;
        }

        button {
            margin-top: 22px;
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 8px;
            background: #1764c0;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #104b91;
        }

        .message {
            padding: 13px;
            border-radius: 8px;
            margin: 18px 0;
        }

        .success {
            background: #e5f5e9;
            color: #176b35;
        }

        .error {
            background: #ffe5e5;
            color: #b42318;
        }

        .back {
            color: #1764c0;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

    <a class="back" href="dashboard.php">← Back to Dashboard</a>

    <h1>⭐ Rate Notes</h1>
    <p>Share your feedback and help other students.</p>

    <?php if ($message != "") { ?>
        <div class="message <?php echo $message_type; ?>">
            <?php echo htmlspecialchars($message); ?>
        </div>
    <?php } ?>

    <?php if (mysqli_num_rows($result) == 0) { ?>

        <p>No approved notes are available for rating.</p>
        <a href="browse.php">Browse Notes</a>

    <?php } else { ?>

        <form method="POST" action="rate.php">

            <label>Select Note</label>

            <select name="note_id" required>
                <option value="">Choose a note</option>

                <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                    <option value="<?php echo (int)$row["note_id"]; ?>">
                        <?php echo htmlspecialchars($row["title"]); ?>
                    </option>
                <?php } ?>

            </select>

            <label>Select Rating</label>

            <select name="rating" required>
                <option value="">Choose stars</option>
                <option value="5">★★★★★ - Excellent</option>
                <option value="4">★★★★ - Very Good</option>
                <option value="3">★★★ - Good</option>
                <option value="2">★★ - Average</option>
                <option value="1">★ - Poor</option>
            </select>

            <label>Write Review</label>

            <textarea name="review"
                placeholder="Write your feedback here..."></textarea>

            <button type="submit">Submit Review</button>

        </form>

    <?php } ?>

</div>

</body>
</html>
