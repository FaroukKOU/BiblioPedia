<?php
require_once 'includes/db.php';
require_once 'includes/sessions.php';
require_once 'includes/functions.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: browse.php');
    exit();
}

$cat_id   = (int)$_GET['id'];
$per_page = 6;
$cur_page = (isset($_GET['page']) && is_numeric($_GET['page']) && (int)$_GET['page'] > 0) ? (int)$_GET['page'] : 1;

$cat_result = mysqli_query($conn, "SELECT * FROM categories WHERE id = $cat_id");
if (mysqli_num_rows($cat_result) == 0) { header('Location: browse.php'); exit(); }
$category = mysqli_fetch_assoc($cat_result);

$count_row   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS total FROM books WHERE category_id = $cat_id"));
$total       = (int)$count_row['total'];
$total_pages = max(1, (int)ceil($total / $per_page));
if ($cur_page > $total_pages) $cur_page = $total_pages;
$offset = ($cur_page - 1) * $per_page;

$books_result = mysqli_query($conn, "
    SELECT b.id, b.title, b.cover_image, a.name AS author_name
    FROM books b JOIN authors a ON b.author_id = a.id
    WHERE b.category_id = $cat_id
    ORDER BY b.title ASC
    LIMIT $per_page OFFSET $offset
");

$page_title = $category['name'];
require_once 'templates/header.php';
?>
<div class="page-banner">
    <div class="container">
        <h1><?php echo htmlspecialchars($category['name']); ?></h1>
        <p><?php echo htmlspecialchars($category['description']); ?></p>
    </div>
</div>
<div class="breadcrumb">
    <a href="index.php">Home</a> &rsaquo; <a href="browse.php">Browse</a> &rsaquo; <?php echo htmlspecialchars($category['name']); ?>
</div>
<section class="section">
    <div class="container">
        <h2 class="section-title"><?php echo $total; ?> Book<?php echo $total != 1 ? 's' : ''; ?> in this Category</h2>
        <?php if ($total == 0): ?>
            <div class="no-results"><p>No books found in this category yet.</p></div>
        <?php else: ?>
            <div class="big-books-grid">
                <?php while ($book = mysqli_fetch_assoc($books_result)): ?>
                <div class="big-book-card">
                    <a href="book.php?id=<?php echo $book['id']; ?>">
                        <img src="<?php echo get_book_cover($book['cover_image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                        <div class="big-book-card-body">
                            <h3><?php echo htmlspecialchars($book['title']); ?></h3>
                            <p><?php echo htmlspecialchars($book['author_name']); ?></p>
                        </div>
                    </a>
                </div>
                <?php endwhile; ?>
            </div>
            <?php if ($total_pages > 1): ?>
            <div class="pagination">
                <?php if ($cur_page > 1): ?>
                    <a href="category.php?id=<?php echo $cat_id; ?>&page=<?php echo $cur_page - 1; ?>">&laquo; Prev</a>
                <?php endif; ?>
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                    <?php if ($i == $cur_page): ?>
                        <span class="current"><?php echo $i; ?></span>
                    <?php else: ?>
                        <a href="category.php?id=<?php echo $cat_id; ?>&page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    <?php endif; ?>
                <?php endfor; ?>
                <?php if ($cur_page < $total_pages): ?>
                    <a href="category.php?id=<?php echo $cat_id; ?>&page=<?php echo $cur_page + 1; ?>">Next &raquo;</a>
                <?php endif; ?>
            </div>
            <p style="text-align:center;color:#888;font-size:13px;margin-top:8px;">Page <?php echo $cur_page; ?> of <?php echo $total_pages; ?></p>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>
<?php require_once 'templates/footer.php'; ?>
