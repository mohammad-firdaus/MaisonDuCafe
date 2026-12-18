<?php
require_once '../config.php';

header('Content-Type: application/json');

// Admin only
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $sql = "SELECT id, full_name, email, phone, address, created_at FROM users WHERE role = 'member' ORDER BY created_at DESC";
    $result = mysqli_query($conn, $sql);
    
    $members = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $members[] = [
            'id' => $row['id'],
            'full_name' => $row['full_name'],
            'email' => $row['email'],
            'phone' => $row['phone'],
            'address' => $row['address'],
            'created_at' => $row['created_at']
        ];
    }
    
    echo json_encode(['success' => true, 'members' => $members]);
}
?>
