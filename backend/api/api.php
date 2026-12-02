<?php

require_once dirname(__DIR__) . '/Router/Router.php';
require_once dirname(__DIR__) . '/Controllers/ArticleController.php';
require_once dirname(__DIR__) . '/Controllers/SectionController.php';

$router = new Router();

$articleController = new ArticleController();
$sectionController = new SectionController();

$router->get('/articles', $articleController, 'index');
$router->post('/articles', $articleController, 'store');

$router->get('/sections', $sectionController, 'index');
$router->post('/sections', $sectionController, 'store');

$route = $_GET['route'] ?? '/articles';
$router->dispatch($_SERVER['REQUEST_METHOD'], $route);
