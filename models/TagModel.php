<?php
// models/TagModel.php
require_once __DIR__ . '/../core/Model.php';

class TagModel extends Model {
    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM tags ORDER BY name");
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM tags WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getBySlug($slug) {
        $stmt = $this->db->prepare("SELECT * FROM tags WHERE slug = :slug");
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch();
    }

    public function add($name, $slug) {
        $stmt = $this->db->prepare("INSERT INTO tags (name, slug) VALUES (:name, :slug)");
        return $stmt->execute([
            'name' => $name,
            'slug' => $slug
        ]);
    }

    public function delete($id) {
        $stmt = $this->db->prepare("DELETE FROM tags WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    /**
     * Get tag by name, or create it if it doesn't exist
     */
    public function getOrCreate($name) {
        $stmt = $this->db->prepare("SELECT id FROM tags WHERE name = :name");
        $stmt->execute(['name' => $name]);
        $id = $stmt->fetchColumn();
        
        if ($id) {
            return $id;
        }

        $slug = createSlug($name, 'tags', 'slug', $this->db);
        $stmt = $this->db->prepare("INSERT INTO tags (name, slug) VALUES (:name, :slug)");
        $stmt->execute(['name' => $name, 'slug' => $slug]);
        
        return $this->db->lastInsertId();
    }
}
?>
