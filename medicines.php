<?php
include 'config/connection.php';
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] !== 'customer') {
    header("Location: dashboard.php");
    exit();
}

$sql = "SELECT * FROM medicine ORDER BY branch, medicine_name ASC";
$result = $conn->query($sql);

$branches = [];
while ($row = $result->fetch_assoc()) {
    $branches[$row['branch']][] = $row;
}

$searchQuery = isset($_GET['search']) ? trim($_GET['search']) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Medicines | PharmaSee</title>
    
    <!-- Styles -->
    <link rel="stylesheet" href="plugins/sidebar.css?v=3">
    <link rel="stylesheet" href="plugins/medicines.css?v=3">
    <link rel="stylesheet" href="plugins/footer.css?v=3">
    <link rel="icon" href="website_icon/favicon.png" type="image/png" sizes="64x64">
    
    <!-- Icons + Bootstrap -->
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&family=Tinos:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
</head>
<style>
    .sidebar {
        margin-top: -1% !important;
    }
    
    .card.search-highlight {
        animation: highlight-pulse 1.5s ease-in-out;
        border: 3px solid #7393A7 !important;
        box-shadow: 0 0 20px rgba(115, 147, 167, 0.6) !important;
        transform: scale(1.02);
        transition: transform 0.3s ease;
    }
    
    @keyframes highlight-pulse {
        0%, 100% {
            box-shadow: 0 0 20px rgba(115, 147, 167, 0.6);
        }
        50% {
            box-shadow: 0 0 30px rgba(115, 147, 167, 0.9);
        }
    }
    
    .search-result-banner {
        background: linear-gradient(135deg, #7393A7 0%, #B5CFD8 100%);
        color: white;
        padding: 20px;
        border-radius: 10px;
        margin-bottom: 30px;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    .search-result-banner h3 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 600;
    }
    
    .search-result-banner p {
        margin: 10px 0 0 0;
        font-size: 1rem;
        opacity: 0.9;
    }
    
    .no-results-message {
        background: #f8f9fa;
        border: 2px dashed #7393A7;
        border-radius: 10px;
        padding: 40px;
        text-align: center;
        margin: 30px 0;
    }
    
    .no-results-message i {
        font-size: 3rem;
        color: #7393A7;
        margin-bottom: 15px;
    }
    
    .home-content {
        overflow: visible !important;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 20px;
    }
    
    .search-container {
        position: relative;
        width: 300px;
        margin-left: auto;
    }
    
    .search-container input {
        width: 100%;
        padding: 10px 45px 10px 15px;
        border-radius: 25px;
        border: 2px solid #7393A7;
        background: #E8ECF1;
        font-size: 14px;
        transition: all 0.3s ease;
    }
    
    .search-container input:focus {
        outline: none;
        border-color: #B5CFD8;
        box-shadow: 0 0 10px rgba(115, 147, 167, 0.3);
    }
    
    .search-container button {
        position: absolute;
        right: 5px;
        top: 50%;
        transform: translateY(-50%);
        background: #7393A7;
        border: none;
        color: white;
        width: 35px;
        height: 35px;
        border-radius: 50%;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: background 0.3s ease;
    }
    
    .search-container button:hover {
        background: #B5CFD8;
    }

    .card.hidden-by-search {
        display: none !important;
    }

    /* Modal Styles */
    .modal {
        display: none;
        position: fixed;
        z-index: 1000;
        left: 0;
        top: 0;
        width: 100%;
        height: 100%;
        background-color: rgba(0,0,0,0.6);
        overflow: auto;
    }

    .modal-content {
        background: #fff;
        margin: 5% auto;
        padding: 25px;
        border-radius: 12px;
        width: 90%;
        max-width: 550px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        position: relative;
        animation: fadeIn 0.3s ease;
        max-height: 90vh;
        overflow-y: auto;
    }

    .close {
        color: #aaa;
        position: absolute;
        top: 10px;
        right: 15px;
        font-size: 28px;
        font-weight: bold;
        cursor: pointer;
        line-height: 1;
    }

    .close:hover { 
        color: #333; 
    }

    .modal-content h2 {
        text-align: center;
        color: #7393A7;
        margin: 0 0 15px 0;
        font-family: "Bricolage Grotesque", sans-serif;
    }

    label { 
        display: block; 
        margin-top: 10px; 
        color: #333; 
        font-weight: bold; 
        text-align: left;
        font-size: 14px;
    }

    input, textarea {
        width: calc(100% - 20px);
        padding: 10px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 6px;
        font-size: 14px;
        font-family: 'Tinos', serif;
        box-sizing: border-box;
    }

    textarea { 
        resize: vertical;
        min-height: 60px;
    }

    .file-input-wrapper {
        position: relative;
        margin-top: 5px;
    }

    .file-input-label {
        display: block;
        padding: 10px;
        border: 2px dashed #7393A7;
        border-radius: 6px;
        background: #f0f5fa;
        cursor: pointer;
        text-align: center;
        color: #7393A7;
        font-size: 14px;
        transition: 0.3s;
    }

    .file-input-label:hover {
        background: #e8f0fb;
        border-color: #5a7a8e;
    }

    #prescriptionPhoto {
        display: none;
    }

    .file-name {
        margin-top: 8px;
        padding: 8px;
        background: #e8f0fb;
        border-radius: 4px;
        font-size: 13px;
        color: #7393A7;
        display: none;
    }

    .file-name.show {
        display: block;
    }

    .photo-preview {
        margin-top: 10px;
        text-align: center;
    }

    .photo-preview img {
        max-width: 200px;
        max-height: 200px;
        border-radius: 6px;
        border: 1px solid #ccc;
    }

    .preview-box {
        margin-top: 15px;
        padding: 12px;
        border-radius: 8px;
        border: 1px solid #2a6fdb;
        background: #e8f0fb;
        text-align: left;
        font-size: 14px;
        line-height: 1.6;
    }

    .submit-btn {
        margin-top: 20px;
        width: 100%;
        background: #7393A7;
        color: #fff;
        font-size: 16px;
        font-weight: bold;
        border: none;
        border-radius: 6px;
        padding: 12px;
        cursor: pointer;
        transition: 0.3s;
        font-family: "Bricolage Grotesque", sans-serif;
    }

    .submit-btn:hover { 
        background: #4b6fa5; 
    }

    .submit-btn:disabled { 
        background: #ccc; 
        cursor: not-allowed;
        opacity: 0.6;
    }

    .popup {
        display: none;
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #fff;
        border-radius: 10px;
        padding: 30px;
        width: 90%;
        max-width: 350px;
        text-align: center;
        box-shadow: 0 6px 18px rgba(0,0,0,0.25);
        z-index: 2000;
    }

    .popup.success { 
        border: 2px solid #28a745; 
    }

    .popup.error { 
        border: 2px solid #dc3545; 
    }

    .popup .icon { 
        font-size: 48px; 
        margin-bottom: 10px; 
    }

    .popup .check { 
        color: #28a745; 
    }

    .popup .cross { 
        color: #dc3545; 
    }

    .popup button {
        margin-top: 15px; 
        padding: 10px 24px; 
        border: none; 
        border-radius: 6px; 
        cursor: pointer;
        font-family: "Bricolage Grotesque", sans-serif;
        font-weight: bold;
        font-size: 14px;
    }

    .popup.success button { 
        background: #28a745; 
        color: white; 
    }

    .popup.error button { 
        background: #dc3545; 
        color: white; 
    }

    @keyframes fadeIn {
        from {opacity: 0; transform: translateY(-20px);}
        to {opacity: 1; transform: translateY(0);}
    }
</style>
<body>
    <!-- Sidebar -->
    <?php include 'sidebar.php'; ?>

    <!-- Main Content -->
    <section class="home-section">
        <div class="home-content">
            <div style="display: flex; align-items: center; gap: 10px;">
                <i class='bx bx-menu'></i>
                <span><a href ="homepage.php" style="text-decoration: none; color: white; font-size: 1.5rem;" class="text fw-semibold">PharmaSee</a></span>
            </div>

            <!-- Search Bar -->
            <div class="search-container">
                <form action="medicines.php" method="GET" id="searchForm">
                    <input type="text" 
                           name="search" 
                           id="searchInput" 
                           placeholder="Search medicines..." 
                           value="<?php echo htmlspecialchars($searchQuery); ?>"
                           autocomplete="off">
                    <button type="submit">
                        <i class="bi bi-search"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="page-wrapper">
            <?php if (!empty($searchQuery)): ?>
            <!-- Search Result Banner -->
            <div class="search-result-banner">
                <h3>Search Results for "<?php echo htmlspecialchars($searchQuery); ?>"</h3>
                <p id="searchResultCount">Loading results...</p>
                <a href="medicines.php" style="color: white; text-decoration: underline; font-size: 0.9rem;">Clear Search</a>
            </div>
            <?php endif; ?>
            
            <!-- Global Branch Filter -->
            <div class="global-filter">
                <h2 class="global-filter-title">Select Branches to View</h2>
                <div class="branch-toggles">
                    <?php
                    $filter_branches = $conn->query("SELECT * FROM branches ORDER BY branch_id ASC");
                    $filter_index = 1;
                    
                    while($filter_branch = $filter_branches->fetch_assoc()):
                    ?>
                      <label class="branch-toggle active" for="branch<?php echo $filter_index; ?>-toggle">
                        <input type="checkbox" id="branch<?php echo $filter_index; ?>-toggle" checked>
                        <span><?php echo htmlspecialchars($filter_branch['branch_name']); ?> - <?php echo htmlspecialchars($filter_branch['branch_address']); ?></span>
                      </label>
                    <?php
                      $filter_index++;
                    endwhile;
                    ?>
                    
                    <button class="filter-btn" id="applyBranchFilter">Apply Filter</button>
                    <button class="toggle-all-btn" id="toggleAllBtn">Hide All</button>
                    <span class="filter-status" id="globalFilterStatus"></span>
                </div>
            </div>

            <!-- Dynamic Branches -->
            <?php 
            $branchIndex = 1;
            foreach ($branches as $branchName => $medicines): 
            ?>
            <div class="branch-container" data-branch-name="<?php echo htmlspecialchars($branchName); ?>">
                <div class="branch-header">
                    <h2 class="branch-title">PharmaSee <?php echo htmlspecialchars($branchName); ?></h2>
                </div>

                <div class="cards-container" id="cardsContainer<?php echo $branchIndex; ?>">
                <?php foreach ($medicines as $med): 
                    $medId = isset($med['id']) ? htmlspecialchars($med['id']) : (isset($med['medicine_id']) ? htmlspecialchars($med['medicine_id']) : '0');
                    $medName = isset($med['medicine_name']) ? htmlspecialchars($med['medicine_name']) : 'Unknown';
                    $medCategory = isset($med['category']) ? htmlspecialchars($med['category']) : 'Uncategorized';
                    $medCategoryLower = strtolower($medCategory);
                    $medImage = isset($med['image_path']) ? htmlspecialchars($med['image_path']) : 'uploads/default.jpg';
                    $medPriceNum = isset($med['price']) ? floatval($med['price']) : 0;
                    $medPrice = number_format($medPriceNum, 2);
                    $medPriceRaw = htmlspecialchars($medPriceNum);
                    $medQuantity = isset($med['quantity']) ? intval($med['quantity']) : 0;
                    
                    $isPrescription = (isset($med['prescription_required']) && $med['prescription_required'] === 'yes');
                    $prescriptionText = $isPrescription ? 'Doctor-prescribed Medication' : 'Non-prescribed Medication';
                    
                    if ($medQuantity <= 0) {
                        $statusClass = 'status-unavailable';
                        $statusText = 'Out of Stock';
                        $buttonDisabled = 'disabled';
                    } elseif ($medQuantity < 5) {
                        $statusClass = 'status-low-stock';
                        $statusText = 'Low Stock';
                        $buttonDisabled = '';
                    } else {
                        $statusClass = 'status-available';
                        $statusText = 'Available';
                        $buttonDisabled = '';
                    }
                ?>
                    <div class="card" 
                         data-category="<?php echo $medCategoryLower; ?>"
                         data-medicine-name="<?php echo $medName; ?>"
                         data-medicine-id="<?php echo $medId; ?>">
                        <div class="card-image">
                            <img src="<?php echo $medImage; ?>" alt="<?php echo $medName; ?>">
                        </div>
                        <div class="card-body">
                            <div class="card-title"><?php echo $medName; ?></div>
                            <div class="prescription-status"><?php echo $prescriptionText; ?></div>
                            <div class="card-category"><?php echo $medCategory; ?></div>
                            <div class="card-status <?php echo $statusClass; ?>"><?php echo $statusText; ?></div>
                            <div class="card-price">₱<?php echo $medPrice; ?></div>
                            <button class="reserve-button" data-id="<?php echo $medId; ?>" data-name="<?php echo $medName; ?>" data-price="<?php echo $medPriceRaw; ?>" data-prescription="<?php echo $isPrescription ? 'yes' : 'no'; ?>" <?php echo $buttonDisabled; ?>>Reserve</button>
                        </div>
                    </div>
                <?php endforeach; ?>
                </div>
            </div>
            <?php 
            $branchIndex++;
            endforeach; 
            ?>

            <!-- No Results Message -->
            <div class="no-results-message" id="noResultsMessage" style="display: none;">
                <i class="bi bi-search"></i>
                <h4>No medicines found</h4>
                <p>We couldn't find any medicines matching "<span id="noResultsQuery"></span>" in any branch.</p>
                <p>Try searching with a different keyword or <a href="medicines.php">browse all medicines</a>.</p>
            </div>
        </div>
    </section>

    <!-- Reservation Modal -->
    <div id="reservationModal" class="modal">
        <div class="modal-content">
            <span class="close" id="closeModal">&times;</span>
            <h2>Reserve Your Medicine</h2>
            <form id="reservationForm">
                <label for="fullname">Full Name</label>
                <input type="text" id="fullname" name="fullname" required>

                <label for="contact">Contact Number</label>
                <input type="tel" id="contact" name="contact" required pattern="[0-9]{10,11}">

                <input type="hidden" id="medicine" name="medicine">
                <input type="hidden" id="price" name="price">
                <input type="hidden" id="prescriptionRequired" name="prescriptionRequired">

                <label for="quantity">Quantity</label>
                <input type="number" id="quantity" name="quantity" value="1" min="1" required>

                <label for="notes">Additional Notes (Optional)</label>
                <textarea id="notes" name="notes" placeholder="Any special instructions..."></textarea>

                <!-- Prescription Photo Upload -->
                <div id="prescriptionSection" style="display: none;">
                    <label>Prescription Photo *</label>
                    <p style="font-size: 13px; color: #666; margin-top: 5px;">This medicine requires a valid prescription photo</p>
                    <div class="file-input-wrapper">
                        <label for="prescriptionPhoto" class="file-input-label">
                            Click to upload or drag and drop<br>
                            <span style="font-size: 12px;">(PNG, JPG, PDF - Max 5MB)</span>
                        </label>
                        <input type="file" id="prescriptionPhoto" name="prescriptionPhoto" accept="image/png,image/jpeg,application/pdf">
                        <div class="file-name" id="fileName"></div>
                    </div>
                    <div class="photo-preview" id="photoPreview"></div>
                </div>

                <div class="preview-box" id="previewBox"></div>

                <button type="submit" class="submit-btn" id="submitBtn">Submit Reservation</button>
            </form>
        </div>
    </div>

    <!-- Success Popup -->
    <div class="popup success" id="successPopup">
        <div class="icon check">✓</div>
        <h3 style="margin: 10px 0; color: #28a745;">Reservation Submitted!</h3>
        <p style="margin: 10px 0; color: #666;">Your reservation is waiting to be approved.</p>
        <p style="margin: 10px 0; color: #666;"><b>Reservation code</b> will be generated once confirmed.</p>
        <button onclick="closeSuccessPopup()">OK</button>
    </div>

    <!-- Error Popup -->
    <div class="popup error" id="errorPopup">
        <div class="icon cross">✕</div>
        <h3 style="margin: 10px 0; color: #dc3545;">Reservation Failed</h3>
        <p id="errorMessage" style="margin: 10px 0; color: #666;"></p>
        <button onclick="closeErrorPopup()">Try Again</button>
    </div>

    <!-- Footer -->
    <?php include 'footer.php'; ?>

    <!-- Scripts -->
    <script src="source/sidebar.js"></script>
    <script src="source/homepage.js"></script>
    <script>
document.addEventListener("DOMContentLoaded", function () {
    const modal = document.getElementById("reservationModal");
    const closeModalBtn = document.getElementById("closeModal");
    const previewBox = document.getElementById("previewBox");
    const successPopup = document.getElementById("successPopup");
    const errorPopup = document.getElementById("errorPopup");
    const form = document.getElementById("reservationForm");
    const submitBtn = document.getElementById("submitBtn");
    const prescriptionInput = document.getElementById("prescriptionPhoto");
    const fileNameDisplay = document.getElementById("fileName");
    const photoPreview = document.getElementById("photoPreview");
    const prescriptionSection = document.getElementById("prescriptionSection");

    let medName = "";
    let medPrice = 0;
    let prescriptionReq = false;

    // Initialize reserve buttons
    document.querySelectorAll(".reserve-button").forEach(button => {
        button.addEventListener("click", function() {
            if (this.disabled) return;
            
            medName = this.dataset.name;
            medPrice = parseFloat(this.dataset.price);
            prescriptionReq = this.dataset.prescription === "yes";

            document.getElementById("medicine").value = medName;
            document.getElementById("price").value = medPrice;
            document.getElementById("prescriptionRequired").value = prescriptionReq ? "yes" : "no";
            document.getElementById("quantity").value = 1;

            // Reset form fields
            document.getElementById("fullname").value = "";
            document.getElementById("contact").value = "";
            document.getElementById("notes").value = "";
            prescriptionInput.value = "";
            fileNameDisplay.textContent = "";
            fileNameDisplay.classList.remove("show");
            photoPreview.innerHTML = "";

            // Show/hide prescription section
            if (prescriptionReq) {
                prescriptionSection.style.display = "block";
                prescriptionInput.required = true;
            } else {
                prescriptionSection.style.display = "none";
                prescriptionInput.required = false;
            }

            updatePreview();
            modal.style.display = "block";
        });
    });

    // File upload handling
    prescriptionInput.addEventListener("change", function(e) {
        handleFileUpload(e.target.files[0]);
    });

    // Drag and drop
    const fileLabel = document.querySelector(".file-input-label");
    fileLabel.addEventListener("dragover", (e) => {
        e.preventDefault();
        fileLabel.style.background = "#d0e0f0";
    });
    fileLabel.addEventListener("dragleave", () => {
        fileLabel.style.background = "#f0f5fa";
    });
    fileLabel.addEventListener("drop", (e) => {
        e.preventDefault();
        fileLabel.style.background = "#f0f5fa";
        if (e.dataTransfer.files.length) {
            prescriptionInput.files = e.dataTransfer.files;
            handleFileUpload(e.dataTransfer.files[0]);
        }
    });

    function handleFileUpload(file) {
        if (!file) return;

        const maxSize = 5 * 1024 * 1024;
        const allowedTypes = ["image/png", "image/jpeg", "application/pdf"];

        if (!allowedTypes.includes(file.type)) {
            showError("Invalid file type. Please upload PNG, JPG, or PDF only.");
            prescriptionInput.value = "";
            fileNameDisplay.classList.remove("show");
            photoPreview.innerHTML = "";
            return;
        }

        if (file.size > maxSize) {
            showError("File size exceeds 5MB limit.");
            prescriptionInput.value = "";
            fileNameDisplay.classList.remove("show");
            photoPreview.innerHTML = "";
            return;
        }

        fileNameDisplay.textContent = `✓ ${file.name}`;
        fileNameDisplay.classList.add("show");

        if (file.type.startsWith("image/")) {
            const reader = new FileReader();
            reader.onload = (e) => {
                photoPreview.innerHTML = `<img src="${e.target.result}" alt="Prescription preview">`;
            };
            reader.readAsDataURL(file);
        } else {
            photoPreview.innerHTML = `<p style="font-size: 13px; color: #666;">PDF file ready to upload</p>`;
        }
    }

    function showError(message) {
        document.getElementById("errorMessage").textContent = message;
        errorPopup.style.display = "block";
    }

    // Close modal handlers
    closeModalBtn.onclick = function() { 
        modal.style.display = "none"; 
    };

    window.onclick = function(event) { 
        if (event.target === modal) {
            modal.style.display = "none";
        }
    };

    // Update preview
    function updatePreview() {
        const qty = parseInt(document.getElementById("quantity").value) || 1;
        const total = medPrice * qty;
        previewBox.style.display = "block";
        let previewText = `
            <b>You are reserving:</b> ${medName}<br>
            <b>Price:</b> ₱${medPrice.toFixed(2)} each<br>
            <b>Quantity:</b> ${qty}<br>
            <b>Total Price:</b> ₱${total.toFixed(2)}<br>
            <b>Reservation will expire in:</b> 72 hours<br>
            <i style="font-size: 12px; color: #666;">**Please claim your reserved medicine before expiration.**</i>
        `;
        if (prescriptionReq) {
            previewText += `<br><br><span style="color: #dc3545; font-weight: bold;">⚠ Prescription photo required</span>`;
        }
        previewBox.innerHTML = previewText;
    }

    document.getElementById("quantity").addEventListener("input", updatePreview);

    // Handle form submission
    form.addEventListener("submit", function(e) {
        e.preventDefault();

        if (prescriptionReq && !prescriptionInput.files.length) {
            showError("Prescription photo is required for this medicine.");
            return;
        }
        
        submitBtn.disabled = true;
        submitBtn.textContent = "Submitting...";

        const formData = new FormData(form);

        fetch("submit_reservation.php", {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === "success") {
                modal.style.display = "none";
                successPopup.style.display = "block";
                form.reset();
                setTimeout(() => {
                    location.reload();
                }, 2000);
            } else {
                document.getElementById("errorMessage").textContent = data.message || "An error occurred. Please try again.";
                errorPopup.style.display = "block";
            }
        })
        .catch(error => {
            console.error("Error:", error);
            document.getElementById("errorMessage").textContent = "Network error. Please check your connection and try again.";
            errorPopup.style.display = "block";
        })
        .finally(() => {
            submitBtn.disabled = false;
            submitBtn.textContent = "Submit Reservation";
        });
    });

    function closeSuccessPopup() {
        successPopup.style.display = "none";
    }

    function closeErrorPopup() {
        errorPopup.style.display = "none";
    }

    // Search Functionality
    const urlParams = new URLSearchParams(window.location.search);
    const searchQuery = urlParams.get('search');
    
    if (searchQuery && searchQuery.trim() !== '') {
        performSearch(searchQuery.trim());
    }

    function performSearch(query) {
        const searchLower = query.toLowerCase();
        const allCards = document.querySelectorAll('.card[data-medicine-name]');
        let foundCards = [];
        let totalFound = 0;

        allCards.forEach(card => {
            card.classList.remove('search-highlight');
            card.classList.remove('hidden-by-search');
        });

        allCards.forEach(card => {
            const medicineName = card.getAttribute('data-medicine-name');
            if (medicineName && medicineName.toLowerCase().includes(searchLower)) {
                card.classList.add('search-highlight');
                foundCards.push(card);
                totalFound++;
            } else {
                card.classList.add('hidden-by-search');
            }
        });

        const resultCount = document.getElementById('searchResultCount');
        if (resultCount) {
            if (totalFound > 0) {
                const branches = new Set();
                foundCards.forEach(card => {
                    const branchContainer = card.closest('.branch-container');
                    if (branchContainer) {
                        const branchName = branchContainer.getAttribute('data-branch-name');
                        if (branchName) branches.add(branchName);
                    }
                });
                resultCount.textContent = `Found ${totalFound} result${totalFound !== 1 ? 's' : ''} across ${branches.size} branch${branches.size !== 1 ? 'es' : ''}`;
            } else {
                resultCount.textContent = 'No results found';
            }
        }

        const noResultsMsg = document.getElementById('noResultsMessage');
        const noResultsQuery = document.getElementById('noResultsQuery');
        if (totalFound === 0) {
            noResultsMsg.style.display = 'block';
            noResultsQuery.textContent = query;
            document.querySelectorAll('.branch-container').forEach(bc => {
                bc.style.display = 'none';
            });
        } else {
            noResultsMsg.style.display = 'none';
        }

        if (foundCards.length > 0) {
            setTimeout(() => {
                const firstCard = foundCards[0];
                const branchContainer = firstCard.closest('.branch-container');
                
                if (branchContainer) {
                    branchContainer.style.display = 'block';
                    const allBranchContainers = document.querySelectorAll('.branch-container');
                    const branchIndex = Array.from(allBranchContainers).indexOf(branchContainer);
                    const branchCheckbox = document.getElementById(`branch${branchIndex + 1}-toggle`);
                    if (branchCheckbox) {
                        branchCheckbox.checked = true;
                    }
                }
                
                const cardTop = firstCard.getBoundingClientRect().top + window.pageYOffset - 120;
                window.scrollTo({
                    top: cardTop,
                    behavior: 'smooth'
                });

                firstCard.style.animation = 'none';
                setTimeout(() => {
                    firstCard.style.animation = 'highlight-pulse 1.5s ease-in-out';
                }, 10);
            }, 100);
        }
    }

    const searchForm = document.getElementById('searchForm');
    if (searchForm) {
        searchForm.addEventListener('submit', function(e) {
            const searchInput = document.getElementById('searchInput');
            if (!searchInput.value.trim()) {
                e.preventDefault();
                window.location.href = 'medicines.php';
            }
        });
    }

    function setupGlobalBranchFiltering() {
        const applyFilterBtn = document.getElementById('applyBranchFilter');
        const toggleAllBtn = document.getElementById('toggleAllBtn');
        const globalFilterStatus = document.getElementById('globalFilterStatus');
        
        const branchContainers = document.querySelectorAll('.branch-container');
        const branchToggles = document.querySelectorAll('.branch-toggle input[type="checkbox"]');
        const branchLabels = document.querySelectorAll('.branch-toggle');
        
        if (!applyFilterBtn || !toggleAllBtn || !globalFilterStatus || branchContainers.length === 0) {
            console.error('Missing filter elements');
            return;
        }

        let currentStates = [];
        branchToggles.forEach(toggle => {
            currentStates.push(toggle.checked);
        });

        function updateFilterStatusText() {
            let hasChanges = false;
            branchToggles.forEach((toggle, index) => {
                if (toggle.checked !== currentStates[index]) {
                    hasChanges = true;
                }
            });

            if (hasChanges) {
                globalFilterStatus.textContent = 'Click Apply Filter to update view';
                applyFilterBtn.classList.remove('active');
                applyFilterBtn.textContent = 'Apply Filter';
            } else {
                const visibleCount = currentStates.filter(state => state).length;
                const totalBranches = branchToggles.length;
                
                if (visibleCount === 0) {
                    globalFilterStatus.textContent = 'No branches visible';
                } else if (visibleCount === totalBranches) {
                    globalFilterStatus.textContent = 'Showing all branches';
                } else {
                    globalFilterStatus.textContent = `Showing ${visibleCount} of ${totalBranches} branches`;
                }
                applyFilterBtn.classList.add('active');
                applyFilterBtn.textContent = 'Filter Applied';
            }
        }

        function applyBranchFilter() {
            branchToggles.forEach((toggle, index) => {
                currentStates[index] = toggle.checked;
            });

            const urlParams = new URLSearchParams(window.location.search);
            const hasSearchQuery = urlParams.get('search');
            
            if (!hasSearchQuery) {
                branchContainers.forEach((container, index) => {
                    container.style.display = currentStates[index] ? 'block' : 'none';
                });
            }

            branchLabels.forEach((label, index) => {
                label.classList.toggle('active', currentStates[index]);
            });

            const allVisible = currentStates.every(state => state);
            const noneVisible = currentStates.every(state => !state);
            
            if (noneVisible) {
                toggleAllBtn.textContent = 'Show All';
            } else if (allVisible) {
                toggleAllBtn.textContent = 'Hide All';
            } else {
                toggleAllBtn.textContent = 'Show All';
            }

            updateFilterStatusText();
        }

        function toggleAllBranches() {
            const anyVisible = currentStates.some(state => state);
            const shouldHideAll = anyVisible;

            branchToggles.forEach((toggle, index) => {
                toggle.checked = !shouldHideAll;
            });

            applyBranchFilter();
        }

        branchToggles.forEach(toggle => {
            toggle.addEventListener('change', updateFilterStatusText);
        });
        
        applyFilterBtn.addEventListener('click', applyBranchFilter);
        toggleAllBtn.addEventListener('click', toggleAllBranches);

        applyBranchFilter();
    }

    setupGlobalBranchFiltering();
});
    </script>
</body>
</html>