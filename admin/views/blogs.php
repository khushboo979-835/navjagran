<?php
// admin/views/blogs.php
$pageTitle = 'Manage Blogs';
$blogs = $data['posts'] ?? [];
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-content-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1>Blogs Management</h1>
    <a href="<?= ADMIN_URL ?>blog/add" class="btn btn-primary" style="border-radius: 6px; padding: 10px 20px;"><i class="fas fa-plus"></i> Add New Post</a>
</div>

<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="alert alert-success" style="margin-bottom: 20px;"><?= htmlspecialchars($_SESSION['admin_flash']); unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>

<div class="admin-table-responsive" style="background: var(--bg-white); padding: 20px; border-radius: 8px; box-shadow: var(--shadow-sm);">
    <table class="admin-table" style="width: 100%; border-collapse: collapse; text-align: left;">
        <thead>
            <tr style="border-bottom: 2px solid #eee; height: 50px;">
                <th style="padding: 10px;">ID</th>
                <th style="padding: 10px;">Title</th>
                <th style="padding: 10px;">Category</th>
                <th style="padding: 10px;">Status</th>
                <th style="padding: 10px;">Date Created</th>
                <th style="padding: 10px; text-align: right;">Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($blogs)): ?>
                <?php foreach ($blogs as $blog): ?>
                <tr style="border-bottom: 1px solid #eee; height: 55px;">
                    <td style="padding: 10px;"><?= (int)$blog['id'] ?></td>
                    <td style="padding: 10px;">
                        <a href="<?= BASE_URL ?>blog/<?= htmlspecialchars($blog['slug']) ?>" target="_blank" style="font-weight: 600; color: var(--dark);"><?= htmlspecialchars($blog['title']) ?></a>
                    </td>
                    <td style="padding: 10px;"><?= htmlspecialchars($blog['category_name'] ?? 'Uncategorized') ?></td>
                    <td style="padding: 10px;">
                        <span class="badge" style="padding: 4px 10px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; background: <?= $blog['status'] === 'published' ? '#d4edda; color: #155724;' : '#fff3cd; color: #856404;' ?>;">
                            <?= htmlspecialchars($blog['status']) ?>
                        </span>
                    </td>
                    <td style="padding: 10px;"><?= date('M d, Y', strtotime($blog['created_at'])) ?></td>
                    <td style="padding: 10px; text-align: right;">
                        <a href="<?= ADMIN_URL ?>blog/edit/<?= (int)$blog['id'] ?>" style="margin-right: 12px; color: #2980b9; font-weight: 500;"><i class="fas fa-edit"></i> Edit</a>
                        <a href="<?= ADMIN_URL ?>blog/toggle-status/<?= (int)$blog['id'] ?>" style="margin-right: 12px; color: #f39c12; font-weight: 500;"><i class="fas fa-sync"></i> Toggle</a>
                        <a href="<?= ADMIN_URL ?>blog/delete/<?= (int)$blog['id'] ?>" onclick="return confirm('Are you sure you want to delete this blog post?')" style="color: #c0392b; font-weight: 500;"><i class="fas fa-trash-alt"></i> Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" style="padding: 20px; text-align: center; color: #999;">No blogs found.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    
    <!-- Pagination -->
    <?php if (isset($data['last_page']) && $data['last_page'] > 1): ?>
        <div class="pagination" style="margin-top: 25px; text-align: center;">
            <?php for ($i = 1; $i <= $data['last_page']; $i++): ?>
                <a href="?page=<?= $i ?>" class="<?= $i == $data['current_page'] ? 'active' : '' ?>" style="padding: 6px 12px; margin: 0 4px; border: 1px solid #ddd; border-radius: 4px; color: var(--dark); <?= $i == $data['current_page'] ? 'background: var(--primary); color: #fff; border-color: var(--primary);' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
        </div>
    <?php endif; ?>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>