<?php
include 'config/connection.php';
include 'admin_sidebar.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== 'admin') {
    header("Location: homepage.php");
    exit();
}

// Handle delete request
if (isset($_GET['delete_id'])) {
    $delete_id = intval($_GET['delete_id']);

    $conn->query("DELETE FROM branch_inventory WHERE medicine_id = $delete_id");
    
    $conn->query("DELETE FROM medicine WHERE medicine_id = $delete_id");
    
    echo "<script>alert('Medicine deleted successfully!'); window.location='dashboard.php';</script>";
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['id'];
    $medicine_name = trim($_POST['medicine_name']);
    $category = $_POST['category'];
    $price = $_POST['price'];
    $branch = $_POST['branch'];
    $prescription_required = $_POST['prescription_required'];
    $quantity = (int) $_POST['quantity'];
    $image_path = '';

    if (isset($_FILES['medicineImage']) && $_FILES['medicineImage']['error'] === 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }

        $fileName = time() . "_" . basename($_FILES["medicineImage"]["name"]); // unique file name
        $targetFilePath = $targetDir . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["medicineImage"]["tmp_name"], $targetFilePath)) {
                $image_path = $targetFilePath;
            } else {
                echo "Error uploading the image.";
                exit();
            }
        } else {
            echo "Invalid file type. Only JPG, JPEG, PNG, and GIF are allowed.";
            exit();
        }
    }

    if (!empty($medicine_name)) {
        $stmt = $conn->prepare("INSERT INTO medicine (medicine_id, medicine_name, category, price, branch, prescription_required, quantity, image_path) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        if ($stmt) {
            $stmt->bind_param("issdssis", $medicine_id, $medicine_name, $category, $price, $branch, $prescription_required, $quantity, $image_path);
            if ($stmt->execute()) {
                $medicine_id = $stmt->insert_id;
                $stock_quantity = $quantity;

                if ($stock_quantity > 500) {
                    $stocks_status = 'Available';
                } elseif ($stock_quantity >= 100 && $stock_quantity <= 500) {
                    $stocks_status = 'Low';
                } else {
                    $stocks_status = 'Out of Stock';
                }

                $inv_stmt = $conn->prepare("INSERT INTO branch_inventory (medicine_id, stock_quantity, stocks_status) VALUES (?, ?, ?)");
                $inv_stmt->bind_param("iis", $medicine_id, $stock_quantity, $stocks_status);
                $inv_stmt->execute();
                $inv_stmt->close();

                header("Location: dashboard.php");
                exit();
            } else {
                echo "Error executing query: " . $stmt->error;
            }
            $stmt->close();
        } else {
            echo "Error preparing statement: " . $conn->error;
        }
    } else {
        echo "Medicine name cannot be empty.";
    }
}

// Fetch medicines AFTER form submission so list is always updated
$stmt = $conn->prepare("SELECT medicine_id, medicine_name, category, price, branch, prescription_required, quantity, image_path FROM medicine ORDER BY created_at DESC");
$stmt->execute();
$medicines = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Dashboard | PharmaSee</title>

  <link rel="stylesheet" href="plugins/branches.css?v=2">
  <link rel="stylesheet" href="plugins/admin_sidebar.css?v=2">
  <link rel="stylesheet" href="plugins/footer.css">
  <link rel="stylesheet" href="plugins/carousel.css">
  <link rel="stylesheet" href="dashboard/dashboard.css?v=2">
  <link rel="icon" href="website_icon/favicon.png" type="image/png" sizes="64x64">

  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <!-- Icons + Bootstrap -->
  <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css" crossorigin="anonymous"/>
  <link rel="stylesheet" href="dashboard/dashboard.css">
</head>
<body>
  <section class="home-section">
  <div class="home-content">
    <i class='bx bx-menu'></i>
    <span class="text">PharmaSee</span>
  </div>

  <div class="dashboard-container">
    <div class="dashboard-grid">
      <div>
        <div class="section-container">
          <div class="section-header d-flex justify-content-between align-items-center">
          <div>
        <h2 class="section-title">Medicine Inventory</h2>
        <p class="section-subtitle">Manage all available medicines in the pharmacy</p>
        </div>
      <div>
      <a href="generate_stock_report.php" target="_blank" class="btn btn-primary" style="background-color: #7393A7 !important; border:none; font-weight:500;">
      <i class="bi bi-file-earmark-pdf"></i> Generate Stock Report
    </a>
  </div>
</div>
          <table class="data-table">
            <thead>
              <tr>
                <th>#</th>
                <th>Medicine Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Branch</th>
                <th>Prescription</th>
                <th>Quantity</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $count = 1; 
                if($medicines->num_rows > 0):
                    while($row = $medicines->fetch_assoc()):
              ?>
                  <tr>
                    <th scope="row"><?= $count++; ?></th>
                    <td><?= htmlspecialchars($row['medicine_name']); ?></td>
                    <td><span class="prescription-badge"><?= htmlspecialchars($row['category']); ?></span></td>
                    <td>₱<?= number_format($row['price'], 2); ?></td>
                    <td><span class="branch-inline"><?= htmlspecialchars($row['branch']); ?></span></td>
                    <td><?= $row['prescription_required'] === 'yes' ? 'Required' : 'Not Required'; ?></td>
                    <td><?= htmlspecialchars($row['quantity']); ?></td>
                    <td>
                      <button class="btn btn-danger btn-sm" style="background-color: #BE3144;" onclick="confirmDelete(<?= $row['medicine_id']; ?>)">
                        <i class="bi bi-trash"></i> Delete
                      </button>
                    </td>
                  </tr>
              <?php 
                  endwhile;
                else:
              ?>
                  <tr>
                    <td colspan="8" class="text-center">No medicines available</td> 
                  </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <div>
        <div class="section-container">
          <div class="section-header">
            <h2 class="section-title">Add New Medicine</h2>
            <p class="section-subtitle">Add a new medicine to the inventory</p>
          </div>

          <form method="POST" action="dashboard.php" enctype="multipart/form-data">

            <div class="form-group">
              <label class="form-label" for="medicine_name">Medicine Name</label>
              <input type="text" class="form-control" id="medicine_name" name="medicine_name" required />
            </div>

            <div class="form-group">
              <label class="form-label" for="category">Category</label>
              <div class="dropdown">
                <select class="form-control" id="category" name="category" required>
                  <option disabled selected>Select category</option>
                  <option value="Antibiotics">Antibiotics</option>
                   <option value="Antiepileptic">Antiepileptic</option>
                  <option value="Antidepressants">Antidepressants</option>
                  <option value="Antihistamines">Antihistamines</option>
                  <option value="Antipsychotics">Antipsychotics</option>
                  <option value="Antivirals">Antivirals</option>
                  <option value="Blood-thinners">Blood-thinners</option>
                  <option value="Cardiovascular Drugs">Cardiovascular Drugs</option>
                  <option value="Diuretics">Diuretics</option>
                  <option value="Fever">Fever</option>
                  <option value="Fungal Infection">Fungal Infection</option>
                  <option value="Hypertension">Hypertension</option>
                  <option value="Hypnotics & Sedatives">Hypnotics & Sedatives</option>
                  <option value="Pain Relievers">Pain Relievers</option>
                  <option value="Rescue Inhalers">Rescue Inhalers</option>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="price">Price (₱)</label>
              <input type="number" step="0.01" min="0" class="form-control" id="price" name="price" required />
            </div>

            <div class="form-group">
              <label class="form-label" for="branch">Branch</label>
              <div class="dropdown">
                <select class="form-control" id="branch" name="branch" required>
                  <option disabled selected>Select branch</option>
                  <?php
                  $branch_result = $conn->query("SELECT branch_name FROM branches ORDER BY branch_id ASC");
                  while($branch = $branch_result->fetch_assoc()) {
                    echo '<option value="'.htmlspecialchars($branch['branch_name']).'">'.htmlspecialchars($branch['branch_name']).'</option>';
                  }
                  ?>
                </select>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label">Prescription Required</label>
              <div class="radio-group">
                <label for="prescription_yes">
                  <input type="radio" id="prescription_yes" name="prescription_required" value="yes" required /> Yes
                </label>
                <label for="prescription_no">
                  <input type="radio" id="prescription_no" name="prescription_required" value="no" /> No
                </label>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="quantity">Quantity</label>
              <div class="quantity-wrapper">
                <button type="button" onclick="updateQuantity(-1)">−</button>
                <input type="number" id="quantity" name="quantity" value="1" min="0" required />
                <button type="button" onclick="updateQuantity(1)">+</button>
              </div>
            </div>

            <div class="form-group">
              <label class="form-label" for="medicineImageInput">Upload Medicine Image</label>
              <input type="file" class="form-control" id="medicineImageInput" name="medicineImage" onchange="medicinePicture(event)" accept="image/*" required />
            </div>

            <div class="image-preview-container">
              <img id="medicineImagePreview" class="image-preview" alt="Medicine Image Preview" />
            </div>

            <button class="btn-primary" style="background-color: #7393a7 !important;" type="submit">Add Medicine</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
function confirmDelete(id) {
  if (confirm("Are you sure you want to delete this medicine? This will also remove it from the inventory and stock reports.")) {
    window.location.href = "dashboard.php?delete_id=" + id;
  }
}

function medicinePicture(event) {
  const preview = document.getElementById("medicineImagePreview");
  const file = event.target.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = (e) => {
      preview.src = e.target.result;
      preview.style.display = "block";
    };
    reader.readAsDataURL(file);
  }
}

function updateQuantity(change) {
  const qtyInput = document.getElementById("quantity");
  let value = parseInt(qtyInput.value) || 0;
  value += change;
  if (value < 0) value = 0;
  qtyInput.value = value;
}
</script>

<script src="source/sidebar.js"></script>
<script src="source/homepage.js"></script>
</body>
</html>
