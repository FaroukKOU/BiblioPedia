<?php
require_once 'includes/db.php';
require_once 'includes/sessions.php';

// If already logged in it will redirect to admin
if (is_admin_logged_in()) {
    header('Location: admin/index.php');
    exit();
}

$page_title = 'Admin Login';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password.';
    } else {
        $safe_user = mysqli_real_escape_string($conn, $username);
        $result = mysqli_query($conn, "SELECT * FROM admin_users WHERE username = '$safe_user' LIMIT 1");

        if (mysqli_num_rows($result) == 1) {
            $admin = mysqli_fetch_assoc($result);
            if (password_verify($password, $admin['password'])) {
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username'] = $admin['username'];
                header('Location: admin/index.php');
                exit();
            } else {
                $error = 'Incorrect username or password.';
            }
        } else {
            $error = 'Incorrect username or password.';
        }
    }
}

require_once 'templates/header.php';
?>

<div class="page-banner">
    <div class="container">
        <h1>Admin Login</h1>
        <p>Restricted area. Authorised personnel only.</p>
    </div>
</div>

<section class="section">
    <div class="container">

        <?php if ($error): ?>
            <div class="alert alert-error" style="max-width:400px; margin:0 auto 16px;"><?php echo $error; ?></div>
        <?php endif; ?>

        <div class="form-card" style="max-width:400px;">
            <h2 style="color:#1b4332; margin-bottom:20px;">Sign In</h2>

            <form method="POST" action="login.php">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" placeholder="admin" required>
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="••••••••" required>
                </div>

                <div class="form-submit">
                    <button type="submit" class="btn" style="width:100%;">Login</button>
                </div>
            </form>
        </div>

    </div>
</section>

<?php require_once 'templates/footer.php'; ?>