<?php require_once 'config.php';

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maison Du Café - Premium Coffee Shop</title>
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
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border-bottom: 2px solid #fcd34d;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .logo-container {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .logo-icon {
            position: relative;
        }

        .brand-text {
            font-size: 28px;
            font-weight: 600;
            color: #78350f;
            letter-spacing: 0.5px;
        }

        .brand-subtitle {
            font-size: 12px;
            color: #92400e;
            font-style: italic;
            letter-spacing: 2px;
        }

        .btn-elegant {
            padding: 12px 24px;
            border-radius: 9999px;
            transition: all 0.3s ease;
            font-weight: 500;
            border: none;
            cursor: pointer;
        }

        .btn-login {
            color: #78350f;
            background: transparent;
            border: 2px solid transparent;
        }

        .btn-login:hover {
            border-bottom: 2px solid #92400e;
        }

        .btn-register {
            background: linear-gradient(to right, #92400e, #c2410c);
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-register:hover {
            background: linear-gradient(to right, #78350f, #9a3412);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
        }

        .btn-cart {
            padding: 16px;
            background: #78350f;
            border-radius: 9999px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            position: relative;
            overflow: visible;
        }

        .btn-cart:hover {
            background: #92400e;
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
            transform: scale(1.05);
        }

        .cart-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            background: #ef4444;
            color: white;
            border-radius: 50%;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: bold;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                opacity: 1;
            }

            50% {
                opacity: 0.8;
            }
        }

        .hero-section {
            background: linear-gradient(135deg, rgba(120, 53, 15, 0.9), rgba(194, 65, 12, 0.9)),
                url('https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?w=1200') center/cover;
            padding: 100px 24px;
            text-align: center;
            color: white;
            margin-bottom: 48px;
        }

        .hero-title {
            font-size: 56px;
            font-weight: 600;
            margin-bottom: 16px;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 24px;
            opacity: 0.9;
            margin-bottom: 40px;
        }

        .search-container {
            max-width: 600px;
            margin: 0 auto;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 20px 60px 20px 24px;
            border: 2px solid #fcd34d;
            border-radius: 16px;
            font-size: 16px;
            outline: none;
            transition: all 0.3s ease;
        }

        .search-input:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }

        .search-icon {
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #92400e;
        }

        .categories-bar {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(8px);
            padding: 24px;
            border-radius: 24px;
            margin: 0 24px 48px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #fcd34d;
            overflow-x: auto;
            white-space: nowrap;
        }

        .category-btn {
            display: inline-block;
            padding: 12px 24px;
            margin: 0 8px;
            border-radius: 9999px;
            background: #fef3c7;
            color: #78350f;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
        }

        .category-btn:hover,
        .category-btn.active {
            background: linear-gradient(to right, #92400e, #c2410c);
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .products-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px 80px;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 32px;
        }

        .product-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            border: 1px solid #fcd34d;
            transition: all 0.3s ease;
        }

        .product-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
        }

        .product-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }

        .product-content {
            padding: 24px;
        }

        .product-name {
            font-size: 20px;
            font-weight: 600;
            color: #78350f;
            margin-bottom: 12px;
        }

        .product-description {
            color: #57534e;
            font-size: 14px;
            margin-bottom: 20px;
            line-height: 1.6;
        }

        .product-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 16px;
            border-top: 1px solid #fef3c7;
        }

        .product-price {
            font-size: 24px;
            font-weight: bold;
            color: #78350f;
        }

        .btn-add-cart {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background: linear-gradient(to right, #92400e, #c2410c);
            color: white;
            border-radius: 9999px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        .btn-add-cart:hover {
            background: linear-gradient(to right, #78350f, #9a3412);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
            transform: scale(1.05);
        }

        .footer-elegant {
            background: linear-gradient(to right, #78350f, #92400e);
            color: white;
            padding: 48px 24px;
            margin-top: 80px;
        }

        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }

        .footer-section h3 {
            font-size: 24px;
            margin-bottom: 16px;
        }

        .footer-section h4 {
            font-size: 18px;
            margin-bottom: 12px;
        }

        .footer-link {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            display: block;
            margin-bottom: 8px;
            transition: color 0.3s ease;
        }

        .footer-link:hover {
            color: #fcd34d;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 32px;
            margin-top: 32px;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
            opacity: 0.8;
        }

        .toast {
            position: fixed;
            top: 24px;
            right: 24px;
            background: #10b981;
            color: white;
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            z-index: 9999;
            display: none;
            animation: slideIn 0.3s ease;
        }

        @keyframes slideIn {
            from {
                transform: translateX(400px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
    </style>
</head>

<body>

    <!-- Header -->
    <header class="header-elegant">
        <div style="max-width: 1400px; margin: 0 auto; padding: 24px; display: flex; align-items: center; justify-content: space-between;">
            <div class="logo-container">
                <div class="logo-icon">
                    <img src="maison.jpg" alt="Maison Du Café Fresh Brew Logo" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover;">
                </div>
                <div>
                    <div class="brand-text">Maison Du Café</div>
                    <div class="brand-subtitle">CAFÉ PARISIEN</div>
                </div>
            </div>

            <div style="display: flex; align-items: center; gap: 24px;">
                <?php if (isset($_SESSION['user_id'])): ?>

                    <!-- Username (no redirect to dashboard) -->
                    <span class="btn-elegant btn-login">
                        <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong>
                    </span>

                    <!-- Explicit dashboard button -->
                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                        <a href="admin-dashboard.php" class="btn-elegant btn-login">
                            Admin Dashboard
                        </a>
                    <?php else: ?>
                        <a href="member-dashboard.php" class="btn-elegant btn-login">
                            My Dashboard
                        </a>
                    <?php endif; ?>

                    <!-- Logout -->
                    <a href="#" onclick="logout()" class="btn-elegant btn-login" style="color:#ef4444;">
                        Logout
                    </a>


                <?php else: ?>

                    <a href="login.php" class="btn-elegant btn-login">Login</a>
                    <a href="register.php" class="btn-elegant btn-register">Register</a>

                <?php endif; ?>

                <?php if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] === 'member'): ?>
                    <button onclick="handleCheckout()" class="btn-cart">
                        <svg width="24" height="24" fill="none" stroke="white" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 3h2l.4 2M7 13h10l4-8H5.4
                M7 13L5.4 5
                M7 13l-2.293 2.293
                c-.63.63-.184 1.707.707 1.707H17
                m0 0a2 2 0 100 4
                m-8 2a2 2 0 11-4 0" />
                        </svg>
                        <span id="cartCount" class="cart-badge" style="display:none;">0</span>
                    </button>
                <?php endif; ?>


            </div>

        </div>
    </header>

    <!-- Hero Section -->
    <div class="hero-section">
        <h1 class="hero-title">Welcome to Maison Du Café</h1>
        <p class="hero-subtitle">Premium Coffee & Pastries Crafted with Love</p>

        <div class="search-container">
            <input type="text"
                id="searchInput"
                class="search-input"
                placeholder="Search for coffee, pastries, and more..."
                onkeyup="filterProducts()">
            <svg class="search-icon" width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
        </div>
    </div>

    <!-- Categories -->
    <div class="categories-bar">
        <div id="categories"></div>
    </div>

    <!-- Products -->
    <div class="products-container">
        <div id="productsGrid" class="products-grid"></div>
        <div id="noProducts" style="display: none; text-align: center; padding: 64px 24px;">
            <p style="font-size: 24px; color: #78350f;">No products found matching your criteria.</p>
        </div>
    </div>

    <!-- Footer -->
    <footer class="footer-elegant">
        <div class="footer-content">

            <!-- Brand -->
            <div class="footer-section">
                <h3>Maison Du Café</h3>
                <p class="footer-tagline">
                    Premium coffee & pastries crafted with passion.<br>
                    Inspired by Parisian café culture.
                </p>
            </div>

            <!-- Contact -->
            <div class="footer-section">
                <h4>Contact Us</h4>
                <p>Universiti Malaysia Sarawak</p>
                <p>94300 Kota Samarahan, Sarawak</p>
                <p>📧 contact@maisoncafe.com</p>
                <p>📞 082 583 780</p>
            </div>

            <!-- Operating Info -->
            <div class="footer-section">
                <h4>Opening Hours</h4>
                <p>Monday – Friday</p>
                <p>9:00 AM – 6:00 PM</p>
                <p style="margin-top:8px;opacity:.85;">
                    ☕ Freshly brewed every day
                </p>
            </div>

        </div>

        <div class="footer-bottom">
            <p>
                © 2025 Maison Du Café · All rights reserved<br>
                <span class="footer-note">
                    This website is developed for academic purposes
                </span>
            </p>
        </div>
    </footer>


    <!-- Toast Notification -->
    <div id="toast" class="toast">
        <span id="toastMessage"></span>
    </div>

    <script>
        const isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;
        const userRole = <?php
                            if (!isset($_SESSION['user_id'])) {
                                echo "'public'";
                            } else {
                                echo "'" . $_SESSION['user_role'] . "'";
                            }
                            ?>;
    </script>
    <script src="public/js/app.js"></script>
    <script>
        function logout() {
            localStorage.removeItem('cart'); // 🔥 clear cart
            window.location.href = 'api/logout.php';
        }
    </script>
    <script>
        function handleCheckout() {
            if (!isLoggedIn) {
                // save redirect destination
                sessionStorage.setItem('redirect_after_login', 'checkout.php');
                window.location.href = 'login.php';
                return;
            }

            // logged in user
            window.location.href = 'checkout.php';
        }
    </script>

</body>

</html>