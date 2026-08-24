<?php
// models/ServiceModel.php
require_once __DIR__ . '/../config/database.php';

class ServiceModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function getActiveServices($limit = 4) {
        $stmt = $this->pdo->prepare("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAllActiveServices() {
        $stmt = $this->pdo->query("SELECT * FROM services WHERE is_active = 1 ORDER BY sort_order");
        return $stmt->fetchAll();
    }

    public function getServiceBySlug($slug) {
        $stmt = $this->pdo->prepare("SELECT * FROM services WHERE slug = :slug AND is_active = 1");
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch();
    }

    public function getServiceById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM services WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    // Admin methods
    public function getAllServices() {
        $stmt = $this->pdo->query("SELECT * FROM services ORDER BY sort_order");
        return $stmt->fetchAll();
    }

    public function addService($data) {
        $stmt = $this->pdo->prepare("INSERT INTO services (title, slug, icon_class, image, description, content, sort_order, is_active) 
                                     VALUES (:title, :slug, :icon_class, :image, :description, :content, :sort_order, :is_active)");
        return $stmt->execute([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'icon_class' => $data['icon_class'],
            'image' => $data['image'],
            'description' => $data['description'],
            'content' => $data['content'],
            'sort_order' => $data['sort_order'] ?? 0,
            'is_active' => $data['is_active'] ?? 1
        ]);
    }

    public function updateService($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE services SET title = :title, slug = :slug, icon_class = :icon_class, image = :image, 
                                     description = :description, content = :content, sort_order = :sort_order, is_active = :is_active 
                                     WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'slug' => $data['slug'],
            'icon_class' => $data['icon_class'],
            'image' => $data['image'],
            'description' => $data['description'],
            'content' => $data['content'],
            'sort_order' => $data['sort_order'],
            'is_active' => $data['is_active']
        ]);
    }

    public function deleteService($id) {
        $stmt = $this->pdo->prepare("DELETE FROM services WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
?>