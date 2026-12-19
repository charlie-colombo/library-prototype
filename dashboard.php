<?php

/**
 * Shows the dashboard available to the authenticated user.
 */
// Start the session
session_start();

// Check whether the user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}

// Retrieve session information
$username = $_SESSION["username"];
$roleId = (int) $_SESSION["role_id"];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Dashboard | Municipal Library</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <main class="auth-page">

        <div class="auth-card">

            <h1>Welcome, <?php echo htmlspecialchars($username); ?>!</h1>

            <?php if ($roleId === 1): ?>

                <h2>Member Dashboard</h2>

                <p>Welcome to your library account.</p>

                <p>You can browse books and manage your reservations.</p>

            <?php elseif ($roleId === 2): ?>

                <h2>Librarian Dashboard</h2>

                <p>Welcome to the library management system.</p>

                <p>You can manage books, reservations and loans.</p>

            <?php else: ?>

                <h2>Forbidden Action</h2>

                <p>Your account does not have permission to access this dashboard.</p>

            <?php endif; ?>

            <a href="logout.php">Logout</a>

        </div>

    </main>

</body>

</html>