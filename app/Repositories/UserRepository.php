<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

class UserRepository
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection = Database::connect();
    }

    public function create(
        string $name,
        string $email,
        string $password,
        string $role = 'user'
    ): bool {

        $sql = "
            INSERT INTO users (
                name,
                email,
                password,
                role
            )
            VALUES (
                :name,
                :email,
                :password,
                :role
            )
        ";

        $statement = $this->connection->prepare($sql);

        return $statement->execute([
            ':name' => $name,
            ':email' => $email,
            ':password' => password_hash($password, PASSWORD_DEFAULT),
            ':role' => $role
        ]);
    }

    public function findAll(): array
    {
        $sql = "
            SELECT
                id,
                name,
                email,
                role,
                created_at
            FROM users
            ORDER BY id ASC
        ";

        $statement = $this->connection->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function findByEmail(string $email): ?array
{
    $sql = "
        SELECT *
        FROM users
        WHERE email = :email
        LIMIT 1
    ";

    $statement = $this->connection->prepare($sql);

    $statement->execute([
        ':email' => $email
    ]);

    $user = $statement->fetch(PDO::FETCH_ASSOC);

    return $user ?: null;
}

public function countAll(): int
{
    $sql = "
        SELECT COUNT(*) AS total
        FROM users
    ";

    $statement =
        $this->connection->query($sql);

    $result =
        $statement->fetch(PDO::FETCH_ASSOC);

    return (int) $result['total'];
}

}

