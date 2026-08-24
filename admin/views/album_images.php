<?php
// admin/views/album_images.php
$pageTitle = 'Manage Album Photos';
include __DIR__ . '/../includes/header.php';
?>
<div class="admin-content-header" style="margin-bottom: 30px; display:flex; justify-content:space-between; align-items:center;">
    <div>
        <h1>Album Photos: <?= htmlspecialchars($album['name']) ?></h1>
        <p style="color:#777; margin-top:5px;"><?= htmlspecialchars($album['description'] ?? '') ?></p>
    </div>
    <a href="<?= ADMIN_URL ?>gallery" class="btn btn-outline" style="border-radius: 6px; padding: 6px 15px; border: 1px solid var(--dark); color: var(--dark);"><i class="fas fa-arrow-left"></i> Back to Albums</a>
</div>

<?php if (isset($_SESSION['admin_flash'])): ?>
    <div class="alert alert-success" style="margin-bottom: 20px;"><?= htmlspecialchars($_SESSION['admin_flash']); unset($_SESSION['admin_flash']); ?></div>
<?php endif; ?>

<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; align-items: start;">
    <!-- Left: Upload Photo Form -->
    <div class="form-container" style="background: var(--bg-white); padding: 25px; border-radius: 8px; box-shadow: var(--shadow-sm);">
        <h3 style="margin-bottom: 15px; border-bottom: 1px solid #eee; padding-bottom: 8px;"><i class="fas fa-upload" style="color:var(--primary);"></i> Upload New Photo</h3>
        
        <form action="<?= ADMIN_URL ?>gallery/upload" method="post" enctype="multipart/form-data">
            <input type="hidden" name="<?= CSRF_TOKEN_NAME ?>" value="<?= csrfToken() ?>">
            <input type="hidden" name="album_id" value="<?= (int)$album['id'] ?>">

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="image_title" style="display:block; font-weight:600; margin-bottom:6px;">Photo Title (Optional)</label>
                <input type="text" name="title" id="image_title" class="form-control" style="width:100%; padding:8px; border:1px solid #ddd; border-radius:4px;">
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="image_desc" style="display:block; font-weight:600; margin-bottom:6px;">Caption / Description (Optional)</label>
                <textarea name="description" id="image_desc" rows="2" class="form-control" style="width:100%; padding:8px; border:1px solid #ddd; border-radius:4px;"></textarea>
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label for="image_sort" style="display:block; font-weight:600; margin-bottom:6px;">Sort Order Index</label>
                <input type="number" name="sort_order" id="image_sort" class="form-control" value="0" style="width:100%; padding:8px; border:1px solid #ddd; border-radius:4px;">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="image_file" style="display:block; font-weight:600; margin-bottom:6px;">Select Photo File *</label>
                <input type="file" name="image_path" id="image_file" accept="image/*" required style="width:100%;">
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; padding: 10px; border-radius: 6px;"><i class="fas fa-plus"></i> Upload Photo</button>
        </form>
    </div>

    <!-- Right: Photos Grid -->
    <div class="photos-container" style="background: var(--bg-white); padding: 25px; border-radius: 8px; box-shadow: var(--shadow-sm); min-height: 400px;">
        <h3 style="margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 8px;"><i class="fas fa-images" style="color:var(--primary);"></i> Album Photos (<?= count($images) ?>)</h3>
        
        <?php if (!empty($images)): ?>
            <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(150px, 1fr)); gap: 20px;">
                <?php foreach ($images as $img): ?>
                <div class="photo-card" style="border: 1px solid #eee; border-radius: 6px; overflow: hidden; position: relative;">
                    <img src="<?= BASE_URL . $img['image_path'] ?>" alt="<?= htmlspecialchars($img['title'] ?? '') ?>" style="width: 100%; height: 110px; object-fit: cover; display: block;">
                    
                    <div style="padding: 8px;">
                        <h4 style="font-size: 0.9rem; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="<?= htmlspecialchars($img['title'] ?? 'No Title') ?>">
                            <?= htmlspecialchars($img['title'] ?: 'Untitled') ?>
                        </h4>
                        <span style="font-size: 0.75rem; color:#888;">Order: <?= (int)$img['sort_order'] ?></span>
                    </div>

                    <!-- Delete Hover Button or inline action -->
                    <div style="padding: 4px 8px; background: #fafafa; border-top: 1px solid #eee; display: flex; justify-content: flex-end;">
                        <a href="<?= ADMIN_URL ?>gallery/image/delete/<?= (int)$img['id'] ?>" onclick="return confirm('Delete this image permanently?')" style="color:#c0392b; font-size: 0.85rem; font-weight: 600;"><i class="fas fa-trash-alt"></i> Delete</a>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="text-align: center; color: #888; padding-top: 80px;">
                <i class="far fa-images" style="font-size: 3.5rem; margin-bottom: 15px; color: #ccc;"></i>
                <p>No photos uploaded yet in this album.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php include __DIR__ . '/../includes/footer.php'; ?>
