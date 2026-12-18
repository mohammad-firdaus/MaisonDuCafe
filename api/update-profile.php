<?php
require_once '../config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $userId = $_SESSION['user_id'];
    $fullName = mysqli_real_escape_string($conn, $data['fullName']);
    $phone = mysqli_real_escape_string($conn, $data['phone'] ?? '');
    $address = mysqli_real_escape_string($conn, $data['address'] ?? '');
    
    $sql = "UPDATE users SET full_name = '$fullName', phone = '$phone', address = '$address' WHERE id = $userId";
    
    if (mysqli_query($conn, $sql)) {
        $_SESSION['user_name'] = $fullName;
        echo json_encode(['success' => true, 'message' => 'Profile updated successfully']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed']);
    }
}
?>
