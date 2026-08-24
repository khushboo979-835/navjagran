<?php
// models/GalleryModel.php
require_once __DIR__ . '/../config/database.php';

class GalleryModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    public function getLatestImages($limit = 6) {
        $stmt = $this->pdo->prepare("SELECT g.*, a.name as album_name, a.slug as album_slug 
                                     FROM gallery g 
                                     LEFT JOIN gallery_albums a ON g.album_id = a.id 
                                     ORDER BY g.created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getAlbums() {
        $stmt = $this->pdo->query("SELECT * FROM gallery_albums ORDER BY sort_order");
        return $stmt->fetchAll();
    }

    public function getImagesByAlbum($albumSlug) {
        $stmt = $this->pdo->prepare("SELECT g.* FROM gallery g 
                                     JOIN gallery_albums a ON g.album_id = a.id 
                                     WHERE a.slug = :slug ORDER BY g.sort_order");
        $stmt->execute(['slug' => $albumSlug]);
        return $stmt->fetchAll();
    }

    // New methods
    public function getAlbumBySlug($slug) {
        $stmt = $this->pdo->prepare("SELECT * FROM gallery_albums WHERE slug = :slug");
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch();
    }

    public function getAlbumById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM gallery_albums WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getImagesByAlbumId($albumId) {
        $stmt = $this->pdo->prepare("SELECT * FROM gallery WHERE album_id = :album_id ORDER BY sort_order");
        $stmt->execute(['album_id' => $albumId]);
        return $stmt->fetchAll();
    }

    public function addAlbum($data) {
        $stmt = $this->pdo->prepare("INSERT INTO gallery_albums (name, slug, description, cover_image, sort_order) 
                                     VALUES (:name, :slug, :description, :cover_image, :sort_order)");
        return $stmt->execute([
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'cover_image' => $data['cover_image'],
            'sort_order' => $data['sort_order'] ?? 0
        ]);
    }

    public function updateAlbum($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE gallery_albums SET name = :name, slug = :slug, description = :description, 
                                     cover_image = :cover_image, sort_order = :sort_order 
                                     WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'],
            'cover_image' => $data['cover_image'],
            'sort_order' => $data['sort_order']
        ]);
    }

    public function deleteAlbum($id) {
        // Individual images in this album will be deleted automatically due to foreign key ON DELETE CASCADE in db
        $stmt = $this->pdo->prepare("DELETE FROM gallery_albums WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function addImage($data) {
        $stmt = $this->pdo->prepare("INSERT INTO gallery (album_id, title, description, image_path, sort_order) 
                                     VALUES (:album_id, :title, :description, :image_path, :sort_order)");
        return $stmt->execute([
            'album_id' => $data['album_id'],
            'title' => $data['title'] ?? null,
            'description' => $data['description'] ?? null,
            'image_path' => $data['image_path'],
            'sort_order' => $data['sort_order'] ?? 0
        ]);
    }

    public function deleteImage($id) {
        $stmt = $this->pdo->prepare("DELETE FROM gallery WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function getImageById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM gallery WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }
}
?>