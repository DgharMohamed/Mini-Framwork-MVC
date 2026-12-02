<?php

require_once __DIR__ . '/DAO.php';

class Article extends DAO
{
    public function getAll(): array
    {
        $sql = 'SELECT a.id, a.titre, a.contenu, a.section_id, s.nom AS section_nom, a.created_at
                FROM articles a
                JOIN sections s ON a.section_id = s.id
                ORDER BY a.id DESC';

        return $this->fetchAll($sql);
    }

    public function create(string $titre, string $contenu, int $sectionId): bool
    {
        $sql = 'INSERT INTO articles (titre, contenu, section_id) VALUES (?, ?, ?)';
        return $this->execute($sql, [$titre, $contenu, $sectionId]);
    }
}
