<?php
/**
 * Validates login submissions and starts authenticated sessions.
 */
// Include the database connection
require_once "config/database.php";

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

// Get submitted form data
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";

// Check whether both fields are filled
if ($email === "" || $password === "") {
    exit("Please fill in all fields.");
}

// Check email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Please enter a valid email address.");
}

try {

    // Connect to the database
    $pdo = getDatabaseConnection();

    // Prepare the SQL query
    $query = $pdo->prepare(
        "SELECT user_id, username, email, password_hash, role_id
         FROM users
         WHERE email = :email"
    );

    // Execute the query
    $query->execute([
        ":email" => $email
    ]);

    // Retrieve the matching user
    $user = $query->fetch();

    // Check whether the user exists and the password is correct
    if (!$user || !password_verify($password, $user["password_hash"])) {
        header("Location: login.php?error=invalid");
        exit;
    }

    // Start the session
    session_start();

    // Regenerate the session ID to prevent session fixation attacks
    session_regenerate_id(true);

    // Store user information in the session
    $_SESSION["user_id"] = $user["user_id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["role_id"] = $user["role_id"];

    // Redirect to the dashboard
    header("Location: dashboard.php");
    exit;
} catch (PDOException $e) {

    // Record the actual error for debugging
    error_log($e->getMessage());

    // Display a generic error
    exit("Something went wrong. Please try again.");
}
