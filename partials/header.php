<?php
if (!isset($pageTitle)) {
    $pageTitle = 'My PHP Site';
}

// IMPORTANT: trailing slash at the end
$baseUrl = '/my_site/';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="<?php echo $baseUrl; ?>style.css">
</head>
<body>

<header>
    <div class="nav-bar">
        <div class="nav-brand">My PHP Site</div>
        <nav class="nav-links">
            <a href="<?php echo $baseUrl; ?>index.php">Home</a>
            <a href="<?php echo $baseUrl; ?>about.php">About</a>
            <a href="<?php echo $baseUrl; ?>blog.php">Blog</a>
            <a href="<?php echo $baseUrl; ?>dashboard.php">Admin</a>
        </nav>
    </div>
</header>

<main>
