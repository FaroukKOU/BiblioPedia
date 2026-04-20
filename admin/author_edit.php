<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_once '../includes/functions.php';
require_admin_login();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: authors.php');
    exit();
}

$author_id = (int)$_GET['id'];
$page_title = 'Edit Author';
$success = '';
$error = '';

$author_result = mysqli_query($conn, "SELECT * FROM authors WHERE id = $author_id");
if (mysqli_num_rows($author_result) == 0) {
    header('Location: authors.php');
    exit();
}
$author = mysqli_fetch_assoc($author_result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = safe_input($conn, $_POST['name'] ?? '');
    $bio  = safe_input($conn, $_POST['bio'] ?? '');

    if (empty($name)) {
        $error = 'Author name is required.';
    } else {
        $new_image = handle_image_upload('image', '../assets/uploads/');
        if ($new_image) {
            $image_sql = ", image = '$new_image'";
        } else {
            $image_sql = '';
        }

        $sql = "UPDATE authors SET name = '$name', bio = '$bio' $image_sql WHERE id = $author_id";
        if (mysqli_query($conn, $sql)) {
            $success = 'Author updated successfully!';
            $author_result2 = mysqli_query($conn, "SELECT * FROM authors WHERE id = $author_id");
            $author = mysqli_fetch_assoc($author_result2);
        } else {
            $error = 'Database error: ' . mysqli_error($conn);
        }
    }
}

require_once 'header_admin.php';
?>

<h2>Edit Author</h2>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?> <a href="authors.php">Back to all authors</a></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="admin-form">
    <form method="POST" action="author_edit.php?id=<?php echo $author_id; ?>" enctype="multipart/form-data">
        <div class="form-group">
            <label for="name">Author Name *</label>
            <input type="text" id="name" name="name" required value="<?php echo htmlspecialchars($author['name']); ?>">
        </div>

        <div class="form-group">
            <label for="bio">Biography</label>
            <textarea id="bio" name="bio" rows="5"><?php echo htmlspecialchars($author['bio']); ?></textarea>
        </div>

        <div class="form-group">
            <label>Current Photo</label><br>
            <img src="../<?php echo get_author_image($author['image']); ?>" alt="Current photo" style="width:80px; height:80px; object-fit:cover; border-radius:50%; margin-bottom:8px; display:block;">
            <label for="image">Upload New Photo (optional)</label>
            <input type="file" id="image" name="image" accept="image/*">
        </div>

        <button type="submit" class="btn">Save Changes</button>
        <a href="authors.php" class="btn btn-outline" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>
