<?php
include 'config/connection.php';
include 'admin_sidebar.php';
session_start();

if (!isset($_SESSION['id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$result = $conn->query("SELECT * FROM reservations ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Notifications | PharmaSee</title>

<link rel="stylesheet" href="plugins/admin_sidebar.css?v=2">
<link rel="stylesheet" href="dashboard/dashboard.css?v=2">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:wght@400;600&family=Tinos:wght@400;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css" rel="stylesheet">

<style>
.table-container {
  background: white;
  border-radius: 16px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
  border: 1px solid #b5cfd8;
  padding: 30px;
  margin-top: 30px;
}

.table-container h2 {
  font-family: 'Tinos', serif;
  color: #6C737E;
  font-weight: 700;
  text-align: center;
  margin-bottom: 10px;
}

.table-container p {
  text-align: center;
  color: #6C737E;
  margin-bottom: 25px;
}

table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0;
  background: #fff;
  border-radius: 10px;
  overflow: hidden;
}

th {
  background-color: #7393A7;
  color: white;
  text-align: left;
  padding: 12px;
  font-weight: 600;
}

th:nth-child(4),
th:nth-child(5),
th:nth-child(6),
th:nth-child(7) {
  text-align: center;
}

td {
  padding: 12px;
  border-bottom: 1px solid #e8ecf1;
  color: #333;
  font-family: "Bricolage Grotesque", sans-serif;
}

td:nth-child(4),
td:nth-child(5),
td:nth-child(6),
td:nth-child(7) {
  text-align: center;
}

tr:nth-child(even) {
  background: #f6faff;
}

.status-approved { color: #3fa44b; font-weight: 600; }
.status-rejected { color: #c83f12; font-weight: 600; }
.status-pending { color: #6C737E; font-weight: 600; }

.btn {
  padding: 6px 12px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 0.9rem;
  transition: 0.3s;
  margin: 0 3px;
}

.btn.approve {
  background: #59AC77;
  color: white;
}

.btn.approve:hover {
  background: #4a9266;
}

.btn.reject {
  background: #C83F12;
  color: white;
}

.btn.reject:hover {
  background: #aa3310;
}

.btn.view-details {
  background: #7393A7;
  color: white;
  padding: 6px 10px;
  font-size: 0.85rem;
}

.btn.view-details:hover {
  background: #5a7a8e;
}

.prescription-badge {
  display: inline-block;
  background: #ffc107;
  color: #000;
  padding: 4px 8px;
  border-radius: 4px;
  font-size: 0.85rem;
  font-weight: 600;
}

/* Modal Styles */
.modal {
  display: none;
  position: fixed;
  z-index: 2000;
  left: 0;
  top: 0;
  width: 100%;
  height: 100%;
  background-color: rgba(0, 0, 0, 0.6);
  overflow: auto;
  animation: fadeIn 0.3s ease;
}

.modal-content {
  background: #fff;
  margin: 5% auto;
  padding: 30px;
  border-radius: 12px;
  width: 90%;
  max-width: 600px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.2);
  max-height: 90vh;
  overflow-y: auto;
}

.modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  border-bottom: 2px solid #e8ecf1;
  padding-bottom: 15px;
}

.modal-header h2 {
  color: #7393A7;
  font-family: 'Tinos', serif;
  margin: 0;
}

.close-modal {
  font-size: 28px;
  font-weight: bold;
  color: #aaa;
  cursor: pointer;
  border: none;
  background: none;
  padding: 0;
}

.close-modal:hover {
  color: #333;
}

.details-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 15px;
  margin-bottom: 20px;
}

.details-grid.full {
  grid-template-columns: 1fr;
}

.detail-item {
  background: #f6faff;
  padding: 15px;
  border-radius: 8px;
  border-left: 4px solid #7393A7;
}

.detail-label {
  font-weight: 600;
  color: #6C737E;
  font-size: 0.9rem;
  text-transform: uppercase;
  margin-bottom: 5px;
}

.detail-value {
  color: #333;
  font-size: 1rem;
}

.prescription-section {
  background: #fffbf0;
  border: 2px solid #ffc107;
  border-radius: 8px;
  padding: 15px;
  margin: 20px 0;
}

.prescription-section h3 {
  color: #ff9800;
  margin: 0 0 15px 0;
  font-size: 1rem;
}

.prescription-preview {
  border: 1px solid #ddd;
  border-radius: 8px;
  overflow: hidden;
  background: white;
  display: flex;
  justify-content: center;
  align-items: center;
  min-height: 250px;
}

.prescription-preview img {
  max-width: 100%;
  max-height: 400px;
  object-fit: contain;
}

.pdf-placeholder {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  color: #999;
}

.pdf-icon {
  font-size: 48px;
  margin-bottom: 10px;
}

.action-buttons {
  display: flex;
  gap: 10px;
  margin-top: 20px;
  border-top: 2px solid #e8ecf1;
  padding-top: 20px;
}

.action-buttons button {
  flex: 1;
}

.no-prescription {
  background: #e8f5e9;
  border: 1px solid #4caf50;
  color: #2e7d32;
  padding: 15px;
  border-radius: 8px;
  text-align: center;
  margin: 20px 0;
}

.action-cell {
  display: flex;
  align-items: center;
  justify-content: flex-start;
  gap: 8px;
  flex-wrap: wrap; 
  min-width: 180px; 
  text-align: center;
}

.action-cell small {
  display: block;
  margin-top: 5px;
}


@keyframes fadeIn {
  from {opacity: 0; transform: translateY(-20px);}
  to {opacity: 1; transform: translateY(0);}
}
</style>
</head>

<body>
  <section class="home-section">
    <div class="home-content">
      <i class='bx bx-menu'></i>
      <span class="text">PharmaSee</span>
    </div>

    <!-- Main Content -->
    <div class="dashboard-container">
      <div class="dashboard-grid" style="grid-template-columns: 1fr;">
        <div class="section-container table-container">
          <div class="section-header">
            <h2 class="section-title">Reservation Notifications</h2>
            <p class="section-subtitle">Manage all reservation requests made by users</p>
          </div>

          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Medicine</th>
                <th>Quantity</th>
                <th>Total Price</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['reservation_id'] ?></td>
                <td><?= htmlspecialchars($row['fullname']) ?></td>
                <td>
                  <?= htmlspecialchars($row['medicine']) ?>
                  <?php if ($row['prescription_photo']): ?>
                    <br><span class="prescription-badge">📋 Has Prescription</span>
                  <?php endif; ?>
                </td>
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
                <td class="action-cell">
                  <button class="btn view-details" onclick="viewDetails(<?= htmlspecialchars(json_encode($row)) ?>)">
                    <i class="bi bi-eye"></i> View
                  </button>
                  <?php if ($row['status'] == "Pending"): ?>
                    <button class="btn approve" onclick="approveReservation(<?= $row['reservation_id'] ?>)">Approve</button>
                    <button class="btn reject" onclick="rejectReservation(<?= $row['reservation_id'] ?>)">Reject</button>
                  <?php elseif ($row['status'] == "Approved"): ?>
                    <small><b>Code:</b> <?= htmlspecialchars($row['code']) ?></small>
                  <?php elseif ($row['status'] == "Rejected"): ?>
                    <small><i>Reason: <?= htmlspecialchars($row['remarks']) ?></i></small>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endwhile; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </section>

  <!-- Details Modal -->
  <div id="detailsModal" class="modal">
    <div class="modal-content">
      <div class="modal-header">
        <h2>Reservation Details</h2>
        <button class="close-modal" onclick="closeDetailsModal()">&times;</button>
      </div>

      <div class="details-grid">
        <div class="detail-item">
          <div class="detail-label">Reservation ID</div>
          <div class="detail-value" id="detailId">-</div>
        </div>
        <div class="detail-item">
          <div class="detail-label">Status</div>
          <div class="detail-value" id="detailStatus">-</div>
        </div>
      </div>

      <div class="details-grid">
        <div class="detail-item">
          <div class="detail-label">Full Name</div>
          <div class="detail-value" id="detailName">-</div>
        </div>
        <div class="detail-item">
          <div class="detail-label">Contact Number</div>
          <div class="detail-value" id="detailContact">-</div>
        </div>
      </div>

      <div class="details-grid full">
        <div class="detail-item">
          <div class="detail-label">Medicine</div>
          <div class="detail-value" id="detailMedicine">-</div>
        </div>
      </div>

      <div class="details-grid">
        <div class="detail-item">
          <div class="detail-label">Quantity</div>
          <div class="detail-value" id="detailQuantity">-</div>
        </div>
        <div class="detail-item">
          <div class="detail-label">Unit Price</div>
          <div class="detail-value" id="detailPrice">-</div>
        </div>
      </div>

      <div class="details-grid full">
        <div class="detail-item">
          <div class="detail-label">Total Price</div>
          <div class="detail-value" id="detailTotal">-</div>
        </div>
      </div>

      <div class="details-grid full">
        <div class="detail-item">
          <div class="detail-label">Additional Notes</div>
          <div class="detail-value" id="detailNotes" style="white-space: pre-wrap;">-</div>
        </div>
      </div>

      <!-- Prescription Section -->
      <div id="prescriptionContainer">
        <div class="prescription-section">
          <h3>📋 Prescription Photo</h3>
          <div class="prescription-preview" id="prescriptionPreview">
            <div class="pdf-placeholder">
              <div class="pdf-icon">📄</div>
              <span>PDF Preview</span>
            </div>
          </div>
          <div style="margin-top: 10px; text-align: center;">
            <a id="prescriptionDownload" href="#" download class="btn view-details" style="display: inline-block;">
              <i class="bi bi-download"></i> Download File
            </a>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="action-buttons" id="actionButtons">
        <button class="btn approve" onclick="approveFromModal()">✓ Approve</button>
        <button class="btn reject" onclick="rejectFromModal()">✕ Reject</button>
      </div>
    </div>
  </div>

  <script>
    let currentReservationId = null;

    function viewDetails(rowData) {
      currentReservationId = rowData.reservation_id;
      
      // Populate details
      document.getElementById("detailId").textContent = rowData.reservation_id;
      document.getElementById("detailName").textContent = rowData.fullname;
      document.getElementById("detailContact").textContent = rowData.contact_no;
      document.getElementById("detailMedicine").textContent = rowData.medicine;
      document.getElementById("detailQuantity").textContent = rowData.quantity;
      document.getElementById("detailPrice").textContent = "₱" + parseFloat(rowData.price).toFixed(2);
      document.getElementById("detailTotal").textContent = "₱" + (parseFloat(rowData.price) * rowData.quantity).toFixed(2);
      document.getElementById("detailNotes").textContent = rowData.notes || "(No additional notes)";

      // Status styling
      let statusHtml = rowData.status;
      if (rowData.status === "Approved") {
        statusHtml = '<span class="status-approved">✓ Approved</span> (Code: ' + rowData.code + ')';
      } else if (rowData.status === "Rejected") {
        statusHtml = '<span class="status-rejected">✕ Rejected</span><br><small>Reason: ' + rowData.remarks + '</small>';
      } else {
        statusHtml = '<span class="status-pending">⏳ Pending</span>';
      }
      document.getElementById("detailStatus").innerHTML = statusHtml;

      // Handle prescription section
      const prescriptionContainer = document.getElementById("prescriptionContainer");
      if (rowData.prescription_photo) {
        const fileExt = rowData.prescription_photo.split('.').pop().toLowerCase();
        const fileUrl = 'uploads/prescriptions/' + rowData.prescription_photo;
        const previewDiv = document.getElementById("prescriptionPreview");

        if (fileExt === 'pdf') {
          previewDiv.innerHTML = `
            <div class="pdf-placeholder">
              <div class="pdf-icon">📄</div>
              <span>PDF File</span>
            </div>
          `;
        } else {
          previewDiv.innerHTML = `<img src="${fileUrl}" alt="Prescription preview">`;
        }

        document.getElementById("prescriptionDownload").href = fileUrl;
        prescriptionContainer.style.display = "block";
      } else {
        prescriptionContainer.style.display = "none";
      }

      // Show/hide action buttons based on status
      const actionButtons = document.getElementById("actionButtons");
      if (rowData.status === "Pending") {
        actionButtons.style.display = "flex";
      } else {
        actionButtons.style.display = "none";
      }

      document.getElementById("detailsModal").style.display = "block";
    }

    function closeDetailsModal() {
      document.getElementById("detailsModal").style.display = "none";
    }

    function approveFromModal() {
      if (confirm("Approve this reservation?")) {
        window.location = "update_status.php?id=" + currentReservationId + "&action=approve";
      }
    }

    function rejectFromModal() {
      let reason = prompt("Enter reason for rejection:");
      if (reason) {
        window.location = "update_status.php?id=" + currentReservationId + "&action=reject&reason=" + encodeURIComponent(reason);
      }
    }

    function approveReservation(id) {
      if (confirm("Approve this reservation?")) {
        window.location = "update_status.php?id=" + id + "&action=approve";
      }
    }

    function rejectReservation(id) {
      let reason = prompt("Enter reason for rejection:");
      if (reason) {
        window.location = "update_status.php?id=" + id + "&action=reject&reason=" + encodeURIComponent(reason);
      }
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
      const modal = document.getElementById("detailsModal");
      if (event.target === modal) {
        modal.style.display = "none";
      }
    }
  </script>

  <script src="source/sidebar.js"></script>
  <script src="source/homepage.js"></script>
</body>
</html>