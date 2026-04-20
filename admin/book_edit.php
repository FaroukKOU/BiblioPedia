<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_once '../includes/functions.php';
require_admin_login();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: books.php');
    exit();
}

$book_id = (int)$_GET['id'];
$page_title = 'Edit Book';
$success = '';
$error = '';

$book_result = mysqli_query($conn, "SELECT * FROM books WHERE id = $book_id");
if (mysqli_num_rows($book_result) == 0) {
    header('Location: books.php');
    exit();
}
$book = mysqli_fetch_assoc($book_result);

$authors    = mysqli_query($conn, "SELECT id, name FROM authors ORDER BY name ASC");
$categories = mysqli_query($conn, "SELECT id, name FROM categories ORDER BY name ASC");
$libraries  = mysqli_query($conn, "SELECT id, name FROM libraries ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title        = safe_input($conn, $_POST['title'] ?? '');
    $author_id    = (int)($_POST['author_id'] ?? 0);
    $publish_year = (int)($_POST['publish_year'] ?? 0);
    $description  = safe_input($conn, $_POST['description'] ?? '');
    $category_id  = (int)($_POST['category_id'] ?? 0);
    $library_id   = (int)($_POST['library_id'] ?? 0);

    if (empty($title) || $author_id == 0 || $category_id == 0 || $library_id == 0) {
        $error = 'Please fill in all required fields.';
    } else {
        $new_cover = handle_image_upload('cover_image', '../assets/uploads/');
        if ($new_cover) {
            $cover_sql = ", cover_image = '$new_cover'";
        } else {
            $cover_sql = '';
        }

        $sql = "UPDATE books SET
                    title = '$title',
                    author_id = $author_id,
                    publish_year = $publish_year,
                    description = '$description',
                    category_id = $category_id,
                    library_id = $library_id
                    $cover_sql
                WHERE id = $book_id";

        if (mysqli_query($conn, $sql)) {
            $success = 'Book updated successfully!';
            // Reload book data
            $book_result2 = mysqli_query($conn, "SELECT * FROM books WHERE id = $book_id");
            $book = mysqli_fetch_assoc($book_result2);
        } else {
            $error = 'Database error: ' . mysqli_error($conn);
        }
    }
}

require_once 'header_admin.php';
?>

<h2>Edit Book</h2>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?> <a href="books.php">Back to all books</a></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="admin-form">
    <form method="POST" action="book_edit.php?id=<?php echo $book_id; ?>" enctype="multipart/form-data">

        <div class="form-group">
            <label for="title">Book Title *</label>
            <input type="text" id="title" name="title" required value="<?php echo htmlspecialchars($book['title']); ?>">
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="author_id">Author *</label>
                <select id="author_id" name="author_id" required>
                    <option value="">-- Select Author --</option>
                    <?php while ($a = mysqli_fetch_assoc($authors)): ?>
                    <option value="<?php echo $a['id']; ?>" <?php echo ($book['author_id'] == $a['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($a['name']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="publish_year">Publish Year</label>
                <input type="number" id="publish_year" name="publish_year" min="0" max="2100" value="<?php echo htmlspecialchars($book['publish_year']); ?>">
            </div>
        </div>

        <div class="form-group">
            <label for="description">Book Description</label>
            <textarea id="description" name="description" rows="5"><?php echo htmlspecialchars($book['description']); ?></textarea>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="category_id">Category *</label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Select Category --</option>
                    <?php while ($c = mysqli_fetch_assoc($categories)): ?>
                    <option value="<?php echo $c['id']; ?>" <?php echo ($book['category_id'] == $c['id']) ? 'selected' : ''; ?>>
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
                    <option value="<?php echo $l['id']; ?>" <?php echo ($book['library_id'] == $l['id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($l['name']); ?>
                    </option>
                    <?php endwhile; ?>
                </select>
            </div>
        </div>

        <div class="form-group">
            <label>Current Cover</label><br>
            <img src="../<?php echo get_book_cover($book['cover_image']); ?>" alt="Current cover" style="width:80px; height:100px; object-fit:cover; border-radius:4px; margin-bottom:8px; display:block;">
            <label for="cover_image">Upload New Cover (optional)</label>
            <input type="file" id="cover_image" name="cover_image" accept="image/*">
        </div>

        <button type="submit" class="btn">Save Changes</button>
        <a href="books.php" class="btn btn-outline" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>
