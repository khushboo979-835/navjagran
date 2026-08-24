<?php
// admin/views/services.php
$pageTitle = 'Manage Services';
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-content-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1>Services Management</h1>
    <a href="<?= ADMIN_URL ?>service/add" class="btn btn-primary" style="border-radius: 6px; padding: 10px 20px;"><i class="fas fa-plus"></i> Add New Service</a>
</div>

<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="alert alert-success" style="margin-bottom: 20px;"><?= htmlspecialchars($_SESSION['admin_flash']); unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>

<div class="admin-table-responsive" style="background: var(--bg-white); padding: 20px; border-radius: 8px; box-shadow: var(--shadow-sm);">
    <table class="admin-table" style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 2px solid #eee; height: 50px;">
                <th style="padding: 10px;">ID</th>
                <th style="padding: 10px;">Icon</th>
                <th style="padding: 10px;">Title</th>
                <th style="padding: 10px;">Sort Order</th>
                <th style="padding: 10px;">Status</th>
                <th style="padding: 10px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $service): ?>
                <tr style="border-bottom: 1px solid #eee; height: 55px;">
                    <td style="padding: 10px;"><?= (int)$service['id'] ?></td>
                    <td style="padding: 10px;"><i class="<?= htmlspecialchars($service['icon_class'] ?: 'fas fa-cog') ?>" style="font-size: 1.5rem; color: var(--primary);"></i></td>
                    <td style="padding: 10px;">
                        <a href="<?= BASE_URL ?>services/<?= htmlspecialchars($service['slug']) ?>" target="_blank" style="font-weight: 600; color: var(--dark);"><?= htmlspecialchars($service['title']) ?></a>
                    </td>
                    <td style="padding: 10px;"><?= (int)$service['sort_order'] ?></td>
                    <td style="padding: 10px;">
                        <span class="badge" style="padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; background: <?= $service['is_active'] ? '#d4edda; color: #155724;' : '#f8d7da; color: #721c24;' ?>;">
                            <?= $service['is_active'] ? 'Active' : 'Inactive' ?>
                        </span>
                    </td>
                    <td style="padding: 10px; text-align: right;">
                        <a href="<?= ADMIN_URL ?>service/edit/<?= (int)$service['id'] ?>" style="margin-right: 12px; color: #2980b9; font-weight: 500;"><i class="fas fa-edit"></i> Edit</a>
                        <a href="<?= ADMIN_URL ?>service/delete/<?= (int)$service['id'] ?>" onclick="return confirm('Delete this service? This action cannot be undone.')" style="color: #c0392b; font-weight: 500;"><i class="fas fa-trash-alt"></i> Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="padding: 20px; text-align: center; color: #999;">No services found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
