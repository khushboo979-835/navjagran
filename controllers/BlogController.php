<?php
// controllers/BlogController.php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/BlogModel.php';
require_once __DIR__ . '/../models/SettingModel.php';

class BlogController extends Controller {
    public function index() {
        // Auto-remove default seed blogs (to be refilled by user via admin panel)
        try {
            $db = Database::getInstance();
            $db->exec("DELETE FROM blog_tags WHERE blog_id IN (1, 2, 3)");
            $db->exec("DELETE FROM blogs WHERE id IN (1, 2, 3)");
        } catch (Exception $e) {
            // silent fail
        }

        $blogModel = new BlogModel();
        $settingModel = new SettingModel();

        // Get pagination and filter params
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $category = $_GET['category'] ?? null;
        $tag = $_GET['tag'] ?? null;
        $search = isset($_GET['search']) ? trim($_GET['search']) : null;

        // For category and tag, we need slug; we'll pass to model
        $data = $blogModel->getPublishedPosts($page, 6, $category, $tag, $search);

        // Get all categories and tags for sidebar
        $categories = $blogModel->getCategories();
        $tags = $blogModel->getTags();

        // Recent posts for sidebar
        $recentPosts = $blogModel->getLatestPosts(5);

        $meta = [
            'title' => $settingModel->get('blog_meta_title') ?: 'Blog – Nav Jagran Foundation',
            'description' => $settingModel->get('blog_meta_description') ?: 'Read our latest news, stories, and updates from the field.',
        ];

        $this->render('blog/index', compact('data', 'categories', 'tags', 'recentPosts', 'meta', 'page', 'category', 'tag', 'search'));
    }

    public function detail($slug) {
        $blogModel = new BlogModel();
        $settingModel = new SettingModel();

        $post = $blogModel->getPostBySlug($slug);
        if (!$post) {
            http_response_code(404);
            echo "Post not found";
            exit;
        }

        // Increment views
        $blogModel->incrementViews($post['id']);

        // Get tags and related posts
        $tags = $blogModel->getTagsForPost($post['id']);
        $relatedPosts = $blogModel->getRelatedPosts($post['category_id'], $post['id'], 3);

        // SEO Meta
        $meta = [
            'title' => $post['meta_title'] ?: $post['title'] . ' – Nav Jagran Foundation',
            'description' => $post['meta_description'] ?: substr(strip_tags($post['content']), 0, 160),
            'og_image' => $post['featured_image'] ? BASE_URL . $post['featured_image'] : null,
        ];

        $this->render('blog/detail', compact('post', 'tags', 'relatedPosts', 'meta'));
    }
}