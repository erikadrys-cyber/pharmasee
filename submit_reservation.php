<?php
include 'config/connection.php';
session_start();

header('Content-Type: application/json');

// Check if user is logged in
if (!isset($_SESSION['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'User not logged in']);
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $user_id = $_SESSION['id'];
        
        // Get user email from database
        $user_result = $conn->query("SELECT email FROM users WHERE user_id = $user_id");
        if (!$user_result) {
            throw new Exception("Database error: " . $conn->error);
        }
        
        $user_data = $user_result->fetch_assoc();
        $email = $user_data['email'] ?? '';
        
        // Get POST data
        $fullname = trim($_POST['fullname'] ?? '');
        $contact = trim($_POST['contact'] ?? '');
        $medicine = trim($_POST['medicine'] ?? '');
        $price = floatval($_POST['price'] ?? 0);
        $quantity = intval($_POST['quantity'] ?? 0);
        $notes = trim($_POST['notes'] ?? '');
        $prescription_required = trim($_POST['prescriptionRequired'] ?? 'no');
        
        // Validate inputs
        if (empty($fullname) || empty($contact) || empty($medicine)) {
            throw new Exception("Please fill in all required fields");
        }
        
        $prescription_photo = null;
        $upload_path = null;
        
        // Handle file upload if prescription is required
        if ($prescription_required === "yes") {
            if (!isset($_FILES['prescriptionPhoto']) || $_FILES['prescriptionPhoto']['error'] === UPLOAD_ERR_NO_FILE) {
                throw new Exception("Prescription photo is required for this medicine");
            }
            
            if ($_FILES['prescriptionPhoto']['error'] !== UPLOAD_ERR_OK) {
                throw new Exception("File upload failed");
            }
            
            $file = $_FILES['prescriptionPhoto'];
            $filename = $file['name'];
            $filesize = $file['size'];
            $filetmp = $file['tmp_name'];
            
            // File validation
            $max_size = 5 * 1024 * 1024; // 5MB
            $allowed_ext = array("png", "jpg", "jpeg", "pdf");
            $file_ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
            
            if (!in_array($file_ext, $allowed_ext)) {
                throw new Exception("Invalid file type. Only PNG, JPG, and PDF are allowed");
            }
            
            if ($filesize > $max_size) {
                throw new Exception("File size exceeds 5MB limit");
            }
            
            // Create unique filename
            $new_filename = time() . "_" . uniqid() . "." . $file_ext;
            $upload_path = "uploads/prescriptions/" . $new_filename;
            
            // Create directory if it doesn't exist
            if (!is_dir("uploads/prescriptions")) {
                mkdir("uploads/prescriptions", 0777, true);
            }
            
            // Move uploaded file
            if (!move_uploaded_file($filetmp, $upload_path)) {
                throw new Exception("Failed to save the uploaded file");
            }
            
            $prescription_photo = $new_filename;
        }
        
        // Insert reservation into database
        $sql = "INSERT INTO reservations 
                (user_id, fullname, medicine, price, quantity, notes, contact_no, email, prescription_photo, status, date_reserved) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'Pending', NOW())";
        
        $stmt = $conn->prepare($sql);
        
        if ($stmt === false) {
            if ($prescription_photo && file_exists($upload_path)) {
                unlink($upload_path);
            }
            throw new Exception("Database error: " . $conn->error);
        }
        
        $stmt->bind_param("issdissss", 
            $user_id,
            $fullname,
            $medicine,
            $price,
            $quantity,
            $notes,
            $contact,
            $email,
            $prescription_photo
        );
        
        if ($stmt->execute()) {
            echo json_encode(['status' => 'success', 'message' => 'Reservation submitted successfully']);
        } else {
            if ($prescription_photo && file_exists($upload_path)) {
                unlink($upload_path);
            }
            throw new Exception("Failed to insert reservation: " . $stmt->error);
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        if (isset($upload_path) && $upload_path && file_exists($upload_path)) {
            unlink($upload_path);
        }
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
    
    $conn->close();
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>