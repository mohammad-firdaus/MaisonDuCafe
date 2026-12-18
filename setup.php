<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Database Setup - Maison Du Café</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        
        .setup-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 32px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            border: 2px solid #fcd34d;
            width: 100%;
            max-width: 800px;
            padding: 40px;
        }
        
        h1 {
            font-size: 32px;
            color: #78350f;
            text-align: center;
            margin-bottom: 12px;
        }
        
        .subtitle {
            text-align: center;
            color: #92400e;
            margin-bottom: 40px;
        }
        
        .section {
            background: #fef3c7;
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
        }
        
        .section h2 {
            color: #78350f;
            margin-bottom: 16px;
            font-size: 20px;
        }
        
        .step {
            background: white;
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 12px;
            border-left: 4px solid #92400e;
        }
        
        .step-number {
            background: #92400e;
            color: white;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: bold;
            margin-right: 12px;
        }
        
        code {
            background: #1f2937;
            color: #10b981;
            padding: 2px 8px;
            border-radius: 4px;
            font-family: monospace;
        }
        
        .success {
            background: #d1fae5;
            color: #065f46;
            padding: 16px;
            border-radius: 12px;
            border-left: 4px solid #10b981;
            margin-bottom: 24px;
        }
        
        .error {
            background: #fee2e2;
            color: #991b1b;
            padding: 16px;
            border-radius: 12px;
            border-left: 4px solid #ef4444;
            margin-bottom: 24px;
        }
        
        .btn {
            background: linear-gradient(to right, #92400e, #c2410c);
            color: white;
            padding: 16px 32px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-block;
            text-decoration: none;
            text-align: center;
        }
        
        .btn:hover {
            background: linear-gradient(to right, #78350f, #9a3412);
            transform: scale(1.02);
        }
        
        .btn-block {
            display: block;
            width: 100%;
            margin-top: 24px;
        }
        
        .credentials {
            background: white;
            padding: 16px;
            border-radius: 12px;
            margin-top: 12px;
        }
        
        .credential-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #fcd34d;
        }
        
        .credential-row:last-child {
            border-bottom: none;
        }
        
        .label {
            font-weight: 600;
            color: #78350f;
        }
        
        .value {
            font-family: monospace;
            color: #92400e;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <h1>🎉 Database Setup</h1>
        <p class="subtitle">Maison Du Café - Coffee Shop Management System</p>
        
        <?php
        // Database configuration
        $host = 'localhost';
        $user = 'root';
        $pass = '';
        $dbname = 'coffee_shop_db';
        
        // Try to connect to MySQL
        $conn = @mysqli_connect($host, $user, $pass);
        
        if (!$conn) {
            echo '<div class="error">';
            echo '<strong>❌ Cannot connect to MySQL</strong><br>';
            echo 'Error: ' . mysqli_connect_error() . '<br><br>';
            echo 'Please make sure XAMPP is running and MySQL service is started.';
            echo '</div>';
        } else {
            echo '<div class="success">';
            echo '<strong>✅ Successfully connected to MySQL!</strong>';
            echo '</div>';
            
            // Check if database exists
            $db_selected = @mysqli_select_db($conn, $dbname);
            
            if (!$db_selected) {
                echo '<div class="section">';
                echo '<h2>📋 Setup Instructions</h2>';
                echo '<div class="step">';
                echo '<span class="step-number">1</span>';
                echo '<strong>Open phpMyAdmin</strong> - Go to <code>http://localhost/phpmyadmin</code>';
                echo '</div>';
                echo '<div class="step">';
                echo '<span class="step-number">2</span>';
                echo '<strong>Import Database</strong> - Click on "Import" tab';
                echo '</div>';
                echo '<div class="step">';
                echo '<span class="step-number">3</span>';
                echo '<strong>Choose File</strong> - Select the <code>database.sql</code> file from your project folder';
                echo '</div>';
                echo '<div class="step">';
                echo '<span class="step-number">4</span>';
                echo '<strong>Click Go</strong> - Wait for the import to complete';
                echo '</div>';
                echo '<div class="step">';
                echo '<span class="step-number">5</span>';
                echo '<strong>Refresh this page</strong> - Once import is complete';
                echo '</div>';
                echo '</div>';
            } else {
                echo '<div class="success">';
                echo '<strong>✅ Database exists and is ready!</strong>';
                echo '</div>';
                
                // Check tables
                $tables = ['users', 'products', 'transactions', 'transaction_items'];
                $all_tables_exist = true;
                
                echo '<div class="section">';
                echo '<h2>📊 Database Tables</h2>';
                
                foreach ($tables as $table) {
                    $result = @mysqli_query($conn, "SELECT 1 FROM $table LIMIT 1");
                    if ($result) {
                        echo '<div class="step">✅ Table <code>' . $table . '</code> exists</div>';
                    } else {
                        echo '<div class="step">❌ Table <code>' . $table . '</code> not found</div>';
                        $all_tables_exist = false;
                    }
                }
                echo '</div>';
                
                if ($all_tables_exist) {
                    // Check for admin user
                    $admin_check = mysqli_query($conn, "SELECT * FROM users WHERE role = 'admin' LIMIT 1");
                    
                    echo '<div class="section">';
                    echo '<h2>👤 Default Admin Credentials</h2>';
                    echo '<div class="credentials">';
                    echo '<div class="credential-row"><span class="label">Email:</span> <span class="value">admin@coffeeshop.com</span></div>';
                    echo '<div class="credential-row"><span class="label">Password:</span> <span class="value">Admin@123</span></div>';
                    echo '</div>';
                    
                    if (mysqli_num_rows($admin_check) > 0) {
                        echo '<p style="margin-top: 16px; color: #059669;">✅ Admin account is ready!</p>';
                    } else {
                        echo '<p style="margin-top: 16px; color: #dc2626;">⚠️ Admin account not found. Please re-import the database.</p>';
                    }
                    echo '</div>';
                    
                    // Check products
                    $product_count = mysqli_query($conn, "SELECT COUNT(*) as count FROM products");
                    $count = mysqli_fetch_assoc($product_count)['count'];
                    
                    echo '<div class="section">';
                    echo '<h2>☕ Products</h2>';
                    echo '<p style="color: #78350f;">Found <strong>' . $count . '</strong> products in the database.</p>';
                    echo '</div>';
                    
                    echo '<a href="index.php" class="btn btn-block">🚀 Go to Homepage</a>';
                    echo '<a href="login.php" class="btn btn-block" style="background: linear-gradient(to right, #059669, #047857); margin-top: 12px;">🔐 Login as Member</a>';
                    echo '<a href="admin-login.php" class="btn btn-block" style="background: linear-gradient(to right, #57534e, #78350f); margin-top: 12px;">👨‍💼 Admin Login</a>';
                }
            }
            
            mysqli_close($conn);
        }
        ?>
        
        <div class="section" style="margin-top: 40px;">
            <h2>📝 Quick Guide</h2>
            <div class="step">
                <strong>Member Registration:</strong> Passwords must be 6-8 characters with uppercase, number, and special character (@$!%*?&#)
            </div>
            <div class="step">
                <strong>Shopping:</strong> Members can browse products, add to cart, and checkout
            </div>
            <div class="step">
                <strong>Admin Panel:</strong> Manage members, products, and view transaction reports
            </div>
        </div>
    </div>
</body>
</html>
