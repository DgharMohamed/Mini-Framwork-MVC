<?php
declare(strict_types=1);

require_once __DIR__ . '/BaseService.php';
require_once __DIR__ . '/../Model/classes/Article.php';

class ArticleService extends BaseService
{
    private ?Article $article;

    public function __construct(?Article $article = null)
    {
        $this->article = $article;
    }

    /**
     * @return array{id: int, titre: string, contenu: string}
     */
    public function addArticle(string $titre, string $contenu): array
    {
        $titre = $this->validateRequiredText($titre, 'titre');
        $contenu = $this->validateRequiredText($contenu, 'contenu');

        if (preg_match_all('/./us', $titre) > 255) {
            throw new InvalidArgumentException('Le titre ne peut pas dépasser 255 caractères.');
        }

        $article = $this->getArticle();
        $article->setTitre($titre);
        $article->setContenu($contenu);
        $id = $article->addArticle($article->getTitre(), $article->getContenu());

        return [
            'id' => $id,
            'titre' => $article->getTitre(),
            'contenu' => $article->getContenu(),
        ];
    }

    /**
     * @return array<int, array{id: int, titre: string, contenu: string, created_at: string}>
     */
    public function getAllArticles(): array
    {
        return $this->getArticle()->getAllArticles();
    }

    private function getArticle(): Article
    {
        if ($this->article === null) {
            $this->article = new Article();
        }

        return $this->article;
    }
}
