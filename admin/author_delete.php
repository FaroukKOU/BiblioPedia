<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_admin_login();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: authors.php');
    exit();
}

$author_id = (int)$_GET['id'];

$result = mysqli_query($conn, "SELECT image FROM authors WHERE id = $author_id");
if (mysqli_num_rows($result) == 1) {
    $author = mysqli_fetch_assoc($result);
    if (!empty($author['image'])) {
        $file_path = '../assets/uploads/' . $author['image'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
    }
    mysqli_query($conn, "DELETE FROM authors WHERE id = $author_id");
}

header('Location: authors.php?deleted=1');
exit();
?>
