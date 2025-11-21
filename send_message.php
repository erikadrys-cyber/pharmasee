<?php
session_start();
require_once 'config/connection.php';

if (!isset($_SESSION['id'])) {
    header('Location: login.php'); 
    exit;
}

$userId = $_SESSION['id'];
$username = $_SESSION['username'] ?? 'User';
$userEmail = $_SESSION['email'] ?? '';

$message_sent = false;
$error_message = '';

// Process form submission - Handle admin message form
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = mysqli_real_escape_string($conn, trim($_POST['name'] ?? ''));
    $email = mysqli_real_escape_string($conn, trim($_POST['email'] ?? ''));
    $subject = mysqli_real_escape_string($conn, trim($_POST['subject'] ?? ''));
    $message = mysqli_real_escape_string($conn, trim($_POST['message'] ?? ''));
    
    // Validate all fields are filled
    if (empty($name) || empty($email) || empty($subject) || empty($message)) {
        $error_message = 'Please fill in all fields.';
    } else {
        // Insert message into database
        $sql = "INSERT INTO contact_messages (user_id, name, email, subject, message, created_at) 
                VALUES ('$user_id', '$name', '$email', '$subject', '$message', NOW())";
        
        if (mysqli_query($conn, $sql)) {
            $message_sent = "Message sent successfully!";
            // Clear form by redirecting
            echo "<script>
                setTimeout(function() {
                    window.location.href = 'send_message.php?success=1';
                }, 2000);
            </script>";
        } else {
            $error_message = "Error: " . mysqli_error($conn);
        }
    }
}

if (isset($_GET['success'])) {
    $message_sent = "Message sent successfully!";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message | PharmaSee</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Chakra+Petch:wght@300&family=Tinos&display=swap" rel="stylesheet">
    <link href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css' rel='stylesheet'>
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    
    <link rel="stylesheet" href="plugins/sidebar.css?v=3">
    <link rel="stylesheet" href="plugins/sendmessage.css?v=3">
    <link rel="icon" href="website_icon/favicon.png" type="image/png" sizes="64x64">
</head>
<body>

<!-- Sidebar -->
<?php include 'sidebar.php'; ?>

<!-- Main Content -->
<section class="home-section">
    <div class="home-content">
        <i class='bx bx-menu'></i>
        <span><a href ="homepage.php" style="text-decoration: none; color: white; font-size: 1.5rem;" class="text fw-semibold">PharmaSee</span></a>
    </div>

    <div class="page-wrapper">
        <div class="page-container">
            <?php if ($message_sent): ?>
                <div class="success-message"><?= htmlspecialchars($message_sent) ?></div>
            <?php endif; ?>

            <?php if ($error_message): ?>
                <div class="error-message"><?= htmlspecialchars($error_message) ?></div>
            <?php endif; ?>

            <section id="contact">
                <div class="contact-box">
                    <h2>Send Us Message</h2>
                    <p class="contact-lead">Concerns and Feedbacks</p>
                    <p>Place your concerns and feedbacks here. Our company will do our best to address your concerns.</p>
                    
                    <form class="contact-form" method="POST" action="" id="contactForm">
                        <div class="form-item">
                            <input id="contact-name" name="name" type="text" placeholder=" " value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : htmlspecialchars($username) ?>" required>
                            <label for="contact-name">Full Name</label>
                        </div>

                        <div class="form-item">
                            <input id="contact-email" name="email" type="email" placeholder=" " value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : htmlspecialchars($userEmail) ?>" required>
                            <label for="contact-email">E-Mail</label>
                        </div>

                        <div class="form-item">
                            <input id="contact-subject" name="subject" type="text" placeholder=" " value="<?= isset($_POST['subject']) ? htmlspecialchars($_POST['subject']) : '' ?>" required>
                            <label for="contact-subject">Subject</label>
                        </div>

                        <div class="form-item">
                            <textarea id="contact-message" name="message" placeholder=" " rows="4" required><?= isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '' ?></textarea>
                            <label for="contact-message">Message</label>
                        </div>

                        <button class="form-button" type="submit">Send Message</button>
                    </form>
                </div>
            </section>
        </div>
    </div>
</section>

<script>
    document.querySelectorAll('.form-item input, .form-item textarea').forEach(input => {
        const label = input.nextElementSibling;

        if (input.value.trim() !== '') {
            label.style.top = '-18px';
            label.style.fontSize = '12px';
            label.style.color = '#7393A7';
            label.style.fontWeight = '600';
            label.style.background = 'white';
            label.style.padding = '0 5px';
        }

        input.addEventListener('focus', () => {
            label.style.top = '-18px';
            label.style.fontSize = '12px';
            label.style.color = '#7393A7';
            label.style.fontWeight = '600';
            label.style.background = 'white';
            label.style.padding = '0 5px';
        });

        input.addEventListener('blur', () => {
            if (input.value.trim() === '') {
                if (input.tagName.toLowerCase() === 'textarea') {
                    label.style.top = '75%';
                } else {
                    label.style.top = '50%';
                }
                label.style.fontSize = '16px';
                label.style.color = '#B5CFD8';
                label.style.fontWeight = '500';
                label.style.background = 'transparent';
                label.style.padding = '0';
            }
        });
    });
</script>

<script src="sidebar/sidebar.js"></script>
<script src="source/homepage.js"></script>
</body>
</html>