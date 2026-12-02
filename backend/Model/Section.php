<?php

require_once __DIR__ . '/DAO.php';

class Section extends DAO
{
    public function getAll(): array
    {
        return $this->fetchAll('SELECT id, nom FROM sections ORDER BY id ASC');
    }

    public function findById(int $id): ?array
    {
        return $this->fetchOne('SELECT id, nom FROM sections WHERE id = ?', [$id]);
    }

    public function create(string $nom): bool
    {
        return $this->execute('INSERT INTO sections (nom) VALUES (?)', [$nom]);
    }
}
