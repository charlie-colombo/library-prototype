<?php

require_once "config/auth.php";

requireLogin();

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

                <!-- Member Dashboard -->

                <h2>Member Dashboard</h2>

                <p>Welcome to your library account.</p>

                <nav>
                    <ul>
                        <li>
                            <a href="pages/member.php">Member Area</a>
                        </li>

                        <li>
                            <a href="pages/browse-books.php">Browse Books</a>
                        </li>

                        <li>
                            <a href="pages/my-reservations.php">My Reservations</a>
                        </li>

                        <li>
                            <a href="pages/my-loans.php">My Loans</a>
                        </li>
                    </ul>
                </nav>
            <?php elseif ($roleId === 2): ?>

                <!-- Librarian Dashboard -->

                <h2>Librarian Dashboard</h2>

                <p>Welcome to the library management system.</p>

                <nav>
                    <ul>
                        <li>
                            <a href="pages/librarian.php">Librarian Area</a>
                        </li>

                        <li>
                            <a href="pages/manage-books.php">Manage Books</a>
                        </li>

                        <li>
                            <a href="pages/manage-reservations.php">Manage Reservations</a>
                        </li>

                        <li>
                            <a href="pages/manage-loans.php">Manage Loans</a>
                        </li>
                    </ul>
                </nav>

            <?php else: ?>

                <h2>Forbidden Action</h2>

                <p>Your account does not have permission to access this dashboard.</p>

            <?php endif; ?>

            <a href="logout.php">Logout</a>

        </div>

    </main>

</body>

</html>