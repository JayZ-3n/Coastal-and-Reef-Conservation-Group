<?php
session_start();
require_once 'includes/db.php'; //Loads the database connection file

if (!empty($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $loginError = 'Please enter both your email and password.';
    } else {
        $db = getDbConnection(); //Connects to MySQL to check the user's login credentials
        //Looks up the user's account and hashed password in the users table.
        $stmt = $db->prepare('SELECT id, full_name, password_hash FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['full_name'];
            header('Location: index.php');
            exit;
        } else {
            $loginError = 'Invalid email or password.';
        }
        $stmt->close();
        $db->close();
    }
}

$pageTitle = 'Login | Coastal & Reef Conservation Group';
include 'includes/header.php';
?>

<main>
    <section class="page-banner">
        <h1>Member &amp; Volunteer Login</h1>
        <p>Sign in to access Coastal &amp; Reef Conservation Group programs, events, and forms.</p>
    </section>

    <section class="section-block">
        <div class="container" style="max-width: 480px;">
            <?php if ($loginError !== ''): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($loginError); ?></div>
            <?php endif; ?>

            <div class="form-box">
                <h2>Sign In</h2>
                <form method="POST" action="login.php" class="validated-form">
                    <div class="form-group">
                        <label for="email">Email Address *</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password *</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <button type="submit" class="btn-pill">Log In</button>
                </form>
                <p style="text-align: center; margin-top: 14px;">
                    Need an account? <a href="register.php">Create an account</a>
               </p>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>