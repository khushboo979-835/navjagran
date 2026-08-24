<!-- views/services/index.php -->
<?php $pageTitle = $meta['title'] ?? 'Our Services'; ?>

<!-- Page Banner -->
<section class="page-banner" style="background: linear-gradient(135deg, #2c3e50, #e74c3c); color: #fff; padding: 60px 0; text-align: center;">
    <div class="container">
        <h1>Our Services</h1>
        <p>Discover how we are making a difference in communities through our diverse programs.</p>
    </div>
</section>

<!-- Services Grid -->
<section class="services-page" data-aos="fade-up">
    <div class="container">
        <div class="services-grid">
            <?php if (!empty($services)): ?>
                <?php foreach ($services as $service): ?>
                <div class="service-card">
                    <?php if ($service['image']): ?>
                        <img src="<?= BASE_URL . $service['image'] ?>" alt="<?= htmlspecialchars($service['title']) ?>" class="service-image">
                    <?php endif; ?>
                    <div class="service-content">
                        <i class="<?= htmlspecialchars($service['icon_class'] ?? 'fas fa-cog') ?>"></i>
                        <h3><?= htmlspecialchars($service['title']) ?></h3>
                        <p><?= nl2br(htmlspecialchars($service['description'])) ?></p>
                        <a href="<?= BASE_URL ?>services/<?= $service['slug'] ?>" class="btn btn-outline">Learn More</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No services available at the moment.</p>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Call to Action -->
<section class="cta-home" data-aos="fade-up">
    <div class="container">
        <h2>Interested in Our Work?</h2>
        <p>Contact us to learn more or to collaborate.</p>
        <a href="<?= BASE_URL ?>contact" class="btn btn-primary">Get in Touch</a>
    </div>
</section>