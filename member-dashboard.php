<?php 
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'member') {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Dashboard - Maison Du Café</title>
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
        }
        
        .header-elegant {
            background: white;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            border-bottom: 2px solid #fcd34d;
        }
        
        .tabs {
            display: flex;
            gap: 8px;
            padding: 24px;
            background: rgba(255, 255, 255, 0.5);
            border-bottom: 1px solid #fcd34d;
        }
        
        .tab-btn {
            padding: 12px 24px;
            background: white;
            border: 2px solid #fcd34d;
            border-radius: 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            color: #78350f;
            font-weight: 500;
        }
        
        .tab-btn.active {
            background: linear-gradient(to right, #92400e, #c2410c);
            color: white;
            border-color: #92400e;
        }
        
        .tab-content {
            display: none;
            padding: 40px 24px;
        }
        
        .tab-content.active {
            display: block;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .profile-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 24px;
            padding: 40px;
            border: 1px solid #fcd34d;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            display: block;
            color: #78350f;
            margin-bottom: 12px;
            font-weight: 500;
        }
        
        .form-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #fcd34d;
            border-radius: 16px;
            font-size: 16px;
            font-family: inherit;
        }
        
        .form-input:disabled {
            background: #fef3c7;
            color: #92400e;
        }
        
        .btn {
            padding: 16px 32px;
            border-radius: 12px;
            border: none;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .btn-primary {
            background: linear-gradient(to right, #92400e, #c2410c);
            color: white;
        }
        
        .btn-secondary {
            background: white;
            color: #78350f;
            border: 2px solid #fcd34d;
        }
        
        .transactions-list {
            display: grid;
            gap: 16px;
        }
        
        .transaction-card {
            background: white;
            padding: 24px;
            border-radius: 16px;
            border: 1px solid #fcd34d;
        }
    </style>
</head>
<body>

    <header class="header-elegant">
        <div style="max-width: 1200px; margin: 0 auto; padding: 24px; display: flex; align-items: center; justify-content: space-between;">
            <h1 style="font-size: 28px; color: #78350f;">Welcome, <?php echo htmlspecialchars($userName); ?></h1>
            <div style="display: flex; gap: 16px;">
                <a href="index.php" style="color: #92400e; text-decoration: none; padding: 12px 24px;">Home</a>
                <a href="api/logout.php" style="color: #ef4444; text-decoration: none; padding: 12px 24px;">Logout</a>
            </div>
        </div>
    </header>

    <div class="tabs">
        <div style="max-width: 1200px; margin: 0 auto; width: 100%; display: flex; gap: 8px;">
            <button class="tab-btn active" onclick="switchTab('profile')">Profile</button>
            <button class="tab-btn" onclick="switchTab('transactions')">Transaction History</button>
        </div>
    </div>

    <div class="container">
        <!-- Profile Tab -->
        <div id="profile" class="tab-content active">
            <div class="profile-card">
                <h2 style="color: #78350f; margin-bottom: 32px; font-size: 24px;">My Profile</h2>
                
                <form id="profileForm">
                    <div class="form-group">
                        <label class="form-label">Full Name</label>
                        <input type="text" id="fullName" class="form-input" value="<?php echo htmlspecialchars($userName); ?>">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" id="email" class="form-input" value="<?php echo htmlspecialchars($userEmail); ?>" disabled>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" id="phone" class="form-input" placeholder="+1 (555) 123-4567">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Address</label>
                        <textarea id="address" class="form-input" rows="3" placeholder="Your delivery address"></textarea>
                    </div>

                    <div style="display: flex; gap: 16px; margin-top: 32px;">
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                        <button type="button" class="btn btn-secondary" onclick="loadProfile()">Cancel</button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Transactions Tab -->
        <div id="transactions" class="tab-content">
            <div class="profile-card">
                <h2 style="color: #78350f; margin-bottom: 32px; font-size: 24px;">Transaction History</h2>
                <div id="transactionsList" class="transactions-list"></div>
            </div>
        </div>
    </div>

    <script>
        let currentTab = 'profile';

        function switchTab(tab) {
            currentTab = tab;
            
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));
            
            event.target.classList.add('active');
            document.getElementById(tab).classList.add('active');
            
            if (tab === 'transactions') {
                loadTransactions();
            } else if (tab === 'profile') {
                loadProfile();
            }
        }

        async function loadProfile() {
            try {
                const response = await fetch('api/get-user.php');
                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('fullName').value = data.user.full_name || '';
                    document.getElementById('email').value = data.user.email || '';
                    document.getElementById('phone').value = data.user.phone || '';
                    document.getElementById('address').value = data.user.address || '';
                }
            } catch (error) {
                console.error('Error loading profile:', error);
            }
        }

        async function loadTransactions() {
            try {
                const response = await fetch('api/transactions.php');
                const data = await response.json();
                
                if (data.success && data.transactions.length > 0) {
                    renderTransactions(data.transactions);
                } else {
                    document.getElementById('transactionsList').innerHTML = '<p style="text-align: center; color: #92400e;">No transactions yet</p>';
                }
            } catch (error) {
                console.error('Error loading transactions:', error);
            }
        }

        function renderTransactions(transactions) {
            const html = transactions.map(t => {
                const date = new Date(t.created_at);
                return `
                    <div class="transaction-card">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 16px;">
                            <div>
                                <div style="font-weight: 600; color: #78350f; margin-bottom: 4px;">Transaction #${t.transaction_id}</div>
                                <div style="color: #92400e; font-size: 14px;">${date.toLocaleDateString()} ${date.toLocaleTimeString()}</div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 24px; font-weight: bold; color: #78350f;">RM${parseFloat(t.total).toFixed(2)}</div>
                                <div style="color: #92400e; font-size: 14px;">${t.payment_method === 'credit' ? 'Credit Card' : 'Cash'}</div>
                            </div>
                        </div>
                        <div style="border-top: 1px solid #fef3c7; padding-top: 16px;">
                            <strong style="color: #78350f;">Items:</strong>
                            ${t.items.map(item => `
                                <div style="display: flex; justify-content: space-between; padding: 8px 0; color: #57534e;">
                                    <span>${item.product_name} × ${item.quantity}</span>
                                    <span>RM${(item.product_price * item.quantity).toFixed(2)}</span>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                `;
            }).join('');
            
            document.getElementById('transactionsList').innerHTML = html;
        }

        document.getElementById('profileForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                fullName: document.getElementById('fullName').value,
                phone: document.getElementById('phone').value,
                address: document.getElementById('address').value
            };
            
            try {
                const response = await fetch('api/update-profile.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(formData)
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert('✅ Profile updated successfully!');
                } else {
                    alert('❌ Update failed: ' + data.message);
                }
            } catch (error) {
                alert('❌ Update failed. Please try again.');
            }
        });

        loadProfile();
    </script>
</body>
</html>
