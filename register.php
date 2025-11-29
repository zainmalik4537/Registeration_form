<?php
// Include database connection
include 'database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $first_name = trim($_POST['first_name']);
    $last_name = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $phone = trim($_POST['phone']);
    
    // Basic validation
    $errors = [];
    
    if (empty($first_name)) {
        $errors[] = "First name is required";
    }
    
    if (empty($last_name)) {
        $errors[] = "Last name is required";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Valid email is required";
    }
    
    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    // If no errors, proceed with registration
    if (empty($errors)) {
        // Check if email already exists
        $check_email = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $check_email->bind_param("s", $email);
        $check_email->execute();
        $check_email->store_result();
        
        if ($check_email->num_rows > 0) {
            $message = "Email already exists!";
            $type = "error";
        } else {
            // Hash password
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            // Insert user into database
            $stmt = $conn->prepare("INSERT INTO users (first_name, last_name, email, password, phone) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sssss", $first_name, $last_name, $email, $hashed_password, $phone);
            
            if ($stmt->execute()) {
                $message = "Registration successful!";
                $type = "success";
            } else {
                $message = "Error: " . $stmt->error;
                $type = "error";
            }
            
            $stmt->close();
        }
        
        $check_email->close();
    } else {
        $message = implode("<br>", $errors);
        $type = "error";
    }
    
    // Redirect back to form with message
    header("Location: index.php?message=" . urlencode($message) . "&type=" . $type);
    exit();
}

$conn->close();
?>