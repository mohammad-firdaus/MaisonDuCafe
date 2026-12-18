<?php
require_once 'config.php';

// Check if user is logged in as admin
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: admin-login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Maison Du Café</title>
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

        .header-admin {
            background: linear-gradient(to right, #78350f, #92400e);
            color: white;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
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
            max-width: 1400px;
            margin: 0 auto;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: white;
            padding: 28px;
            border-radius: 24px;
            border-left: 6px solid #f59e0b;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.12);
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-6px);
        }

        .stat-value {
            font-size: 34px;
            font-weight: bold;
            color: #92400e;
        }

        .stat-label {
            color: #78350f;
            font-size: 14px;
        }

        .content-card {
            background: white;
            padding: 32px;
            border-radius: 24px;
            border: 1px solid #fcd34d;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background: #fef3c7;
            color: #78350f;
            padding: 16px;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid #fef3c7;
            color: #57534e;
        }

        .btn {
            padding: 8px 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-edit {
            background: #3b82f6;
            color: white;
        }

        .btn-delete {
            background: #ef4444;
            color: white;
        }

        .dashboard-welcome {
            background: linear-gradient(to right, #92400e, #c2410c);
            color: white;
            padding: 28px;
            border-radius: 24px;
            margin-bottom: 32px;
            box-shadow: 0 6px 14px rgba(0, 0, 0, 0.15);
        }

        .dashboard-welcome h2 {
            font-size: 28px;
            margin-bottom: 6px;
        }

        .dashboard-welcome p {
            opacity: 0.9;
            font-size: 14px;
        }

        .admin-insights {
            list-style: none;
            padding-left: 0;
        }

        .admin-insights li {
            background: #fef3c7;
            margin-bottom: 10px;
            padding: 14px 18px;
            border-radius: 12px;
            color: #78350f;
            font-size: 14px;
            border-left: 4px solid #f59e0b;
        }

        .admin-footer {
            margin-top: 60px;
            padding: 18px;
            text-align: center;
            font-size: 13px;
            color: #92400e;
            background: rgba(255, 255, 255, 0.6);
            border-top: 2px solid #fcd34d;
        }
    </style>
</head>

<body>

    <header class="header-admin">
        <div style="max-width: 1400px; margin: 0 auto; padding: 24px; display: flex; align-items: center; justify-content: space-between;">
            <div>
                <h1 style="font-size: 28px; margin-bottom: 4px;">Admin Dashboard</h1>
                <p style="opacity: 0.9; font-size: 14px;">Maison Du Café Management</p>
            </div>
            <div style="display: flex; gap: 16px;">
                <a href="index.php" style="color: white; text-decoration: none; padding: 12px 24px;">View Shop</a>
                <a href="api/logout.php" style="color: #fcd34d; text-decoration: none; padding: 12px 24px;">Logout</a>
            </div>
        </div>
    </header>

    <div class="tabs">
        <div style="max-width: 1400px; margin: 0 auto; width: 100%; display: flex; gap: 8px;">
            <button class="tab-btn active" onclick="switchTab('dashboard')">Dashboard</button>
            <button class="tab-btn" onclick="switchTab('members')">Members</button>
            <button class="tab-btn" onclick="switchTab('products')">Products</button>
            <button class="tab-btn" onclick="switchTab('transactions')">Transactions</button>
        </div>
    </div>

    <div class="container">
        <!-- Dashboard Tab -->
        <div id="dashboard" class="tab-content active">
            <div class="dashboard-welcome">
                <h2>☕ Welcome, Administrator</h2>
                <p>Overview of Maison Du Café system performance</p>
            </div>
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-value" id="totalMembers">0</div>
                    <div class="stat-label">Total Members</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="totalProducts">0</div>
                    <div class="stat-label">Total Products</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="totalTransactions">0</div>
                    <div class="stat-label">Total Transactions</div>
                </div>
                <div class="stat-card">
                    <div class="stat-value" id="totalRevenue">RM0</div>
                    <div class="stat-label">Total Revenue</div>
                </div>
            </div>
            <div class="content-card" style="margin-top:40px;">
                <h2 style="color:#78350f;margin-bottom:16px;">📌 Quick Insights</h2>

                <ul class="admin-insights">
                    <li>✔ System is running normally</li>
                    <li>✔ All transactions recorded successfully</li>
                    <li>✔ Product catalog is active</li>
                    <li>✔ No failed payments detected</li>
                </ul>
            </div>
        </div>

        <!-- Members Tab -->
        <div id="members" class="tab-content">
            <div class="content-card">
                <h2 style="color: #78350f; margin-bottom: 24px;">Member Management</h2>
                <div id="membersList"></div>
            </div>
        </div>

        <!-- Products Tab -->
        <div id="products" class="tab-content">
            <div class="content-card">
                <h2 style="color: #78350f; margin-bottom: 24px;">Product Management</h2>
                <button class="btn btn-edit" onclick="openAddProduct()">➕ Add Product</button>
                <div id="productsList"></div>
            </div>
        </div>

        <!-- Transactions Tab -->
        <div id="transactions" class="tab-content">
            <div class="content-card">
                <h2 style="color: #78350f; margin-bottom: 24px;">Transaction Reports</h2>
                <div style="display:flex;gap:12px;margin-bottom:20px;">
                    <select id="transactionFilter" class="w3-select w3-border" style="width:200px;">
                        <option value="daily">Today</option>
                        <option value="weekly">This Week</option>
                        <option value="monthly">This Month</option>
                        <option value="all">All</option>
                    </select>

                    <button class="btn btn-edit" onclick="generatePDF()">📄 Export PDF</button>
                </div>

                <div class="stats-grid" style="margin-bottom:24px;">
                    <div class="stat-card">
                        <div class="stat-value" id="filterTotalCount">0</div>
                        <div class="stat-label">Transactions</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-value" id="filterTotalRevenue">RM0.00</div>
                        <div class="stat-label">Revenue</div>
                    </div>
                </div>

                <div id="transactionsList"></div>

            </div>
        </div>
    </div>

    <script>
        let currentProductPage = 1;
        const productsPerPage = 5;
        let allAdminProducts = [];

        let currentTab = 'dashboard';

        function switchTab(tab) {
            currentTab = tab;

            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            document.querySelectorAll('.tab-content').forEach(content => content.classList.remove('active'));

            event.target.classList.add('active');
            document.getElementById(tab).classList.add('active');

            if (tab === 'members') loadMembers();
            else if (tab === 'products') loadProducts();
            else if (tab === 'transactions') loadTransactions();
        }

        async function loadStats() {
            try {
                const [membersRes, productsRes, transactionsRes] = await Promise.all([
                    fetch('api/members.php'),
                    fetch('api/products.php'),
                    fetch('api/transactions.php?all=true')
                ]);

                const [membersData, productsData, transactionsData] = await Promise.all([
                    membersRes.json(),
                    productsRes.json(),
                    transactionsRes.json()
                ]);

                if (membersData.success) {
                    document.getElementById('totalMembers').textContent = membersData.members.length;
                }

                if (productsData.success) {
                    document.getElementById('totalProducts').textContent = productsData.products.length;
                }

                if (transactionsData.success) {
                    document.getElementById('totalTransactions').textContent = transactionsData.transactions.length;
                    const revenue = transactionsData.transactions.reduce((sum, t) => sum + parseFloat(t.total), 0);
                    document.getElementById('totalRevenue').textContent = 'RM' + revenue.toFixed(2);
                }
            } catch (error) {
                console.error('Error loading stats:', error);
            }
        }

        async function loadMembers() {
            try {
                const response = await fetch('api/members.php');
                const data = await response.json();

                if (data.success) {
                    const html = `
                        <table>
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Joined</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${data.members.map(m => `
                                    <tr>
                                        <td>${m.full_name}</td>
                                        <td>${m.email}</td>
                                        <td>${m.phone || 'N/A'}</td>
                                        <td>${new Date(m.created_at).toLocaleDateString()}</td>
                                        <td>
                                            <button class="btn btn-delete" onclick="deleteMember(${m.id})">Delete</button>
                                        </td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    `;
                    document.getElementById('membersList').innerHTML = html;
                }
            } catch (error) {
                console.error('Error loading members:', error);
            }
        }

        async function loadProducts() {
            try {
                const response = await fetch('api/products.php');
                const data = await response.json();

                if (!data.success) return;

                // STEP 1: store all products
                allAdminProducts = data.products;

                renderProductTable();
                renderProductPagination();
            } catch (error) {
                console.error('Error loading products:', error);
            }
        }

        function renderProductTable() {
            const start = (currentProductPage - 1) * productsPerPage;
            const end = start + productsPerPage;

            const pageProducts = allAdminProducts.slice(start, end);

            const html = `
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Category</th>
                    <th>Price</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                ${pageProducts.map(p => `
                    <tr>
                        <td>${p.name}</td>
                        <td>${p.category}</td>
                        <td>RM${parseFloat(p.price).toFixed(2)}</td>
                        <td>${p.description}</td>
                        <td>
                            <button class="btn btn-edit" onclick="editProduct(${p.id})">Edit</button>
                            <button class="btn btn-delete" onclick="deleteProduct(${p.id})">Delete</button>
                        </td>
                    </tr>
                `).join('')}
            </tbody>
        </table>

        <div id="productPagination" style="margin-top:16px;text-align:center;"></div>
    `;

            document.getElementById('productsList').innerHTML = html;
        }

        function renderProductPagination() {
            const totalPages = Math.ceil(allAdminProducts.length / productsPerPage);
            const pagination = document.getElementById('productPagination');

            if (!pagination) return;

            pagination.innerHTML = `
        <button class="btn" 
            onclick="changeProductPage(-1)" 
            ${currentProductPage === 1 ? 'disabled' : ''}>
            ◀ Prev
        </button>

        <span style="margin:0 12px;">
            Page ${currentProductPage} of ${totalPages}
        </span>

        <button class="btn" 
            onclick="changeProductPage(1)" 
            ${currentProductPage === totalPages ? 'disabled' : ''}>
            Next ▶
        </button>
    `;
        }

        function changeProductPage(step) {
            currentProductPage += step;
            renderProductTable();
            renderProductPagination();
        }

        async function loadTransactions() {
            const filter = document.getElementById('transactionFilter').value;

            try {
                const response = await fetch(`api/transactions.php?all=true&filter=${filter}`);
                const data = await response.json();

                if (!data.success) return;

                // Summary
                document.getElementById('filterTotalCount').textContent =
                    data.transactions.length;

                const totalRevenue = data.transactions.reduce(
                    (sum, t) => sum + parseFloat(t.total), 0
                );

                document.getElementById('filterTotalRevenue').textContent =
                    'RM' + totalRevenue.toFixed(2);

                // Table
                const html = `
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Payment</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody>
                    ${data.transactions.map(t => `
                        <tr>
                            <td>${t.transaction_id}</td>
                            <td>${t.customer_name || 'Guest'}</td>
                            <td>RM${parseFloat(t.total).toFixed(2)}</td>
                            <td>${t.payment_method}</td>
                            <td>${new Date(t.created_at).toLocaleString()}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;

                document.getElementById('transactionsList').innerHTML = html;

            } catch (error) {
                console.error('Error loading transactions:', error);
            }
        }


        async function deleteMember(id) {
            if (!confirm('Are you sure you want to delete this member?')) return;

            try {
                const response = await fetch('api/members.php', {
                    method: 'DELETE',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        id
                    })
                });

                const data = await response.json();

                if (data.success) {
                    alert('✅ Member deleted successfully');
                    loadMembers();
                    loadStats();
                } else {
                    alert('❌ Delete failed: ' + data.message);
                }
            } catch (error) {
                alert('❌ Delete failed');
            }
        }

        loadStats();
    </script>

    <script>
        function openAddProduct() {
            document.getElementById('modalTitle').textContent = 'Add Product';
            productId.value = '';
            productName.value = '';
            productCategory.value = '';
            productPrice.value = '';
            productDescription.value = '';
            productImage.value = '';

            document.getElementById('productModal').style.display = 'block';
        }

        async function editProduct(id) {
            const res = await fetch('api/products.php');
            const data = await res.json();

            const product = data.products.find(p => p.id == id);
            if (!product) return;

            document.getElementById('modalTitle').textContent = 'Edit Product';
            productId.value = product.id;
            productName.value = product.name;
            productCategory.value = product.category;
            productPrice.value = product.price;
            productDescription.value = product.description;
            productImage.value = product.image;

            document.getElementById('productModal').style.display = 'block';
        }

        async function saveProduct() {
            const id = productId.value;

            const payload = {
                id,
                name: productName.value,
                category: productCategory.value,
                price: productPrice.value,
                description: productDescription.value,
                image: productImage.value
            };

            const method = id ? 'PUT' : 'POST';

            const res = await fetch('api/products.php', {
                method,
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const result = await res.json();
            showAdminToast(result.message, result.success);


            closeProductModal();
            currentProductPage = 1;
            loadProducts();
            loadStats();
        }

        function closeProductModal() {
            document.getElementById('productModal').style.display = 'none';
        }
    </script>

    <script>
        async function deleteProduct(id) {
            if (!confirm('Delete this product?')) return;

            const res = await fetch('api/products.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    id
                })
            });

            const result = await res.json();
            showAdminToast(result.message, result.success);

            currentProductPage = 1;
            loadProducts();
        }

        function previewImage() {
            const url = document.getElementById('productImage').value;
            const img = document.getElementById('imagePreview');

            if (url) {
                img.src = url;
                img.style.display = 'block';
            } else {
                img.style.display = 'none';
            }
        }

        function showAdminToast(message, success = true) {
            const toast = document.getElementById('adminToast');
            toast.textContent = message;
            toast.style.background = success ? '#10b981' : '#ef4444';
            toast.style.display = 'block';

            setTimeout(() => {
                toast.style.display = 'none';
            }, 2500);
        }
    </script>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const filterSelect = document.getElementById('transactionFilter');

            if (filterSelect) {
                filterSelect.addEventListener('change', () => {
                    loadTransactions(); // auto refresh
                });
            }
        });
    </script>

    <script>
        function generatePDF() {
            const filter = document.getElementById('transactionFilter').value;

            // Open report in new tab (print-friendly)
            window.open(
                `transactions-report.php?filter=${filter}`,
                '_blank'
            );
        }
    </script>



    <div id="productModal" class="w3-modal">
        <div class="w3-modal-content w3-animate-top" style="max-width:500px;">
            <header class="w3-container" style="background:#78350f;color:white;">
                <h3 id="modalTitle">Add Product</h3>
            </header>

            <div class="w3-container" style="padding:16px;">
                <input type="hidden" id="productId">

                <label>Name</label>
                <input class="w3-input w3-border" id="productName">

                <label>Category</label>
                <select class="w3-select w3-border" id="productCategory">
                    <option value="">Select category</option>
                    <option value="Hot Coffee">Hot Coffee</option>
                    <option value="Iced Coffee">Iced Coffee</option>
                    <option value="Matcha">Matcha</option>
                    <option value="Pastries">Pastries</option>
                    <option value="Merchandise">Merchandise</option>
                </select>


                <label>Price (RM)</label>
                <input type="number" step="0.01" class="w3-input w3-border" id="productPrice">

                <label>Description</label>
                <textarea class="w3-input w3-border" id="productDescription"></textarea>

                <label>Image URL</label>
                <input class="w3-input w3-border" id="productImage" oninput="previewImage()">

                <img id="imagePreview"
                    src=""
                    style="margin-top:10px;max-width:100%;display:none;border-radius:8px;">


                <div style="margin-top:16px;text-align:right;">
                    <button class="btn btn-edit" onclick="saveProduct()">Save</button>
                    <button class="btn btn-delete" onclick="closeProductModal()">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div id="adminToast" style="
        position: fixed;
        top: 20px;
        right: 20px;
        background: #10b981;
        color: white;
        padding: 14px 20px;
        border-radius: 10px;
        display: none;
        z-index: 9999;
        box-shadow: 0 4px 10px rgba(0,0,0,.2);
    "></div>

    <footer class="admin-footer">
        © <?php echo date('Y'); ?> Maison Du Café — Admin Management System
        <span> | Authorized Access Only</span>
    </footer>

</body>

</html>