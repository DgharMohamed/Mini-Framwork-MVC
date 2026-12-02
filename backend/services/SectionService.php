<?php

require_once __DIR__ . '/BaseService.php';
require_once dirname(__DIR__) . '/Model/Section.php';

class SectionService extends BaseService
{
    private Section $sectionModel;

    public function __construct()
    {
        $this->sectionModel = new Section();
    }

    public function listerSections(): array
    {
        return $this->sectionModel->getAll();
    }

    public function ajouterSection(array $input): array
    {
        $nom = trim($input['nom'] ?? '');

        $this->requireNotEmpty($nom, 'Le nom de la section est obligatoire');
        $this->minLength($nom, 2, 'Le nom doit contenir au moins 2 caractères');

        $this->sectionModel->create($nom);

        return [
            'success' => true,
            'message' => 'Section ajoutée avec succès',
        ];
    }
}
