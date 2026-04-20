<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_once '../includes/functions.php';
require_admin_login();

$page_title = 'Manage Libraries';
$per_page   = 10;
$cur_page   = (isset($_GET['page']) && is_numeric($_GET['page']) && (int)$_GET['page'] > 0) ? (int)$_GET['page'] : 1;

$count_row   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM libraries"));
$total       = (int)$count_row['total'];
$total_pages = max(1, (int)ceil($total / $per_page));
if ($cur_page > $total_pages) $cur_page = $total_pages;
$offset = ($cur_page - 1) * $per_page;

$libs_result = mysqli_query($conn, "
    SELECT l.id, l.name, l.address, COUNT(b.id) AS book_count
    FROM libraries l
    LEFT JOIN books b ON b.library_id = l.id
    GROUP BY l.id
    ORDER BY l.name ASC
    LIMIT $per_page OFFSET $offset
");

require_once 'header_admin.php';
?>
<h2>Manage Libraries <span style="font-size:15px;font-weight:normal;color:#666;">(<?php echo $total; ?> total)</span></h2>
<a href="library_add.php" class="btn" style="display:inline-block;margin-bottom:16px;">&#10133; Add New Library</a>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Library deleted successfully.</div>
<?php endif; ?>
<?php if (isset($_GET['error']) && $_GET['error'] === 'has_books'): ?>
    <div class="alert alert-error">Cannot delete this library — it still has books assigned to it. Reassign or delete those books first.</div>
<?php endif; ?>

<table class="admin-table">
    <thead>
        <tr>
            <th>Name</th>
            <th>Address</th>
            <th>Books Available</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($lib = mysqli_fetch_assoc($libs_result)): ?>
        <tr>
            <td><?php echo htmlspecialchars($lib['name']); ?></td>
            <td><?php echo htmlspecialchars($lib['address']); ?></td>
            <td><?php echo $lib['book_count']; ?></td>
            <td class="action-btns">
                <a href="library_edit.php?id=<?php echo $lib['id']; ?>" class="btn btn-sm">Edit</a>
                <a href="library_delete.php?id=<?php echo $lib['id']; ?>" class="btn btn-danger confirm-delete">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php if ($total_pages > 1): ?>
<div class="pagination" style="margin-top:20px;">
    <?php if ($cur_page > 1): ?>
        <a href="libraries.php?page=<?php echo $cur_page - 1; ?>">&laquo; Prev</a>
    <?php endif; ?>
    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
        <?php if ($i == $cur_page): ?>
            <span class="current"><?php echo $i; ?></span>
        <?php else: ?>
            <a href="libraries.php?page=<?php echo $i; ?>"><?php echo $i; ?></a>
        <?php endif; ?>
    <?php endfor; ?>
    <?php if ($cur_page < $total_pages): ?>
        <a href="libraries.php?page=<?php echo $cur_page + 1; ?>">Next &raquo;</a>
    <?php endif; ?>
</div>
<p style="text-align:center;color:#888;font-size:13px;margin-top:8px;">Page <?php echo $cur_page; ?> of <?php echo $total_pages; ?></p>
<?php endif; ?>

<?php require_once 'footer_admin.php'; ?>
