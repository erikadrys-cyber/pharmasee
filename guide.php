<?php
include 'config/connection.php';
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guide | PharmaSee</title>

  <!-- Styles -->
  <link rel="stylesheet" href="plugins/sidebar.css?v=3">
  <link rel="stylesheet" href="plugins/footer.css?v=3">
  <link rel="icon" href="website_icon/favicon.png" type="image/png" sizes="64x64">

  <!-- Icons + Bootstrap -->
  <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
  
  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
  <link rel="icon" href="website_icon/favicon.png" type="image/png" sizes="64x64">
  <style>
    h2, h3 {
      font-family: "Bricolage Grotesque", sans-serif;
    }

    .page-header {
      text-align: center;
      margin: 30px auto 40px auto;
      padding: 0;
    }

    .page-header h1 {
      color: #7393A7;
      font-family: "Bricolage Grotesque", sans-serif;
      font-weight: 600;
      font-size: 28px;
      margin-bottom: 5px;
    }

    .page-header p {
      color: #6C737E;
      font-family: "Bricolage Grotesque", sans-serif;
      font-size: 16px;
    }

    section.content {
      max-width: 900px;
      margin: 0 auto 40px auto;
      padding: 25px 35px;
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }

    section.content h2 {
      color: #6C737E;
      margin-top: 0;
      font-family: "Bricolage Grotesque", sans-serif;
      font-weight: 600;
    }

    section.content ul {
      margin-left: 20px;
    }

    .rules {
      background: #F4F8FA;
      padding: 15px;
      border-left: 5px solid #7393A7;
      border-radius: 6px;
    }
  </style>
</head>

<body>
  <?php include 'sidebar.php'; ?>

  <section class="home-section">
    <div class="home-content">
      <i class='bx bx-menu'></i>
      <span><a href ="homepage.php" style="text-decoration: none; color: white; font-size: 1.5rem;" class="text fw-semibold">PharmaSee</span></a>
    </div>

    <div class="page-wrapper">
      <div class="page-header">
        <h1>Welcome to E-Pharmasee</h1>
        <p>Your trusted online medicine reservation system</p>
      </div>

      <section class="content" id="about">
        <h2>About Us</h2>
        <p>
          At <strong>E-Pharmasee</strong>, we believe that access to essential medicine should be simple, 
          reliable, and stress-free. With the growing demand in physical pharmacies and the challenges of 
          limited stock availability, our platform was built to make healthcare more accessible for everyone.
        </p>
        <p>We provide a seamless online reservation system that allows customers to:</p>
        <ul>
          <li><strong>Track availability in real time</strong> across multiple pharmacy branches.</li>
          <li><strong>Reserve medicines instantly</strong>, securing your spot without the hassle of queues.</li>
          <li><strong>Receive timely updates and support</strong> before and after purchase.</li>
        </ul>
        <p>
          By combining technology with trusted pharmacy care, we're not just simplifying the way you get your medicine— 
          we're also addressing wider issues of medicine accessibility in communities. 
        </p>
        <p>
          At <strong>E-Pharmasee</strong>, we're more than just a platform. 
          We're your partner in health—helping you save time, reduce stress, and focus on what matters most: getting better.
        </p>
      </section>

      <section class="content" id="instructions">
        <h2>How to Reserve Medicine</h2>
        <p>Please read the instructions carefully to understand how the reservation system works.</p>

        <h3>Step 1: Choose a Branch</h3>
        <p>The homepage shows <strong>three containers</strong>, one for each pharmacy branch.</p>
        <ul>
          <li>Medicine name</li>
          <li>Price</li>
          <li>Purpose</li>
          <li>Stock availability</li>
          <li><strong>Reserve</strong> button</li>
        </ul>

        <h3>Step 2: Reserve a Medicine</h3>
        <p>Click the <strong>Reserve</strong> button, then fill in:</p>
        <ul>
          <li>Quantity</li>
          <li>Full Name</li>
          <li>Contact Number</li>
          <li>Email Address</li>
        </ul>
        <p>⚠️ Ensure your details are correct to avoid rejection.</p>

        <h3>Step 3: Submit Your Reservation</h3>
        <p>Click <strong>Confirm</strong>. You'll see "Your reservation is pending for approval."</p>

        <h3>Step 4: Wait for Admin Approval</h3>
        <ul>
          <li><strong>Approved</strong> → You get a unique <strong>reservation code</strong>.</li>
          <li><strong>Rejected</strong> → You'll see the reason provided.</li>
        </ul>

        <h3>Step 5: Claim Your Reservation</h3>
        <ul>
          <li>Show your <strong>reservation code</strong> at the pharmacy.</li>
          <li>If you forget, find it under <strong>Notifications</strong>.</li>
        </ul>

        <div class="rules">
          <h3>Rules</h3>
          <ul>
            <li>Each reservation is <strong>branch-specific</strong>.</li>
            <li>Details must be accurate and complete.</li>
            <li>Reservation codes expire after <strong>3 days</strong>.</li>
            <li>Admins may adjust quantities if stock is limited.</li>
            <li>Fake reservations or repeated no-claims can lead to restrictions.</li>
            <li>Always check <strong>Notifications</strong> for updates.</li>
          </ul>
        </div>
      </section>
    </div>
  </section>

  <?php include 'footer.php'; ?>

  <script src="source/sidebar.js"></script>
  <script src="source/homepage.js"></script>
</body>
</html>