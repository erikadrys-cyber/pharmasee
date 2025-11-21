<?php
session_start();

if (!isset($_SESSION['id'])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] === 'admin') {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PharmaSee</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,200..800&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Tinos:wght@400;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Tinos', serif;
      background-color: #f6faff;
      margin: 0;
      padding: 20px;
      text-align: center;
    }

    .medicine-card {
      border: 1px solid #ccc;
      padding: 15px;
      border-radius: 10px;
      margin-bottom: 15px;
      width: 250px;
      display: inline-block;
      vertical-align: top;
      background: #fff;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
    }
    .medicine-card h3 { margin: 0 0 5px; }
    .medicine-card p { margin: 0 0 10px; color: #444; }
    .medicine-card button {
      background: #7393A7;
      color: #fff;
      padding: 8px 15px;
      border: none;
      border-radius: 6px;
      cursor: pointer;
    }
    .medicine-card button:hover {
      background: #5a7a8e;
    }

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
      max-width: 400px;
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
    .close:hover { color: #333; }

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
    .submit-btn:hover { background: #4b6fa5; }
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
    .popup.success { border: 2px solid #28a745; }
    .popup.error { border: 2px solid #dc3545; }
    .popup .icon { font-size: 48px; margin-bottom: 10px; }
    .popup .check { color: #28a745; }
    .popup .cross { color: #dc3545; }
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
    .popup.success button { background: #28a745; color: white; }
    .popup.error button { background: #dc3545; color: white; }

    @keyframes fadeIn {
      from {opacity: 0; transform: translateY(-20px);}
      to {opacity: 1; transform: translateY(0);}
    }
  </style>
</head>
<body>
  <!-- Modal -->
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

  <script>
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
    function initReserveButtons() {
      document.querySelectorAll(".reserve-btn").forEach(button => {
        button.addEventListener("click", function() {
          medName = this.getAttribute("data-name");
          medPrice = parseFloat(this.getAttribute("data-price"));
          prescriptionReq = this.getAttribute("data-prescription") === "yes";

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
    }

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

      const maxSize = 5 * 1024 * 1024; // 5MB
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

      // Show preview for images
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

    // Initialize on page load
    initReserveButtons();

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
      .then(response => response.text())
      .then(result => {
        if (result === "success") {
          modal.style.display = "none";
          successPopup.style.display = "block";
          form.reset();
        } else {
          document.getElementById("errorMessage").textContent = result || "An error occurred. Please try again.";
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
      location.reload();
    }

    function closeErrorPopup() {
      errorPopup.style.display = "none";
    }
  </script>

</body>
</html>