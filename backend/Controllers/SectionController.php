<?php

require_once dirname(__DIR__) . '/Services/SectionService.php';

class SectionController
{
    private SectionService $service;

    public function __construct()
    {
        $this->service = new SectionService();
    }

    public function index(): void
    {
        try {
            $sections = $this->service->listerSections();
            $this->sendJson($sections, 200);
        } catch (Exception $e) {
            $this->sendJson(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function store(): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true) ?? [];
            $result = $this->service->ajouterSection($input);
            $this->sendJson($result, 201);
        } catch (InvalidArgumentException $e) {
            $this->sendJson(['success' => false, 'message' => $e->getMessage()], 400);
        } catch (Exception $e) {
            $this->sendJson(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    private function sendJson($data, int $status): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}
