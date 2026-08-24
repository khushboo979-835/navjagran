<!-- views/services/detail.php -->
<?php $pageTitle = $meta['title'] ?? $service['title']; ?>

<!-- Page Banner -->
<section class="page-banner" style="background: linear-gradient(135deg, #2c3e50, #e74c3c); color: #fff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1><?= htmlspecialchars($service['title']) ?></h1>
    </div>
</section>

<!-- Service Detail -->
<section class="service-detail" data-aos="fade-up">
    <div class="container">
        <div class="detail-wrapper">
            <?php if ($service['image']): ?>
                <div class="detail-image">
                    <img src="<?= BASE_URL . $service['image'] ?>" alt="<?= htmlspecialchars($service['title']) ?>">
                </div>
            <?php endif; ?>
            <div class="detail-content">
                <?= $service['content'] ?? nl2br(htmlspecialchars($service['description'])) ?>
            </div>
        </div>
        <div class="detail-actions">
            <a href="<?= BASE_URL ?>services" class="btn btn-outline">← Back to Services</a>
        </div>
    </div>
</section>
