<?php

/**
 * Displays the account registration form and validation feedback.
 */
$messages = [
    "fields"  => "Please fill in all fields.",
    "email"   => "Please enter a valid email address.",
    "password" => "Password must be at least 8 characters.",
    "length"  => "Username or email is too long.",
    "role"    => "Invalid account type.",
    "code"    => "Incorrect registration code.",
    "exists"  => "That username or email is already registered.",
    "failed"  => "Something went wrong. Please try again.",
];

$error = $messages[$_GET["error"] ?? ""] ?? "";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Register | Municipal Library</title>

    <link rel="stylesheet" href="css/style.css">
    <script src="js/register.js" defer></script>
</head>

<body>

    <main class="auth-page">

        <div class="auth-card">

            <h1>Create Account</h1>

            <p>Register for your library account.</p>

            <?php if ($error !== ""): ?>
                <p class="form-message error"><?= htmlspecialchars($error) ?></p>
            <?php endif; ?>

            <form id="register-form" method="POST" action="register-process.php" novalidate>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input
                        type="text"
                        id="username"
                        name="username"
                        placeholder="Choose a username"
                        autocomplete="username"
                        required>

                    <small class="error-message" id="username-error"></small>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        autocomplete="email"
                        required>

                    <small class="error-message" id="email-error"></small>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="At least 8 characters"
                        autocomplete="new-password"
                        required>

                    <small class="error-message" id="password-error"></small>
                </div>

                <div class="form-group">
                    <label for="role">Account Type</label>
                    <select id="role" name="role" required>
                        <option value="">Select account type</option>
                        <option value="member">Member</option>
                        <option value="librarian">Librarian</option>
                    </select>

                    <small class="error-message" id="role-error"></small>
                </div>

                <div class="form-group">
                    <label for="registration_code">Registration Code</label>
                    <input
                        type="text"
                        id="registration_code"
                        name="registration_code"
                        placeholder="Enter your registration code"
                        autocomplete="off"
                        required>

                    <small class="error-message" id="registration_code-error"></small>
                </div>

                <button type="submit" class="auth-button">
                    Register
                </button>

            </form>

            <p>
                Already have an account?
                <a href="login.php">Login here</a>
            </p>

            <a href="index.html">Back to home</a>

        </div>

    </main>

</body>

</html>