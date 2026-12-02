<?php

require_once dirname(__DIR__) . '/Config/Database.php';

class DAO
{
    protected function fetchAll(string $sql, array $params = []): array
    {
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    protected function fetchOne(string $sql, array $params = []): ?array
    {
        $stmt = Database::getConnection()->prepare($sql);
        $stmt->execute($params);
        $row = $stmt->fetch();

        if (!$row) {
            return null;
        }
        return $row;
    }

    protected function execute(string $sql, array $params = []): bool
    {
        $stmt = Database::getConnection()->prepare($sql);
        return $stmt->execute($params);
    }
}
