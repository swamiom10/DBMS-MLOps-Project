
<?php
require_once "config/db.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$search = isset($_GET["search"]) ? trim($_GET["search"]) : "";
$subject_id = isset($_GET["subject_id"]) ? (int)$_GET["subject_id"] : 0;

// Fetch subjects for dropdown
$subject_query = mysqli_query(
    $conn,
    "SELECT subject_id, subject_name FROM subjects ORDER BY subject_name"
);

if (!$subject_query) {
    die("Subject error: " . mysqli_error($conn));
}

// Fetch approved notes
$sql = "SELECT
            n.note_id,
            n.title,
            n.description,
            n.uploaded_at,
            u.name,
            s.subject_name,
            s.semester,
            AVG(r.rating) AS average_rating,
            COUNT(r.rating) AS total_ratings
        FROM notes n
        LEFT JOIN users u ON n.user_id = u.user_id
        LEFT JOIN subjects s ON n.subject_id = s.subject_id
        LEFT JOIN ratings r ON n.note_id = r.note_id
        WHERE n.status = 'approved'
        AND (? = '' OR n.title LIKE ? OR n.description LIKE ?)
        AND (? = 0 OR n.subject_id = ?)
        GROUP BY
            n.note_id,
            n.title,
            n.description,
            n.uploaded_at,
            u.name,
            s.subject_name,
            s.semester
        ORDER BY n.uploaded_at DESC";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Query error: " . mysqli_error($conn));
}

$search_term = "%" . $search . "%";

mysqli_stmt_bind_param(
    $stmt,
    "sssii",
    $search,
    $search_term,
    $search_term,
    $subject_id,
    $subject_id
);

mysqli_stmt_execute($stmt);

mysqli_stmt_bind_result(
    $stmt,
    $note_id,
    $title,
    $description,
    $uploaded_at,
    $uploader,
    $subject_name,
    $semester,
    $average_rating,
    $total_ratings
);

$notes = array();

while (mysqli_stmt_fetch($stmt)) {

    $notes[] = array(
        "note_id" => $note_id,
        "title" => $title,
        "description" => $description,
        "uploaded_at" => $uploaded_at,
        "uploader" => $uploader,
        "subject_name" => $subject_name,
        "semester" => $semester,
        "average_rating" => $average_rating,
        "total_ratings" => $total_ratings
    );
}

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Browse Notes</title>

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
            padding: 20px 7%;
        }

        header h2 {
            margin: 0;
        }

        .container {
            width: 88%;
            max-width: 1100px;
            margin: 35px auto;
        }

        h1 {
            color: #173b70;
        }

        .search-box {
            background: white;
            padding: 22px;
            border-radius: 12px;
            margin: 25px 0;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        input, select {
            width: 100%;
            padding: 12px;
            margin: 8px 0 15px;
            border: 1px solid #ccc;
            border-radius: 7px;
            font-size: 15px;
        }

        button {
            background: #1764c0;
            color: white;
            border: none;
            padding: 12px 22px;
            border-radius: 7px;
            cursor: pointer;
            font-size: 15px;
        }

        .note {
            background: white;
            padding: 25px;
            margin: 20px 0;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(0,0,0,0.06);
        }

        .note h2 {
            color: #173b70;
            margin-top: 0;
        }

        .details {
            color: #64748b;
            line-height: 1.8;
        }

        .rating {
            background: #fff8e5;
            padding: 13px;
            border-radius: 8px;
            margin-top: 18px;
        }

        .stars {
            color: #e5a000;
            font-size: 20px;
        }

        .review {
            background: #f5f7fb;
            padding: 12px;
            margin-top: 10px;
            border-radius: 8px;
        }

        .download {
            display: inline-block;
            margin-top: 15px;
            background: #1764c0;
            color: white;
            padding: 11px 18px;
            border-radius: 7px;
            text-decoration: none;
        }

        .back {
            color: #1764c0;
            text-decoration: none;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<header>
    <h2>📚 Student Notes Sharing System</h2>
</header>

<div class="container">

    <a class="back" href="dashboard.php">← Back to Dashboard</a>

    <h1>Browse Study Notes</h1>
    <p>Explore notes shared by other students.</p>

    <div class="search-box">

        <form method="GET" action="browse.php">

            <label><strong>Search Notes</strong></label>

            <input type="text"
                   name="search"
                   placeholder="Search by note title or description..."
                   value="<?php echo htmlspecialchars($search); ?>">

            <label><strong>Select Subject</strong></label>

            <select name="subject_id">
                <option value="0">All Subjects</option>

                <?php while ($subject = mysqli_fetch_assoc($subject_query)) { ?>

                    <option value="<?php echo (int)$subject["subject_id"]; ?>"
                        <?php
                        if ($subject_id == $subject["subject_id"]) {
                            echo "selected";
                        }
                        ?>>
                        <?php echo htmlspecialchars($subject["subject_name"]); ?>
                    </option>

                <?php } ?>

            </select>

            <button type="submit">Search Notes</button>

        </form>

    </div>

    <?php if (count($notes) == 0) { ?>

        <div class="empty">
            <h3>No approved notes found.</h3>
            <p>Try another search or select All Subjects.</p>
        </div>

    <?php } else { ?>

        <?php foreach ($notes as $note) { ?>

            <div class="note">

                <h2><?php echo htmlspecialchars($note["title"]); ?></h2>

                <div class="details">

                    <strong>Subject:</strong>
                    <?php echo htmlspecialchars($note["subject_name"]); ?>
                    <br>

                    <strong>Semester:</strong>
                    <?php echo htmlspecialchars($note["semester"]); ?>
                    <br>

                    <strong>Uploaded by:</strong>
                    <?php echo htmlspecialchars($note["uploader"]); ?>
                    <br>

                    <strong>Description:</strong>
                    <?php echo htmlspecialchars($note["description"]); ?>
                    <br>

                    <strong>Upload date:</strong>
                    <?php echo htmlspecialchars($note["uploaded_at"]); ?>

                </div>

                <div class="rating">

                    <strong>⭐ Student Ratings</strong>
                    <br>

                    <?php if ($note["total_ratings"] > 0) { ?>

                        <span class="stars">★</span>

                        <strong>
                            <?php echo number_format(
                                (float)$note["average_rating"], 1
                            ); ?>/5
                        </strong>

                        (<?php echo (int)$note["total_ratings"]; ?> ratings)

                    <?php } else { ?>

                        <p>No ratings yet.</p>

                    <?php } ?>

                </div>

                <h3>Student Reviews</h3>

                <?php
                $review_sql = "SELECT u.name, r.rating, r.review, r.created_at
                               FROM ratings r
                               JOIN users u ON r.user_id = u.user_id
                               WHERE r.note_id = ?
                               ORDER BY r.created_at DESC";

                $review_stmt = mysqli_prepare($conn, $review_sql);

                if ($review_stmt) {

                    mysqli_stmt_bind_param(
                        $review_stmt,
                        "i",
                        $note["note_id"]
                    );

                    mysqli_stmt_execute($review_stmt);

                    mysqli_stmt_bind_result(
                        $review_stmt,
                        $review_name,
                        $review_rating,
                        $review_text,
                        $review_date
                    );

                    $has_reviews = false;

                    while (mysqli_stmt_fetch($review_stmt)) {

                        $has_reviews = true;
                ?>

                        <div class="review">

                            <strong>
                                <?php echo htmlspecialchars($review_name); ?>
                            </strong>

                            <span class="stars">
                                <?php
                                echo str_repeat("★", (int)$review_rating);
                                ?>
                            </span>

                            <p>
                                <?php
                                if (trim($review_text) != "") {
                                    echo nl2br(htmlspecialchars($review_text));
                                } else {
                                    echo "No written review.";
                                }
                                ?>
                            </p>

                            <small>
                                <?php echo htmlspecialchars($review_date); ?>
                            </small>

                        </div>

                <?php
                    }

                    if (!$has_reviews) {
                        echo "<p>No written reviews yet.</p>";
                    }

                    mysqli_stmt_close($review_stmt);

                } else {
                    echo "<p>Unable to load reviews.</p>";
                }
                ?>

                <a class="download"
                   href="download.php?id=<?php echo (int)$note["note_id"]; ?>">
                    Download PDF
                </a>

            </div>

        <?php } ?>

    <?php } ?>

</div>

</body>
</html>
