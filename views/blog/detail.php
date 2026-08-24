<!-- views/blog/detail.php -->
<?php $pageTitle = $meta['title'] ?? $post['title']; ?>

<!-- Page Banner (optional) -->
<section class="page-banner">
    <div class="container">
        <h1><?= htmlspecialchars($post['title']) ?></h1>
    </div>
</section>

<!-- Blog Detail -->
<section class="blog-detail" data-aos="fade-up">
    <div class="container">
        <div class="blog-layout">
            <!-- Main Content -->
            <div class="blog-main">
                <article class="post-full">
                    <?php if ($post['featured_image']): ?>
                        <div class="featured-image">
                            <img src="<?= BASE_URL . $post['featured_image'] ?>" alt="<?= htmlspecialchars($post['title']) ?>">
                        </div>
                    <?php endif; ?>
                    <div class="post-meta">
                        <span><i class="fas fa-calendar-alt"></i> <?= date('M d, Y', strtotime($post['created_at'])) ?></span>
                        <span><i class="fas fa-user"></i> <?= htmlspecialchars($post['author_name']) ?></span>
                        <?php if ($post['category_name']): ?>
                            <span><i class="fas fa-folder"></i> <a href="<?= BASE_URL ?>blog?category=<?= $post['category_slug'] ?>"><?= htmlspecialchars($post['category_name']) ?></a></span>
                        <?php endif; ?>
                        <span><i class="fas fa-eye"></i> <?= $post['views'] ?> views</span>
                    </div>
                    <div class="post-content">
                        <?= formatBlogContent($post['content']) ?>
                    </div>

                    <!-- Tags -->
                    <?php if (!empty($tags)): ?>
                    <div class="post-tags">
                        <strong>Tags:</strong>
                        <?php foreach ($tags as $tag): ?>
                            <a href="<?= BASE_URL ?>blog?tag=<?= $tag['slug'] ?>" class="tag">#<?= htmlspecialchars($tag['name']) ?></a>
                        <?php endforeach; ?>
                    </div>
                    <?php endif; ?>
                </article>

                <!-- Related Posts -->
                <?php if (!empty($relatedPosts)): ?>
                <div class="related-posts">
                    <h3>Related Posts</h3>
                    <div class="related-grid">
                        <?php foreach ($relatedPosts as $rp): ?>
                        <div class="related-card">
                            <?php if ($rp['featured_image']): ?>
                                <img src="<?= BASE_URL . $rp['featured_image'] ?>" alt="<?= htmlspecialchars($rp['title']) ?>">
                            <?php endif; ?>
                            <h4><a href="<?= BASE_URL ?>blog/<?= $rp['slug'] ?>"><?= htmlspecialchars($rp['title']) ?></a></h4>
                            <span><?= date('M d, Y', strtotime($rp['created_at'])) ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Sidebar (same as listing) -->
            <aside class="blog-sidebar">
                <!-- We can reuse the sidebar partial -->
                <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
            </aside>
        </div>
    </div>
</section>
