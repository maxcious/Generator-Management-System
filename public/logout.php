<?php
session_start();
session_unset();
session_destroy();
// Start a new session to set the message
session_start();
$_SESSION['logout_message'] = "You have been logged out.";
header("Location: login.php");
exit();