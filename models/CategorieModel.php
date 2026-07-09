<?php

require_once __DIR__ . '/Database.php';

class CategorieModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM Categorie ORDER BY libelle");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM Categorie WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function add($libelle) {
        $stmt = $this->db->prepare("INSERT INTO Categorie (libelle) VALUES (?)");
        return $stmt->execute([$libelle]);
    }

    public function update($id, $libelle) {
        $stmt = $this->db->prepare("UPDATE Categorie SET libelle = ? WHERE id = ?");
        return $stmt->execute([$libelle, $id]);
    }

    public function delete($id) {
        // Supprimer d'abord les articles liés
        $stmt = $this->db->prepare("DELETE FROM Article WHERE categorie = ?");
        $stmt->execute([$id]);

        // Supprimer la catégorie
        $stmt = $this->db->prepare("DELETE FROM Categorie WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
