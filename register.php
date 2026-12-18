<?php require_once 'config.php';

if (isset($_SESSION['user_id'])) {
    header('Location: index.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Maison Du Café</title>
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

        .register-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 32px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.15);
            border: 1px solid #fcd34d;
            width: 100%;
            max-width: 600px;
            padding: 40px;
            max-height: 90vh;
            overflow-y: auto;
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

        .register-title {
            font-size: 32px;
            color: #78350f;
            text-align: center;
            margin-bottom: 12px;
            font-weight: 600;
        }

        .register-subtitle {
            text-align: center;
            color: #92400e;
            margin-bottom: 40px;
            font-size: 16px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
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

        .form-input,
        .form-textarea {
            width: 100%;
            padding: 16px 20px;
            border: 2px solid #fcd34d;
            border-radius: 16px;
            font-size: 16px;
            font-family: inherit;
            outline: none;
            transition: all 0.3s ease;
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-input:focus,
        .form-textarea:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        }

        .form-input.error {
            border-color: #ef4444;
        }

        .error-message {
            color: #ef4444;
            font-size: 12px;
            margin-top: 8px;
            display: none;
        }

        .error-message.show {
            display: block;
        }

        .password-requirements {
            background: #fef3c7;
            border-radius: 16px;
            padding: 20px;
            margin-top: 16px;
        }

        .password-requirements p {
            font-weight: 500;
            color: #78350f;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .requirement-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #57534e;
            margin-bottom: 8px;
            font-size: 14px;
            transition: color 0.3s ease;
        }

        .requirement-item.valid {
            color: #059669;
        }

        .requirement-icon {
            width: 16px;
            height: 16px;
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
            color: #78350f;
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
    </style>
</head>

<body>

    <div class="register-card">
        <!-- Logo -->
        <div class="logo-circle">
            <svg width="48" height="48" fill="none" stroke="white" viewBox="0 0 24 24" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7"></path>
            </svg>
        </div>

        <h2 class="register-title">Create an Account</h2>
        <p class="register-subtitle">Join Maison Du Café</p>

        <!-- Form -->
        <form id="registerForm">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Full Name *</label>
                    <input type="text"
                        id="fullName"
                        class="form-input"
                        placeholder="John Doe"
                        required>
                    <p id="fullNameError" class="error-message"></p>
                </div>

                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email"
                        id="email"
                        class="form-input"
                        placeholder="your@email.com"
                        required>
                    <p id="emailError" class="error-message"></p>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Password *</label>
                <input type="password"
                    id="password"
                    class="form-input"
                    placeholder="••••••••"
                    required>

                <div class="password-requirements">
                    <p>Password Requirements:</p>
                    <div class="requirement-item" id="check-length">
                        <span class="requirement-icon">❌</span>
                        <span>6-8 characters</span>
                    </div>
                    <div class="requirement-item" id="check-uppercase">
                        <span class="requirement-icon">❌</span>
                        <span>One uppercase letter</span>
                    </div>
                    <div class="requirement-item" id="check-number">
                        <span class="requirement-icon">❌</span>
                        <span>One number</span>
                    </div>
                    <div class="requirement-item" id="check-special">
                        <span class="requirement-icon">❌</span>
                        <span>One special character</span>
                    </div>
                    <div class="requirement-item" id="check-space">
                        <span class="requirement-icon">❌</span>
                        <span>No spaces</span>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Confirm Password *</label>
                <input type="password"
                    id="confirmPassword"
                    class="form-input"
                    placeholder="••••••••"
                    required>
                <p id="confirmPasswordError" class="error-message"></p>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Phone Number *</label>
                    <input type="tel"
                        id="phone"
                        class="form-input"
                        placeholder="+60123456789"
                        pattern="\+6\d{10,11}"
                        maxlength="13"
                        onkeypress="return /[0-9+]/.test(String.fromCharCode(event.which))"
                        required>
                    <p id="phoneError" class="error-message"></p>

                    <div class="password-requirements" style="margin-top: 12px;">
                        <p>Phone Format (Malaysia):</p>
                        <div class="requirement-item" id="phone-requirement">
                            <span class="requirement-icon">❌</span>
                            <span>+6 followed by 10-11 digits</span>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Address</label>
                    <input type="text"
                        id="address"
                        class="form-input"
                        placeholder="123 Main Street">
                </div>
            </div>

            <button type="submit" class="btn-submit">Register</button>
        </form>

        <!-- Divider -->
        <div class="divider">
            <span class="divider-text">or</span>
        </div>

        <!-- Footer -->
        <p class="footer-text">
            Already have an account?
            <a href="login.php" class="footer-link">Login</a>
        </p>
    </div>

    <script src="public/js/register.js"></script>
</body>

</html>