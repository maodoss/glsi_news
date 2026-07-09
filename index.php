<?php

require_once __DIR__ . '/controllers/ArticleController.php';
require_once __DIR__ . '/controllers/CategorieController.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'index';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$categorieId = isset($_GET['categorie']) ? (int)$_GET['categorie'] : 0;

$articleController = new ArticleController();
$categorieController = new CategorieController();

switch ($action) {
    case 'addArticle':
        $articleController->add();
        break;
    case 'editArticle':
        $articleController->edit($id);
        break;
    case 'deleteArticle':
        $articleController->delete($id);
        break;
    case 'addCategory':
        $categorieController->add();
        break;
    case 'editCategory':
        $categorieController->edit($id);
        break;
    case 'deleteCategory':
        $categorieController->delete($id);
        break;
    case 'index':
    default:
        $articleController->index($categorieId);
        break;
}