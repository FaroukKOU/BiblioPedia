<?php
require_once 'includes/db.php';
require_once 'includes/sessions.php';
require_once 'includes/functions.php';

$page_title = 'Search Results';
$query = isset($_GET['q']) ? trim($_GET['q']) : '';
$safe_query = mysqli_real_escape_string($conn, $query);

$books_result = null;
if (!empty($query)) {
    $books_result = mysqli_query($conn, "
        SELECT b.id, b.title, b.cover_image, b.publish_year,
        a.name AS author_name, c.name AS category_name, c.id AS category_id
        FROM books b
        JOIN authors a ON b.author_id = a.id
        JOIN categories c ON b.category_id = c.id
        WHERE b.title LIKE '%$safe_query%' OR a.name LIKE '%$safe_query%'
        ORDER BY b.title ASC
    ");
}

require_once 'templates/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Search Results</h1>
        <?php if (!empty($query)): ?>
        <p>Showing results for: <strong>"<?php echo htmlspecialchars($query); ?>"</strong></p>
        <?php endif; ?>
    </div>
</div>

<div class="breadcrumb">
    <a href="index.php">Home</a> &rsaquo; Search
</div>

<section class="section">
    <div class="container">

        <?php if (empty($query)): ?>
            <div class="no-results">
                <p>Please enter a search term in the box above.</p>
            </div>
        <?php elseif (mysqli_num_rows($books_result) == 0): ?>
            <div class="no-results">
                <p>No books found matching "<?php echo htmlspecialchars($query); ?>".</p>
                <a href="browse.php" class="btn mt-20">Browse All Categories</a>
            </div>
        <?php else: ?>
            <h2 class="section-title"><?php echo mysqli_num_rows($books_result); ?> result(s) found</h2>
            <div class="big-books-grid" style="margin-top:20px;">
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
        <?php endif; ?>

    </div>
</section>

<?php require_once 'templates/footer.php'; ?>
