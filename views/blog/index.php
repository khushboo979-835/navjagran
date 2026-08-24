<!-- views/blog/index.php -->
<?php $pageTitle = $meta['title'] ?? 'Blog'; ?>
<?php
$posts = $data['posts'] ?? [];
$total = $data['total'] ?? 0;
$currentPage = $data['current_page'] ?? 1;
$lastPage = $data['last_page'] ?? 1;
?>

<!-- Page Banner -->
<section class="page-banner">
    <div class="container">
        <h1>Our Blog</h1>
        <p>Stay updated with our latest news, stories, and insights.</p>
    </div>
</section>

<!-- Blog Content with Sidebar -->
<section class="blog-listing" data-aos="fade-up">
    <div class="container">
        <div class="blog-layout">
            <!-- Main Content -->
            <div class="blog-main">
                <?php if (!empty($posts)): ?>
                    <?php foreach ($posts as $post): ?>
                    <article class="blog-post-card">
                        <?php if ($post['featured_image']): ?>
                            <a href="<?= BASE_URL ?>blog/<?= $post['slug'] ?>">
                                <img src="<?= BASE_URL . $post['featured_image'] ?>" alt="<?= htmlspecialchars($post['title']) ?>" class="post-image">
                            </a>
                        <?php endif; ?>
                        <div class="post-content">
                            <div class="post-meta">
                                <span><i class="fas fa-calendar-alt"></i> <?= date('M d, Y', strtotime($post['created_at'])) ?></span>
                                <?php if ($post['author_name']): ?>
                                    <span><i class="fas fa-user"></i> <?= htmlspecialchars($post['author_name']) ?></span>
                                <?php endif; ?>
                                <?php if ($post['category_name']): ?>
                                    <span><i class="fas fa-folder"></i> <a href="<?= BASE_URL ?>blog?category=<?= $post['category_slug'] ?>"><?= htmlspecialchars($post['category_name']) ?></a></span>
                                <?php endif; ?>
                            </div>
                            <h2><a href="<?= BASE_URL ?>blog/<?= $post['slug'] ?>"><?= htmlspecialchars($post['title']) ?></a></h2>
                            <p><?= htmlspecialchars(substr($post['excerpt'] ?? strip_tags($post['content']), 0, 150)) ?>...</p>
                            <a href="<?= BASE_URL ?>blog/<?= $post['slug'] ?>" class="btn btn-outline btn-sm">Read More</a>
                        </div>
                    </article>
                    <?php endforeach; ?>

                    <!-- Pagination -->
                    <?php if ($lastPage > 1): ?>
                    <div class="pagination">
                        <?php if ($currentPage > 1): ?>
                            <a href="?page=<?= $currentPage - 1 ?><?= isset($category) ? '&category='.$category : '' ?><?= isset($tag) ? '&tag='.$tag : '' ?><?= isset($search) ? '&search='.urlencode($search) : '' ?>">« Prev</a>
                        <?php endif; ?>
                        <?php for ($i = 1; $i <= $lastPage; $i++): ?>
                            <a href="?page=<?= $i ?><?= isset($category) ? '&category='.$category : '' ?><?= isset($tag) ? '&tag='.$tag : '' ?><?= isset($search) ? '&search='.urlencode($search) : '' ?>" class="<?= $i == $currentPage ? 'active' : '' ?>"><?= $i ?></a>
                        <?php endfor; ?>
                        <?php if ($currentPage < $lastPage): ?>
                            <a href="?page=<?= $currentPage + 1 ?><?= isset($category) ? '&category='.$category : '' ?><?= isset($tag) ? '&tag='.$tag : '' ?><?= isset($search) ? '&search='.urlencode($search) : '' ?>">Next »</a>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>

                <?php else: ?>
                    <p>No blog posts found.</p>
                <?php endif; ?>
            </div>

            <!-- Sidebar -->
            <aside class="blog-sidebar">
                <?php include __DIR__ . '/../layouts/sidebar.php'; ?>
            </aside>
        </div>
    </div>
</section>