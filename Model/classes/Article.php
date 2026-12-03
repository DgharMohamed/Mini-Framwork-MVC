<?php
declare(strict_types=1);

require_once __DIR__ . '/../Dao/ArticleDAO.php';

class Article extends ArticleDAO
{
    private ?int $id;
    private string $titre;
    private string $contenu;
    private ?string $createdAt;

    public function __construct(
        ?int $id = null,
        string $titre = '',
        string $contenu = '',
        ?string $createdAt = null,
        ?PDO $pdo = null
    ) {
        parent::__construct($pdo);
        $this->id = $id;
        $this->titre = $titre;
        $this->contenu = $contenu;
        $this->createdAt = $createdAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getTitre(): string
    {
        return $this->titre;
    }

    public function setTitre(string $titre): void
    {
        $this->titre = $titre;
    }

    public function getContenu(): string
    {
        return $this->contenu;
    }

    public function setContenu(string $contenu): void
    {
        $this->contenu = $contenu;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function setCreatedAt(?string $createdAt): void
    {
        $this->createdAt = $createdAt;
    }
}
