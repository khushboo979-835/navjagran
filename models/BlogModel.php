<?php
// models/BlogModel.php
require_once __DIR__ . '/../config/database.php';

class BlogModel {
    private $pdo;

    public function __construct() {
        $this->pdo = Database::getInstance();
    }

    // Get published posts with pagination and optional filters
    public function getPublishedPosts($page = 1, $perPage = 6, $categorySlug = null, $tagSlug = null, $search = null) {
        $offset = ($page - 1) * $perPage;
        $params = [];
        $whereConditions = ['b.status = "published"'];

        if ($categorySlug) {
            $whereConditions[] = 'c.slug = :category_slug';
            $params['category_slug'] = $categorySlug;
        }

        if ($tagSlug) {
            // Subquery to filter by tag
            $whereConditions[] = 'b.id IN (SELECT blog_id FROM blog_tags bt JOIN tags t ON bt.tag_id = t.id WHERE t.slug = :tag_slug)';
            $params['tag_slug'] = $tagSlug;
        }

        if ($search) {
            $whereConditions[] = '(b.title LIKE :search OR b.content LIKE :search OR b.excerpt LIKE :search)';
            $params['search'] = '%' . $search . '%';
        }

        $whereSQL = implode(' AND ', $whereConditions);

        // Count total for pagination
        $countSQL = "SELECT COUNT(DISTINCT b.id) FROM blogs b 
                     LEFT JOIN categories c ON b.category_id = c.id 
                     WHERE $whereSQL";
        $stmt = $this->pdo->prepare($countSQL);
        $stmt->execute($params);
        $total = $stmt->fetchColumn();

        // Get posts
        $sql = "SELECT b.*, a.full_name as author_name, c.name as category_name, c.slug as category_slug
                FROM blogs b
                JOIN admins a ON b.author_id = a.id
                LEFT JOIN categories c ON b.category_id = c.id
                WHERE $whereSQL
                ORDER BY b.created_at DESC
                LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $posts = $stmt->fetchAll();

        return [
            'posts' => $posts,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ];
    }

    public function getPostBySlug($slug) {
        $stmt = $this->pdo->prepare("SELECT b.*, a.full_name as author_name, a.email as author_email,
                                     c.name as category_name, c.slug as category_slug
                                     FROM blogs b
                                     JOIN admins a ON b.author_id = a.id
                                     LEFT JOIN categories c ON b.category_id = c.id
                                     WHERE b.slug = :slug AND b.status = 'published'");
        $stmt->execute(['slug' => $slug]);
        return $stmt->fetch();
    }

    public function getPostById($id) {
        $stmt = $this->pdo->prepare("SELECT * FROM blogs WHERE id = :id");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch();
    }

    public function getTagsForPost($postId) {
        $stmt = $this->pdo->prepare("SELECT t.id, t.name, t.slug FROM tags t
                                     JOIN blog_tags bt ON t.id = bt.tag_id
                                     WHERE bt.blog_id = :post_id");
        $stmt->execute(['post_id' => $postId]);
        return $stmt->fetchAll();
    }

    public function getRelatedPosts($categoryId, $postId, $limit = 3) {
        $stmt = $this->pdo->prepare("SELECT b.*, a.full_name as author_name
                                     FROM blogs b
                                     JOIN admins a ON b.author_id = a.id
                                     WHERE b.category_id = :category_id
                                     AND b.id != :post_id
                                     AND b.status = 'published'
                                     ORDER BY b.created_at DESC
                                     LIMIT :limit");
        $stmt->bindValue(':category_id', $categoryId, PDO::PARAM_INT);
        $stmt->bindValue(':post_id', $postId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function getCategories() {
        $stmt = $this->pdo->query("SELECT * FROM categories ORDER BY name");
        return $stmt->fetchAll();
    }

    public function getTags() {
        $stmt = $this->pdo->query("SELECT * FROM tags ORDER BY name");
        return $stmt->fetchAll();
    }

    // Increment view count
    public function incrementViews($postId) {
        $stmt = $this->pdo->prepare("UPDATE blogs SET views = views + 1 WHERE id = :id");
        $stmt->execute(['id' => $postId]);
    }

    // Get latest published posts
    public function getLatestPosts($limit = 3) {
        $stmt = $this->pdo->prepare("SELECT b.*, a.full_name as author_name, c.name as category_name
                                     FROM blogs b
                                     JOIN admins a ON b.author_id = a.id
                                     LEFT JOIN categories c ON b.category_id = c.id
                                     WHERE b.status = 'published'
                                     ORDER BY b.created_at DESC LIMIT :limit");
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    // Get all posts for admin (regardless of status)
    public function getAllBlogs($page = 1, $perPage = 10) {
        $offset = ($page - 1) * $perPage;
        
        $countStmt = $this->pdo->query("SELECT COUNT(*) FROM blogs");
        $total = $countStmt->fetchColumn();
        
        $stmt = $this->pdo->prepare("SELECT b.*, a.full_name as author_name, c.name as category_name
                                     FROM blogs b
                                     JOIN admins a ON b.author_id = a.id
                                     LEFT JOIN categories c ON b.category_id = c.id
                                     ORDER BY b.created_at DESC LIMIT :limit OFFSET :offset");
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $posts = $stmt->fetchAll();
        
        return [
            'posts' => $posts,
            'total' => $total,
            'current_page' => $page,
            'per_page' => $perPage,
            'last_page' => ceil($total / $perPage)
        ];
    }

    // Add new blog post
    public function addPost($data) {
        $stmt = $this->pdo->prepare("INSERT INTO blogs (title, slug, excerpt, content, featured_image, author_id, category_id, status, meta_title, meta_description)
                                     VALUES (:title, :slug, :excerpt, :content, :featured_image, :author_id, :category_id, :status, :meta_title, :meta_description)");
        $res = $stmt->execute([
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'featured_image' => $data['featured_image'],
            'author_id' => $data['author_id'],
            'category_id' => $data['category_id'] ?: null,
            'status' => $data['status'],
            'meta_title' => $data['meta_title'],
            'meta_description' => $data['meta_description']
        ]);
        
        if ($res) {
            return $this->pdo->lastInsertId();
        }
        return false;
    }

    // Update blog post
    public function updatePost($id, $data) {
        $stmt = $this->pdo->prepare("UPDATE blogs SET title = :title, slug = :slug, excerpt = :excerpt, content = :content, 
                                     featured_image = :featured_image, category_id = :category_id, status = :status, 
                                     meta_title = :meta_title, meta_description = :meta_description 
                                     WHERE id = :id");
        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'slug' => $data['slug'],
            'excerpt' => $data['excerpt'],
            'content' => $data['content'],
            'featured_image' => $data['featured_image'],
            'category_id' => $data['category_id'] ?: null,
            'status' => $data['status'],
            'meta_title' => $data['meta_title'],
            'meta_description' => $data['meta_description']
        ]);
    }

    // Delete blog post
    public function deletePost($id) {
        $stmt = $this->pdo->prepare("DELETE FROM blogs WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Toggle post status
    public function toggleStatus($id) {
        $stmt = $this->pdo->prepare("UPDATE blogs SET status = IF(status = 'published', 'draft', 'published') WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    // Set post tags (many-to-many)
    public function setPostTags($postId, $tagIds) {
        $stmt = $this->pdo->prepare("DELETE FROM blog_tags WHERE blog_id = :post_id");
        $stmt->execute(['post_id' => $postId]);
        
        if (empty($tagIds)) {
            return true;
        }
        
        $sql = "INSERT INTO blog_tags (blog_id, tag_id) VALUES ";
        $values = [];
        $placeholders = [];
        foreach ($tagIds as $idx => $tagId) {
            $placeholders[] = "(:blog_id_{$idx}, :tag_id_{$idx})";
            $values["blog_id_{$idx}"] = $postId;
            $values["tag_id_{$idx}"] = $tagId;
        }
        $sql .= implode(', ', $placeholders);
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute($values);
    }
}
?>