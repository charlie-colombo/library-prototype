<?php

// Include authentication functions
require_once "../config/auth.php";

requireRole(2); // Only allow librarians to access this page

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Librarian | Municipal Library</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

    <main class="auth-page">

        <div class="auth-card">

            <h1>Librarian Area</h1>

            <p>Welcome to the librarian management area.</p>

            <p>Here you will eventually manage books, reservations and loans.</p>

            <a href="../dashboard.php">Back to Dashboard</a>

        </div>

    </main>

</body>

</html>