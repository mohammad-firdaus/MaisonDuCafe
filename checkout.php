<?php 
require_once 'config.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'member') {
    header('Location: login.php');
    exit;
}

$userName = $_SESSION['user_name'];
$userEmail = $_SESSION['user_email'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Maison Du Café</title>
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
            padding: 24px;
        }
        
        .container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 24px;
        }
        
        .checkout-grid {
            display: grid;
            grid-template-columns: 1fr 500px;
            gap: 32px;
        }
        
        .cart-section, .payment-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(8px);
            border-radius: 24px;
            padding: 32px;
            border: 1px solid #fcd34d;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .section-title {
            font-size: 24px;
            color: #78350f;
            margin-bottom: 24px;
            font-weight: 600;
        }
        
        .cart-item {
            display: flex;
            gap: 16px;
            padding: 16px;
            background: #fef3c7;
            border-radius: 16px;
            margin-bottom: 16px;
        }
        
        .item-image {
            width: 80px;
            height: 80px;
            border-radius: 12px;
            object-fit: cover;
        }
        
        .item-details {
            flex: 1;
        }
        
        .item-name {
            font-size: 18px;
            color: #78350f;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .item-price {
            color: #92400e;
            font-size: 16px;
        }
        
        .quantity-controls {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 8px;
        }
        
        .qty-btn {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: #92400e;
            color: white;
            border: none;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        
        .qty-btn:hover {
            background: #78350f;
        }
        
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid #fcd34d;
            color: #78350f;
        }
        
        .summary-row.total {
            border-top: 2px solid #92400e;
            border-bottom: none;
            font-size: 20px;
            font-weight: bold;
            color: #78350f;
            padding-top: 16px;
            margin-top: 8px;
        }
        
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin: 24px 0;
        }
        
        .method-btn {
            padding: 16px 12px;
            border: 2px solid #fcd34d;
            border-radius: 12px;
            background: white;
            cursor: pointer;
            transition: all 0.3s ease;
            text-align: center;
        }
        
        .method-btn:hover {
            border-color: #92400e;
            transform: translateY(-2px);
        }
        
        .method-btn.active {
            border-color: #92400e;
            background: #fef3c7;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        
        .method-icon {
            font-size: 28px;
            margin-bottom: 8px;
        }
        
        .method-label {
            color: #78350f;
            font-weight: 600;
            font-size: 14px;
        }
        
        .payment-form {
            display: none;
            margin-top: 24px;
            padding: 24px;
            background: #fef3c7;
            border-radius: 16px;
        }
        
        .payment-form.active {
            display: block;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
            margin-bottom: 16px;
        }
        
        .form-group {
            margin-bottom: 16px;
        }
        
        .form-label {
            display: block;
            color: #78350f;
            font-weight: 500;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #fcd34d;
            border-radius: 12px;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: all 0.3s ease;
        }
        
        .form-input:focus {
            border-color: #f59e0b;
            box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
        }
        
        .btn-checkout {
            width: 100%;
            padding: 20px;
            background: linear-gradient(to right, #92400e, #c2410c);
            color: white;
            border: none;
            border-radius: 16px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 24px;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        
        .btn-checkout:hover {
            background: linear-gradient(to right, #78350f, #9a3412);
            box-shadow: 0 6px 12px rgba(0,0,0,0.15);
            transform: scale(1.02);
        }
        
        .btn-checkout:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }
        
        .card-logos {
            display: flex;
            gap: 8px;
            margin-top: 8px;
        }
        
        .card-logo {
            padding: 4px 8px;
            background: white;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            color: #666;
        }
        
        @media (max-width: 968px) {
            .checkout-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <header class="header-elegant">
        <div style="max-width: 1400px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between;">
            <h1 style="font-size: 28px; color: #78350f;">Checkout</h1>
            <a href="index.php" style="color: #92400e; text-decoration: none; font-weight: 500;">← Continue Shopping</a>
        </div>
    </header>

    <div class="container">
        <div class="checkout-grid">
            <!-- Cart Section -->
            <div class="cart-section">
                <h2 class="section-title">Your Cart</h2>
                <div id="cartItems"></div>
                <div id="emptyCart" style="display: none; text-align: center; padding: 40px; color: #92400e;">
                    <p style="font-size: 18px; margin-bottom: 16px;">Your cart is empty</p>
                    <a href="index.php" style="color: #78350f; text-decoration: underline;">Browse Products</a>
                </div>
            </div>

            <!-- Payment Section -->
            <div class="payment-section">
                <h2 class="section-title">Payment Details</h2>
                
                <!-- Order Summary -->
                <div style="background: white; padding: 20px; border-radius: 16px; margin-bottom: 24px;">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span id="subtotal">RM0.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Tax (8%)</span>
                        <span id="tax">RM0.00</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span id="total">RM0.00</span>
                    </div>
                </div>

                <!-- Payment Methods -->
                <h3 style="margin-bottom: 16px; color: #78350f; font-size: 18px;">Select Payment Method</h3>
                <div class="payment-methods">
                    <button class="method-btn active" onclick="selectPayment('credit')" id="btn-credit">
                        <div class="method-icon">💳</div>
                        <div class="method-label">Credit Card</div>
                    </button>
                    <button class="method-btn" onclick="selectPayment('debit')" id="btn-debit">
                        <div class="method-icon">💳</div>
                        <div class="method-label">Debit Card</div>
                    </button>
                    <button class="method-btn" onclick="selectPayment('cash')" id="btn-cash">
                        <div class="method-icon">💵</div>
                        <div class="method-label">Cash</div>
                    </button>
                </div>

                <!-- Credit Card Form -->
                <div id="form-credit" class="payment-form active">
                    <h4 style="color: #78350f; margin-bottom: 16px;">Credit Card Information</h4>
                    
                    <div class="form-group">
                        <label class="form-label">Cardholder Name *</label>
                        <input type="text" id="credit-name" class="form-input" placeholder="John Doe" value="<?php echo htmlspecialchars($userName); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Card Number *</label>
                        <input type="text" id="credit-number" class="form-input" placeholder="1234 5678 9012 3456" maxlength="19">
                        <div class="card-logos">
                            <span class="card-logo">VISA</span>
                            <span class="card-logo">MC</span>
                            <span class="card-logo">AMEX</span>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Expiry Date *</label>
                            <input type="text" id="credit-expiry" class="form-input" placeholder="MM/YY" maxlength="5">
                        </div>
                        <div class="form-group">
                            <label class="form-label">CVV *</label>
                            <input type="text" id="credit-cvv" class="form-input" placeholder="123" maxlength="3">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Billing Address</label>
                        <input type="text" id="credit-address" class="form-input" placeholder="123 Main Street">
                    </div>
                </div>

                <!-- Debit Card Form -->
                <div id="form-debit" class="payment-form">
                    <h4 style="color: #78350f; margin-bottom: 16px;">Debit Card Information</h4>
                    
                    <div class="form-group">
                        <label class="form-label">Cardholder Name *</label>
                        <input type="text" id="debit-name" class="form-input" placeholder="John Doe" value="<?php echo htmlspecialchars($userName); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Card Number *</label>
                        <input type="text" id="debit-number" class="form-input" placeholder="1234 5678 9012 3456" maxlength="19">
                        <div class="card-logos">
                            <span class="card-logo">VISA</span>
                            <span class="card-logo">MC</span>
                        </div>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Expiry Date *</label>
                            <input type="text" id="debit-expiry" class="form-input" placeholder="MM/YY" maxlength="5">
                        </div>
                        <div class="form-group">
                            <label class="form-label">CVV *</label>
                            <input type="text" id="debit-cvv" class="form-input" placeholder="123" maxlength="3">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Billing Address</label>
                        <input type="text" id="debit-address" class="form-input" placeholder="123 Main Street">
                    </div>
                </div>

                <!-- Cash on Delivery Form -->
                <div id="form-cash" class="payment-form">
                    <h4 style="color: #78350f; margin-bottom: 16px;">Cash on Delivery</h4>
                    
                    <div style="background: white; padding: 20px; border-radius: 12px; margin-bottom: 16px;">
                        <p style="color: #78350f; margin-bottom: 12px;">💵 Please prepare exact amount for payment.</p>
                        <p style="color: #92400e; font-size: 14px;">Our delivery person will collect the payment upon delivery.</p>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Full Name *</label>
                        <input type="text" id="cash-name" class="form-input" value="<?php echo htmlspecialchars($userName); ?>">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Phone Number *</label>
                        <input type="tel" id="cash-phone" class="form-input" placeholder="+1 (555) 123-4567">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Delivery Address *</label>
                        <textarea id="cash-address" class="form-input" rows="3" placeholder="Full delivery address" style="resize: vertical;"></textarea>
                    </div>
                </div>

                <button class="btn-checkout" id="checkoutBtn" onclick="processPayment()">Complete Payment</button>
            </div>
        </div>
    </div>

    <script>
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        let selectedPayment = 'credit';

        // Format card number with spaces
        function formatCardNumber(input) {
            const value = input.value.replace(/\s/g, '').replace(/\D/g, '');
            const formatted = value.match(/.{1,4}/g)?.join(' ') || value;
            input.value = formatted;
        }

        // Format expiry date
        function formatExpiry(input) {
            let value = input.value.replace(/\D/g, '');
            if (value.length >= 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            input.value = value;
        }

        // Add formatters to card inputs
        document.getElementById('credit-number').addEventListener('input', function() {
            formatCardNumber(this);
        });
        document.getElementById('debit-number').addEventListener('input', function() {
            formatCardNumber(this);
        });
        document.getElementById('credit-expiry').addEventListener('input', function() {
            formatExpiry(this);
        });
        document.getElementById('debit-expiry').addEventListener('input', function() {
            formatExpiry(this);
        });

        // Only allow numbers for CVV
        document.getElementById('credit-cvv').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '');
        });
        document.getElementById('debit-cvv').addEventListener('input', function() {
            this.value = this.value.replace(/\D/g, '');
        });

        function renderCart() {
            const container = document.getElementById('cartItems');
            const emptyCart = document.getElementById('emptyCart');
            
            if (cart.length === 0) {
                container.innerHTML = '';
                emptyCart.style.display = 'block';
                return;
            }
            
            emptyCart.style.display = 'none';
            container.innerHTML = cart.map((item, index) => `
                <div class="cart-item">
                    <img src="${item.image}" alt="${item.name}" class="item-image" onerror="this.src='https://via.placeholder.com/80'">
                    <div class="item-details">
                        <div class="item-name">${item.name}</div>
                        <div class="item-price">RM${parseFloat(item.price).toFixed(2)} each</div>
                        <div class="quantity-controls">
                            <button class="qty-btn" onclick="updateQuantity(${index}, -1)">-</button>
                            <span style="color: #78350f; font-weight: 600;">${item.quantity}</span>
                            <button class="qty-btn" onclick="updateQuantity(${index}, 1)">+</button>
                            <button onclick="removeItem(${index})" style="margin-left: 16px; color: #ef4444; background: none; border: none; cursor: pointer; font-weight: 500;">Remove</button>
                        </div>
                    </div>
                    <div style="color: #78350f; font-weight: 600; font-size: 18px;">
                        RM${(item.price * item.quantity).toFixed(2)}
                    </div>
                </div>
            `).join('');
            
            updateSummary();
        }

        function updateQuantity(index, change) {
            cart[index].quantity += change;
            if (cart[index].quantity <= 0) {
                cart.splice(index, 1);
            }
            localStorage.setItem('cart', JSON.stringify(cart));
            renderCart();
        }

        function removeItem(index) {
            if (confirm('Remove this item from cart?')) {
                cart.splice(index, 1);
                localStorage.setItem('cart', JSON.stringify(cart));
                renderCart();
            }
        }

        function updateSummary() {
            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = subtotal * 0.08;
            const total = subtotal + tax;
            
            document.getElementById('subtotal').textContent = 'RM' + subtotal.toFixed(2);
            document.getElementById('tax').textContent = 'RM' + tax.toFixed(2);
            document.getElementById('total').textContent = 'RM' + total.toFixed(2);
        }

        function selectPayment(method) {
            selectedPayment = method;
            
            // Update buttons
            document.querySelectorAll('.method-btn').forEach(btn => btn.classList.remove('active'));
            document.getElementById('btn-' + method).classList.add('active');
            
            // Show/hide forms
            document.querySelectorAll('.payment-form').forEach(form => form.classList.remove('active'));
            document.getElementById('form-' + method).classList.add('active');
        }

        async function processPayment() {
            if (cart.length === 0) {
                alert('❌ Your cart is empty!');
                return;
            }

            // Validate payment details
            let paymentDetails = {};
            
            if (selectedPayment === 'credit') {
                const name = document.getElementById('credit-name').value.trim();
                const number = document.getElementById('credit-number').value.replace(/\s/g, '');
                const expiry = document.getElementById('credit-expiry').value;
                const cvv = document.getElementById('credit-cvv').value;
                
                if (!name || !number || !expiry || !cvv) {
                    alert('❌ Please fill in all credit card details');
                    return;
                }
                
                if (number.length < 13 || number.length > 19) {
                    alert('❌ Invalid card number (must be 13-19 digits)');
                    return;
                }
                
                if (cvv.length !== 3) {
                    alert('❌ Invalid CVV (must be 3 digits)');
                    return;
                }
                
                if (!expiry.match(/^\d{2}\/\d{2}$/)) {
                    alert('❌ Invalid expiry date (use MM/YY format)');
                    return;
                }
                
                paymentDetails = {
                    method: 'Credit Card',
                    cardholderName: name,
                    cardNumber: '****' + number.slice(-4),
                    expiryDate: expiry,
                    address: document.getElementById('credit-address').value
                };
                
            } else if (selectedPayment === 'debit') {
                const name = document.getElementById('debit-name').value.trim();
                const number = document.getElementById('debit-number').value.replace(/\s/g, '');
                const expiry = document.getElementById('debit-expiry').value;
                const cvv = document.getElementById('debit-cvv').value;
                
                if (!name || !number || !expiry || !cvv) {
                    alert('❌ Please fill in all debit card details');
                    return;
                }
                
                if (number.length < 13 || number.length > 19) {
                    alert('❌ Invalid card number (must be 13-19 digits)');
                    return;
                }
                
                if (cvv.length !== 3) {
                    alert('❌ Invalid CVV (must be 3 digits)');
                    return;
                }
                
                if (!expiry.match(/^\d{2}\/\d{2}$/)) {
                    alert('❌ Invalid expiry date (use MM/YY format)');
                    return;
                }
                
                paymentDetails = {
                    method: 'Debit Card',
                    cardholderName: name,
                    cardNumber: '****' + number.slice(-4),
                    expiryDate: expiry,
                    address: document.getElementById('debit-address').value
                };
                
            } else if (selectedPayment === 'cash') {
                const name = document.getElementById('cash-name').value.trim();
                const phone = document.getElementById('cash-phone').value.trim();
                const address = document.getElementById('cash-address').value.trim();
                
                if (!name || !phone || !address) {
                    alert('❌ Please fill in all delivery details');
                    return;
                }
                
                paymentDetails = {
                    method: 'Cash on Delivery',
                    customerName: name,
                    phoneNumber: phone,
                    deliveryAddress: address
                };
            }

            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = subtotal * 0.08;
            const total = subtotal + tax;

            const transactionData = {
                items: cart,
                subtotal: subtotal.toFixed(2),
                tax: tax.toFixed(2),
                total: total.toFixed(2),
                paymentMethod: selectedPayment,
                paymentDetails: paymentDetails
            };

            // Show loading
            const btn = document.getElementById('checkoutBtn');
            const originalText = btn.textContent;
            btn.textContent = 'Processing Payment...';
            btn.disabled = true;

            try {
                console.log('Sending transaction data:', transactionData);
                
                const response = await fetch('api/transactions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(transactionData)
                });

                const responseText = await response.text();
                console.log('Response text:', responseText);
                
                let data;
                try {
                    data = JSON.parse(responseText);
                } catch (e) {
                    console.error('JSON parse error:', e);
                    throw new Error('Invalid response from server');
                }
                
                console.log('Response data:', data);
                
                if (data.success) {
                    localStorage.removeItem('cart');
                    alert('✅ Payment successful!');
                    window.location.href = 'receipt.php?id=' + data.transactionId;
                } else {
                    alert('❌ Payment failed: ' + (data.message || 'Unknown error'));
                    btn.textContent = originalText;
                    btn.disabled = false;
                }
            } catch (error) {
                console.error('Payment error:', error);
                alert('❌ Payment failed: ' + error.message);
                btn.textContent = originalText;
                btn.disabled = false;
            }
        }

        // Initialize
        renderCart();
    </script>
</body>
</html>
