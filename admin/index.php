<?php
// admin/index.php – Admin Front Controller
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../core/Router.php';

$router = new Router();

// Admin routes – all require authentication except login/logout/forgot/reset
$router->add('GET', '/admin', 'AdminController', 'login');
$router->add('GET', '/admin/', 'AdminController', 'login');
$router->add('GET', '/admin/login', 'AdminController', 'login');
$router->add('POST', '/admin/login', 'AdminController', 'login');
$router->add('GET', '/admin/logout', 'AdminController', 'logout');
$router->add('GET', '/admin/forgot-password', 'AdminController', 'forgotPassword');
$router->add('POST', '/admin/forgot-password', 'AdminController', 'forgotPassword');
$router->add('GET', '/admin/reset-password', 'AdminController', 'resetPassword');
$router->add('POST', '/admin/reset-password', 'AdminController', 'resetPassword');

// Protected routes
$router->add('GET', '/admin/dashboard', 'AdminController', 'dashboard', 'auth');

// Blog management
$router->add('GET', '/admin/blogs', 'AdminController', 'blogs', 'auth');
$router->add('GET', '/admin/blog/add', 'AdminController', 'addBlog', 'auth');
$router->add('POST', '/admin/blog/add', 'AdminController', 'addBlog', 'auth');
$router->add('GET', '/admin/blog/edit/{id}', 'AdminController', 'editBlog', 'auth');
$router->add('POST', '/admin/blog/edit/{id}', 'AdminController', 'editBlog', 'auth');
$router->add('GET', '/admin/blog/delete/{id}', 'AdminController', 'deleteBlog', 'auth');
$router->add('GET', '/admin/blog/toggle-status/{id}', 'AdminController', 'toggleBlogStatus', 'auth');

// Categories & Tags (optional separate pages, or we handle inline)
$router->add('GET', '/admin/categories', 'AdminController', 'categories', 'auth');
$router->add('POST', '/admin/category/add', 'AdminController', 'addCategory', 'auth');
$router->add('GET', '/admin/category/delete/{id}', 'AdminController', 'deleteCategory', 'auth');
// Similar for tags if needed, but we can combine.

// Gallery management
$router->add('GET', '/admin/gallery', 'AdminController', 'galleryAlbums', 'auth');
$router->add('GET', '/admin/gallery/album/add', 'AdminController', 'addAlbum', 'auth');
$router->add('POST', '/admin/gallery/album/add', 'AdminController', 'addAlbum', 'auth');
$router->add('GET', '/admin/gallery/album/edit/{id}', 'AdminController', 'editAlbum', 'auth');
$router->add('POST', '/admin/gallery/album/edit/{id}', 'AdminController', 'editAlbum', 'auth');
$router->add('GET', '/admin/gallery/album/delete/{id}', 'AdminController', 'deleteAlbum', 'auth');
$router->add('GET', '/admin/gallery/album/{albumId}', 'AdminController', 'manageAlbumImages', 'auth'); // view images in album
$router->add('POST', '/admin/gallery/upload', 'AdminController', 'uploadImage', 'auth');
$router->add('GET', '/admin/gallery/image/delete/{id}', 'AdminController', 'deleteImage', 'auth');

// Services management
$router->add('GET', '/admin/services', 'AdminController', 'services', 'auth');
$router->add('GET', '/admin/service/add', 'AdminController', 'addService', 'auth');
$router->add('POST', '/admin/service/add', 'AdminController', 'addService', 'auth');
$router->add('GET', '/admin/service/edit/{id}', 'AdminController', 'editService', 'auth');
$router->add('POST', '/admin/service/edit/{id}', 'AdminController', 'editService', 'auth');
$router->add('GET', '/admin/service/delete/{id}', 'AdminController', 'deleteService', 'auth');

// Contact messages
$router->add('GET', '/admin/messages', 'AdminController', 'messages', 'auth');
$router->add('GET', '/admin/message/read/{id}', 'AdminController', 'markMessageRead', 'auth');
$router->add('GET', '/admin/message/delete/{id}', 'AdminController', 'deleteMessage', 'auth');

// Settings
$router->add('GET', '/admin/settings', 'AdminController', 'settings', 'auth');
$router->add('POST', '/admin/settings', 'AdminController', 'updateSettings', 'auth');

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);