<?php
require_once 'includes/auth.php';
requireLogin(); //A reusable security check. It looks inside $_SESSION['user_id'] to see if a user ID is stored. If it's empty 'login.php' immediately kicks the visitor back to the login screen and stops the rest of the page from loading
require_once 'includes/db.php'; //Loads the database connection file

$pageTitle = 'Join & Contact | Coastal & Reef Conservation Group';
$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? '';
    $db = getDbConnection(); //Connects to MySQL when someone submits the volunteer or contact form

    if ($formType === 'volunteer') {
        $name = trim($_POST['volunteer_name'] ?? '');
        $email = trim($_POST['volunteer_email'] ?? '');
        $program = trim($_POST['program_interest'] ?? '');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || $program === '') {
            $errorMessage = 'Please provide your name, a valid email address, and a program choice.';
        } else {
            //Saves a volunteer sign-up into the volunteers table
            $stmt = $db->prepare('INSERT INTO volunteers (full_name, email, program_interest) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $name, $email, $program);
            if ($stmt->execute()) {
                $successMessage = 'Thank you, ' . htmlspecialchars($name) . '! Your volunteer sign-up for "' . htmlspecialchars($program) . '" has been saved.';
            } else {
                $errorMessage = 'Could not save your volunteer sign-up. Please try again.';
            }
            $stmt->close();
        }
    } elseif ($formType === 'contact') {
        $senderName = trim($_POST['contact_name'] ?? '');
        $senderEmail = trim($_POST['contact_email'] ?? '');
        $message = trim($_POST['contact_message'] ?? '');

        if ($senderName === '' || !filter_var($senderEmail, FILTER_VALIDATE_EMAIL) || $message === '') {
            $errorMessage = 'Please complete your name, valid email address, and message.';
        } else {
            //Saves a contact message into the messages table
            $stmt = $db->prepare('INSERT INTO messages (sender_name, sender_email, message_text) VALUES (?, ?, ?)');
            $stmt->bind_param('sss', $senderName, $senderEmail, $message);
            if ($stmt->execute()) {
                $successMessage = 'Thanks for reaching out, ' . htmlspecialchars($senderName) . '! Your message has been stored.';
            } else {
                $errorMessage = 'Could not send your message. Please try again.';
            }
            $stmt->close();
        }
    }

    $db->close();
}

include 'includes/header.php';
?>

<main>
    <section class="page-banner">
        <h1>Join &amp; Contact</h1>
        <p>Sign up as a volunteer or send a question to Coastal &amp; Reef Conservation Group.</p>
    </section>

    <section class="section-block">
        <div class="container">
            <?php if ($successMessage !== ''): ?>
                <div class="alert alert-success"><?php echo $successMessage; ?></div>
            <?php endif; ?>

            <?php if ($errorMessage !== ''): ?>
                <div class="alert alert-error"><?php echo $errorMessage; ?></div>
            <?php endif; ?>

            <div class="form-grid">
                <!-- Volunteer Sign-Up Form -->
                <div class="form-box">
                    <h2>Volunteer Sign-Up</h2>
                    <form method="POST" action="join.php" class="validated-form">
                        <input type="hidden" name="form_type" value="volunteer">

                        <div class="form-group">
                            <label for="volunteer_name">Full Name *</label>
                            <input type="text" id="volunteer_name" name="volunteer_name" required>
                        </div>

                        <div class="form-group">
                            <label for="volunteer_email">Email Address *</label>
                            <input type="email" id="volunteer_email" name="volunteer_email" required>
                        </div>

                        <div class="form-group">
                            <label for="program_interest">Preferred Activity *</label>
                            <select id="program_interest" name="program_interest" required>
                                <option value="">Choose an option</option>
                                <option value="Shoreline Cleanup Crew">Shoreline Cleanup Crew</option>
                                <option value="Reef-Safe Coastal Initiative">Reef-Safe Coastal Initiative</option>
                                <option value="Mangrove & Watershed Watch">Mangrove &amp; Watershed Watch</option>
                            </select>
                        </div>

                        <button type="submit" class="btn-pill">Join Group</button>
                    </form>
                </div>

                <!-- General Contact Form -->
                <div class="form-box">
                    <h2>Send a Message</h2>
                    <form method="POST" action="join.php" class="validated-form">
                        <input type="hidden" name="form_type" value="contact">

                        <div class="form-group">
                            <label for="contact_name">Your Name *</label>
                            <input type="text" id="contact_name" name="contact_name" required>
                        </div>

                        <div class="form-group">
                            <label for="contact_email">Your Email *</label>
                            <input type="email" id="contact_email" name="contact_email" required>
                        </div>

                        <div class="form-group">
                            <label for="contact_message">Message *</label>
                            <textarea id="contact_message" name="contact_message" rows="4" required></textarea>
                        </div>

                        <button type="submit" class="btn-pill">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>