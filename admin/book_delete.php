<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_admin_login();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: books.php');
    exit();
}

$book_id = (int)$_GET['id'];

// Get cover image filename to delete file too
$result = mysqli_query($conn, "SELECT cover_image FROM books WHERE id = $book_id");
if (mysqli_num_rows($result) == 1) {
    $book = mysqli_fetch_assoc($result);
    if (!empty($book['cover_image'])) {
        $file_path = '../assets/uploads/' . $book['cover_image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    mysqli_query($conn, "DELETE FROM books WHERE id = $book_id");
}

header('Location: books.php?deleted=1');
exit();
?>
