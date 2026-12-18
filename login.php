<?php require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    if ($_SESSION['user_role'] === 'admin') {
        header('Location: admin-dashboard.php');
    } else {
        header('Location: member-dashboard.php');
    }
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Member Login - Maison Du Café</title>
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

        .login-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid #fcd34d;
            width: 100%;
            max-width: 500px;
            padding: 40px;
        }

        .logo-circle {
            width: 80px;
            height: 80px;
            background: linear-gradient(to right, #92400e, #c2410c);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 24px;
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
        }

        .login-title {
            font-size: 32px;
            color: #78350f;
            text-align: center;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .login-subtitle {
            text-align: center;
            color: #92400e;
            margin-bottom: 40px;
            font-size: 16px;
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
            background: linear-gradient(to right, #92400e, #c2410c);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            margin-top: 32px;
        }

        .btn-submit:hover {
            background: linear-gradient(to right, #78350f, #9a3412);
            box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
            transform: scale(1.02);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .divider {
            text-align: center;
            margin: 40px 0;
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
            color: #78350f;
            margin-bottom: 20px;
        }

        .footer-link {
            color: #92400e;
            text-decoration: none;
            font-weight: 600;
            border-bottom: 2px solid #fcd34d;
            padding-bottom: 2px;
            transition: all 0.3s ease;
        }

        .footer-link:hover {
            color: #78350f;
            border-bottom-color: #92400e;
        }

        .admin-link {
            text-align: center;
        }

        .admin-link a {
            color: #92400e;
            text-decoration: none;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            transition: color 0.3s ease;
        }

        .admin-link a:hover {
            color: #78350f;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <!-- Logo -->
        <div class="logo-circle">
            <svg width="48" height="48" fill="none" stroke="white" viewBox="0 0 24 24" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
            </svg>
        </div>

        <h2 class="login-title">Member Login</h2>
        <p class="login-subtitle">Welcome back</p>

        <!-- Form -->
        <form id="loginForm">
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email"
                    id="email"
                    class="form-input"
                    placeholder="your@email.com"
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

            <button type="submit" class="btn-submit">Sign In</button>
        </form>

        <!-- Divider -->
        <div class="divider">
            <span class="divider-text">or</span>
        </div>

        <!-- Footer -->
        <p class="footer-text">
            Don't have an account?
            <a href="register.php" class="footer-link">Register here</a>
        </p>

        <p class="admin-link">
            <a href="admin-login.php">
                <span>Admin Login</span>
                <span>→</span>
            </a>
        </p>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const submitBtn = e.target.querySelector('button[type="submit"]');

            const originalText = submitBtn.textContent;
            submitBtn.textContent = 'Signing in...';
            submitBtn.disabled = true;

            try {
                const response = await fetch('api/login.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        email,
                        password,
                        role: 'member'
                    })
                });

                const data = await response.json();

                if (data.success) {
                    const redirect = sessionStorage.getItem('redirect_after_login');
                    sessionStorage.removeItem('redirect_after_login');

                    window.location.href = redirect ? redirect : 'index.php';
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