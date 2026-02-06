<?php
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    $name = trim($_POST['name'] ?? '');
    $message = trim($_POST['message'] ?? '');

    //Validations
    
    if ($name === '') {
        $errors[] = "Name is required.";
    }

    if ($message === '') {
        $errors[] = "Message is required.";
    }

    if (empty($errors)) {
        echo "<h2>Form Submitted</h2>";
        echo "Name: $name <br>";
        echo "Message: $message <br>";
        echo "Message length: " . strlen($message) . " characters<br>";
        echo "Submitted on: " . date("Y-m-d H:i") . "<br><br>";
        echo "<a href='form.php'>Go Back</a>";
        exit;
    }
}
?>

<h1>Contact Form</h1>

<?php if (!empty($errors)): ?>
    <div style="color: red;">
        <ul>
            <?php foreach ($errors as $error): ?>
                <li><?php echo $error; ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
<?php endif; ?>

<form method="post" action="form.php">
    <label>Name:</label><br>
    <input type="text" name="name" value="<?php echo $_POST['name'] ?? ''; ?>"><br><br>

    <label>Message:</label><br>
    <textarea name="message"><?php echo $_POST['message'] ?? ''; ?></textarea><br><br>

    <button type="submit">Send</button>
</form>
