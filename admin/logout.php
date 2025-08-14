<?php
// Start the session
session_start();

// Destroy the session
session_destroy();

// Redirect to the login page
header("Location: /STUDENT_MANAGEMENT_SYSTEM/index.php");
exit;
?>
