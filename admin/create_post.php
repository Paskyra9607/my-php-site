<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit;
}

$pageTitle = 'Create Post';
require '../includes/db.php';

$catStmt = $pdo->query("SELECT id, name FROM categories ORDER BY name");
$categories = $catStmt->fetchAll();

$errors = [];
$title = '';
$content = '';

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
        $stmt = $pdo->prepare("INSERT INTO posts (title, content, category_id) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $category_id]);

        header('Location: posts.php');
        exit;
    }
}

include '../partials/header.php';
?>

<h1>Create New Post</h1>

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

    <label>Category:</label><br>
<select name="category_id">
    <option value="">-- No category --</option>
    <?php foreach ($categories as $cat): ?>
        <option value="<?php echo $cat['id']; ?>"
            <?php echo ($category_id == $cat['id']) ? 'selected' : ''; ?>>
            <?php echo htmlspecialchars($cat['name']); ?>
        </option>
    <?php endforeach; ?>
</select>
<br><br>

    <label>Content:</label><br>
    <textarea name="content" rows="10" cols="60"><?php echo htmlspecialchars($content); ?></textarea><br><br>

    <button type="submit">Create Post</button>
</form>

<?php include '../partials/footer.php'; ?>
