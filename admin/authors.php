<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Manage Authors';
$per_page   = 15;
$cur_page   = (isset($_GET['page']) && is_numeric($_GET['page']) && (int)$_GET['page'] > 0) ? (int)$_GET['page'] : 1;

$count_row   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM authors"));
$total       = (int)$count_row['total'];
$total_pages = max(1, (int)ceil($total / $per_page));
if ($cur_page > $total_pages) $cur_page = $total_pages;
$offset = ($cur_page - 1) * $per_page;

$authors_result = mysqli_query($conn, "
    SELECT a.id, a.name, a.image, COUNT(b.id) AS book_count
    FROM authors a
    LEFT JOIN books b ON b.author_id = a.id
    GROUP BY a.id
    ORDER BY a.name ASC
    LIMIT $per_page OFFSET $offset
");

require_once 'header_admin.php';
?>
<h2>Manage Authors <span style="font-size:15px;font-weight:normal;color:#666;">(<?php echo $total; ?> total)</span></h2>
<a href="author_add.php" class="btn" style="display:inline-block;margin-bottom:16px;">&#10133; Add New Author</a>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Author deleted successfully.</div>
<?php endif; ?>

<table class="admin-table">
    <thead>
        <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Books</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($author = mysqli_fetch_assoc($authors_result)): ?>
        <tr>
            <td><img src="../<?php echo get_author_image($author['image']); ?>" alt="" style="border-radius:50%;"></td>
            <td><?php echo htmlspecialchars($author['name']); ?></td>
            <td><?php echo $author['book_count']; ?></td>
            <td class="action-btns">
                <a href="author_edit.php?id=<?php echo $author['id']; ?>" class="btn btn-sm">Edit</a>
                <a href="author_delete.php?id=<?php echo $author['id']; ?>" class="btn btn-danger confirm-delete">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php if ($total_pages > 1): ?>
<div class="pagination" style="margin-top:20px;">
    <?php if ($cur_page > 1): ?>
        <a href="authors.php?page=<?php echo $cur_page - 1; ?>">&laquo; Prev</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <?php if ($i == $cur_page): ?>
            <span class="current"><?php echo $i; ?></span>
        <?php else: ?>
            <a href="authors.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
        <?php endif; ?>
    <?php endfor; ?>
    <?php if ($cur_page < $total_pages): ?>
        <a href="authors.php?page=<?php echo $cur_page + 1; ?>">Next &raquo;</a>
    <?php endif; ?>
</div>
<p style="text-align:center;color:#888;font-size:13px;margin-top:8px;">Page <?php echo $cur_page; ?> of <?php echo $total_pages; ?></p>
<?php endif; ?>

<?php require_once 'footer_admin.php'; ?>
