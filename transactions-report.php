<?php
require_once 'config.php';

// Admin only
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    die('Unauthorized');
}

$filter = $_GET['filter'] ?? 'all';

// Fetch transactions
$query = "SELECT t.*, u.full_name 
          FROM transactions t
          JOIN users u ON t.user_id = u.id";

switch ($filter) {
    case 'daily':
        $query .= " WHERE DATE(t.created_at) = CURDATE()";
        break;
    case 'weekly':
        $query .= " WHERE YEARWEEK(t.created_at, 1) = YEARWEEK(CURDATE(), 1)";
        break;
    case 'monthly':
        $query .= " WHERE MONTH(t.created_at) = MONTH(CURDATE()) 
                    AND YEAR(t.created_at) = YEAR(CURDATE())";
        break;
}

$query .= " ORDER BY t.created_at DESC";
$result = mysqli_query($conn, $query);

// ===== Summary =====
$totalRevenue = 0;
$totalRecords = 0;

while ($row = mysqli_fetch_assoc($result)) {
    $totalRevenue += $row['total'];
    $totalRecords++;
}
mysqli_data_seek($result, 0);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Transaction Report</title>
    <style>
        body {
            font-family: "Georgia", serif;
            color: #333;
            margin: 40px;
        }

        .header {
            text-align: center;
            margin-bottom: 28px;
            border-bottom: 3px solid #78350f;
            padding-bottom: 12px;
        }

        .header h1 {
            margin: 0;
            color: #78350f;
            font-size: 28px;
        }

        .header p {
            margin: 4px 0;
            font-size: 13px;
            color: #555;
        }

        .summary {
            display: flex;
            justify-content: space-between;
            margin: 24px 0;
            font-size: 14px;
        }

        .summary-box {
            padding: 14px 18px;
            border: 1px solid #ddd;
            border-radius: 8px;
            background: #fafafa;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }

        th {
            background: #fde68a;
            color: #78350f;
            padding: 12px;
            border-bottom: 2px solid #e5e5e5;
            text-align: left;
        }

        td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            vertical-align: top;
        }

        .transaction-row {
            background: #fdf6e3;
            font-weight: bold;
        }

        .items-table {
            width: 95%;
            margin: 10px auto 20px;
            font-size: 12px;
            border: 1px solid #eee;
        }

        .items-table th {
            background: #f5f5f5;
            color: #333;
            font-weight: 600;
            padding: 8px;
        }

        .items-table td {
            padding: 8px;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 40px;
            font-size: 11px;
            text-align: center;
            color: #777;
            border-top: 1px solid #ccc;
            padding-top: 10px;
        }

        @media print {
            body {
                margin: 20px;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <img src="maison.jpg" style="width:70px;margin-bottom:10px;">
        <h1>Maison Du Café</h1>
        <p><strong>Transaction Report</strong> — <?= ucfirst($filter) ?></p>
        <p>Generated on <?= date('d M Y, H:i') ?></p>
    </div>

    <div class="summary">
        <div class="summary-box">
            <strong>Report Type:</strong> <?= ucfirst($filter) ?><br>
            <strong>Total Transactions:</strong> <?= $totalRecords ?>
        </div>
        <div class="summary-box">
            <strong>Total Revenue</strong><br>
            <span style="font-size:18px;color:#78350f;">
                RM <?= number_format($totalRevenue, 2) ?>
            </span>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Transaction ID</th>
                <th>Customer</th>
                <th class="text-right">Total (RM)</th>
                <th>Payment</th>
                <th>Date</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $i = 1;
            while ($t = mysqli_fetch_assoc($result)):
                $itemsQ = mysqli_query(
                    $conn,
                    "SELECT * FROM transaction_items WHERE transaction_id = {$t['id']}"
                );
            ?>
                <tr class="transaction-row">
                    <td><?= $i++ ?></td>
                    <td><?= $t['transaction_id'] ?></td>
                    <td><?= htmlspecialchars($t['full_name']) ?></td>
                    <td class="text-right"><?= number_format($t['total'], 2) ?></td>
                    <td><?= ucfirst($t['payment_method']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($t['created_at'])) ?></td>
                </tr>

                <tr>
                    <td colspan="6">
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th class="text-right">Price (RM)</th>
                                    <th class="text-right">Qty</th>
                                    <th class="text-right">Subtotal (RM)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($item = mysqli_fetch_assoc($itemsQ)): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['product_name']) ?></td>
                                        <td class="text-right"><?= number_format($item['product_price'], 2) ?></td>
                                        <td class="text-right"><?= $item['quantity'] ?></td>
                                        <td class="text-right">
                                            <?= number_format($item['product_price'] * $item['quantity'], 2) ?>
                                        </td>
                                    </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <div class="footer">
        © <?= date('Y') ?> Maison Du Café — Internal Use Only
    </div>

    <script>
        window.onload = () => window.print();
    </script>

</body>

</html>