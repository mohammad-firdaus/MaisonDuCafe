// Main application logic
let selectedCategory = "All";
const categories = [
  "All",
  "Hot Coffee",
  "Iced Coffee",
  "Matcha",
  "Pastries",
  "Merchandise",
];
let allProducts = [];

document.addEventListener("DOMContentLoaded", function () {
  loadProducts();
  renderCategories();
  updateCartCount();
});

async function loadProducts() {
  try {
    const response = await fetch("api/products.php");
    const data = await response.json();
    if (data.success) {
      allProducts = data.products;
      renderProducts();
    }
  } catch (error) {
    console.error("Error loading products:", error);
  }
}

function renderCategories() {
  const categoriesContainer = document.getElementById("categories");
  if (!categoriesContainer) return;

  categoriesContainer.innerHTML = categories
    .map(
      (category) => `
        <button onclick="selectCategory('${category}')" 
                class="category-btn ${
                  selectedCategory === category ? "active" : ""
                }">
            ${category}
        </button>
    `
    )
    .join("");
}

function selectCategory(category) {
  selectedCategory = category;
  renderCategories();
  renderProducts();
}

function filterProducts() {
  renderProducts();
}

function renderProducts() {
  const searchQuery =
    document.getElementById("searchInput")?.value.toLowerCase() || "";
  const productsGrid = document.getElementById("productsGrid");
  const noProducts = document.getElementById("noProducts");

  if (!productsGrid) return;

  const filteredProducts = allProducts.filter((product) => {
    const matchesCategory =
      selectedCategory === "All" || product.category === selectedCategory;
    const matchesSearch =
      product.name.toLowerCase().includes(searchQuery) ||
      product.description.toLowerCase().includes(searchQuery);
    return matchesCategory && matchesSearch;
  });

  if (filteredProducts.length === 0) {
    productsGrid.innerHTML = "";
    if (noProducts) noProducts.style.display = "block";
  } else {
    if (noProducts) noProducts.style.display = "none";

    let html = "";
    filteredProducts.forEach((product) => {
      html += `
                <div class="product-card">
                    <img src="${product.image}" 
                         alt="${product.name}" 
                         class="product-image">
                    
                    <div class="product-content">
                        <h3 class="product-name">${product.name}</h3>
                        <p class="product-description">${
                          product.description
                        }</p>
                        
                        <div class="product-footer">
                            <span class="product-price">RM ${parseFloat(
                              product.price
                            ).toFixed(2)}</span>
                            ${userRole !== 'admin' ? `
                            <button onclick="addToCart('${product.id}')" class="btn-add-cart">
                                <svg width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4v16m8-8H4"></path>
                                </svg>
                                <span>Add</span>
                            </button>
                            ` : `
                            <span style="color:#92400e;font-size:13px;font-style:italic;">
                                Admin view
                            </span>
                            `}
                        </div>
                    </div>
                </div>
            `;
    });
    productsGrid.innerHTML = html;
  }
}

function addToCart(productId) {
  const product = allProducts.find((p) => p.id === productId);
  if (!product) return;

  let cart = JSON.parse(localStorage.getItem("cart") || "[]");
  const existingItem = cart.find((item) => item.id === productId);

  if (existingItem) {
    existingItem.quantity += 1;
  } else {
    cart.push({ ...product, quantity: 1 });
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();
  showToast(`${product.name} added to cart!`);
}

function updateCartCount() {
  const cart = JSON.parse(localStorage.getItem("cart") || "[]");
  const cartCount = document.getElementById("cartCount");
  if (!cartCount) return;

  const totalQty = cart.reduce((sum, item) => sum + item.quantity, 0);

  if (totalQty > 0) {
    cartCount.textContent = totalQty;
    cartCount.style.display = "flex";
  } else {
    cartCount.style.display = "none";
  }
}

function handleCheckout() {
  if (isLoggedIn && userRole === "member") {
    window.location.href = "checkout.php";
  } else {
    // Save intent
    sessionStorage.setItem("redirect_after_login", "checkout.php");
    window.location.href = "login.php";
  }
}


function showToast(message) {
  const toast = document.getElementById("toast");
  const toastMessage = document.getElementById("toastMessage");

  if (toast && toastMessage) {
    toastMessage.textContent = message;
    toast.style.display = "block";

    setTimeout(() => {
      toast.style.display = "none";
    }, 3000);
  }
}
