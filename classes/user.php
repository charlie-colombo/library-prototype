<?php

/*
 * Handles all database work for library users (registration and lookup).
 */
class User
{
    /* Database connection used by all methods */
    private PDO $db;
    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    /*
     * Creates a new user. The password is stored only as a hash.
     */
    public function register(
        string $username,
        string $email,
        string $password,
        string $roleName
    ): bool {

        $roleQuery = $this->db->prepare("SELECT role_id FROM roles WHERE role_name = :role");
        $roleQuery->execute([':role' => $roleName]);
        $role = $roleQuery->fetch();

        if (!$role) {
            return false;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $query = $this->db->prepare(
            "INSERT INTO users (username, email, password_hash, role_id)
             VALUES (:username, :email, :password_hash, :role_id)"
        );

        return $query->execute([
            ':username'      => $username,
            ':email'         => $email,
            ':password_hash' => $hashedPassword,
            ':role_id'       => $role['role_id']
        ]);
    }

    /*
     * Finds a user by email address.
     */
    public function findByEmail(string $email)
    {
        $query = $this->db->prepare(
            "SELECT user_id, username, email, password_hash, role_id
             FROM users
             WHERE email = :email"
        );
        $query->execute([':email' => $email]);

        return $query->fetch();
    }
}
