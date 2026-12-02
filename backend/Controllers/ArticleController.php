<?php

require_once dirname(__DIR__) . '/Services/ArticleService.php';

class ArticleController
{
    private ArticleService $service;

    public function __construct()
    {
        $this->service = new ArticleService();
    }

    public function index(): void
    {
        try {
            $articles = $this->service->listerArticles();
            $this->sendJson($articles, 200);
        } catch (Exception $e) {
            $this->sendJson(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function store(): void
    {
        try {
            $input = json_decode(file_get_contents('php://input'), true) ?? [];
            $result = $this->service->ajouterArticle($input);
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
