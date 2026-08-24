<?php
// admin/views/album_form.php
$isEdit = isset($album) && !empty($album['id']);
$pageTitle = $isEdit ? 'Edit Gallery Album' : 'Create Gallery Album';
include __DIR__ . '/../includes/header.php';

// Prepare variables
$id = $album['id'] ?? '';
$name = $album['name'] ?? '';
$slug = $album['slug'] ?? '';
$description = $album['description'] ?? '';
$coverImage = $album['cover_image'] ?? '';
$sortOrder = $album['sort_order'] ?? 0;
?>
<div class="admin-content-header" style="margin-bottom: 30px;">
    <h1><?= $isEdit ? 'Edit Album: ' . htmlspecialchars($name) : 'Create Gallery Album' ?></h1>
    <a href="<?= ADMIN_URL ?>gallery" class="btn btn-outline" style="border-radius: 6px; padding: 6px 15px; border: 1px solid var(--dark); color: var(--dark);"><i class="fas fa-arrow-left"></i> Back to Albums</a>
</div>

<?php if (isset($error) && $error): ?>
    <div class="alert alert-danger" style="margin-bottom: 20px;"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="form-container" style="background: var(--bg-white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow-sm); max-width: 650px;">
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= csrfToken() ?>">
        
        <div class="form-group" style="margin-bottom: 20px;">
            <label for="name" style="display:block; font-weight:600; margin-bottom:8px;">Album Name *</label>
            <input type="text" name="name" id="name" class="form-control" value="<?= htmlspecialchars($name) ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="e.g. Health Camp 2026">
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label for="slug" style="display:block; font-weight:600; margin-bottom:8px;">URL Slug (auto-generated) *</label>
            <input type="text" name="slug" id="slug" class="form-control" value="<?= htmlspecialchars($slug) ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="health-camp-2026">
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label for="description" style="display:block; font-weight:600; margin-bottom:8px;">Description</label>
            <textarea name="description" id="description" rows="3" class="form-control" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="Short summary about this photo collection..."><?= htmlspecialchars($description) ?></textarea>
        </div>

        <div class="form-group" style="margin-bottom: 20px;">
            <label for="sort_order" style="display:block; font-weight:600; margin-bottom:8px;">Sort Order Index</label>
            <input type="number" name="sort_order" id="sort_order" class="form-control" value="<?= (int)$sortOrder ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
        </div>

        <div class="form-group" style="margin-bottom: 25px;">
            <label for="cover_image" style="display:block; font-weight:600; margin-bottom:8px;">Album Cover Photo</label>
            <?php if ($coverImage): ?>
                <div style="margin-bottom:10px;">
                    <img src="<?= BASE_URL . $coverImage ?>" alt="Preview" style="max-width:200px; height:120px; object-fit:cover; border-radius:4px; border:1px solid #ddd;">
                </div>
            <?php endif; ?>
            <input type="file" name="cover_image" id="cover_image" accept="image/*" style="width:100%; padding:5px 0;">
        </div>

        <button type="submit" class="btn btn-primary" style="padding:12px 35px; border-radius:6px; font-size:1.05rem;"><i class="fas fa-save"></i> <?= $isEdit ? 'Save Album' : 'Create Album' ?></button>
    </form>
</div>

<!-- Auto-generate slug script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');
    
    if (nameInput && slugInput) {
        nameInput.addEventListener('input', function() {
            if (<?= $isEdit ? 'false' : 'true' ?> || !slugInput.value) {
                slugInput.value = nameInput.value
                    .toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '') // remove special characters
                    .replace(/\s+/g, '-')         // replace spaces with hyphens
                    .replace(/-+/g, '-')          // replace multiple hyphens with single
                    .replace(/^-+|-+$/g, '');     // trim leading/trailing hyphens
            }
        });
    }
});
</script>
<?php include __DIR__ . '/../includes/footer.php'; ?>
