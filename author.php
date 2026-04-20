<?php
require_once 'includes/db.php';
require_once 'includes/sessions.php';
require_once 'includes/functions.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: browse.php');
    exit();
}

$author_id = (int)$_GET['id'];

$author_result = mysqli_query($conn, "SELECT * FROM authors WHERE id = $author_id");
if (mysqli_num_rows($author_result) == 0) {
    header('Location: browse.php');
    exit();
}
$author = mysqli_fetch_assoc($author_result);

// Get all books by this author
$books_result = mysqli_query($conn, "
    SELECT b.id, b.title, b.cover_image, b.publish_year, c.name AS category_name, c.id AS category_id
    FROM books b
    JOIN categories c ON b.category_id = c.id
    WHERE b.author_id = $author_id
    ORDER BY b.publish_year ASC
");

$page_title = $author['name'];

require_once 'templates/header.php';
?>

<div class="breadcrumb">
    <a href="index.php">Home</a> &rsaquo;
    <a href="browse.php">Browse</a> &rsaquo;
    Authors &rsaquo;
    <?php echo htmlspecialchars($author['name']); ?>
</div>

<section class="section">
    <div class="container">
        <div class="author-detail">

            <div class="author-image">
                <img src="<?php echo get_author_image($author['image']); ?>" alt="<?php echo htmlspecialchars($author['name']); ?>">
            </div>

            <div class="author-bio">
                <h1><?php echo htmlspecialchars($author['name']); ?></h1>
                <p><?php echo nl2br(htmlspecialchars($author['bio'])); ?></p>

                <h3 style="color:#1b4332; margin-bottom:16px;">Books by this Author</h3>

                <?php if (mysqli_num_rows($books_result) == 0): ?>
                    <p style="color:#666;">No books listed for this author yet.</p>
                <?php else: ?>
                <div class="books-grid">
                    <?php while ($book = mysqli_fetch_assoc($books_result)): ?>
                    <div class="book-card">
                        <a href="book.php?id=<?php echo $book['id']; ?>">
                            <img src="<?php echo get_book_cover($book['cover_image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
                            <div class="book-card-body">
                                <h4><?php echo htmlspecialchars($book['title']); ?></h4>
                            </div>
                        </a>
                    </div>
                    <?php endwhile; ?>
                </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</section>

<?php require_once 'templates/footer.php'; ?>
