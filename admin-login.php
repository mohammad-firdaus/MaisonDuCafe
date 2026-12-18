<?php require_once 'config.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Maison Du Café</title>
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
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        
        .admin-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 32px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            border: 2px solid #fcd34d;
            width: 100%;
            max-width: 500px;
            padding: 40px;
        }
        
        .logo-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(to bottom right, #78350f, #92400e);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
        }
        
        .admin-title {
            font-size: 32px;
            color: #78350f;
            text-align: center;
            margin-bottom: 12px;
            font-weight: 600;
        }
        
        .admin-subtitle {
            text-align: center;
            color: #92400e;
            margin-bottom: 32px;
            font-size: 14px;
        }
        
        .credentials-box {
            background: #fef3c7;
            border: 2px solid #fcd34d;
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 32px;
        }
        
        .credentials-box p {
            color: #78350f;
            margin-bottom: 12px;
            font-size: 14px;
        }
        
        .credentials-box p:last-child {
            margin-bottom: 0;
        }
        
        .credentials-box strong {
            color: #78350f;
            font-family: monospace;
        }
        
        .form-group {
            margin-bottom: 24px;
        }
        
        .form-label {
            display: block;
            color: #78350f;
            margin-bottom: 12px;
            font-weight: 500;
            font-size: 14px;
        }
        
        .form-input {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #fcd34d;
            border-radius: 16px;
            font-size: 16px;
            font-family: inherit;
            outline: none;
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        }
        
        .btn-submit {
            width: 100%;
            padding: 20px;
            background: linear-gradient(to right, #57534e, #78350f);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-top: 32px;
        }
        
        .btn-submit:hover {
            background: linear-gradient(to right, #44403c, #78350f);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
            transform: scale(1.02);
        }
        
        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }
        
        .divider {
            text-align: center;
            margin: 40px 0 20px;
            position: relative;
        }
        
        .divider::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            width: 100%;
            height: 1px;
            background: #fcd34d;
        }
        
        .divider-text {
            background: rgba(255, 255, 255, 0.95);
            padding: 0 16px;
            color: #92400e;
            position: relative;
            font-size: 14px;
        }
        
        .footer-text {
            text-align: center;
        }
        
        .footer-link {
            color: #92400e;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: color 0.3s ease;
        }
        
        .footer-link:hover {
            color: #78350f;
        }
    </style>
</head>
<body>
    
    <div class="admin-card">
        <!-- Logo -->
        <div class="logo-circle">
            <svg width="48" height="48" fill="none" stroke="white" viewBox="0 0 24 24" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
            </svg>
        </div>

        <h2 class="admin-title">Administrator Access</h2>
        <p class="admin-subtitle">Restricted Access</p>

        <!-- Credentials Box -->
        <div class="credentials-box">
            <p><strong>Default Credentials:</strong></p>
            <p>Email: <strong>admin@coffeeshop.com</strong></p>
            <p>Password: <strong>Admin@123</strong></p>
        </div>

        <!-- Form -->
        <form id="adminLoginForm">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" 
                       id="email" 
                       class="form-input" 
                       placeholder="admin@email.com" 
                       required>
            </div>

            <div class="form-group">
                <label class="form-label">Password</label>
                <input type="password" 
                       id="password" 
                       class="form-input" 
                       placeholder="••••••••" 
                       required>
            </div>

            <button type="submit" class="btn-submit">Admin Login</button>
        </form>

        <!-- Divider -->
        <div class="divider">
            <span class="divider-text">Navigation</span>
        </div>

        <!-- Footer -->
        <p class="footer-text">
            <a href="login.php" class="footer-link">
                <span>←</span>
                <span>Back to Member Login</span>
            </a>
        </p>
    </div>

    <script>
        document.getElementById('adminLoginForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const submitBtn = e.target.querySelector('button[type="submit"]');
            
            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Logging in...';
            submitBtn.disabled = true;
            
            try {
                const response = await fetch('api/login.php', {
                    method: 'POST',
                    headers: {'Content-Type': 'application/json'},
                    body: JSON.stringify({ email, password, role: 'admin' })
                });
                
                const data = await response.json();
                
                if (data.success) {
                    window.location.href = 'admin-dashboard.php';
                } else {
                    alert('❌ ' + data.message);
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }
            } catch (error) {
                alert('❌ Login failed. Please try again.');
                submitBtn.textContent = originalText;
                submitBtn.disabled = false;
            }
        });
    </script>
</body>
</html>
