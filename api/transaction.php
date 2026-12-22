<?php
ob_start();
require_once '../config.php';
require_once __DIR__ . '/../transaction_queries.php';

// Shape one fetchTransactions() row for the JSON response
function formatTransaction($row)
{
    $items = [];
    foreach ($row['items'] as $item) {
        $items[] = [
            'product_id' => $item['product_id'],
            'product_name' => $item['product_name'],
            'product_description' => $item['product_description'],
            'product_price' => (float)$item['product_price'],
            'quantity' => (int)$item['quantity']
        ];
    }

    return [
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
        $found = fetchTransactions($conn, 'all', null, $_GET['id']);

        if ($found) {
            ob_clean();
            echo json_encode(['success' => true, 'transaction' => formatTransaction($found[0])]);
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

    $transactions = array_map('formatTransaction', fetchTransactions($conn, $filter, $userId));

    ob_clean();
    echo json_encode(['success' => true, 'transactions' => $transactions]);
}
