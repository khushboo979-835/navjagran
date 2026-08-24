<?php
// admin/views/gallery_albums.php
$pageTitle = 'Manage Gallery Albums';
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-content-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1>Gallery Albums Management</h1>
    <a href="<?= ADMIN_URL ?>gallery/album/add" class="btn btn-primary" style="border-radius: 6px; padding: 10px 20px;"><i class="fas fa-plus"></i> Add New Album</a>
</div>

<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="alert alert-success" style="margin-bottom: 20px;"><?= htmlspecialchars($_SESSION['admin_flash']); unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>

<div class="admin-table-responsive" style="background: var(--bg-white); padding: 20px; border-radius: 8px; box-shadow: var(--shadow-sm);">
    <table class="admin-table" style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 2px solid #eee; height: 50px;">
                <th style="padding: 10px;">ID</th>
                <th style="padding: 10px;">Cover</th>
                <th style="padding: 10px;">Album Name</th>
                <th style="padding: 10px;">Sort Order</th>
                <th style="padding: 10px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($albums)): ?>
                <?php foreach ($albums as $album): ?>
                <tr style="border-bottom: 1px solid #eee; height: 60px;">
                    <td style="padding: 10px;"><?= (int)$album['id'] ?></td>
                    <td style="padding: 10px;">
                        <?php if ($album['cover_image']): ?>
                            <img src="<?= BASE_URL . $album['cover_image'] ?>" alt="Cover" style="width: 70px; height: 45px; object-fit: cover; border-radius: 4px; border: 1px solid #ddd;">
                        <?php else: ?>
                            <div style="width: 70px; height: 45px; background: #eee; border-radius: 4px; display: flex; align-items: center; justify-content: center; color: #888;"><i class="fas fa-image"></i></div>
                        <?php endif; ?>
                    </td>
                    <td style="padding: 10px;">
                        <a href="<?= ADMIN_URL ?>gallery/album/<?= (int)$album['id'] ?>" style="font-weight: 600; color: var(--dark);"><?= htmlspecialchars($album['name']) ?></a>
                        <small style="display:block; color:#777;"><?= htmlspecialchars(substr($album['description'] ?? '', 0, 80)) ?>...</small>
                    </td>
                    <td style="padding: 10px;"><?= (int)$album['sort_order'] ?></td>
                    <td style="padding: 10px; text-align: right;">
                        <a href="<?= ADMIN_URL ?>gallery/album/<?= (int)$album['id'] ?>" style="margin-right: 15px; color: #1abc9c; font-weight: 600;"><i class="fas fa-images"></i> Manage Photos</a>
                        <a href="<?= ADMIN_URL ?>gallery/album/edit/<?= (int)$album['id'] ?>" style="margin-right: 12px; color: #2980b9; font-weight: 500;"><i class="fas fa-edit"></i> Edit</a>
                        <a href="<?= ADMIN_URL ?>gallery/album/delete/<?= (int)$album['id'] ?>" onclick="return confirm('Delete this album? All photos inside this album will be deleted permanently!')" style="color: #c0392b; font-weight: 500;"><i class="fas fa-trash-alt"></i> Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="5" style="padding: 20px; text-align: center; color: #999;">No gallery albums found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
