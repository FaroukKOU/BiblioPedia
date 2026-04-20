<?php
$current_page = basename($_SERVER['PHP_SELF']);

$base = '';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? htmlspecialchars($page_title) . ' - BiblioPedia' : 'BiblioPedia'; ?></title>
    <link rel="stylesheet" href="<?php echo $base; ?>assets/styles/main.css">
    <?php if (isset($extra_css))
        echo $extra_css; ?>
</head>

<body>

    <header class="site-header">
        <div class="header-logo">
            <a href="<?php echo $base; ?>index.php">
                <img src="<?php echo $base; ?>assets/images/logo.png" alt="BiblioPedia Logo">
            </a>
        </div>

        <nav class="header-nav">
            <ul>
                <li><a href="<?php echo $base; ?>index.php" class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="<?php echo $base; ?>browse.php" class="<?php echo ($current_page == 'browse.php') ? 'active' : ''; ?>">Browse</a></li>
                <li><a href="<?php echo $base; ?>request.php" class="<?php echo ($current_page == 'request.php') ? 'active' : ''; ?>">Request</a></li>
                <?php if (is_admin_logged_in()): ?>
                    <li><a href="<?php echo $base; ?>admin/index.php" class="<?php echo (strpos($current_page, 'admin') !== false) ? 'active' : ''; ?>">Admin</a></li>
                    <li><a href="<?php echo $base; ?>logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="<?php echo $base; ?>login.php" class="<?php echo ($current_page == 'login.php') ? 'active' : ''; ?>">Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>

        <div class="header-search">
            <form action="<?php echo $base; ?>search.php" method="GET" style="display:flex;gap:6px;">
                <input type="text" name="q" placeholder="Search books..." value="<?php echo isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>">
                <button type="submit">Search</button>
            </form>
        </div>
    </header>