<?php
require_once 'config.php';
require_once 'send_email.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'member') {
    header('Location: login.php');
    exit;
}

$transactionId = $_GET['id'] ?? '';
$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];

// Prevent duplicate email on refresh
if (!isset($_SESSION['email_sent_transactions'])) {
    $_SESSION['email_sent_transactions'] = [];
}

// Send email ONLY ONCE per transaction
if ($transactionId && !in_array($transactionId, $_SESSION['email_sent_transactions'])) {

    // Fetch transaction total securely (mysqli)
    $stmt = mysqli_prepare(
        $conn,
        "SELECT t.*, u.full_name, u.email
     FROM transactions t
     JOIN users u ON t.user_id = u.id
     WHERE t.transaction_id = ?"
    );
    mysqli_stmt_bind_param($stmt, "s", $transactionId);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($transaction = mysqli_fetch_assoc($result)) {

        // Fetch items
        $itemsSql = "SELECT product_name, product_price, quantity 
                 FROM transaction_items 
                 WHERE transaction_id = " . (int)$transaction['id'];
        $itemsResult = mysqli_query($conn, $itemsSql);

        $items = [];
        while ($item = mysqli_fetch_assoc($itemsResult)) {
            $items[] = $item;
        }

        // Build receipt HTML
        $receiptHtml = buildEmailReceipt($transaction, $items);

        $emailSent = sendPaymentEmail(
            $userEmail,
            $userName,
            $transaction['total'],
            $transactionId,
            $receiptHtml
        );

        if ($emailSent) {
            $_SESSION['email_sent_transactions'][] = $transactionId;
        }
    }


    mysqli_stmt_close($stmt);
}

function buildEmailReceipt($t, $items)
{
    $rows = '';
    foreach ($items as $item) {
        $rows .= "
        <tr>
            <td>{$item['product_name']}</td>
            <td align='center'>{$item['quantity']}</td>
            <td align='right'>RM" . number_format($item['product_price'], 2) . "</td>
            <td align='right'>RM" . number_format($item['product_price'] * $item['quantity'], 2) . "</td>
        </tr>";
    }

    return "
    <h2 style='color:#78350f;'>Maison Du Café – Receipt</h2>
    <p><strong>Receipt ID:</strong> {$t['transaction_id']}</p>
    <p><strong>Date:</strong> {$t['created_at']}</p>

    <table width='100%' cellpadding='8' cellspacing='0' border='1'>
        <tr style='background:#fef3c7;'>
            <th align='left'>Item</th>
            <th>Qty</th>
            <th align='right'>Price</th>
            <th align='right'>Total</th>
        </tr>
        {$rows}
    </table>

    <br>

    <table width='100%'>
        <tr><td>Subtotal</td><td align='right'>RM" . number_format($t['subtotal'], 2) . "</td></tr>
        <tr><td>Tax (8%)</td><td align='right'>RM" . number_format($t['tax'], 2) . "</td></tr>
        <tr style='font-weight:bold;'>
            <td>Total Paid</td>
            <td align='right'>RM" . number_format($t['total'], 2) . "</td>
        </tr>
    </table>

    <p style='margin-top:20px;'>Thank you for shopping with <strong>Maison Du Café</strong>.</p>
    ";
}


?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt - Maison Du Café</title>
    <link rel="stylesheet" href="public/css/w3.css">
    <link rel="stylesheet" href="public/css/custom.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Georgia', serif;
            background: linear-gradient(135deg, #fef3c7 0%, #fed7aa 50%, #e7e5e4 100%);
            min-height: 100vh;
            padding: 40px 24px;
        }

        .receipt-container {
            max-width: 900px;
            margin: 0 auto;
            background: white;
            border-radius: 24px;
            padding: 48px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border: 2px solid #fcd34d;
        }

        .receipt-header {
            text-align: center;
            border-bottom: 3px solid #fcd34d;
            padding-bottom: 32px;
            margin-bottom: 32px;
        }

        .brand-logo {
            width: 100px;
            height: 100px;
            background: linear-gradient(to right, #92400e, #c2410c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
        }

        .brand-name {
            font-size: 42px;
            color: #78350f;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .brand-subtitle {
            color: #92400e;
            font-style: italic;
            letter-spacing: 2px;
            margin-bottom: 24px;
        }

        .success-badge {
            display: inline-block;
            background: #d1fae5;
            color: #059669;
            padding: 12px 32px;
            border-radius: 9999px;
            font-weight: 600;
            font-size: 18px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 40px;
        }

        .info-box {
            background: #fef3c7;
            padding: 20px;
            border-radius: 16px;
            border: 1px solid #fcd34d;
        }

        .info-label {
            color: #92400e;
            font-size: 13px;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .info-value {
            color: #78350f;
            font-size: 16px;
            font-weight: 600;
        }

        .section-title {
            color: #78350f;
            font-size: 20px;
            font-weight: 600;
            margin: 32px 0 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid #fef3c7;
        }

        .items-table {
            width: 100%;
            margin-bottom: 32px;
            border-collapse: collapse;
        }

        .items-table th {
            background: #fef3c7;
            color: #78350f;
            padding: 16px;
            text-align: left;
            font-weight: 600;
            border-bottom: 2px solid #fcd34d;
        }

        .items-table td {
            padding: 16px;
            border-bottom: 1px solid #fef3c7;
            color: #57534e;
        }

        .items-table tr:last-child td {
            border-bottom: none;
        }

        .summary-section {
            background: #fef3c7;
            padding: 24px;
            border-radius: 16px;
            margin-bottom: 32px;
            border: 2px solid #fcd34d;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            color: #78350f;
            font-size: 16px;
        }

        .summary-row.total {
            border-top: 3px solid #92400e;
            margin-top: 16px;
            padding-top: 20px;
            font-size: 24px;
            font-weight: bold;
        }

        .payment-details {
            background: white;
            padding: 24px;
            border-radius: 16px;
            border: 2px solid #fcd34d;
            margin-bottom: 32px;
        }

        .payment-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            color: #57534e;
        }

        .payment-row strong {
            color: #78350f;
        }

        .actions {
            display: flex;
            gap: 16px;
            justify-content: center;
            margin-top: 40px;
        }

        .btn {
            padding: 16px 32px;
            border-radius: 12px;
            border: none;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: linear-gradient(to right, #92400e, #c2410c);
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-primary:hover {
            background: linear-gradient(to right, #78350f, #9a3412);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
        }

        .btn-secondary {
            background: white;
            color: #78350f;
            border: 2px solid #fcd34d;
        }

        .btn-secondary:hover {
            background: #fef3c7;
        }

        .footer-note {
            text-align: center;
            color: #92400e;
            font-style: italic;
            margin-top: 40px;
            padding-top: 24px;
            border-top: 2px solid #fef3c7;
        }

        @media print {
            @page {
                size: A4;
                margin: 12mm;
            }

            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }

            body {
                background: #fffaf3 !important;
                padding: 0 !important;
                font-size: 11px;
            }

            .receipt-container {
                max-width: 100% !important;
                padding: 20px !important;
                border-radius: 14px !important;
                border: 1px solid #fcd34d !important;
                box-shadow: none !important;
            }

            /* Header */
            .receipt-header {
                padding-bottom: 16px;
                margin-bottom: 20px;
                border-bottom: 2px dashed #fcd34d;
            }

            .brand-logo {
                width: 60px;
                height: 60px;
                margin-bottom: 12px;
                background: linear-gradient(to right, #92400e, #c2410c) !important;
            }

            .brand-name {
                font-size: 26px;
                color: #78350f !important;
            }

            .brand-subtitle {
                font-size: 11px;
                letter-spacing: 1px;
                margin-bottom: 10px;
            }

            .success-badge {
                font-size: 13px;
                padding: 6px 20px;
                background: #dcfce7 !important;
                color: #166534 !important;
            }

            /* Info section */
            .info-grid {
                gap: 12px;
                margin-bottom: 20px;
            }

            .info-box {
                padding: 10px;
                border-radius: 10px;
                background: #fef3c7 !important;
                border: 1px solid #fde68a;
            }

            .info-label {
                font-size: 10px;
            }

            .info-value {
                font-size: 12px;
            }

            /* Items table */
            .items-table {
                margin-bottom: 20px;
            }

            .items-table th {
                padding: 10px;
                font-size: 11px;
                background: #fef3c7 !important;
            }

            .items-table td {
                padding: 10px;
                font-size: 11px;
            }

            /* Summary */
            .summary-section {
                padding: 14px;
                border-radius: 12px;
                background: #fef3c7 !important;
                border: 1px solid #fde68a;
                margin-bottom: 20px;
            }

            .summary-row {
                font-size: 12px;
                padding: 6px 0;
            }

            .summary-row.total {
                font-size: 16px;
                padding-top: 10px;
                margin-top: 10px;
            }

            /* Payment details */
            .payment-details {
                padding: 14px;
                border-radius: 12px;
                border: 1px solid #fde68a;
                background: #fffaf3 !important;
            }

            .payment-row {
                font-size: 11px;
                padding: 6px 0;
            }

            /* Footer */
            .footer-note {
                margin-top: 20px;
                padding-top: 12px;
                font-size: 11px;
                border-top: 1px dashed #fcd34d;
            }

            /* Hide buttons */
            .actions {
                display: none !important;
            }
        }


        @media (max-width: 768px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .receipt-container {
                padding: 24px;
            }
        }
    </style>
</head>

<body>

    <div class="receipt-container">
        <div class="receipt-header">
            <div class="brand-logo">
                <svg width="60" height="60" fill="none" stroke="white" viewBox="0 0 24 24" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
                </svg>
            </div>
            <div class="brand-name">Maison Du Café</div>
            <div class="brand-subtitle">CAFÉ PARISIEN</div>
            <div class="success-badge">✓ Payment Successful</div>
        </div>

        <div id="receiptDetails"></div>

        <div class="footer-note">
            <p style="font-size: 18px; margin-bottom: 8px;">Thank you for your purchase!</p>
            <p>We hope to see you again soon at Maison Du Café.</p>
            <p style="margin-top: 16px; font-size: 14px;">123 Coffee Street, New York, NY 10001 | contact@maisoncafe.com | +1 (555) 123-4567</p>
        </div>

        <div class="actions">
            <button class="btn btn-primary" onclick="window.print()">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                </svg>
                Print Receipt
            </button>
            <button class="btn btn-secondary" onclick="window.location.href='index.php'">
                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                </svg>
                Return to Shop
            </button>
        </div>
    </div>

    <script>
        const transactionId = '<?php echo htmlspecialchars($transactionId); ?>';

        async function loadReceipt() {
            try {
                const response = await fetch(`api/transactions.php?id=${transactionId}`);
                const data = await response.json();

                if (data.success && data.transaction) {
                    renderReceipt(data.transaction);
                } else {
                    document.getElementById('receiptDetails').innerHTML = '<p style="color: #ef4444; text-align: center; padding: 40px;">Receipt not found</p>';
                }
            } catch (error) {
                console.error('Error loading receipt:', error);
                document.getElementById('receiptDetails').innerHTML = '<p style="color: #ef4444; text-align: center; padding: 40px;">Error loading receipt</p>';
            }
        }

        function renderReceipt(transaction) {
            const date = new Date(transaction.created_at);
            const paymentDetails = transaction.payment_details ? JSON.parse(transaction.payment_details) : {};

            let html = `
                <div class="info-grid">
                    <div class="info-box">
                        <div class="info-label">Receipt Number</div>
                        <div class="info-value">#${transaction.transaction_id}</div>
                    </div>
                    <div class="info-box">
                        <div class="info-label">Date & Time</div>
                        <div class="info-value">${date.toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' })}<br>${date.toLocaleTimeString('en-US')}</div>
                    </div>
                    <div class="info-box">
                        <div class="info-label">Customer Name</div>
                        <div class="info-value"><?php echo htmlspecialchars($userName); ?></div>
                    </div>
                    <div class="info-box">
                        <div class="info-label">Email</div>
                        <div class="info-value"><?php echo htmlspecialchars($userEmail); ?></div>
                    </div>
                </div>

                <h3 class="section-title">Order Items</h3>
                <table class="items-table">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th style="text-align: center;">Quantity</th>
                            <th style="text-align: right;">Unit Price</th>
                            <th style="text-align: right;">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        ${transaction.items.map(item => `
                            <tr>
                                <td><strong>${item.product_name}</strong></td>
                                <td style="text-align: center;">${item.quantity}</td>
                                <td style="text-align: right;">RM${parseFloat(item.product_price).toFixed(2)}</td>
                                <td style="text-align: right;"><strong>RM${(item.product_price * item.quantity).toFixed(2)}</strong></td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>

                <div class="summary-section">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>RM${parseFloat(transaction.subtotal).toFixed(2)}</span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (8%)</span>
                        <span>RM${parseFloat(transaction.tax).toFixed(2)}</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total Paid</span>
                        <span>RM${parseFloat(transaction.total).toFixed(2)}</span>
                    </div>
                </div>

                <h3 class="section-title">Payment Information</h3>
                <div class="payment-details">
                    ${renderPaymentDetails(transaction.payment_method, paymentDetails)}
                </div>
            `;

            document.getElementById('receiptDetails').innerHTML = html;
        }

        function renderPaymentDetails(method, details) {
            let html = `
                <div class="payment-row">
                    <strong>Payment Method:</strong>
                    <span>${details.method || (method === 'credit' ? 'Credit Card' : method === 'debit' ? 'Debit Card' : 'Cash on Delivery')}</span>
                </div>
            `;

            if (method === 'credit' || method === 'debit') {
                html += `
                    <div class="payment-row">
                        <strong>Cardholder Name:</strong>
                        <span>${details.cardholderName || 'N/A'}</span>
                    </div>
                    <div class="payment-row">
                        <strong>Card Number:</strong>
                        <span>${details.cardNumber || 'N/A'}</span>
                    </div>
                    <div class="payment-row">
                        <strong>Expiry Date:</strong>
                        <span>${details.expiryDate || 'N/A'}</span>
                    </div>
                `;
                if (details.address) {
                    html += `
                        <div class="payment-row">
                            <strong>Billing Address:</strong>
                            <span>${details.address}</span>
                        </div>
                    `;
                }
            } else if (method === 'cash') {
                html += `
                    <div class="payment-row">
                        <strong>Customer Name:</strong>
                        <span>${details.customerName || 'N/A'}</span>
                    </div>
                    <div class="payment-row">
                        <strong>Phone Number:</strong>
                        <span>${details.phoneNumber || 'N/A'}</span>
                    </div>
                    <div class="payment-row">
                        <strong>Delivery Address:</strong>
                        <span>${details.deliveryAddress || 'N/A'}</span>
                    </div>
                `;
            }

            html += `
                <div class="payment-row" style="margin-top: 12px; padding-top: 12px; border-top: 1px solid #fef3c7;">
                    <strong>Transaction Status:</strong>
                    <span style="color: #059669; font-weight: 600;">✓ COMPLETED</span>
                </div>
            `;

            return html;
        }

        if (transactionId) {
            loadReceipt();
        } else {
            document.getElementById('receiptDetails').innerHTML = '<p style="color: #ef4444; text-align: center; padding: 40px;">No transaction ID provided</p>';
        }
    </script>
</body>

</html>