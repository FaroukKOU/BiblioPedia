<?php
require_once 'includes/db.php';
require_once 'includes/sessions.php';
require_once 'includes/functions.php';

$page_title = 'Request a Book';
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = safe_input($conn, $_POST['username'] ?? '');
    $email = safe_input($conn, $_POST['email'] ?? '');
    $book_name = safe_input($conn, $_POST['book_name'] ?? '');
    $short_description = safe_input($conn, $_POST['short_description'] ?? '');

    if (empty($username) || empty($email) || empty($book_name)) {
        $error = 'Please fill in all required fields.';
    } elseif (!filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } else {
        $sql = "INSERT INTO requests (username, email, book_name, short_description)
                VALUES ('$username', '$email', '$book_name', '$short_description')";
        if (mysqli_query($conn, $sql)) {
            $success = 'Your request has been submitted! We will review it and get back to you.';
        } else {
            $error = 'Something went wrong. Please try again.';
        }
    }
}

require_once 'templates/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Request a Book</h1>
        <p>Can't find what you're looking for? Let us know and we'll try to add it.</p>
    </div>
</div>

<section class="section">
    <div class="container">

        <?php if ($success): ?>
            <div class="alert alert-success"><?php echo $success; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-card">
            <h2 style="color:#1b4332; margin-bottom:20px;">Book Request Form</h2>
            <p style="color:#555; margin-bottom:24px; font-size:14px;">Fill in the form below to suggest a book to be added to our collection. Fields marked with * are required.</p>

            <form method="POST" action="request.php">
                <div class="form-group">
                    <label for="username">Username *</label>
                    <input type="text" id="username" name="username" placeholder="Your name or username" required value="<?php echo isset($_POST['username']) && !$success ? htmlspecialchars($_POST['username']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="your@email.com" required value="<?php echo isset($_POST['email']) && !$success ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="book_name">Book Name *</label>
                    <input type="text" id="book_name" name="book_name" placeholder="Title of the book you are requesting" required value="<?php echo isset($_POST['book_name']) && !$success ? htmlspecialchars($_POST['book_name']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="short_description">Short Description</label>
                    <textarea id="short_description" name="short_description" placeholder="Tell us a bit about the book — author, topic, why it should be included..."><?php echo isset($_POST['short_description']) && !$success ? htmlspecialchars($_POST['short_description']) : ''; ?></textarea>
                </div>

                <div class="form-submit">
                    <button type="submit" class="btn">Submit Request</button>
                </div>
            </form>
        </div>

    </div>
</section>

<?php require_once 'templates/footer.php'; ?>