<?php
session_start();

// Read a setting from the environment (Docker), or use the XAMPP default.
function env_or($name, $default)
{
    $value = getenv($name);
    return ($value === false || $value === "") ? $default : $value;
}

$host     = env_or("DB_HOST", "localhost");
$username = env_or("DB_USER", "root");
$password = env_or("DB_PASSWORD", "");
$database = env_or("DB_NAME", "student_notes_db");

$conn = mysqli_connect($host, $username, $password, $database);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
