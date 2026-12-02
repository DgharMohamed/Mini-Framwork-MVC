<?php

require_once __DIR__ . '/BaseService.php';
require_once dirname(__DIR__) . '/Model/Article.php';
require_once dirname(__DIR__) . '/Model/Section.php';

class ArticleService extends BaseService
{
    private Article $articleModel;
    private Section $sectionModel;

    public function __construct()
    {
        $this->articleModel = new Article();
        $this->sectionModel = new Section();
    }

    public function listerArticles(): array
    {
        return $this->articleModel->getAll();
    }

    public function ajouterArticle(array $input): array
    {
        $titre = trim($input['titre'] ?? '');
        $contenu = trim($input['contenu'] ?? '');
        $sectionId = (int) ($input['section_id'] ?? 0);

        $this->requireNotEmpty($titre, 'Le titre est obligatoire');
        $this->minLength($titre, 3, 'Le titre doit contenir au moins 3 caractères');
        $this->requireNotEmpty($contenu, 'Le contenu est obligatoire');

        if ($sectionId <= 0 || $this->sectionModel->findById($sectionId) === null) {
            throw new InvalidArgumentException('La section choisie est invalide');
        }

        $this->articleModel->create($titre, $contenu, $sectionId);

        return [
            'success' => true,
            'message' => 'Article publié avec succès',
        ];
    }
}
