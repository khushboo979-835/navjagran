<?php
// admin/views/dashboard.php
$pageTitle = 'Dashboard';
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-content-header">
    <h1>Dashboard Overview</h1>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-blog"></i></div>
        <div class="stat-info">
            <h3><?= (int)$stats['total_blogs'] ?></h3>
            <p>Total Blogs</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-images"></i></div>
        <div class="stat-info">
            <h3><?= (int)$stats['total_gallery_images'] ?></h3>
            <p>Gallery Images</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-concierge-bell"></i></div>
        <div class="stat-info">
            <h3><?= (int)$stats['total_services'] ?></h3>
            <p>Services</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-envelope"></i></div>
        <div class="stat-info">
            <h3><?= (int)$stats['unread_messages'] ?></h3>
            <p>Unread Messages</p>
        </div>
    </div>
</div>

<div class="dashboard-actions" style="margin-top: 40px; display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px;">
    <a href="<?= ADMIN_URL ?>blog/add" class="btn btn-primary" style="display: flex; align-items: center; justify-content: center; gap: 8px; border-radius: 6px;"><i class="fas fa-plus"></i> New Blog Post</a>
    <a href="<?= ADMIN_URL ?>gallery" class="btn btn-outline" style="display: flex; align-items: center; justify-content: center; gap: 8px; border-radius: 6px; border: 1px solid var(--primary);"><i class="fas fa-image"></i> Manage Gallery</a>
    <a href="<?= ADMIN_URL ?>settings" class="btn btn-outline" style="display: flex; align-items: center; justify-content: center; gap: 8px; border-radius: 6px; border: 1px solid var(--dark); color: var(--dark);"><i class="fas fa-cogs"></i> Site Settings</a>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>