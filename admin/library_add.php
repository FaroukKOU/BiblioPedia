<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Add New Library';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name          = safe_input($conn, $_POST['name'] ?? '');
    $address       = safe_input($conn, $_POST['address'] ?? '');
    $opening_hours = safe_input($conn, $_POST['opening_hours'] ?? '');

    if (empty($name)) {
        $error = 'Library name is required.';
    } else {
        $sql = "INSERT INTO libraries (name, address, opening_hours)
                VALUES ('$name', '$address', '$opening_hours')";
        if (mysqli_query($conn, $sql)) {
            $success = 'Library added successfully!';
        } else {
            $error = 'Database error: ' . mysqli_error($conn);
        }
    }
}

require_once 'header_admin.php';
?>

<h2>Add New Library</h2>

<?php if ($success): ?>
    <div class="alert alert-success"><?php echo $success; ?> <a href="libraries.php">View all libraries</a></div>
<?php endif; ?>
<?php if ($error): ?>
    <div class="alert alert-error"><?php echo $error; ?></div>
<?php endif; ?>

<div class="admin-form">
    <form method="POST" action="library_add.php">
        <div class="form-group">
            <label for="name">Library Name *</label>
            <input type="text" id="name" name="name" required
                value="<?php echo isset($_POST['name']) && !$success ? htmlspecialchars($_POST['name']) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <input type="text" id="address" name="address"
                value="<?php echo isset($_POST['address']) && !$success ? htmlspecialchars($_POST['address']) : ''; ?>">
        </div>

        <div class="form-group">
            <label for="opening_hours">Opening Hours</label>
            <textarea id="opening_hours" name="opening_hours" rows="6"
                placeholder="Monday to Friday: 9:00 AM – 6:00 PM&#10;Saturday: 10:00 AM – 4:00 PM&#10;Sunday: Closed"><?php echo isset($_POST['opening_hours']) && !$success ? htmlspecialchars($_POST['opening_hours']) : ''; ?></textarea>
            <small style="color:#666; font-size:12px;">Enter each day or range on its own line.</small>
        </div>

        <button type="submit" class="btn">Add Library</button>
        <a href="libraries.php" class="btn btn-outline" style="margin-left:8px;">Cancel</a>
    </form>
</div>

<?php require_once 'footer_admin.php'; ?>
