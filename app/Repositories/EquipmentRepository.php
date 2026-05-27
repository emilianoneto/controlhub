<?php

namespace App\Repositories;

use App\Core\Database;
use PDO;

class EquipmentRepository
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection = Database::connect();
    }

    public function create(array $data): bool
    {
        $sql = "
            INSERT INTO equipments (
                patrimony_code,
                name,
                category,
                brand,
                model,
                serial_number,
                location,
                status,
                assigned_user_id,
                notes
            )
            VALUES (
                :patrimony_code,
                :name,
                :category,
                :brand,
                :model,
                :serial_number,
                :location,
                :status,
                :assigned_user_id,
                :notes
            )
        ";

        $statement = $this->connection->prepare($sql);

        return $statement->execute([

            ':patrimony_code' => $data['patrimony_code'],

            ':name' => $data['name'],

            ':category' => $data['category'],

            ':brand' => $data['brand'],

            ':model' => $data['model'],

            ':serial_number' => $data['serial_number'],

            ':location' => $data['location'],

            ':status' => $data['status'],

            ':assigned_user_id' =>
                !empty($data['assigned_user_id'])
                    ? $data['assigned_user_id']
                    : null,

            ':notes' => $data['notes']
        ]);
    }

    public function findAll(): array
    {
        $sql = "
            SELECT
                equipments.*,
                users.name AS responsible_name
            FROM equipments
            LEFT JOIN users
                ON users.id = equipments.assigned_user_id
            ORDER BY equipments.id DESC
        ";

        $statement = $this->connection->query($sql);

        return $statement->fetchAll(PDO::FETCH_ASSOC);
    }

    public function delete(int $id): bool
{
    $sql = "
        DELETE FROM equipments
        WHERE id = :id
    ";

    $statement = $this->connection->prepare($sql);

    return $statement->execute([
        ':id' => $id
    ]);
}

public function findById(int $id): ?array
{
    $sql = "
        SELECT *
        FROM equipments
        WHERE id = :id
        LIMIT 1
    ";

    $statement = $this->connection->prepare($sql);

    $statement->execute([
        ':id' => $id
    ]);

    $equipment = $statement->fetch(PDO::FETCH_ASSOC);

    return $equipment ?: null;
}

public function update(int $id, array $data): bool
{
    $sql = "
        UPDATE equipments
        SET
            patrimony_code = :patrimony_code,
            name = :name,
            category = :category,
            brand = :brand,
            model = :model,
            serial_number = :serial_number,
            location = :location,
            status = :status,
            assigned_user_id = :assigned_user_id,
            notes = :notes,
            updated_at = CURRENT_TIMESTAMP
        WHERE id = :id
    ";

    $statement = $this->connection->prepare($sql);

    return $statement->execute([

        ':id' => $id,

        ':patrimony_code' => $data['patrimony_code'],

        ':name' => $data['name'],

        ':category' => $data['category'],

        ':brand' => $data['brand'],

        ':model' => $data['model'],

        ':serial_number' => $data['serial_number'],

        ':location' => $data['location'],

        ':status' => $data['status'],

        ':assigned_user_id' =>
            !empty($data['assigned_user_id'])
                ? $data['assigned_user_id']
                : null,

        ':notes' => $data['notes']
    ]);
}

public function countAll(): int
{
    $sql = "
        SELECT COUNT(*) AS total
        FROM equipments
    ";

    $statement =
        $this->connection->query($sql);

    $result =
        $statement->fetch(PDO::FETCH_ASSOC);

    return (int) $result['total'];
}

public function countByStatus(
    string $status
): int
{
    $sql = "
        SELECT COUNT(*) AS total
        FROM equipments
        WHERE status = :status
    ";

    $statement =
        $this->connection->prepare($sql);

    $statement->execute([
        ':status' => $status
    ]);

    $result =
        $statement->fetch(PDO::FETCH_ASSOC);

    return (int) $result['total'];
}

}