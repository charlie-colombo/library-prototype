<?php

// Include authentication functions
require_once "../config/auth.php";

requireRole(1); // Only allow members to access this page

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member | Municipal Library</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <main class="auth-page">

        <div class="auth-card">

            <h1>Member Area</h1>

            <p>Welcome to your library account.</p>

            <p>Here you will eventually browse books and manage your reservations.</p>

            <a href="../dashboard.php">Back to Dashboard</a>

        </div>

    </main>
</body>

</html>