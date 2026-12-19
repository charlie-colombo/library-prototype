<?php

/**
 * Validates registration submissions and creates library accounts.
 */
require_once "config/database.php";
require_once "classes/user.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit;
}

$username = trim($_POST["username"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$role = $_POST["role"] ?? "";
$registrationCode = trim($_POST["registration_code"] ?? "");

if (
    $username === "" ||
    $email === "" ||
    $password === "" ||
    $role === "" ||
    $registrationCode === ""
) {
    header("Location: register.php?error=fields");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: register.php?error=email");
    exit;
}

if (strlen($username) > 50 || strlen($email) > 100) {
    header("Location: register.php?error=length");
    exit;
}

if (strlen($password) < 8) {
    header("Location: register.php?error=password");
    exit;
}

$validCodes = [
    "member" => "MEMB2026",
    "librarian" => "LIBR2026"
];

if (!array_key_exists($role, $validCodes)) {
    header("Location: register.php?error=role");
    exit;
}

if (!hash_equals($validCodes[$role], $registrationCode)) {
    header("Location: register.php?error=code");
    exit;
}

try {

    $pdo = getDatabaseConnection();

    $user = new User($pdo);

    $success = $user->register(
        $username,
        $email,
        $password,
        $role
    );

    if ($success) {
        header("Location: login.php?registered=1");
        exit;
    }

    exit("Registration failed.");
} catch (PDOException $e) {

    if ($e->getCode() === "23000") {
        header("Location: register.php?error=exists");
        exit;
    }

    error_log($e->getMessage());

    header("Location: register.php?error=failed");
    exit;
}
