<?php
// admin/views/service_form.php
$isEdit = isset($service) && !empty($service['id']);
$pageTitle = $isEdit ? 'Edit Service' : 'Add New Service';
include __DIR__ . '/../includes/header.php';

// Prepare variables
$id = $service['id'] ?? '';
$title = $service['title'] ?? '';
$slug = $service['slug'] ?? '';
$iconClass = $service['icon_class'] ?? 'fas fa-cog';
$image = $service['image'] ?? '';
$description = $service['description'] ?? '';
$content = $service['content'] ?? '';
$sortOrder = $service['sort_order'] ?? 0;
$isActive = $service['is_active'] ?? 1;
?>
<div class="admin-content-header" style="margin-bottom: 30px;">
    <h1><?= $isEdit ? 'Edit Service: ' . htmlspecialchars($title) : 'Add New Service' ?></h1>
    <a href="<?= ADMIN_URL ?>services" class="btn btn-outline" style="border-radius: 6px; padding: 6px 15px; border: 1px solid var(--dark); color: var(--dark);"><i class="fas fa-arrow-left"></i> Back to Listing</a>
</div>

<?php if (isset($error) && $error): ?>
    <div class="alert alert-danger" style="margin-bottom: 20px;"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="form-container" style="background: var(--bg-white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow-sm); max-width: 800px;">
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= csrfToken() ?>">
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <!-- Left Side main contents -->
            <div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="title" style="display:block; font-weight:600; margin-bottom:8px;">Service Title *</label>
                    <input type="text" name="title" id="title" class="form-control" value="<?= htmlspecialchars($title) ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="e.g. Education for All">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="slug" style="display:block; font-weight:600; margin-bottom:8px;">URL Slug (auto-generated) *</label>
                    <input type="text" name="slug" id="slug" class="form-control" value="<?= htmlspecialchars($slug) ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="education-for-all">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="description" style="display:block; font-weight:600; margin-bottom:8px;">Short Description *</label>
                    <textarea name="description" id="description" rows="3" class="form-control" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="Short summary for the index services listing..."><?= htmlspecialchars($description) ?></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="content" style="display:block; font-weight:600; margin-bottom:8px;">Full Content Details</label>
                    <textarea name="content" id="content" rows="10" class="form-control" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="Detailed service descriptions for detail page..."><?= htmlspecialchars($content) ?></textarea>
                </div>
            </div>

            <!-- Right Side Settings -->
            <div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="icon_class" style="display:block; font-weight:600; margin-bottom:8px;">FontAwesome Icon *</label>
                    <input type="text" name="icon_class" id="icon_class" class="form-control" value="<?= htmlspecialchars($iconClass) ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="e.g. fas fa-graduation-cap">
                    <small style="color:#888; display:block; margin-top:4px;">Find icons at <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com</a></small>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="sort_order" style="display:block; font-weight:600; margin-bottom:8px;">Sort Order Index</label>
                    <input type="number" name="sort_order" id="sort_order" class="form-control" value="<?= (int)$sortOrder ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="is_active" style="display:block; font-weight:600; margin-bottom:8px;">Active Status</label>
                    <select name="is_active" id="is_active" class="form-control" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
                        <option value="1" <?= $isActive == 1 ? 'selected' : '' ?>>Active</option>
                        <option value="0" <?= $isActive == 0 ? 'selected' : '' ?>>Inactive</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="image" style="display:block; font-weight:600; margin-bottom:8px;">Featured Image Banner</label>
                    <?php if ($image): ?>
                        <div style="margin-bottom:10px;">
                            <img src="<?= BASE_URL . $image ?>" alt="Preview" style="max-width:100%; height:110px; object-fit:cover; border-radius:4px; border:1px solid #ddd;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="image" id="image" accept="image/*" style="width:100%; padding:5px 0;">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="padding:12px 35px; border-radius:6px; font-size:1.05rem; margin-top:20px;"><i class="fas fa-save"></i> <?= $isEdit ? 'Save Changes' : 'Create Service' ?></button>
    </form>
</div>

<!-- Auto-generate slug script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    
    if (titleInput && slugInput) {
        titleInput.addEventListener('input', function() {
            if (<?= $isEdit ? 'false' : 'true' ?> || !slugInput.value) {
                slugInput.value = titleInput.value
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
