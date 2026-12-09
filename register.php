<?php
session_start();
require_once __DIR__ . '/includes/db.php'; //Loads the database connection file

$error = '';
$success = '';
$fullName = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if ($fullName === '' || $email === '' || $password === '' || $confirmPassword === '') {
        $error = 'Please fill in all fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please enter a valid email address.';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters long.';
    } elseif ($password !== $confirmPassword) {
        $error = 'Passwords do not match.';
    } else {
        $mysqli = getDbConnection(); //Connects to MySQL when a new user submits the sign-up form

        // Check if email already exists in the users table
        $checkStmt = $mysqli->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        if (!$checkStmt) {
            $error = 'Database error preparing lookup.';
        } else {
            $checkStmt->bind_param('s', $email);
            $checkStmt->execute();
            $checkStmt->store_result();

            if ($checkStmt->num_rows > 0) {
                $error = 'An account with that email already exists.';
            } else {
                //Hashing the password securely before storing it 
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);
                  //inserts a new user account into the users table
                $insertStmt = $mysqli->prepare(
                    'INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)'
                );
                if (!$insertStmt) {
                    $error = 'Database error preparing registration.';
                } else {
                    $insertStmt->bind_param('sss', $fullName, $email, $passwordHash);
                    if ($insertStmt->execute()) {
                        $success = 'Account created! You can now log in.';
                        $fullName = '';
                        $email = '';
                    } else {
                        $error = 'Could not create account. Please try again.';
                    }
                    $insertStmt->close();
                }
            }
            $checkStmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Create Account - Coastal &amp; Reef Conservation Group</title>
  <link rel="stylesheet" href="css/style.css?v=2">
</head>
<body>
  <section class="auth-hero">
    <h1>Member &amp; Volunteer Sign Up</h1>
    <p>Create an account to join Coastal &amp; Reef Conservation Group programs, events, and forms.</p>
  </section>

  <main class="auth-wrapper">
    <div class="auth-card">
      <h2>Create an Account</h2>

      <?php if ($error !== ''): ?>
        <div class="alert-error"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></div>
      <?php endif; ?>

      <?php if ($success !== ''): ?>
        <div class="alert-success">
          <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
          <a href="login.php">Go to Login</a>
        </div>
      <?php endif; ?>

      <form method="POST" action="register.php">
        <div class="form-group">
          <label for="full_name">Full Name *</label>
          <input
            type="text"
            id="full_name"
            name="full_name"
            value="<?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>"
            required
          >
        </div>

        <div class="form-group">
          <label for="email">Email Address *</label>
          <input
            type="email"
            id="email"
            name="email"
            value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
            required
          >
        </div>

        <div class="form-group">
          <label for="password">Password (min 8 characters) *</label>
          <input type="password" id="password" name="password" required>
        </div>

        <div class="form-group">
          <label for="confirm_password">Confirm Password *</label>
          <input type="password" id="confirm_password" name="confirm_password" required>
        </div>

        <button type="submit" class="btn-primary">Register</button>
      </form>

      <p class="auth-footer">
        Already have an account? <a href="login.php">Log in here</a>.
      </p>
    </div>
  </main>
</body>
</html>