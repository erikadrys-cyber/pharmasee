<?php
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'customer') {
    header("Location: login.php");
    exit();
}

include 'config/connection.php';

$user_id = $_SESSION['id'];

$stmt = $conn->prepare("
    SELECT * FROM reservations
    WHERE user_id = ?
    ORDER BY date_reserved DESC
");

if ($stmt === false) {
    die("Error preparing statement: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Notifications | PharmaSee</title>

  <link rel="stylesheet" href="plugins/sidebar.css?v=7">
  <link rel="stylesheet" href="plugins/footer.css?v=7">
  <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
  <link rel="icon" href="website_icon/favicon.png" type="image/png" sizes="64x64">
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Tinos', serif;
      background: #E8ECF1;
      overflow-x: hidden;
    }

    .page-wrapper {
      padding: 80px 20px 20px 20px;
      min-height: calc(100vh - 60px);
    }

    .notif-container {
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
      border: 1px solid #b5cfd8;
      padding: 30px;
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
    }

    .notif-header {
      text-align: center;
      font-family: "Tinos", serif;
      color: #6C737E;
      margin-bottom: 25px;
    }

    .notif-header h2 {
      font-size: 1.8rem;
      font-weight: 700;
      margin-bottom: 8px;
    }

    .notif-header p {
      font-size: 0.95rem;
    }

    .success-msg {
      background: #d4edda;
      color: #155724;
      padding: 12px 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      border: 1px solid #c3e6cb;
      text-align: center;
      font-weight: 600;
    }

    .error-msg {
      background: #f8d7da;
      color: #721c24;
      padding: 12px 20px;
      border-radius: 8px;
      margin-bottom: 20px;
      border: 1px solid #f5c6cb;
      text-align: center;
      font-weight: 600;
    }

    .notif-container table {
      width: 100%;
      border-collapse: collapse;
      background: #fff;
    }

    .notif-container th {
      background-color: #7393A7;
      color: white;
      text-align: left;
      padding: 12px;
      font-weight: 600;
    }

    .notif-container th:nth-child(1), 
    .notif-container th:nth-child(3),  
    .notif-container th:nth-child(4),  
    .notif-container th:nth-child(5) { 
      text-align: center;
    }

    .notif-container td {
      padding: 12px;
      border-bottom: 1px solid #e8ecf1;
      color: #333;
      font-family: "Bricolage Grotesque", sans-serif;
    }

    .notif-container td:nth-child(1),  
    .notif-container td:nth-child(3), 
    .notif-container td:nth-child(4),  
    .notif-container td:nth-child(5) { 
      text-align: center;
    }

    .notif-container tbody tr:nth-child(even) {
      background: #E8ECF1;
    }

    .notif-container tbody tr:hover {
      background: #B5CFD8;
      transition: background 0.3s ease;
    }

    .status-approved { 
      color: #28a745; 
      font-weight: bold; 
      padding: 6px 16px;
      border-radius: 20px;
      display: inline-block;
      font-size: 0.9rem;
    }
    
    .status-rejected { 
      color: #dc3545; 
      font-weight: bold; 
      padding: 6px 16px;
      border-radius: 20px;
      display: inline-block;
      font-size: 0.9rem;
    }
    
    .status-pending { 
      color: #ffc107; 
      font-weight: bold; 
      padding: 6px 16px;
      border-radius: 20px;
      display: inline-block;
      font-size: 0.9rem;
    }

    .code-display {
      padding: 8px 16px;
      border-radius: 6px;
      font-family: monospace;
      font-size: 16px;
      font-weight: bold;
      color: #7393A7;
      display: inline-block;
      margin-top: 5px;
      letter-spacing: 1px;
    }

    .rejection-reason {
      color: #721c24;
      font-style: italic;
      padding: 6px 12px;
      border-radius: 4px;
      display: inline-block;
      margin-top: 5px;
    }

    .waiting-text {
      color: #6C737E;
      font-style: italic;
    }

    @media (max-width: 768px) {
      .notif-container {
        padding: 15px;
        overflow-x: auto;
      }
      
      .notif-container table {
        font-size: 0.85rem;
      }
      
      .notif-container th,
      .notif-container td {
        padding: 8px;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <?php include 'sidebar.php'; ?>

  <section class="home-section">
    <div class="home-content">
      <i class='bx bx-menu'></i>
      <span><a href ="homepage.php" style="text-decoration: none; color: white; font-size: 1.5rem;" class="text fw-semibold">PharmaSee</span></a>
    </div>

    <div class="page-wrapper">
      <div class="notif-container">
        <div class="notif-header">
          <h2>Reservation Notifications</h2>
          <p>Track your medicine reservation status</p>
        </div>

        <?php if (isset($_GET['success'])): ?>
          <div class="success-msg">
            ✓ Reservation submitted successfully! Your request is now pending approval.
          </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
          <div class="error-msg">
            ✗ There was an error submitting your reservation. Please try again.
          </div>
        <?php endif; ?>

        <table>
          <thead>
            <tr>
              <th>ID</th>
              <th>Medicine</th>
              <th>Quantity</th>
              <th>Total Price</th>
              <th>Status</th>
              <th>Details</th>
            </tr>
          </thead>
          <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['reservation_id'] ?></td>
                <td><?= htmlspecialchars($row['medicine']) ?></td>
                <td><?= $row['quantity'] ?></td>
                <td>₱<?= number_format($row['price'] * $row['quantity'], 2) ?></td>
                <td>
                  <?php if ($row['status'] == "Approved"): ?>
                    <span class="status-approved">Approved</span>
                  <?php elseif ($row['status'] == "Rejected"): ?>
                    <span class="status-rejected">Rejected</span>
                  <?php else: ?>
                    <span class="status-pending">Pending</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php if ($row['status'] == "Approved" && !empty($row['code'])): ?>
                     <div style="margin-bottom: 5px;">
                       <strong style="color: #7393A7;">Reservation Code:</strong>
                       <span class="code-display"><?= htmlspecialchars($row['code']) ?></span>
                     </div>
                     <div style="margin-top: 8px; font-size: 14px; color: #28a745;">
                       Present this code at the pharmacy
                     </div>
                  <?php elseif ($row['status'] == "Rejected" && !empty($row['remarks'])): ?>
                     <div style="margin-bottom: 5px;">
                       <strong style="color: #dc3545;">Rejection Reason:</strong>
                     </div>
                     <span class="rejection-reason"><?= htmlspecialchars($row['remarks']) ?></span>
                  <?php else: ?>
                     <span class="waiting-text">
                       <i class='bx bx-time-five'></i> Waiting for approval
                     </span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr>
              <td colspan="6" style="text-align:center; color:#6C737E; padding: 40px;">
                <i class='bx bx-folder-open' style="font-size: 3rem; display: block; margin-bottom: 10px; opacity: 0.5;"></i>
                <strong>No reservations found</strong><br>
                <span style="font-size: 0.9rem;">Make a reservation to see it here!</span>
              </td>
            </tr>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <?php include 'footer.php'; ?>

  <script src="source/sidebar.js"></script>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>