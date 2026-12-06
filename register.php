<?php
session_start();
require_once __DIR__ . '/includes/db.php';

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
        // Check if email already exists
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
                $passwordHash = password_hash($password, PASSWORD_DEFAULT);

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
</head>
<body>
  <main>
    <h1>Create an Account</h1>

    <?php if ($error !== ''): ?>
      <p style="color: #b00020;"><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></p>
    <?php endif; ?>

    <?php if ($success !== ''): ?>
      <p style="color: #1b5e20;">
        <?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?>
        <a href="login.php">Go to Login</a>
      </p>
    <?php endif; ?>

    <form method="POST" action="register.php">
      <div>
        <label for="full_name">Full Name</label><br>
        <input
          type="text"
          id="full_name"
          name="full_name"
          value="<?php echo htmlspecialchars($fullName, ENT_QUOTES, 'UTF-8'); ?>"
          required
        >
      </div>
      <br>
      <div>
        <label for="email">Email Address</label><br>
        <input
          type="email"
          id="email"
          name="email"
          value="<?php echo htmlspecialchars($email, ENT_QUOTES, 'UTF-8'); ?>"
          required
        >
      </div>
      <br>
      <div>
        <label for="password">Password (min 8 characters)</label><br>
        <input type="password" id="password" name="password" required>
      </div>
      <br>
      <div>
        <label for="confirm_password">Confirm Password</label><br>
        <input type="password" id="confirm_password" name="confirm_password" required>
      </div>
      <br>
      <button type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="login.php">Log in here</a>.</p>
  </main>
</body>
</html>