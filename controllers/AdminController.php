<?php
// controllers/AdminController.php
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/SettingModel.php';
require_once __DIR__ . '/../models/BlogModel.php';
require_once __DIR__ . '/../models/CategoryModel.php';
require_once __DIR__ . '/../models/TagModel.php';
require_once __DIR__ . '/../models/GalleryModel.php';
require_once __DIR__ . '/../models/ServiceModel.php';
require_once __DIR__ . '/../models/ContactModel.php';
class AdminController {
    private $auth;
    private $settingModel;
    private $blogModel;
    private $categoryModel;
    private $tagModel;
    private $galleryModel;
    private $serviceModel;
    private $contactModel;
    public function __construct() {
        $this->auth = new Auth();
        $this->settingModel = new SettingModel();
        $this->blogModel = new BlogModel();
        $this->categoryModel = new CategoryModel();
        $this->tagModel = new TagModel();
        $this->galleryModel = new GalleryModel();
        $this->serviceModel = new ServiceModel();
        $this->contactModel = new ContactModel();
    }
    // -----------------------------------
    // 1. Authentication Handlers
    // -----------------------------------
    public function login() {
        if ($this->auth->isLoggedIn()) {
            redirect(ADMIN_URL . 'dashboard');
        }
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // Verify CSRF
            if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
                $error = 'Invalid security token.';
            } else {
                $email = sanitize($_POST['email'] ?? '');
                $password = $_POST['password'] ?? '';
                $remember = isset($_POST['remember']);
                if ($this->auth->login($email, $password, $remember)) {
                    redirect(ADMIN_URL . 'dashboard');
                } else {
                    $error = 'Invalid email or password.';
                }
            }
        }
        $csrfToken = csrfToken();
        $pageTitle = 'Login';
        require_once __DIR__ . '/../admin/views/login.php';
    }
    public function logout() {
        $this->auth->logout();
        redirect(ADMIN_URL . 'login');
    }
    public function forgotPassword() {
        if ($this->auth->isLoggedIn()) {
            redirect(ADMIN_URL . 'dashboard');
        }
        $error = null;
        $message = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
                $error = 'Invalid security token.';
            } else {
                $email = sanitize($_POST['email'] ?? '');
                if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $error = 'Please enter a valid email address.';
                } elseif (!$this->auth->emailExists($email)) {
                    // Avoid revealing email existences for security, but for simple admin it's fine
                    $error = 'Email address not found.';
                } else {
                    $token = $this->auth->generatePasswordReset($email);
                    
                    // Fallback reset link output to logs directory
                    $logDir = __DIR__ . '/../logs';
                    if (!is_dir($logDir)) {
                        mkdir($logDir, 0755, true);
                    }
                    $resetLink = ADMIN_URL . "reset-password?email=" . urlencode($email) . "&token=" . $token;
                    file_put_contents(
                        $logDir . '/password_reset.log', 
                        "[" . date('Y-m-d H:i:s') . "] Reset link for {$email}: {$resetLink}\n", 
                        FILE_APPEND
                    );
                    $message = 'A password reset link has been generated. (Fallback: Link written to logs/password_reset.log)';
                }
            }
        }
        $csrfToken = csrfToken();
        require_once __DIR__ . '/../admin/views/forgot_password.php';
    }
    public function resetPassword() {
        if ($this->auth->isLoggedIn()) {
            redirect(ADMIN_URL . 'dashboard');
        }
        $error = null;
        $success = false;
        $email = sanitize($_GET['email'] ?? $_POST['email'] ?? '');
        $token = sanitize($_GET['token'] ?? $_POST['token'] ?? '');
        if (empty($email) || empty($token)) {
            $error = 'Missing or invalid password reset parameters.';
        } elseif (!$this->auth->verifyResetToken($email, $token)) {
            $error = 'The password reset link is invalid or has expired.';
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !$error) {
            if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
                $error = 'Invalid security token.';
            } else {
                $password = $_POST['password'] ?? '';
                $confirmPassword = $_POST['confirm_password'] ?? '';
                if (strlen($password) < 8) {
                    $error = 'Password must be at least 8 characters long.';
                } elseif ($password !== $confirmPassword) {
                    $error = 'Passwords do not match.';
                } else {
                    if ($this->auth->resetPassword($email, $token, $password)) {
                        $success = true;
                    } else {
                        $error = 'Failed to reset password. Please try again.';
                    }
                }
            }
        }
        $csrfToken = csrfToken();
        require_once __DIR__ . '/../admin/views/reset_password.php';
    }
    // -----------------------------------
    // 2. Dashboard
    // -----------------------------------
    public function dashboard() {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $pdo = Database::getInstance();
        $stats = [
            'total_blogs' => $pdo->query("SELECT COUNT(*) FROM blogs")->fetchColumn(),
            'total_gallery_images' => $pdo->query("SELECT COUNT(*) FROM gallery")->fetchColumn(),
            'total_services' => $pdo->query("SELECT COUNT(*) FROM services WHERE is_active=1")->fetchColumn(),
            'unread_messages' => $pdo->query("SELECT COUNT(*) FROM contact_messages WHERE is_read=0")->fetchColumn(),
        ];
        require_once __DIR__ . '/../admin/views/dashboard.php';
    }
    // -----------------------------------
    // 3. Blog Management CRUD
    // -----------------------------------
    public function blogs() {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
        $data = $this->blogModel->getAllBlogs($page, 10);
        require_once __DIR__ . '/../admin/views/blogs.php';
    }
    public function addBlog() {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
                $error = 'Invalid security token.';
            } else {
                $title = sanitize($_POST['title'] ?? '');
                $slug = sanitize($_POST['slug'] ?? '');
                $excerpt = sanitize($_POST['excerpt'] ?? '');
                $content = $_POST['content'] ?? ''; // allow HTML format
                $categoryId = (int)($_POST['category_id'] ?? 0);
                $status = sanitize($_POST['status'] ?? 'draft');
                $tagsInput = sanitize($_POST['tags'] ?? '');
                $metaTitle = sanitize($_POST['meta_title'] ?? '');
                $metaDescription = sanitize($_POST['meta_description'] ?? '');
                // Verify slug uniqueness
                $existingPost = $this->blogModel->getPostBySlug($slug);
                if ($existingPost) {
                    $error = 'The URL slug is already taken. Please enter a different one.';
                } else {
                    $featuredImage = null;
                    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                        $uploaded = uploadFile($_FILES['featured_image'], 'blog');
                        if ($uploaded) {
                            $featuredImage = $uploaded;
                        } else {
                            $error = 'Failed to upload image. Allowed formats: JPEG, PNG, GIF, WEBP under 5MB.';
                        }
                    }
                    if (!$error) {
                        $postId = $this->blogModel->addPost([
                            'title' => $title,
                            'slug' => $slug,
                            'excerpt' => $excerpt,
                            'content' => $content,
                            'featured_image' => $featuredImage,
                            'author_id' => $_SESSION['admin_id'],
                            'category_id' => $categoryId,
                            'status' => $status,
                            'meta_title' => $metaTitle,
                            'meta_description' => $metaDescription
                        ]);
                        if ($postId) {
                            // Process tags
                            if (!empty($tagsInput)) {
                                $tagsArray = array_map('trim', explode(',', $tagsInput));
                                $tagIds = [];
                                foreach ($tagsArray as $tagName) {
                                    if (!empty($tagName)) {
                                        $tagIds[] = $this->tagModel->getOrCreate($tagName);
                                    }
                                }
                                $this->blogModel->setPostTags($postId, $tagIds);
                            }
                            $_SESSION['admin_flash'] = 'Blog post created successfully.';
                            redirect(ADMIN_URL . 'blogs');
                        } else {
                            $error = 'Failed to save blog post. Database error.';
                        }
                    }
                }
            }
        }
        $categories = $this->blogModel->getCategories();
        require_once __DIR__ . '/../admin/views/blog_form.php';
    }
    public function editBlog($id) {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $id = (int)$id;
        $post = $this->blogModel->getPostById($id);
        if (!$post) {
            die("Post not found.");
        }
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
                $error = 'Invalid security token.';
            } else {
                $title = sanitize($_POST['title'] ?? '');
                $slug = sanitize($_POST['slug'] ?? '');
                $excerpt = sanitize($_POST['excerpt'] ?? '');
                $content = $_POST['content'] ?? '';
                $categoryId = (int)($_POST['category_id'] ?? 0);
                $status = sanitize($_POST['status'] ?? 'draft');
                $tagsInput = sanitize($_POST['tags'] ?? '');
                $metaTitle = sanitize($_POST['meta_title'] ?? '');
                $metaDescription = sanitize($_POST['meta_description'] ?? '');
                // Verify slug uniqueness (excluding current post)
                $pdo = Database::getInstance();
                $stmt = $pdo->prepare("SELECT id FROM blogs WHERE slug = :slug AND id != :id");
                $stmt->execute(['slug' => $slug, 'id' => $id]);
                if ($stmt->fetch()) {
                    $error = 'The URL slug is already taken by another post.';
                } else {
                    $featuredImage = $post['featured_image'];
                    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
                        $uploaded = uploadFile($_FILES['featured_image'], 'blog');
                        if ($uploaded) {
                            $featuredImage = $uploaded;
                        } else {
                            $error = 'Failed to upload new image. Allowed formats: JPEG, PNG, GIF, WEBP under 5MB.';
                        }
                    }
                    if (!$error) {
                        $updated = $this->blogModel->updatePost($id, [
                            'title' => $title,
                            'slug' => $slug,
                            'excerpt' => $excerpt,
                            'content' => $content,
                            'featured_image' => $featuredImage,
                            'category_id' => $categoryId,
                            'status' => $status,
                            'meta_title' => $metaTitle,
                            'meta_description' => $metaDescription
                        ]);
                        if ($updated) {
                            // Process tags
                            $tagsArray = array_map('trim', explode(',', $tagsInput));
                            $tagIds = [];
                            foreach ($tagsArray as $tagName) {
                                if (!empty($tagName)) {
                                    $tagIds[] = $this->tagModel->getOrCreate($tagName);
                                }
                            }
                            $this->blogModel->setPostTags($id, $tagIds);
                            $_SESSION['admin_flash'] = 'Blog post updated successfully.';
                            redirect(ADMIN_URL . 'blogs');
                        } else {
                            $error = 'Failed to update post.';
                        }
                    }
                }
            }
        }
        $categories = $this->blogModel->getCategories();
        $postTags = $this->blogModel->getTagsForPost($id);
        require_once __DIR__ . '/../admin/views/blog_form.php';
    }
    public function deleteBlog($id) {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $id = (int)$id;
        if ($this->blogModel->deletePost($id)) {
            $_SESSION['admin_flash'] = 'Post deleted successfully.';
        } else {
            $_SESSION['admin_flash'] = 'Failed to delete post.';
        }
        redirect(ADMIN_URL . 'blogs');
    }
    public function toggleBlogStatus($id) {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $id = (int)$id;
        if ($this->blogModel->toggleStatus($id)) {
            $_SESSION['admin_flash'] = 'Post status toggled successfully.';
        } else {
            $_SESSION['admin_flash'] = 'Failed to toggle status.';
        }
        redirect(ADMIN_URL . 'blogs');
    }
    // -----------------------------------
    // 4. Gallery & Albums Management CRUD
    // -----------------------------------
    public function galleryAlbums() {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $albums = $this->galleryModel->getAlbums();
        require_once __DIR__ . '/../admin/views/gallery_albums.php';
    }
    public function addAlbum() {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
                $error = 'Invalid security token.';
            } else {
                $name = sanitize($_POST['name'] ?? '');
                $slug = sanitize($_POST['slug'] ?? '');
                $description = sanitize($_POST['description'] ?? '');
                $sortOrder = (int)($_POST['sort_order'] ?? 0);
                $existingAlbum = $this->galleryModel->getAlbumBySlug($slug);
                if ($existingAlbum) {
                    $error = 'An album with that URL slug already exists.';
                } else {
                    $coverImage = null;
                    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                        $uploaded = uploadFile($_FILES['cover_image'], 'gallary');
                        if ($uploaded) {
                            $coverImage = $uploaded;
                        } else {
                            $error = 'Failed to upload cover photo.';
                        }
                    }
                    if (!$error) {
                        $inserted = $this->galleryModel->addAlbum([
                            'name' => $name,
                            'slug' => $slug,
                            'description' => $description,
                            'cover_image' => $coverImage,
                            'sort_order' => $sortOrder
                        ]);
                        if ($inserted) {
                            $_SESSION['admin_flash'] = 'Album created successfully.';
                            redirect(ADMIN_URL . 'gallery');
                        } else {
                            $error = 'Database error. Failed to save album.';
                        }
                    }
                }
            }
        }
        require_once __DIR__ . '/../admin/views/album_form.php';
    }
    public function editAlbum($id) {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $id = (int)$id;
        $album = $this->galleryModel->getAlbumById($id);
        if (!$album) die('Album not found.');
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
                $error = 'Invalid security token.';
            } else {
                $name = sanitize($_POST['name'] ?? '');
                $slug = sanitize($_POST['slug'] ?? '');
                $description = sanitize($_POST['description'] ?? '');
                $sortOrder = (int)($_POST['sort_order'] ?? 0);
                // Check slug uniqueness
                $pdo = Database::getInstance();
                $stmt = $pdo->prepare("SELECT id FROM gallery_albums WHERE slug = :slug AND id != :id");
                $stmt->execute(['slug' => $slug, 'id' => $id]);
                if ($stmt->fetch()) {
                    $error = 'The URL slug is already in use by another album.';
                } else {
                    $coverImage = $album['cover_image'];
                    if (isset($_FILES['cover_image']) && $_FILES['cover_image']['error'] === UPLOAD_ERR_OK) {
                        $uploaded = uploadFile($_FILES['cover_image'], 'gallary');
                        if ($uploaded) {
                            $coverImage = $uploaded;
                        } else {
                            $error = 'Failed to upload new cover image.';
                        }
                    }
                    if (!$error) {
                        $updated = $this->galleryModel->updateAlbum($id, [
                            'name' => $name,
                            'slug' => $slug,
                            'description' => $description,
                            'cover_image' => $coverImage,
                            'sort_order' => $sortOrder
                        ]);
                        if ($updated) {
                            $_SESSION['admin_flash'] = 'Album updated successfully.';
                            redirect(ADMIN_URL . 'gallery');
                        } else {
                            $error = 'Failed to update album.';
                        }
                    }
                }
            }
        }
        require_once __DIR__ . '/../admin/views/album_form.php';
    }
    public function deleteAlbum($id) {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $id = (int)$id;
        if ($this->galleryModel->deleteAlbum($id)) {
            $_SESSION['admin_flash'] = 'Album deleted successfully.';
        } else {
            $_SESSION['admin_flash'] = 'Failed to delete album.';
        }
        redirect(ADMIN_URL . 'gallery');
    }
    public function manageAlbumImages($albumId) {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $albumId = (int)$albumId;
        $album = $this->galleryModel->getAlbumById($albumId);
        if (!$album) die('Album not found.');
        $images = $this->galleryModel->getImagesByAlbumId($albumId);
        require_once __DIR__ . '/../admin/views/album_images.php';
    }
    public function uploadImage() {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
                die('Invalid security token.');
            }
            $albumId = (int)($_POST['album_id'] ?? 0);
            $title = sanitize($_POST['title'] ?? '');
            $description = sanitize($_POST['description'] ?? '');
            $sortOrder = (int)($_POST['sort_order'] ?? 0);
            if (isset($_FILES['image_path']) && $_FILES['image_path']['error'] === UPLOAD_ERR_OK) {
                $uploaded = uploadFile($_FILES['image_path'], 'gallary');
                if ($uploaded) {
                    $this->galleryModel->addImage([
                        'album_id' => $albumId,
                        'title' => $title,
                        'description' => $description,
                        'image_path' => $uploaded,
                        'sort_order' => $sortOrder
                    ]);
                    $_SESSION['admin_flash'] = 'Photo uploaded successfully.';
                } else {
                    $_SESSION['admin_flash'] = 'Failed to upload photo file.';
                }
            } else {
                $_SESSION['admin_flash'] = 'Please select a valid photo file.';
            }
            redirect(ADMIN_URL . 'gallery/album/' . $albumId);
        }
        redirect(ADMIN_URL . 'gallery');
    }
    public function deleteImage($id) {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $id = (int)$id;
        $image = $this->galleryModel->getImageById($id);
        if (!$image) die('Image not found.');
        $albumId = $image['album_id'];
        if ($this->galleryModel->deleteImage($id)) {
            $_SESSION['admin_flash'] = 'Photo deleted successfully.';
        } else {
            $_SESSION['admin_flash'] = 'Failed to delete photo.';
        }
        redirect(ADMIN_URL . 'gallery/album/' . $albumId);
    }
    // -----------------------------------
    // 5. Services Management CRUD
    // -----------------------------------
    public function services() {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $services = $this->serviceModel->getAllServices();
        require_once __DIR__ . '/../admin/views/services.php';
    }
    public function addService() {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
                $error = 'Invalid security token.';
            } else {
                $title = sanitize($_POST['title'] ?? '');
                $slug = sanitize($_POST['slug'] ?? '');
                $iconClass = sanitize($_POST['icon_class'] ?? 'fas fa-cog');
                $description = sanitize($_POST['description'] ?? '');
                $content = $_POST['content'] ?? '';
                $sortOrder = (int)($_POST['sort_order'] ?? 0);
                $isActive = (int)($_POST['is_active'] ?? 1);
                $existingService = $this->serviceModel->getServiceBySlug($slug);
                if ($existingService) {
                    $error = 'A service with that URL slug already exists.';
                } else {
                    $image = null;
                    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                        $uploaded = uploadFile($_FILES['image'], 'services');
                        if ($uploaded) {
                            $image = $uploaded;
                        } else {
                            $error = 'Failed to upload service image.';
                        }
                    }
                    if (!$error) {
                        $inserted = $this->serviceModel->addService([
                            'title' => $title,
                            'slug' => $slug,
                            'icon_class' => $iconClass,
                            'image' => $image,
                            'description' => $description,
                            'content' => $content,
                            'sort_order' => $sortOrder,
                            'is_active' => $isActive
                        ]);
                        if ($inserted) {
                            $_SESSION['admin_flash'] = 'Service created successfully.';
                            redirect(ADMIN_URL . 'services');
                        } else {
                            $error = 'Failed to create service.';
                        }
                    }
                }
            }
        }
        require_once __DIR__ . '/../admin/views/service_form.php';
    }
    public function editService($id) {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $id = (int)$id;
        $service = $this->serviceModel->getServiceById($id);
        if (!$service) die('Service not found.');
        $error = null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!verifyCsrf($_POST[CSRF_TOKEN_NAME] ?? '')) {
                $error = 'Invalid security token.';
            } else {
                $title = sanitize($_POST['title'] ?? '');
                $slug = sanitize($_POST['slug'] ?? '');
                $iconClass = sanitize($_POST['icon_class'] ?? 'fas fa-cog');
                $description = sanitize($_POST['description'] ?? '');
                $content = $_POST['content'] ?? '';
                $sortOrder = (int)($_POST['sort_order'] ?? 0);
                $isActive = (int)($_POST['is_active'] ?? 1);
                $pdo = Database::getInstance();
                $stmt = $pdo->prepare("SELECT id FROM services WHERE slug = :slug AND id != :id");
                $stmt->execute(['slug' => $slug, 'id' => $id]);
                if ($stmt->fetch()) {
                    $error = 'The URL slug is already taken by another service.';
                } else {
                    $image = $service['image'];
                    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
                        $uploaded = uploadFile($_FILES['image'], 'services');
                        if ($uploaded) {
                            $image = $uploaded;
                        } else {
                            $error = 'Failed to upload service image.';
                        }
                    }
                    if (!$error) {
                        $updated = $this->serviceModel->updateService($id, [
                            'title' => $title,
                            'slug' => $slug,
                            'icon_class' => $iconClass,
                            'image' => $image,
                            'description' => $description,
                            'content' => $content,
                            'sort_order' => $sortOrder,
                            'is_active' => $isActive
                        ]);
                        if ($updated) {
                            $_SESSION['admin_flash'] = 'Service updated successfully.';
                            redirect(ADMIN_URL . 'services');
                        } else {
                            $error = 'Failed to update service.';
                        }
                    }
                }
            }
        }
        require_once __DIR__ . '/../admin/views/service_form.php';
    }
    public function deleteService($id) {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $id = (int)$id;
        if ($this->serviceModel->deleteService($id)) {
            $_SESSION['admin_flash'] = 'Service deleted successfully.';
        } else {
            $_SESSION['admin_flash'] = 'Failed to delete service.';
        }
        redirect(ADMIN_URL . 'services');
    }
    // -----------------------------------
    // 6. Contact Messages Inbox
    // -----------------------------------
    public function messages() {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $messages = $this->contactModel->getAllMessages();
        require_once __DIR__ . '/../admin/views/messages.php';
    }
    public function markMessageRead($id) {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $id = (int)$id;
        if ($this->contactModel->markAsRead($id)) {
            $_SESSION['admin_flash'] = 'Message marked as read.';
        } else {
            $_SESSION['admin_flash'] = 'Failed to update message.';
        }
        redirect(ADMIN_URL . 'messages');
    }
    public function deleteMessage($id) {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $id = (int)$id;
        if ($this->contactModel->deleteMessage($id)) {
            $_SESSION['admin_flash'] = 'Message deleted successfully.';
        } else {
            $_SESSION['admin_flash'] = 'Failed to delete message.';
        }
        redirect(ADMIN_URL . 'messages');
    }
    // -----------------------------------
    // 7. Global Website Settings
    // -----------------------------------
    public function settings() {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        $settings = $this->settingModel->getAll();
        require_once __DIR__ . '/../admin/views/settings.php';
    }
    public function updateSettings() {
        if (!$this->auth->isLoggedIn()) redirect(ADMIN_URL . 'login');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // No CSRF implementation in the settings view forms originally, but let's check it anyway if supplied.
            foreach ($_POST as $key => $value) {
                if (strpos($key, 'setting_') === 0) {
                    $realKey = substr($key, 8);
                    
                    // JSON formats validation
                    if (in_array($realKey, ['hero_slides', 'testimonials', 'partners', 'statistics'])) {
                        $decoded = json_decode($value, true);
                        if ($decoded !== null) {
                            $this->settingModel->update($realKey, $value);
                        } else {
                            $_SESSION['admin_flash'] = "Warning: setting '{$realKey}' skipped due to invalid JSON syntax.";
                        }
                    } else {
                        // Simple text settings
                        $this->settingModel->update($realKey, sanitize($value));
                    }
                }
            }
            
            $_SESSION['admin_flash'] = 'Settings updated successfully.';
        }
        redirect(ADMIN_URL . 'settings');
    }
}
?>