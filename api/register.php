<?php
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $fullName = mysqli_real_escape_string($conn, $data['fullName']);
    $email = mysqli_real_escape_string($conn, $data['email']);
    $password = $data['password'] ?? ''; // not escaped: only its hash goes into the query
    $phone = mysqli_real_escape_string($conn, $data['phone'] ?? '');
    $address = mysqli_real_escape_string($conn, $data['address'] ?? '');
    
    // Validate full name (only letters and spaces)
    if (!preg_match('/^[a-zA-Z\s]+$/', $fullName)) {
        echo json_encode(['success' => false, 'message' => 'Full name must contain only letters']);
        exit;
    }
    
    // Validate password
    if (!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&#])[A-Za-z\d@$!%*?&#]{6,8}$/D', $password)) {
        echo json_encode(['success' => false, 'message' => 'Password does not meet requirements']);
        exit;
    }
    
    // Check if email already exists
    $checkEmail = "SELECT id FROM users WHERE email = '$email'";
    $result = mysqli_query($conn, $checkEmail);
    
    if (mysqli_num_rows($result) > 0) {
        echo json_encode(['success' => false, 'message' => 'Email already registered']);
        exit;
    }
    
    // Hash the password; the plain text is never stored
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    
    // Insert user
    $sql = "INSERT INTO users (full_name, email, password, phone, address, role) 
            VALUES ('$fullName', '$email', '$passwordHash', '$phone', '$address', 'member')";
    
    if (mysqli_query($conn, $sql)) {
        echo json_encode(['success' => true, 'message' => 'Registration successful']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Registration failed: ' . mysqli_error($conn)]);
    }
}
?>


//testing push code baharu