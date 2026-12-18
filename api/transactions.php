<?php
ob_start();
require_once '../config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Create new transaction
    if (!isset($_SESSION['user_id'])) {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'Not authenticated']);
        exit;
    }

    $data = json_decode(file_get_contents('php://input'), true);

    $userId = $_SESSION['user_id'];
    $transactionId = 'TXN-' . time() . '-' . rand(1000, 9999);
    $subtotal = (float)$data['subtotal'];
    $tax = (float)$data['tax'];
    $total = (float)$data['total'];
    $paymentMethod = mysqli_real_escape_string($conn, $data['paymentMethod']);
    $paymentDetails = isset($data['paymentDetails']) ? mysqli_real_escape_string($conn, json_encode($data['paymentDetails'])) : '{}';
    $items = $data['items'];

    $methodMap = [
        'credit' => 'Credit Card',
        'debit'  => 'Debit Card',
        'cash'   => 'Cash on Delivery'
    ];

    $paymentMethod = $methodMap[$data['paymentMethod']] ?? $data['paymentMethod'];
    $paymentMethod = mysqli_real_escape_string($conn, $paymentMethod);


    // Insert transaction with payment details
    $sql = "INSERT INTO transactions (transaction_id, user_id, subtotal, tax, total, payment_method, payment_details) 
            VALUES ('$transactionId', $userId, $subtotal, $tax, $total, '$paymentMethod', '$paymentDetails')";

    if (mysqli_query($conn, $sql)) {
        $insertedId = mysqli_insert_id($conn);

        // Insert transaction items
        foreach ($items as $item) {
            $productName = mysqli_real_escape_string($conn, $item['name']);
            $productDesc = mysqli_real_escape_string($conn, $item['description'] ?? '');
            $productPrice = (float)$item['price'];
            $quantity = (int)$item['quantity'];
            $productId = (int)$item['id'];

            $itemSql = "INSERT INTO transaction_items (transaction_id, product_id, product_name, product_description, product_price, quantity) 
                        VALUES ($insertedId, $productId, '$productName', '$productDesc', $productPrice, $quantity)";
            mysqli_query($conn, $itemSql);
        }

        // Final response
        ob_clean();
        echo json_encode([
            'success' => true,
            'transactionId' => $transactionId
        ]);
    } else {
        ob_clean();
        echo json_encode(['success' => false, 'message' => 'Transaction failed: ' . mysqli_error($conn)]);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Get specific transaction by ID
    if (isset($_GET['id'])) {
        $transactionId = mysqli_real_escape_string($conn, $_GET['id']);

        $sql = "SELECT t.*, u.full_name, u.email 
                FROM transactions t 
                JOIN users u ON t.user_id = u.id 
                WHERE t.transaction_id = '$transactionId'";

        $result = mysqli_query($conn, $sql);

        if ($row = mysqli_fetch_assoc($result)) {
            // Get transaction items
            $itemsSql = "SELECT * FROM transaction_items WHERE transaction_id = " . $row['id'];
            $itemsResult = mysqli_query($conn, $itemsSql);
            $items = [];

            while ($item = mysqli_fetch_assoc($itemsResult)) {
                $items[] = [
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'product_description' => $item['product_description'],
                    'product_price' => (float)$item['product_price'],
                    'quantity' => (int)$item['quantity']
                ];
            }

            $transaction = [
                'transaction_id' => $row['transaction_id'],
                'user_id' => $row['user_id'],
                'customer_name' => $row['full_name'],
                'customer_email' => $row['email'],
                'subtotal' => (float)$row['subtotal'],
                'tax' => (float)$row['tax'],
                'total' => (float)$row['total'],
                'payment_method' => $row['payment_method'],
                'payment_details' => $row['payment_details'] ?? '{}',
                'status' => $row['status'],
                'created_at' => $row['created_at'],
                'items' => $items
            ];

            ob_clean();
            echo json_encode(['success' => true, 'transaction' => $transaction]);
        } else {
            ob_clean();
            echo json_encode(['success' => false, 'message' => 'Transaction not found']);
        }
        exit;
    }

    // Get all transactions (with optional filters)
    $all = isset($_GET['all']) && $_GET['all'] === 'true';
    if ($all) {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            ob_clean();
            echo json_encode([
                'success' => false,
                'message' => 'Unauthorized access'
            ]);
            exit;
        }
    }

    $userId = !$all && isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    $filter = $_GET['filter'] ?? 'all';

    $sql = "SELECT t.*, u.full_name, u.email 
            FROM transactions t 
            JOIN users u ON t.user_id = u.id ";

    if ($userId) {
        $sql .= " WHERE t.user_id = " . (int)$userId;
    }

    // Add date filter
    switch ($filter) {
        case 'daily':
            $sql .= ($userId ? " AND" : " WHERE") . " DATE(t.created_at) = CURDATE()";
            break;

        case 'weekly':
            $sql .= ($userId ? " AND" : " WHERE") . "
            YEARWEEK(t.created_at, 1) = YEARWEEK(CURDATE(), 1)";
            break;

        case 'monthly':
            $sql .= ($userId ? " AND" : " WHERE") . "
            MONTH(t.created_at) = MONTH(CURDATE()) 
            AND YEAR(t.created_at) = YEAR(CURDATE())";
            break;

        default:
            // all → no filter
            break;
    }


    $sql .= " ORDER BY t.created_at DESC";

    $result = mysqli_query($conn, $sql);
    $transactions = [];

    while ($row = mysqli_fetch_assoc($result)) {
        // Get transaction items
        $itemsSql = "SELECT * FROM transaction_items WHERE transaction_id = " . $row['id'];
        $itemsResult = mysqli_query($conn, $itemsSql);
        $items = [];

        while ($item = mysqli_fetch_assoc($itemsResult)) {
            $items[] = [
                'product_id' => $item['product_id'],
                'product_name' => $item['product_name'],
                'product_description' => $item['product_description'],
                'product_price' => (float)$item['product_price'],
                'quantity' => (int)$item['quantity']
            ];
        }

        $transactions[] = [
            'transaction_id' => $row['transaction_id'],
            'user_id' => $row['user_id'],
            'customer_name' => $row['full_name'],
            'customer_email' => $row['email'],
            'subtotal' => (float)$row['subtotal'],
            'tax' => (float)$row['tax'],
            'total' => (float)$row['total'],
            'payment_method' => $row['payment_method'],
            'payment_details' => $row['payment_details'] ?? '{}',
            'status' => $row['status'],
            'created_at' => $row['created_at'],
            'items' => $items
        ];
    }

    ob_clean();
    echo json_encode(['success' => true, 'transactions' => $transactions]);
}
