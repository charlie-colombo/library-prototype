<?php

/** Handles library user account operations. */
class User
{
    private PDO $db;

    /** Creates a user service using the given database connection. */
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /** Registers an account with the selected library role. */
    public function register(
        string $username,
        string $email,
        string $password,
        string $roleName
    ): bool {

        $roleQuery = $this->db->prepare("SELECT role_id FROM roles WHERE role_name = :role");

        $roleQuery->execute([':role' => $roleName]);

        $role = $roleQuery->fetch();

        if (!$role)
            return false;


        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $query = $this->db->prepare("INSERT INTO users (username, email, password_hash, role_id) VALUES (:username, :email, :password_hash, :role_id)");

        return $query->execute([
            ':username' => $username,
            ':email' => $email,
            ':password_hash' => $hashedPassword,
            ':role_id' => $role['role_id']
        ]);
    }
}
