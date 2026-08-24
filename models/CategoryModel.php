<?php
// models/CategoryModel.php
require_once __DIR__ . '/../core/Model.php';

class CategoryModel extends Model {
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM categories WHERE slug = :slug");
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch();
    }

    public function add($name, $slug, $description = null) {
        $stmt = $this->db->prepare("INSERT INTO categories (name, slug, description) VALUES (:name, :slug, :description)");
        return $stmt->execute([
            'name' => $name,
            'slug' => $slug,
            'description' => $description
        ]);
    }

    public function update($id, $name, $slug, $description = null) {
        $stmt = $this->db->prepare("UPDATE categories SET name = :name, slug = :slug, description = :description WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'name' => $name,
            'slug' => $slug,
            'description' => $description
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM categories WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}
?>
