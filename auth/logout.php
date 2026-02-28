<?php
// auth/logout.php
session_start();
session_unset();
session_destroy();

// Start a new session just to store the logout message if needed, 
// but often standard logout just redirects. 
// If we want to show "Logged out successfully", we need a new session.
session_start();
require_once '../includes/functions.php'; // For set_alert helper if you copied it there, or just raw code.
// Ideally require functions before session_start if functions uses it, 
// but here functions.php doesn't start session, just checks it.

$_SESSION['alert'] = [
    'message' => "You have been logged out.",
    'type' => "info"
];

header("Location: login.php");
exit();
?>
