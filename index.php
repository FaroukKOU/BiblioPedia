<?php
require_once 'includes/db.php';
require_once 'includes/sessions.php';
require_once 'includes/functions.php';

$page_title = 'Home';

// Fetch 8 random books for admin selection section
$books_result = mysqli_query($conn, "SELECT b.id, b.title, b.cover_image FROM books b ORDER BY RAND() LIMIT 8");

require_once 'templates/header.php';
?>

<!-- HERO -->
<section class="hero">
    <h1>Welcome to BiblioPedia</h1>
    <p>Discover great books and find where to read them at libraries across Paris.</p>
    <a href="browse.php" class="btn">Browse Books</a>
</section>

<!-- INTRO / HISTORY -->
<section class="section">
    <div class="container">
        <div class="intro-grid">
            <div class="intro-text">
                <h2 class="section-title">Our Story</h2>
                <p class="section-subtitle">A brief history of BiblioPedia</p>
                <p>BiblioPedia was founded with a simple idea: every great book deserves to be found. What started as a small community project to catalog titles at a handful of Parisian libraries has grown into a comprehensive reference for book lovers across the city.</p>
                <p>Our team of volunteers has carefully curated a collection spanning seven categories — from timeless fiction and cutting-edge science to practical lifestyle guides. Each entry is linked to a real library in Paris where you can walk in and read it today.</p>
                <p>Whether you are a student, a researcher, or a curious reader, BiblioPedia is your starting point for the next great adventure between the pages.</p>
            </div>
            <div class="intro-image">
                <img src="assets/images/logo.png" alt="BiblioPedia" style="border-radius:12px; padding:20px; background:#1b4332;">
            </div>
        </div>
    </div>
</section>

<!-- HOW IT WORKS -->
<section class="section section-alt">
    <div class="container">
        <h2 class="section-title text-center">How It Works</h2>
        <p class="section-subtitle text-center">Finding your next book is simple.</p>
        <div class="steps-grid">
            <div class="step-card">
                <div class="step-number">1</div>
                <h3>Browse Categories</h3>
                <p>Explore our seven curated categories, from Fiction & Literature to Philosophy & Religion. Each category shows you how many books are available.</p>
            </div>
            <div class="step-card">
                <div class="step-number">2</div>
                <h3>Find a Book</h3>
                <p>Click any category to see all the books it contains. Use the search bar to find a specific title instantly.</p>
            </div>
            <div class="step-card">
                <div class="step-number">3</div>
                <h3>Visit a Library</h3>
                <p>Each book page shows you exactly which Paris library has it available, with the address and opening hours included.</p>
            </div>
        </div>
    </div>
</section>

<!-- ADMIN SELECTION -->
<section class="section">
    <div class="container">
        <div class="clearfix">
            <h2 class="section-title">Editor's Selection</h2>
            <a href="browse.php" class="section-link">View all books &rarr;</a>
        </div>
        <p class="section-subtitle">A few books from our collection to get you started.</p>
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
    </div>
</section>

<?php require_once 'templates/footer.php'; ?>