<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_admin_login();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: libraries.php');
    exit();
}

$lib_id = (int)$_GET['id'];

// Check if any books are still assigned to this library
$check = mysqli_query($conn, "SELECT COUNT(*) AS c FROM books WHERE library_id = $lib_id");
$row = mysqli_fetch_assoc($check);

if ($row['c'] > 0) {
    // Redirect back with an error — cannot delete a library that still has books
    header('Location: libraries.php?error=has_books');
    exit();
}

mysqli_query($conn, "DELETE FROM libraries WHERE id = $lib_id");
header('Location: libraries.php?deleted=1');
exit();
?>
