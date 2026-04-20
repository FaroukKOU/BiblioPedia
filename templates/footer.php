<?php $base = isset($base) ? $base : ''; ?>

<div class="semi-footer">
    <div>
        <h4>Quick Links</h4>
        <ul>
            <li><a href="<?php echo $base; ?>index.php">Home</a></li>
            <li><a href="<?php echo $base; ?>browse.php">Browse Categories</a></li>
            <li><a href="<?php echo $base; ?>request.php">Request a Book</a></li>
            <li><a href="<?php echo $base; ?>login.php">Admin Login</a></li>
        </ul>
    </div>

    <div class="semi-footer-desc">
        <h4>About BiblioPedia</h4>
        <p>BiblioPedia is your guide to the best books in Paris. We connect readers with libraries, authors, and stories waiting to be discovered. Browse our curated collection and find your next great read at a library near you.</p>
    </div>
</div>

<footer class="site-footer">
    <p>&copy; <?php echo date('Y'); ?> BiblioPedia. All Rights Reserved.</p>
</footer>

<script src="<?php echo $base; ?>assets/scripts/main.js"></script>
</body>
</html>
