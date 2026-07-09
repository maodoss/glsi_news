<?php

require_once __DIR__ . '/Database.php';

class ArticleModel {
    private $db;

    public function __construct() {
        $this->db = Database::getConnection();
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT a.*, c.libelle AS categorieLibelle 
                                  FROM Article a 
                                  JOIN Categorie c ON a.categorie = c.id 
                                  ORDER BY a.dateCreation DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getByCategory($categorieId) {
        $stmt = $this->db->prepare("SELECT a.*, c.libelle AS categorieLibelle 
                                    FROM Article a 
                                    JOIN Categorie c ON a.categorie = c.id 
                                    WHERE a.categorie = ? 
                                    ORDER BY a.dateCreation DESC");
        $stmt->execute([$categorieId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM Article WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function add($titre, $contenu, $categorie) {
        $stmt = $this->db->prepare("INSERT INTO Article (titre, contenu, categorie) VALUES (?, ?, ?)");
        return $stmt->execute([$titre, $contenu, $categorie]);
    }

    public function update($id, $titre, $contenu, $categorie) {
        $stmt = $this->db->prepare("UPDATE Article 
                                    SET titre = ?, contenu = ?, categorie = ?, dateModification = NOW() 
                                    WHERE id = ?");
        return $stmt->execute([$titre, $contenu, $categorie, $id]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM Article WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
