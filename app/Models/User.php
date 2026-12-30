
<?php

class User
{
    private $db;

    public function __construct($pdo)
    {
        $this->db = $pdo;
    }

    // Find a user using their email address
    public function findByEmail($email)
    {
        $sql = "SELECT id, name, email, password_hash, role
                FROM users
                WHERE email = :email
                LIMIT 1";

        $statement = $this->db->prepare($sql);

        $statement->execute([
            ':email' => strtolower(trim($email))
        ]);

        return $statement->fetch();
    }

    // Create a new user account
    public function create($name, $email, $passwordHash)
    {
        $sql = "INSERT INTO users (name, email, password_hash)
                VALUES (:name, :email, :password_hash)";

        $statement = $this->db->prepare($sql);

        return $statement->execute([
            ':name' => trim($name),
            ':email' => strtolower(trim($email)),
            ':password_hash' => $passwordHash
        ]);
    }

    // Find a user using their ID
    public function findById($id)
    {
        $sql = "SELECT id, name, email, role
                FROM users
                WHERE id = :id
                LIMIT 1";

        $statement = $this->db->prepare($sql);

        $statement->execute([
            ':id' => $id
        ]);

        return $statement->fetch();
    }
}
