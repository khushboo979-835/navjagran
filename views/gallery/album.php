<!-- views/gallery/album.php -->
<?php $pageTitle = $meta['title'] ?? $album['name']; ?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1><?= htmlspecialchars($album['name']) ?></h1>
        <?php if ($album['description']): ?>
            <p><?= htmlspecialchars($album['description']) ?></p>
        <?php endif; ?>
    </div>
</section>

<!-- Images Grid -->
<section class="gallery-images" data-aos="fade-up">
    <div class="container">
        <?php if (!empty($images)): ?>
            <div class="gallery-grid">
                <?php foreach ($images as $image): 
                    $albImg = str_replace('.jpg', '.jpeg', $image['image_path']);
                ?>
                <a href="<?= BASE_URL . $albImg ?>" data-lightbox="gallery" data-title="<?= htmlspecialchars($image['title'] ?? '') ?>">
                    <img src="<?= BASE_URL . $albImg ?>" alt="<?= htmlspecialchars($image['title'] ?? 'Image') ?>" onerror="this.onerror=null; this.src='<?= BASE_URL ?>uploads/gallary/img2.jpeg';">
                </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p>No images found in this album.</p>
        <?php endif; ?>
        <div class="gallery-actions">
            <a href="<?= BASE_URL ?>gallery" class="btn btn-outline">← Back to Albums</a>
        </div>
    </div>
</section>
