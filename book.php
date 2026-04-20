<?php
require_once 'includes/db.php';
require_once 'includes/sessions.php';
require_once 'includes/functions.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: browse.php');
    exit();
}

$book_id = (int) $_GET['id'];

$result = mysqli_query($conn, "
    SELECT b.*, a.name AS author_name, a.id AS author_id,
        c.name AS category_name, c.id AS category_id,
        l.name AS library_name, l.id AS library_id
    FROM books b
    JOIN authors a ON b.author_id = a.id
    JOIN categories c ON b.category_id = c.id
    JOIN libraries l ON b.library_id = l.id
    WHERE b.id = $book_id
");

if (mysqli_num_rows($result) == 0) {
    header('Location: browse.php');
    exit();
}

$book = mysqli_fetch_assoc($result);
$page_title = $book['title'];

require_once 'templates/header.php';
?>

<div class="breadcrumb">
    <a href="index.php">Home</a> &rsaquo;
    <a href="browse.php">Browse</a> &rsaquo;
    <a href="category.php?id=<?php echo $book['category_id']; ?>"><?php echo htmlspecialchars($book['category_name']); ?></a> &rsaquo;
    <?php echo htmlspecialchars($book['title']); ?>
</div>

<section class="section">
    <div class="container">
        <div class="book-detail">

            <div class="book-cover">
                <img src="<?php echo get_book_cover($book['cover_image']); ?>" alt="<?php echo htmlspecialchars($book['title']); ?>">
            </div>

            <div class="book-info">
                <h1><?php echo htmlspecialchars($book['title']); ?></h1>

                <div class="book-meta">
                    <div class="book-meta-item">
                        <strong>Author:</strong>
                        <a href="author.php?id=<?php echo $book['author_id']; ?>"><?php echo htmlspecialchars($book['author_name']); ?></a>
                    </div>

                    <div class="book-meta-item">
                        <strong>Published:</strong> <?php echo htmlspecialchars($book['publish_year']); ?>
                    </div>

                    <div class="book-meta-item">
                        <strong>Category:</strong>
                        <a href="category.php?id=<?php echo $book['category_id']; ?>" class="tag"><?php echo htmlspecialchars($book['category_name']); ?></a>
                    </div>

                    <div class="book-meta-item">
                        <strong>Where to Find:</strong>
                        <a href="library.php?id=<?php echo $book['library_id']; ?>"><?php echo htmlspecialchars($book['library_name']); ?></a>
                    </div>
                </div>

                <h3 style="color:#1b4332; margin-bottom:8px;">Description</h3>
                <div class="book-description">
                    <?php echo nl2br(htmlspecialchars($book['description'])); ?>
                </div>
            </div>

        </div>
    </div>
</section>

<?php require_once 'templates/footer.php'; ?>