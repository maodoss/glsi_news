<?php

require_once __DIR__ . '/../models/ArticleModel.php';
require_once __DIR__ . '/../models/CategorieModel.php';

class ArticleController {
    private $articleModel;
    private $categorieModel;

    public function __construct() {
        $this->articleModel = new ArticleModel();
        $this->categorieModel = new CategorieModel();
    }

    public function index($categorieId = 0) {
        $categories = $this->categorieModel->getAll();
        
        if ($categorieId > 0) {
            $articles = $this->articleModel->getByCategory($categorieId);
        } else {
            $articles = $this->articleModel->getAll();
        }

        require_once __DIR__ . '/../views/home.php';
    }

    public function add() {
        $categories = $this->categorieModel->getAll();
        $id = 0;
        $article = ['titre' => '', 'contenu' => '', 'categorie' => ''];
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre'] ?? '');
            $contenu = trim($_POST['contenu'] ?? '');
            $categorie = (int)($_POST['categorie'] ?? 0);

            if ($titre !== '' && $categorie > 0) {
                $this->articleModel->add($titre, $contenu, $categorie);
                header("Location: index.php");
                exit;
            } else {
                $erreur = "Le titre et la catégorie sont obligatoires.";
                $article = ['titre' => $titre, 'contenu' => $contenu, 'categorie' => $categorie];
            }
        }

        require_once __DIR__ . '/../views/article_form.php';
    }

    public function edit($id) {
        $categories = $this->categorieModel->getAll();
        $article = $this->articleModel->getById($id);
        $erreur = '';

        if (!$article) {
            die("Article introuvable.");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $titre = trim($_POST['titre'] ?? '');
            $contenu = trim($_POST['contenu'] ?? '');
            $categorie = (int)($_POST['categorie'] ?? 0);

            if ($titre !== '' && $categorie > 0) {
                $this->articleModel->update($id, $titre, $contenu, $categorie);
                header("Location: index.php");
                exit;
            } else {
                $erreur = "Le titre et la catégorie sont obligatoires.";
                $article = ['titre' => $titre, 'contenu' => $contenu, 'categorie' => $categorie];
            }
        }

        require_once __DIR__ . '/../views/article_form.php';
    }

    public function delete($id) {
        if ($id > 0) {
            $this->articleModel->delete($id);
        }
        header("Location: index.php");
        exit;
    }
}
