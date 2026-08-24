<?php
// admin/views/blog_form.php
$isEdit = isset($post) && !empty($post['id']);
$pageTitle = $isEdit ? 'Edit Blog Post' : 'Add New Blog Post';
include __DIR__ . '/../includes/header.php';

// Prepare variables
$id = $post['id'] ?? '';
$title = $post['title'] ?? '';
$slug = $post['slug'] ?? '';
$excerpt = $post['excerpt'] ?? '';
$content = $post['content'] ?? '';
$categoryId = $post['category_id'] ?? '';
$status = $post['status'] ?? 'draft';
$featuredImage = $post['featured_image'] ?? '';
$metaTitle = $post['meta_title'] ?? '';
$metaDescription = $post['meta_description'] ?? '';

// Get current tags as a comma separated list
$postTagNames = [];
if (!empty($postTags)) {
    foreach ($postTags as $t) {
        $postTagNames[] = $t['name'];
    }
}
$tagsString = implode(', ', $postTagNames);
?>
<div class="admin-content-header" style="margin-bottom: 30px;">
    <h1><?= $isEdit ? 'Edit Post: ' . htmlspecialchars($title) : 'Add New Blog Post' ?></h1>
    <a href="<?= ADMIN_URL ?>blogs" class="btn btn-outline" style="border-radius: 6px; padding: 6px 15px; border: 1px solid var(--dark); color: var(--dark);"><i class="fas fa-arrow-left"></i> Back to Listing</a>
</div>

<?php if (isset($error) && $error): ?>
    <div class="alert alert-danger" style="margin-bottom: 20px;"><?= htmlspecialchars($error) ?></div>
<?php endif; ?>

<div class="form-container" style="background: var(--bg-white); padding: 30px; border-radius: 8px; box-shadow: var(--shadow-sm); max-width: 900px;">
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= csrfToken() ?>">
        
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
            <!-- Main Content Left Side -->
            <div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="title" style="display:block; font-weight:600; margin-bottom:8px;">Post Title *</label>
                    <input type="text" name="title" id="title" class="form-control" value="<?= htmlspecialchars($title) ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="Enter post title">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="slug" style="display:block; font-weight:600; margin-bottom:8px;">URL Slug (auto-generated) *</label>
                    <input type="text" name="slug" id="slug" class="form-control" value="<?= htmlspecialchars($slug) ?>" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="post-url-slug">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="excerpt" style="display:block; font-weight:600; margin-bottom:8px;">Excerpt (Brief Summary)</label>
                    <textarea name="excerpt" id="excerpt" rows="3" class="form-control" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="Brief summary of the blog post..."><?= htmlspecialchars($excerpt) ?></textarea>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="content" style="display:block; font-weight:600; margin-bottom:8px;">Content *</label>
                    <textarea name="content" id="content" rows="12" class="form-control" required style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="Write your full post content here..."><?= htmlspecialchars($content) ?></textarea>
                </div>
            </div>

            <!-- Sidebar Info Right Side -->
            <div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="category_id" style="display:block; font-weight:600; margin-bottom:8px;">Category</label>
                    <select name="category_id" id="category_id" class="form-control" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
                        <option value="">Uncategorized</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= $categoryId == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="tags" style="display:block; font-weight:600; margin-bottom:8px;">Tags (Comma Separated)</label>
                    <input type="text" name="tags" id="tags" class="form-control" value="<?= htmlspecialchars($tagsString) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="education, health, ngo">
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="status" style="display:block; font-weight:600; margin-bottom:8px;">Status</label>
                    <select name="status" id="status" class="form-control" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;">
                        <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Draft</option>
                        <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Published</option>
                    </select>
                </div>

                <div class="form-group" style="margin-bottom: 20px;">
                    <label for="featured_image" style="display:block; font-weight:600; margin-bottom:8px;">Featured Image</label>
                    <?php if ($featuredImage): ?>
                        <div style="margin-bottom:10px;">
                            <img src="<?= BASE_URL . $featuredImage ?>" alt="Preview" style="max-width:100%; height:120px; object-fit:cover; border-radius:4px; border:1px solid #ddd;">
                        </div>
                    <?php endif; ?>
                    <input type="file" name="featured_image" id="featured_image" accept="image/*" style="width:100%; padding:5px 0;">
                </div>
            </div>
        </div>

        <hr style="margin: 25px 0; border:0; border-top:1px solid #eee;">

        <!-- SEO Settings Accordion/Header -->
        <h3 style="margin-bottom: 15px; font-size:1.2rem; display:flex; align-items:center; gap:8px;"><i class="fas fa-search-plus" style="color:var(--primary);"></i> SEO Metadata (Optional)</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap:20px; margin-bottom: 30px;">
            <div class="form-group">
                <label for="meta_title" style="display:block; font-weight:600; margin-bottom:8px;">SEO Title</label>
                <input type="text" name="meta_title" id="meta_title" class="form-control" value="<?= htmlspecialchars($metaTitle) ?>" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="Meta title for search engine result page">
            </div>
            <div class="form-group">
                <label for="meta_description" style="display:block; font-weight:600; margin-bottom:8px;">SEO Description</label>
                <textarea name="meta_description" id="meta_description" rows="2" class="form-control" style="width:100%; padding:10px; border:1px solid #ddd; border-radius:4px;" placeholder="Brief meta description (under 160 chars)"><?= htmlspecialchars($metaDescription) ?></textarea>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="padding:12px 35px; border-radius:6px; font-size:1.05rem;"><i class="fas fa-save"></i> <?= $isEdit ? 'Save Changes' : 'Create Post' ?></button>
    </form>
</div>

<!-- Auto-generate slug script -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');
    
    if (titleInput && slugInput) {
        titleInput.addEventListener('input', function() {
            // Only auto-generate if we are creating a new post, or if the slug is empty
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
