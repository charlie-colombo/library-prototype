<?php

/**
 * Checks whether a user is logged in.
 *
 * If the user is not logged in, redirects them to the login page.
 */
function requireLogin(): void
{
    // Start the session if it hasn't already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // Check whether a user ID exists in the session
    if (!isset($_SESSION["user_id"])) {
        header("Location: login.php");
        exit;
    }
}


/**
 * Checks whether the logged-in user has the required role.
 *
 * If the user has a different role, access is denied.
 */
function requireRole(int $requiredRoleId): void
{
    // First, make sure the user is logged in
    requireLogin();

    // Check whether the user's role matches the required role
    if ((int) $_SESSION["role_id"] !== $requiredRoleId) {
        http_response_code(403);
        exit("Forbidden Action");
    }
}
