<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Add New Book';
$success = '';
$error = '';

// Fetch authors, categories, libraries for dropdowns
$authors    = mysqli_query($conn, "SELECT id, name FROM authors ORDER BY name ASC");
$categories = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name ASC");
$libraries  = mysqli_query($conn, "SELECT id, name FROM libraries ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = safe_input($conn, $_POST['title'] ?? '');
    $author_id   = (int)($_POST['author_id'] ?? 0);
    $publish_year = (int)($_POST['publish_year'] ?? 0);
    $description = safe_input($conn, $_POST['description'] ?? '');
    $category_id = (int)($_POST['category_id'] ?? 0);
    $library_id  = (int)($_POST['library_id'] ?? 0);

    if (empty($title) || $author_id == 0 || $category_id == 0 || $library_id == 0) {
        $error = 'Please fill in all required fields.';
    } else {
        $cover_image = handle_image_upload('cover_image', '../assets/uploads/');
        $cover_val   = $cover_image ? "'$cover_image'" : "NULL";

        $sql = "INSERT INTO books (title, author_id, publish_year, description, category_id, library_id, cover_image)
                VALUES ('$title', $author_id, $publish_year, '$description', $category_id, $library_id, $cover_val)";

        if (mysqli_query($conn, $sql)) {
            $success = 'Book added successfully!';
        } else {
            $error = 'Database error: ' . mysqli_error($conn);
        }
    }
}

require_once 'header_admin.php';
?>

<h2>Add New Book</h2>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?> <a href="books.php">View all books</a></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="admin-form">
    <form method="POST" action="book_add.php" enctype="multipart/form-data">
        <div class="form-group">
            <label for="title">Book Title *</label>
            <input type="text" id="title" name="title" required value="<?php echo isset($_POST['title']) && !$success ? htmlspecialchars($_POST['title']) : ''; ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="author_id">Author *</label>
                <select id="author_id" name="author_id" required>
                    <option value="">-- Select Author --</option>
                    <?php mysqli_data_seek($authors, 0); while ($a = mysqli_fetch_assoc($authors)): ?>
                    <option value="<?php echo $a['id']; ?>" <?php echo (isset($_POST['author_id']) && $_POST['author_id'] == $a['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($a['name']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="publish_year">Publish Year</label>
                <input type="number" id="publish_year" name="publish_year" min="0" max="2100"
                    value="<?php echo isset($_POST['publish_year']) && !$success ? htmlspecialchars($_POST['publish_year']) : ''; ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="description">Book Description</label>
            <textarea id="description" name="description" rows="5"><?php echo isset($_POST['description']) && !$success ? htmlspecialchars($_POST['description']) : ''; ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category_id">Category *</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo (isset($_POST['category_id']) && $_POST['category_id'] == $c['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($c['name']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="library_id">Where to Find (Library) *</label>
                <select id="library_id" name="library_id" required>
                    <option value="">-- Select Library --</option>
                    <?php while ($l = mysqli_fetch_assoc($libraries)): ?>
                    <option value="<?php echo $l['id']; ?>" <?php echo (isset($_POST['library_id']) && $_POST['library_id'] == $l['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($l['name']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label for="cover_image">Book Cover Image</label>
            <input type="file" id="cover_image" name="cover_image" accept="image/*">
            <small style="color:#666; font-size:12px;">Accepted formats: JPG, PNG, GIF, WEBP. If not uploaded, a placeholder will be used.</small>
        </div>

        <button type="submit" class="btn">Add Book</button>
        <a href="books.php" class="btn btn-outline" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>
