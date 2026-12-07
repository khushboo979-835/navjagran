<?php
require_once __DIR__ . '/../../models/SettingModel.php';
$settingModel = new SettingModel();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'Admin Panel' ?> – Nav Jagran Foundation</title>
    <link rel="stylesheet" href="<?= BASE_URL ?>assets/css/admin.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?= BASE_URL ?>favicon.ico?v=2.0">
    <link rel="shortcut icon" href="<?= BASE_URL ?>favicon.ico?v=2.0">
</head>
<body>
<div class="admin-wrapper">
    <aside class="admin-sidebar">
        <div class="sidebar-brand">
            <img src="<?= BASE_URL . ($settingModel->get('site_logo') ?: 'assets/images/logo.png') ?>" alt="Logo">
        </div>
        <nav>
            <ul>
                <li><a href="<?= ADMIN_URL ?>dashboard"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
                <li><a href="<?= ADMIN_URL ?>blogs"><i class="fas fa-blog"></i> Blogs</a></li>
                <li><a href="<?= ADMIN_URL ?>gallery"><i class="fas fa-images"></i> Gallery</a></li>
                <li><a href="<?= ADMIN_URL ?>services"><i class="fas fa-concierge-bell"></i> Services</a></li>
                <li><a href="<?= ADMIN_URL ?>messages"><i class="fas fa-envelope"></i> Messages</a></li>
                <li><a href="<?= ADMIN_URL ?>settings"><i class="fas fa-cog"></i> Settings</a></li>
                <li><a href="<?= ADMIN_URL ?>logout"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
            </ul>
        </nav>
    </aside>
    <main class="admin-main">
        <header class="admin-topbar">
            <h2>Welcome, <?= $_SESSION['admin_name'] ?? 'Admin' ?></h2>
        </header>
        <div class="admin-content">