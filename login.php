<!-- Login form and authentication feedback. -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login | Municipal Library</title>

    <link rel="stylesheet" href="css/style.css">
    <script src="js/login.js" defer></script>
</head>

<body>

    <main class="auth-page">

        <div class="auth-card">

            <h1>Welcome Back</h1>

            <p>Login to your library account.</p>

            <?php if (($_GET["error"] ?? "") === "invalid"): ?>
                <p class="form-message error">Incorrect email or password.</p>
            <?php endif; ?>

            <?php if (isset($_GET["registered"])): ?>
                <p class="form-message success">Account created. You can log in now.</p>
            <?php endif; ?>

            <form id="login-form" action="login-process.php" method="POST" novalidate>

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Enter your email"
                        autocomplete="email"
                        required>
                    <small id="email-error" class="error-message"></small>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Enter your password"
                        autocomplete="current-password"
                        required>
                    <small id="password-error" class="error-message"></small>
                </div>

                <button type="submit" class="auth-button">
                    Login
                </button>

            </form>

            <p>
                Don't have an account?
                <a href="register.php">Register here</a>
            </p>

            <a href="index.html">Back to home</a>

        </div>

    </main>

</body>

</html>