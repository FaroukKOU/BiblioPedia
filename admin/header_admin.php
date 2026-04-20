<?php
$current_admin_page = basename($_SERVER['PHP_SELF']);
$base = '../';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - Admin | BiblioPedia' : 'Admin | BiblioPedia'; ?></title>
    <link rel="stylesheet" href="../assets/styles/main.css">
    <link rel="stylesheet" href="../assets/styles/admin.css">
</head>
<body>

<header class="site-header">
    <div class="header-logo">
        <a href="../index.php">
            <img src="../assets/images/logo.png" alt="BiblioPedia Logo">
        </a>
    </div>
    <nav class="header-nav">
        <ul>
            <li><a href="../index.php">&#8592; Back to Site</a></li>
            <li><a href="../logout.php">Logout (<?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'admin'); ?>)</a></li>
        </ul>
    </nav>
</header>

<div class="admin-layout">
    <aside class="admin-sidebar">
        <h3>Admin Panel</h3>
        <ul>
            <li><a href="index.php" class="<?php echo $current_admin_page == 'index.php' ? 'active' : ''; ?>">&#128202; Dashboard</a></li>
            <li><a href="books.php" class="<?php echo $current_admin_page == 'books.php' ? 'active' : ''; ?>">&#128218; Manage Books</a></li>
            <li><a href="book_add.php" class="<?php echo $current_admin_page == 'book_add.php' ? 'active' : ''; ?>">&#10133; Add Book</a></li>
            <li><a href="authors.php" class="<?php echo $current_admin_page == 'authors.php' ? 'active' : ''; ?>">&#9997; Manage Authors</a></li>
            <li><a href="author_add.php" class="<?php echo $current_admin_page == 'author_add.php' ? 'active' : ''; ?>">&#10133; Add Author</a></li>
            <li><a href="libraries.php" class="<?php echo $current_admin_page == 'libraries.php' ? 'active' : ''; ?>">&#127960; Manage Libraries</a></li>
            <li><a href="library_add.php" class="<?php echo $current_admin_page == 'library_add.php' ? 'active' : ''; ?>">&#10133; Add Library</a></li>
            <li><a href="requests.php" class="<?php echo $current_admin_page == 'requests.php' ? 'active' : ''; ?>">&#128231; View Requests</a></li>
        </ul>
    </aside>

    <main class="admin-content">
