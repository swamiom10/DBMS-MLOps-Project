
<?php
require_once "config/db.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

// Check note ID
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    die("Invalid note ID.");
}

$note_id = (int)$_GET["id"];

// Fetch only approved notes
$sql = "SELECT file_path, title FROM notes
        WHERE note_id = ? AND status = 'approved'";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $note_id);
mysqli_stmt_execute($stmt);
mysqli_stmt_bind_result($stmt, $file_path, $title);

if (!mysqli_stmt_fetch($stmt)) {
    mysqli_stmt_close($stmt);
    die("Note not found or not approved.");
}

mysqli_stmt_close($stmt);

// Build the file location
$file_path = str_replace("\\", "/", $file_path);
$file_name = basename($file_path);
$full_path = __DIR__ . "/storage/notes/" . $file_name;

// Check file exists
if (!file_exists($full_path)) {
    die("PDF file not found in storage/notes folder.");
}

// Record download
$user_id = $_SESSION["user_id"];

$insert = "INSERT INTO downloads (user_id, note_id)
           VALUES (?, ?)";

$download_stmt = mysqli_prepare($conn, $insert);

if ($download_stmt) {
    mysqli_stmt_bind_param(
        $download_stmt,
        "ii",
        $user_id,
        $note_id
    );

    mysqli_stmt_execute($download_stmt);
    mysqli_stmt_close($download_stmt);
}

// Send PDF for download
header("Content-Type: application/pdf");
header("Content-Disposition: attachment; filename=\"" .
       basename($title) . ".pdf\"");
header("Content-Length: " . filesize($full_path));

readfile($full_path);
exit();
?>
