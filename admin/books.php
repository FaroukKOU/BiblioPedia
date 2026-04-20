<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Manage Books';
$per_page   = 15;
$cur_page   = (isset($_GET['page']) && is_numeric($_GET['page']) && (int)$_GET['page'] > 0) ? (int)$_GET['page'] : 1;

$count_row   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM books"));
$total       = (int)$count_row['total'];
$total_pages = max(1, (int)ceil($total / $per_page));
if ($cur_page > $total_pages) $cur_page = $total_pages;
$offset = ($cur_page - 1) * $per_page;

$books_result = mysqli_query($conn, "
    SELECT b.id, b.title, b.cover_image, b.publish_year,
           a.name AS author_name, c.name AS category_name, l.name AS library_name
    FROM books b
    JOIN authors a ON b.author_id = a.id
    JOIN categories c ON b.category_id = c.id
    JOIN libraries l ON b.library_id = l.id
    ORDER BY b.title ASC
    LIMIT $per_page OFFSET $offset
");

require_once 'header_admin.php';
?>
<h2>Manage Books <span style="font-size:15px;font-weight:normal;color:#666;">(<?php echo $total; ?> total)</span></h2>
<a href="book_add.php" class="btn mb-20" style="display:inline-block;margin-bottom:16px;">&#10133; Add New Book</a>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Book deleted successfully.</div>
<?php endif; ?>

<table class="admin-table">
    <thead>
        <tr>
            <th>Cover</th>
            <th>Title</th>
            <th>Author</th>
            <th>Year</th>
            <th>Category</th>
            <th>Library</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($book = mysqli_fetch_assoc($books_result)): ?>
        <tr>
            <td><img src="../<?php echo get_book_cover($book['cover_image']); ?>" alt=""></td>
            <td><?php echo htmlspecialchars($book['title']); ?></td>
            <td><?php echo htmlspecialchars($book['author_name']); ?></td>
            <td><?php echo htmlspecialchars($book['publish_year']); ?></td>
            <td><?php echo htmlspecialchars($book['category_name']); ?></td>
            <td><?php echo htmlspecialchars($book['library_name']); ?></td>
            <td class="action-btns">
                <a href="book_edit.php?id=<?php echo $book['id']; ?>" class="btn btn-sm">Edit</a>
                <a href="book_delete.php?id=<?php echo $book['id']; ?>" class="btn btn-danger confirm-delete">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php if ($total_pages > 1): ?>
<div class="pagination" style="margin-top:20px;">
    <?php if ($cur_page > 1): ?>
        <a href="books.php?page=<?php echo $cur_page - 1; ?>">&laquo; Prev</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <?php if ($i == $cur_page): ?>
            <span class="current"><?php echo $i; ?></span>
        <?php else: ?>
            <a href="books.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
        <?php endif; ?>
    <?php endfor; ?>
    <?php if ($cur_page < $total_pages): ?>
        <a href="books.php?page=<?php echo $cur_page + 1; ?>">Next &raquo;</a>
    <?php endif; ?>
</div>
<p style="text-align:center;color:#888;font-size:13px;margin-top:8px;">Page <?php echo $cur_page; ?> of <?php echo $total_pages; ?></p>
<?php endif; ?>

<?php require_once 'footer_admin.php'; ?>
