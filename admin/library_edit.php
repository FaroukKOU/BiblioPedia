<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_once '../includes/functions.php';
require_admin_login();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: libraries.php');
    exit();
}

$lib_id = (int)$_GET['id'];
$page_title = 'Edit Library';
$success = '';
$error = '';

$lib_result = mysqli_query($conn, "SELECT * FROM libraries WHERE id = $lib_id");
if (mysqli_num_rows($lib_result) == 0) {
    header('Location: libraries.php');
    exit();
}
$library = mysqli_fetch_assoc($lib_result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name          = safe_input($conn, $_POST['name'] ?? '');
    $address       = safe_input($conn, $_POST['address'] ?? '');
    $opening_hours = safe_input($conn, $_POST['opening_hours'] ?? '');

    if (empty($name)) {
        $error = 'Library name is required.';
    } else {
        $sql = "UPDATE libraries
                SET name = '$name', address = '$address', opening_hours = '$opening_hours'
                WHERE id = $lib_id";
        if (mysqli_query($conn, $sql)) {
            $success = 'Library updated successfully!';
            $lib_result2 = mysqli_query($conn, "SELECT * FROM libraries WHERE id = $lib_id");
            $library = mysqli_fetch_assoc($lib_result2);
        } else {
            $error = 'Database error: ' . mysqli_error($conn);
        }
    }
}

require_once 'header_admin.php';
?>

<h2>Edit Library</h2>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?> <a href="libraries.php">Back to all libraries</a></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="admin-form">
    <form method="POST" action="library_edit.php?id=<?php echo $lib_id; ?>">
        <div class="form-group">
            <label for="name">Library Name *</label>
            <input type="text" id="name" name="name" required
                value="<?php echo htmlspecialchars($library['name']); ?>">
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <input type="text" id="address" name="address"
                value="<?php echo htmlspecialchars($library['address']); ?>">
        </div>

        <div class="form-group">
            <label for="opening_hours">Opening Hours</label>
            <textarea id="opening_hours" name="opening_hours" rows="6"><?php echo htmlspecialchars($library['opening_hours']); ?></textarea>
            <small style="color:#666; font-size:12px;">Enter each day or range on its own line.</small>
        </div>

        <button type="submit" class="btn">Save Changes</button>
        <a href="libraries.php" class="btn btn-outline" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>
