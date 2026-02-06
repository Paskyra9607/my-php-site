<?php
require 'includes/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("
    SELECT p.title, p.content, p.created_at, c.name AS category_name
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    WHERE p.id = ?
");
$stmt->execute([$id]);
$post = $stmt->fetch();

if ($post) {
    $pageTitle = $post['title'];
} else {
    $pageTitle = 'Post not found';
}

include 'partials/header.php';
?>

<?php if (!$post): ?>

    <h1>Post not found</h1>
    <p>The post you are looking for does not exist.</p>

<?php else: ?>

    <h1><?php echo htmlspecialchars($post['title']); ?></h1>
<p>
    <em>Published on <?php echo htmlspecialchars($post['created_at']); ?></em>
    <?php if (!empty($post['category_name'])): ?>
        • <strong><?php echo htmlspecialchars($post['category_name']); ?></strong>
    <?php endif; ?>
</p>
<p><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>

<?php endif; ?>

<p><a href="blog.php">← Back to blog</a></p>

<?php include 'partials/footer.php'; ?>
