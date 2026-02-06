<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

require '../includes/db.php';

$id = (int)($_GET['id'] ?? 0);

$stmt = $pdo->prepare("SELECT * FROM posts WHERE id = ?");
$stmt->execute([$id]);
$post = $stmt->fetch();

if (!$post) {
    die("Post not found.");
}

$errors = [];
$title = $post['title'];
$content = $post['content'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $category_id = $_POST['category_id'] ?? '';
    $category_id = $category_id !== '' ? (int)$category_id : null;
    $title   = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');

    if ($title === '') {
        $errors[] = "Title is required.";
    }
    if ($content === '') {
        $errors[] = "Content is required.";
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE posts SET title = ?, content = ? , category_id = ? WHERE id = ?");
        $stmt->execute([$title, $content, $id, $category_id]);

        header('Location: posts.php');
        exit;
    }
}

$pageTitle = 'Edit Post';
include '../partials/header.php';
?>

<h1>Edit Post</h1>

<?php if (!empty($errors)): ?>
    <div style="color:red;">
        <?php foreach ($errors as $error): ?>
            <p><?php echo htmlspecialchars($error); ?></p>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<form method="post">
    <label>Title:</label><br>
    <input type="text" name="title" value="<?php echo htmlspecialchars($title); ?>"><br><br>

    <label>Content:</label><br>
    <textarea name="content" rows="10" cols="60"><?php echo htmlspecialchars($content); ?></textarea><br><br>

    <button type="submit">Save Changes</button>
</form>

<?php include '../partials/footer.php'; ?>
