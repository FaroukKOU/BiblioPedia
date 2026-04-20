<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Add New Author';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = safe_input($conn, $_POST['name'] ?? '');
    $bio  = safe_input($conn, $_POST['bio'] ?? '');

    if (empty($name)) {
        $error = 'Author name is required.';
    } else {
        $image = handle_image_upload('image', '../assets/uploads/');
        $image_val = $image ? "'$image'" : "NULL";

        $sql = "INSERT INTO authors (name, bio, image) VALUES ('$name', '$bio', $image_val)";
        if (mysqli_query($conn, $sql)) {
            $success = 'Author added successfully!';
        } else {
            $error = 'Database error: ' . mysqli_error($conn);
        }
    }
}

require_once 'header_admin.php';
?>

<h2>Add New Author</h2>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?> <a href="authors.php">View all authors</a></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="admin-form">
    <form method="POST" action="author_add.php" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Author Name *</label>
            <input type="text" id="name" name="name" required value="<?php echo isset($_POST['name']) && !$success ? htmlspecialchars($_POST['name']) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="bio">Biography</label>
            <textarea id="bio" name="bio" rows="5"><?php echo isset($_POST['bio']) && !$success ? htmlspecialchars($_POST['bio']) : ''; ?></textarea>
        </div>

        <div class="form-group">
            <label for="image">Author Photo (optional)</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn">Add Author</button>
        <a href="authors.php" class="btn btn-outline" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>
