<?php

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
    exit("Please fill in all fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Please enter a valid email address.");
}

if (strlen($username) > 50 || strlen($email) > 100) {
    exit("Username or email is too long.");
}

$validCodes = [
    "member" => "MEMB2026",
    "librarian" => "LIBR2026"
];

if (!array_key_exists($role, $validCodes)) {
    exit("Invalid account type.");
}

if (!hash_equals($validCodes[$role], $registrationCode)) {
    exit("Incorrect registration code.");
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
        exit("Username or email already exists.");
    }

    error_log($e->getMessage());

    exit("Something went wrong. Please try again.");
}
