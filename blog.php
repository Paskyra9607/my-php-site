<?php
$pageTitle = 'Blog';
require 'includes/db.php';

// Get selected category from URL e.g. blog.php?category=2
$selectedCategory = isset($_GET['category']) ? (int)$_GET['category'] : 0;

// Fetch categories for filter links
$catStmt = $pdo->query("SELECT id, name FROM categories ORDER BY name");
$categories = $catStmt->fetchAll();

if ($selectedCategory > 0) {
    $stmt = $pdo->prepare("
        SELECT p.id, p.title, p.content, p.created_at, c.name AS category_name
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE p.category_id = ?
        ORDER BY p.created_at DESC
    ");
    $stmt->execute([$selectedCategory]);
} else {
    $stmt = $pdo->query("
        SELECT p.id, p.title, p.content, p.created_at, c.name AS category_name
        FROM posts p
        LEFT JOIN categories c ON p.category_id = c.id
        ORDER BY p.created_at DESC
    ");
}
$posts = $stmt->fetchAll();

include 'partials/header.php';
?>

<h1>Blog</h1>

<!-- Category filter -->
<p>
    <strong>Filter:</strong>
    <a href="blog.php"<?php if ($selectedCategory === 0) echo ' style="font-weight:bold;"'; ?>>All</a>
    <?php foreach ($categories as $cat): ?>
        |
        <a href="blog.php?category=<?php echo $cat['id']; ?>"
           <?php if ($selectedCategory === (int)$cat['id']) echo ' style="font-weight:bold;"'; ?>>
            <?php echo htmlspecialchars($cat['name']); ?>
        </a>
    <?php endforeach; ?>
</p>

<?php if (empty($posts)): ?>
    <p>No posts in this category yet.</p>
<?php else: ?>
<ul class="post-list">
    <?php foreach ($posts as $post): ?>
        <li>
            <a href="post.php?id=<?php echo $post['id']; ?>">
                <?php echo htmlspecialchars($post['title']); ?>
            </a>
            <div class="post-meta">
                <?php if (!empty($post['category_name'])): ?>
                    [<?php echo htmlspecialchars($post['category_name']); ?>]
                <?php endif; ?>
                • <?php echo htmlspecialchars($post['created_at']); ?>
            </div>
            <p><?php echo htmlspecialchars(substr($post['content'], 0, 120)); ?>...</p>
        </li>
    <?php endforeach; ?>
</ul>

<?php endif; ?>

<?php include 'partials/footer.php'; ?>
