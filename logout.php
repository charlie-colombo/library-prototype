<?php

/**
 * Ends the current session and returns the user to the homepage.
 */

// Start or resume the current session
session_start();

// Remove all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to the homepage
header("Location: index.html");
exit;
