<!-- views/layouts/sidebar.php -->
<!-- This file is included in both blog/index and blog/detail -->
<div class="widget widget-search">
    <h3>Search</h3>
    <form method="get" action="<?= BASE_URL ?>blog">
        <input type="text" name="search" placeholder="Search..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">
        <button type="submit"><i class="fas fa-search"></i></button>
    </form>
</div>

<div class="widget widget-recent">
    <h3>Recent Posts</h3>
    <ul>
        <?php foreach ($recentPosts as $rp): ?>
        <li><a href="<?= BASE_URL ?>blog/<?= $rp['slug'] ?>"><?= htmlspecialchars($rp['title']) ?></a></li>
        <?php endforeach; ?>
    </ul>
</div>

<div class="widget widget-categories">
    <h3>Categories</h3>
    <ul>
        <?php foreach ($categories as $cat): ?>
        <li><a href="<?= BASE_URL ?>blog?category=<?= $cat['slug'] ?>"><?= htmlspecialchars($cat['name']) ?></a></li>
        <?php endforeach; ?>
    </ul>
</div>

<div class="widget widget-tags">
    <h3>Tags</h3>
    <div class="tag-cloud">
        <?php foreach ($tags as $t): ?>
        <a href="<?= BASE_URL ?>blog?tag=<?= $t['slug'] ?>" class="tag">#<?= htmlspecialchars($t['name']) ?></a>
        <?php endforeach; ?>
    </div>
</div>