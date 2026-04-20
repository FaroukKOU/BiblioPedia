<?php
require_once 'includes/db.php';
require_once 'includes/sessions.php';
require_once 'includes/functions.php';

$page_title = 'Browse Categories';

// Get all categories with book count
$cats_result = mysqli_query($conn, "
    SELECT c.id, c.name, c.description, COUNT(b.id) AS book_count
    FROM categories c
    LEFT JOIN books b ON b.category_id = c.id
    GROUP BY c.id
    ORDER BY c.id ASC
");

require_once 'templates/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Browse Categories</h1>
        <p>Explore our collection by category. Click any category to see all available books.</p>
    </div>
</div>

<section class="section">
    <div class="container">
        <div class="categories-grid">
            <?php while ($cat = mysqli_fetch_assoc($cats_result)): ?>
            <div class="category-card">
                <a href="category.php?id=<?php echo $cat['id']; ?>">
                    <h3><?php echo htmlspecialchars($cat['name']); ?></h3>
                </a>
                <p><?php echo htmlspecialchars($cat['description']); ?></p>
                <span class="book-count"><?php echo $cat['book_count']; ?> book<?php echo $cat['book_count'] != 1 ? 's' : ''; ?></span>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

<?php require_once 'templates/footer.php'; ?>
