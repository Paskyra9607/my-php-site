<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Manage Posts';
require '../includes/db.php';
$catStmt = $pdo->query("SELECT id, name FROM categories ORDER BY name");
$categories = $catStmt->fetchAll();
$errors = [];
$title = '';
$content = '';
$category_id = '';
include '../partials/header.php';

// Fetch all posts
$stmt = $pdo->query("SELECT p.id, p.title, p.created_at, c.name AS category_name
    FROM posts p
    LEFT JOIN categories c ON p.category_id = c.id
    ORDER BY p.created_at ASC
");
$posts = $stmt->fetchAll();
?>

<h1>Manage Posts</h1>

<p>
    <a href="create_post.php" class="btn btn-primary">➕ Create New Post</a>
</p>

<?php if (empty($posts)): ?>

    <p style="margin-top:20px; padding:12px 14px; background:#fee2e2; color:#991b1b; border-radius:8px;">
        There are no posts yet.
        <a href="create_post.php" style="font-weight:600;">Create your first post →</a>
    </p>

<?php else: ?>

<table class="table-admin">
    <thead>
        <tr>
            <th>ID</th>
            <th>Title</th>
            <th>Category</th>
            <th>Created</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($posts as $post): ?>
        <tr>
            <td><?php echo $post['id']; ?></td>
            <td><?php echo htmlspecialchars($post['title']); ?></td>
            <td><?php echo htmlspecialchars($post['category_name'] ?? '—'); ?></td>
            <td><?php echo htmlspecialchars($post['created_at']); ?></td>
            <td class="table-actions">
                <a href="edit_post.php?id=<?php echo $post['id']; ?>" class="btn btn-secondary">Edit</a>
                <a href="delete_post.php?id=<?php echo $post['id']; ?>"
                   class="btn btn-danger"
                   onclick="return confirm('Delete this post?');">
                    Delete
                </a>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<?php endif; ?>

<?php include '../partials/footer.php'; ?>