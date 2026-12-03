<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseDAO.php';

class ArticleDAO extends BaseDAO
{
    public function addArticle(string $titre, string $contenu): int
    {
        $statement = $this->pdo->prepare('INSERT INTO articles (titre, contenu) VALUES (:titre, :contenu)');
        $statement->execute([
            'titre' => $titre,
            'contenu' => $contenu,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    /**
     * @return array<int, array{id: int, titre: string, contenu: string, created_at: string}>
     */
    public function getAllArticles(): array
    {
        $statement = $this->pdo->query('SELECT id, titre, contenu, created_at FROM articles ORDER BY id DESC');

        return array_map(
            static fn(array $article): array => [
                'id' => (int) $article['id'],
                'titre' => (string) $article['titre'],
                'contenu' => (string) $article['contenu'],
                'created_at' => (string) $article['created_at'],
            ],
            $statement->fetchAll()
        );
    }
}
