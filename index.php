<?php
// index.php - public front controller and bootstrap
// Automatically clean up Hostinger default placeholder files if present in public_html
$hostingerFiles = ['default.html', 'default.php', 'index.html'];
foreach ($hostingerFiles as $file) {
    $filePath = __DIR__ . '/' . $file;
    if (file_exists($filePath) && is_file($filePath)) {
        @unlink($filePath);
    }
}
// Include absolute path configurations
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/core/Router.php';
// Define routing mappings
$router = new Router();
// Public routes
$router->add('GET', '/', 'HomeController', 'index');
$router->add('GET', '/about', 'AboutController', 'index');
$router->add('GET', '/services', 'ServicesController', 'index');
$router->add('GET', '/services/{slug}', 'ServicesController', 'detail');
$router->add('GET', '/gallery', 'GalleryController', 'index');
$router->add('GET', '/gallery/{slug}', 'GalleryController', 'album');
$router->add('GET', '/blog', 'BlogController', 'index');
$router->add('GET', '/blog/{slug}', 'BlogController', 'detail');
$router->add('GET', '/contact', 'ContactController', 'index');
$router->add('POST', '/contact/submit', 'ContactController', 'submit');
// Submenu routes
$router->add('GET', '/our-program', 'HomeController', 'ourProgram');
$router->add('GET', '/our-programs', 'HomeController', 'ourProgram');
$router->add('GET', '/success-stories', 'HomeController', 'successStories');
$router->add('GET', '/terms', 'HomeController', 'terms');
$router->add('GET', '/admission-enquiry', 'HomeController', 'admissionEnquiry');
$router->add('POST', '/admission-enquiry/submit', 'HomeController', 'submitAdmissionEnquiry');
$router->add('GET', '/facilities', 'HomeController', 'facilities');
$router->add('GET', '/donate', 'HomeController', 'donate');
$router->add('GET', '/faqs', 'HomeController', 'faqs');
$router->add('GET', '/career', 'HomeController', 'career');
$router->add('POST', '/career/submit', 'HomeController', 'submitCareer');
$router->add('GET', '/feedback', 'HomeController', 'feedback');
$router->add('POST', '/feedback/submit', 'HomeController', 'submitFeedback');
// Direct login and alias routes
$router->add('GET', '/login', 'AdminController', 'login');
$router->add('POST', '/login', 'AdminController', 'login');
$router->add('GET', '/login.php', 'AdminController', 'login');
$router->add('POST', '/login.php', 'AdminController', 'login');
// Admin routes (fallback routes if requested without subdirectory index hits)
$router->add('GET', '/admin', 'AdminController', 'login');
$router->add('GET', '/admin/', 'AdminController', 'login');
$router->add('GET', '/admin/login', 'AdminController', 'login');
$router->add('POST', '/admin/login', 'AdminController', 'login');
$router->add('GET', '/admin/logout', 'AdminController', 'logout');
$router->add('GET', '/admin/forgot-password', 'AdminController', 'forgotPassword');
$router->add('POST', '/admin/forgot-password', 'AdminController', 'forgotPassword');
$router->add('GET', '/admin/reset-password', 'AdminController', 'resetPassword');
$router->add('POST', '/admin/reset-password', 'AdminController', 'resetPassword');
$router->add('GET', '/admin/dashboard', 'AdminController', 'dashboard', 'auth');
// Protected admin CRUD routes
$router->add('GET', '/admin/blogs', 'AdminController', 'blogs', 'auth');
$router->add('GET', '/admin/blog/add', 'AdminController', 'addBlog', 'auth');
$router->add('POST', '/admin/blog/add', 'AdminController', 'addBlog', 'auth');
$router->add('GET', '/admin/blog/edit/{id}', 'AdminController', 'editBlog', 'auth');
$router->add('POST', '/admin/blog/edit/{id}', 'AdminController', 'editBlog', 'auth');
$router->add('GET', '/admin/blog/delete/{id}', 'AdminController', 'deleteBlog', 'auth');
$router->add('GET', '/admin/blog/toggle-status/{id}', 'AdminController', 'toggleBlogStatus', 'auth');
$router->add('GET', '/admin/gallery', 'AdminController', 'galleryAlbums', 'auth');
$router->add('GET', '/admin/gallery/album/add', 'AdminController', 'addAlbum', 'auth');
$router->add('POST', '/admin/gallery/album/add', 'AdminController', 'addAlbum', 'auth');
$router->add('GET', '/admin/gallery/album/edit/{id}', 'AdminController', 'editAlbum', 'auth');
$router->add('POST', '/admin/gallery/album/edit/{id}', 'AdminController', 'editAlbum', 'auth');
$router->add('GET', '/admin/gallery/album/delete/{id}', 'AdminController', 'deleteAlbum', 'auth');
$router->add('GET', '/admin/gallery/album/{albumId}', 'AdminController', 'manageAlbumImages', 'auth');
$router->add('POST', '/admin/gallery/upload', 'AdminController', 'uploadImage', 'auth');
$router->add('GET', '/admin/gallery/image/delete/{id}', 'AdminController', 'deleteImage', 'auth');
$router->add('GET', '/admin/services', 'AdminController', 'services', 'auth');
$router->add('GET', '/admin/service/add', 'AdminController', 'addService', 'auth');
$router->add('POST', '/admin/service/add', 'AdminController', 'addService', 'auth');
$router->add('GET', '/admin/service/edit/{id}', 'AdminController', 'editService', 'auth');
$router->add('POST', '/admin/service/edit/{id}', 'AdminController', 'editService', 'auth');
$router->add('GET', '/admin/service/delete/{id}', 'AdminController', 'deleteService', 'auth');
$router->add('GET', '/admin/messages', 'AdminController', 'messages', 'auth');
$router->add('GET', '/admin/message/read/{id}', 'AdminController', 'markMessageRead', 'auth');
$router->add('GET', '/admin/message/delete/{id}', 'AdminController', 'deleteMessage', 'auth');
$router->add('GET', '/admin/settings', 'AdminController', 'settings', 'auth');
$router->add('POST', '/admin/settings', 'AdminController', 'updateSettings', 'auth');
// Dispatch request to appropriate controller and action
$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
?>
