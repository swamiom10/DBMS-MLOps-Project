
<?php
require_once "config/db.php";

// Clear all session data
$_SESSION = array();

// Destroy session
session_destroy();

// Redirect to login page
header("Location: login.php");
exit();
?>
