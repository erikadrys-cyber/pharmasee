
<?php
session_start();
include 'config/connection.php';

$error_message = '';

if (isset($_POST['register'])) {
    $fullname = trim($_POST['fullname']);
    $username = trim($_POST['username']);
    $email = filter_var(trim($_POST['email']), FILTER_VALIDATE_EMAIL);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if (empty($fullname) || empty($username)) {
        $error_message = 'Please fill in all required fields.';
    } elseif (!$email) {
        $error_message = 'Invalid email format.';
    } elseif ($password !== $confirm_password) {
        $error_message = 'Passwords do not match.';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
       
        $query = "INSERT INTO users (fullname, email, username, password) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $stmt->bind_param('ssss', $fullname, $email, $username, $hashed_password);

       
        if ($stmt) {
            $stmt->bind_param('ssss', $fullname, $email, $username, $hashed_password);
           
            if ($stmt->execute()) {
                echo "<script>
                    alert('Registration successful!');
                    window.location.href = 'login.php';
                </script>";
                exit;
            } else {
                $error_message = 'Registration failed: ' . $conn->error;
            }
            $stmt->close();
        } else {
            $error_message = 'Database error occurred.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | PharmaSee</title>
    <link rel="stylesheet" href="plugins/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
    <link rel="icon" href="website_icon/favicon.png" type="image/png" sizes="64x64">
</head>
<body>
  <div id="login-page">
      <div id="logo">
            <img src="website_icon/web_logo.png" alt="PharmaSee Logo" />
        </div>
    <div class="login">
    <h2 class="login-title">Register</h2>
    <p class="notice">Create an account</p>

    <?php if (isset($error_message) && !empty($error_message)): ?>
        <div style="color: red; margin-bottom: 15px; text-align: center; padding: 10px; border: 1px solid red; border-radius: 5px; background-color: #ffe6e6;">
            <?php echo htmlspecialchars($error_message); ?>
        </div>
    <?php endif; ?>

    <form class="form-login" method="POST">
      <label for="fullname">Full Name</label>
      <div class="input-fullname">
        <input type="text" name="fullname" id="fullname" placeholder="Enter your full name" required
               value="<?php echo isset($_POST['fullname']) ? htmlspecialchars($_POST['fullname']) : ''; ?>">
      </div>

      <label for="username">Username</label>
      <div class="input-username">
        <input type="text" name="username" id="username" placeholder="Enter your username" required
               value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
      </div>

      <label for="email">Email</label>
      <div class="input-email">
        <input type="email" name="email" id="email" placeholder="Enter your email" required
               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
      </div>

      <label for="password">Password</label>
      <div class="input-password">
        <input type="password" name="password" id="password" placeholder="Enter your password" required>
      <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility('password', 'toggleIcon1')">
        <i id="toggleIcon1" class="far fa-eye"></i>
      </button>
      </div>

      <label for="confirm_password">Confirm Password</label>
      <div class="input-password">
        <input type="password" name="confirm_password" id="confirm_password" placeholder="Re-enter your password" required>
      <button type="button" class="toggle-password-btn" onclick="togglePasswordVisibility('confirm_password', 'toggleIcon2')">
        <i id="toggleIcon2" class="far fa-eye"></i>
      </button>
      </div>
      
      <div class="checkbox">
        <input type="checkbox" name="terms" id="terms" required>
        <label for="terms" style="font-size: 12px;">I agree to the <a href="terms.php" target="_blank" style="font-size: 12px;">Terms and Conditions</a></label>
      </div>
      
      <button type="submit" name="register">Sign up</button>
    </form>
    <div class="signup-link" style="text-align: center; margin: 10px 0 0 0;">
    <span style="font-size: 12px; color: #666;">Already have an account? <a href="login.php" style="display: inline; color: #7393A7; text-decoration: none; font-size: 12px; margin: 0;">Login here</a>
    </div>
  </div>
  <div class="background">
    <h1>Your Medicine,<br> Minutes Away</h1>
  </div>
</div>
<script>
function togglePasswordVisibility(inputId, iconId) {
  const passwordInput = document.getElementById(inputId);
  const toggleIcon = document.getElementById(iconId);
  
  if (passwordInput.type === 'password') {
    passwordInput.type = 'text';
    toggleIcon.classList.remove('fa-eye');
    toggleIcon.classList.add('fa-eye-slash');
  } else {
    passwordInput.type = 'password';
    toggleIcon.classList.remove('fa-eye-slash');
    toggleIcon.classList.add('fa-eye');
  }
}
</script>
</body>
</html>