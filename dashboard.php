<?php
session_start();

// If not logged in, kick out
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$username = $_SESSION['username'];

$pageTitle = 'Dashboard';
include 'partials/header.php';
?>

<h1>Dashboard</h1>
<p>Welcome, <?php echo htmlspecialchars($username); ?>!</p>
<p>
    <a href="admin/posts.php" class="btn btn-primary">Manage Posts</a>
    <a href="logout.php" class="btn btn-secondary">Logout</a>
</p>

<?php include 'partials/footer.php'; ?>
