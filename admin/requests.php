<?php
require_once '../includes/db.php';
require_once '../includes/sessions.php';
require_admin_login();

$page_title = 'Book Requests';

// Handle delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $req_id = (int)$_GET['delete'];
    mysqli_query($conn, "DELETE FROM requests WHERE id = $req_id");
    header('Location: requests.php?deleted=1');
    exit();
}

$requests_result = mysqli_query($conn, "
    SELECT * FROM requests ORDER BY submitted_at DESC
");

require_once 'header_admin.php';
?>

<h2>Book Requests</h2>

<?php if (isset($_GET['deleted'])): ?>
    <div class="alert alert-success">Request deleted.</div>
<?php endif; ?>

<?php if (mysqli_num_rows($requests_result) == 0): ?>
    <div class="no-results" style="background:white; border-radius:8px; padding:30px; text-align:center; color:#666;">
        <p>No book requests have been submitted yet.</p>
    </div>
<?php else: ?>
<table class="admin-table">
    <thead>
        <tr>
            <th>#</th>
            <th>Username</th>
            <th>Email</th>
            <th>Book Name</th>
            <th>Description</th>
            <th>Submitted</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($req = mysqli_fetch_assoc($requests_result)): ?>
        <tr>
            <td><?php echo $req['id']; ?></td>
            <td><?php echo htmlspecialchars($req['username']); ?></td>
            <td><?php echo htmlspecialchars($req['email']); ?></td>
            <td><?php echo htmlspecialchars($req['book_name']); ?></td>
            <td style="max-width:300px; font-size:13px; color:#555;">
                <?php echo htmlspecialchars(mb_strimwidth($req['short_description'], 0, 120, '...')); ?>
            </td>
            <td style="white-space:nowrap;"><?php echo date('d M Y, H:i', strtotime($req['submitted_at'])); ?></td>
            <td>
                <a href="requests.php?delete=<?php echo $req['id']; ?>" class="btn btn-danger confirm-delete">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>
<?php endif; ?>

<?php require_once 'footer_admin.php'; ?>
