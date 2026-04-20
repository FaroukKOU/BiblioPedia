<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Dashboard';

// Counts
$book_count  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM books"))['c'];
$author_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM authors"))['c'];
$library_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM libraries"))['c'];
$request_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS c FROM requests"))['c'];

// Recent books
$recent_books = mysqli_query($conn, "
    SELECT b.id, b.title, b.cover_image, a.name AS author_name, b.created_at
    FROM books b
    JOIN authors a ON b.author_id = a.id
    ORDER BY b.created_at DESC
    LIMIT 5
");

require_once 'header_admin.php';
?>

<h2>Dashboard</h2>

<div class="stats-row">
    <div class="stat-card">
        <div class="stat-number"><?php echo $book_count; ?></div>
        <div class="stat-label">Total Books</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?php echo $author_count; ?></div>
        <div class="stat-label">Total Authors</div>
    </div>
    <div class="stat-card">
        <div class="stat-number"><?php echo $library_count; ?></div>
        <div class="stat-label">Total Libraries</div>
    </div>
</div>
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-number"><?php echo $request_count; ?></div>
        <div class="stat-label">Book Requests</div>
    </div>
</div>

<h3 style="color:#1b4332; margin-bottom:14px;">Recently Added Books</h3>
<table class="admin-table">
    <thead>
        <tr>
            <th>Cover</th>
            <th>Title</th>
            <th>Author</th>
            <th>Added</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($book = mysqli_fetch_assoc($recent_books)): ?>
        <tr>
            <td><img src="../<?php echo get_book_cover($book['cover_image']); ?>" alt=""></td>
            <td><?php echo htmlspecialchars($book['title']); ?></td>
            <td><?php echo htmlspecialchars($book['author_name']); ?></td>
            <td><?php echo date('d M Y', strtotime($book['created_at'])); ?></td>
            <td class="action-btns">
                <a href="book_edit.php?id=<?php echo $book['id']; ?>" class="btn btn-sm">Edit</a>
                <a href="book_delete.php?id=<?php echo $book['id']; ?>" class="btn btn-danger confirm-delete">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php require_once 'footer_admin.php'; ?>
