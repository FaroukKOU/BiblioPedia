<?php
require_once 'includes/db.php';
require_once 'includes/sessions.php';
require_once 'includes/functions.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: index.php');
    exit();
}

$lib_id = (int) $_GET['id'];

$lib_result = mysqli_query($conn, "SELECT * FROM libraries WHERE id = $lib_id");
if (mysqli_num_rows($lib_result) == 0) {
    header('Location: index.php');
    exit();
}
$library = mysqli_fetch_assoc($lib_result);

// This Gets all books available at this library
$books_result = mysqli_query($conn, "
    SELECT b.id, b.title, b.cover_image, a.name AS author_name, c.name AS category_name
    FROM books b
    JOIN authors a ON b.author_id = a.id
    JOIN categories c ON b.category_id = c.id
    WHERE b.library_id = $lib_id
    ORDER BY b.title ASC
");

$page_title = $library['name'];

require_once 'templates/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1><?php echo htmlspecialchars($library['name']); ?></h1>
        <p>Library details and available books.</p>
    </div>
</div>

<div class="breadcrumb">
    <a href="index.php">Home</a> &rsaquo; Libraries &rsaquo; <?php echo htmlspecialchars($library['name']); ?>
</div>

<section class="section">
    <div class="container">

        <div class="library-detail">
            <h1><?php echo htmlspecialchars($library['name']); ?></h1>

            <div class="library-info-block">
                <div class="info-box">
                    <h4>&#128205; Address</h4>
                    <address><?php echo nl2br(htmlspecialchars($library['address'])); ?></address>
                </div>
                <div class="info-box">
                    <h4>&#128336; Opening Hours</h4>
                    <p><?php echo nl2br(htmlspecialchars($library['opening_hours'])); ?></p>
                </div>
            </div>

            <h3 style="color:#1b4332; margin-bottom:16px;">Books Available Here (<?php echo mysqli_num_rows($books_result); ?>)</h3>

            <?php if (mysqli_num_rows($books_result) == 0): ?>
                <div class="no-results">
                    <p>No books assigned to this library yet.</p>
                </div>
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
            <?php endif; ?>
        </div>

    </div>
</section>

<?php require_once 'templates/footer.php'; ?>