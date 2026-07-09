<?php

require_once __DIR__ . '/../models/CategorieModel.php';

class CategorieController {
    private $categorieModel;

    public function __construct() {
        $this->categorieModel = new CategorieModel();
    }

    public function add() {
        $id = 0;
        $categorie = ['libelle' => ''];
        $erreur = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $libelle = trim($_POST['libelle'] ?? '');

            if ($libelle !== '') {
                $this->categorieModel->add($libelle);
                header("Location: index.php");
                exit;
            } else {
                $erreur = "Le libellé est obligatoire.";
                $categorie = ['libelle' => $libelle];
            }
        }

        require_once __DIR__ . '/../views/categorie_form.php';
    }

    public function edit($id) {
        $categorie = $this->categorieModel->getById($id);
        $erreur = '';

        if (!$categorie) {
            die("Catégorie introuvable.");
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $libelle = trim($_POST['libelle'] ?? '');

            if ($libelle !== '') {
                $this->categorieModel->update($id, $libelle);
                header("Location: index.php");
                exit;
            } else {
                $erreur = "Le libellé est obligatoire.";
                $categorie = ['libelle' => $libelle];
            }
        }

        require_once __DIR__ . '/../views/categorie_form.php';
    }

    public function delete($id) {
        if ($id > 0) {
            $this->categorieModel->delete($id);
        }
        header("Location: index.php");
        exit;
    }
}
