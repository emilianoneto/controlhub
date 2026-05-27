<?php

namespace App\Repositories;

use PDO;
use App\Core\Database;

class AuditRepository
{
    private PDO $connection;

    public function __construct()
    {
        $this->connection =
            Database::connect();
    }

    public function create(
        array $data
    ): bool
    {
        $sql = "
            INSERT INTO audit_logs (

                user_id,
                action,
                entity,
                entity_id,
                description

            ) VALUES (

                :user_id,
                :action,
                :entity,
                :entity_id,
                :description
            )
        ";

        $statement =
            $this->connection->prepare($sql);

        return $statement->execute([

            ':user_id'
                => $data['user_id'],

            ':action'
                => $data['action'],

            ':entity'
                => $data['entity'],

            ':entity_id'
                => $data['entity_id'],

            ':description'
                => $data['description']
        ]);
    }

    public function all(): array
    {
        $sql = "
            SELECT
                audit_logs.*,
                users.name AS user_name

            FROM audit_logs

            LEFT JOIN users
                ON users.id = audit_logs.user_id

            ORDER BY audit_logs.id DESC
        ";

        $statement =
            $this->connection->query($sql);

        return $statement->fetchAll(
            PDO::FETCH_ASSOC
        );
    }
}