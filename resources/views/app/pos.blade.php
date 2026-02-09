<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>POS - BizzSmart</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Instrument Sans', system-ui, sans-serif;
            background: #f5f5f5;
            color: #1a1a1a;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .animate-slideUp { animation: slideUp 0.6s ease-out forwards; }

        .mobile-container {
            max-width: 440px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .header {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            padding: 16px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header-title {
            font-size: 18px;
            font-weight: 700;
        }

        .main-content {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
        }

        .main-content::-webkit-scrollbar {
            width: 6px;
        }

        .main-content::-webkit-scrollbar-thumb {
            background: #ddd;
            border-radius: 3px;
        }

        /* Cart Summary */
        .cart-summary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px;
            border-radius: 16px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
        }

        .cart-summary-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-size: 14px;
        }

        .cart-summary-label {
            opacity: 0.9;
        }

        .cart-summary-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.2);
            margin: 12px 0;
        }

        .cart-summary-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 20px;
            font-weight: 700;
        }

        .total-amount {
            font-size: 28px;
            font-weight: 700;
        }

        /* Product Grid */
        .product-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .product-card {
            background: white;
            border-radius: 12px;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            border: 2px solid transparent;
        }

        .product-card:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            transform: translateY(-4px);
        }

        .product-card.selected {
            border-color: #10b981;
            background: #f0fdf4;
        }

        .product-image {
            width: 100%;
            height: 100px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 8px;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
        }

        .product-name {
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 4px;
            color: #1a1a1a;
        }

        .product-price {
            font-size: 14px;
            font-weight: 700;
            color: #10b981;
        }

        /* Cart Items */
        .cart-items {
            background: white;
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 20px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .cart-items-title {
            font-weight: 700;
            margin-bottom: 12px;
            color: #1a1a1a;
            font-size: 14px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid #f0f0f0;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .cart-item-left {
            flex: 1;
        }

        .cart-item-name {
            font-weight: 600;
            font-size: 13px;
            margin-bottom: 4px;
        }

        .cart-item-qty {
            font-size: 12px;
            color: #999;
        }

        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .qty-btn {
            width: 24px;
            height: 24px;
            border: 1px solid #e0e0e0;
            background: white;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: all 0.2s;
        }

        .qty-btn:hover {
            background: #f5f5f5;
        }

        .qty-display {
            min-width: 30px;
            text-align: center;
            font-weight: 600;
            font-size: 12px;
        }

        .cart-item-price {
            font-weight: 700;
            color: #1a1a1a;
            min-width: 50px;
            text-align: right;
        }

        .remove-btn {
            color: #ef4444;
            cursor: pointer;
            font-size: 18px;
            margin-left: 8px;
        }

        /* Input Section */
        .input-section {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
        }

        .search-input {
            flex: 1;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            font-family: inherit;
            font-size: 14px;
        }

        .search-input:focus {
            outline: none;
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
        }

        .filter-btn {
            padding: 12px 16px;
            background: white;
            border: 1px solid #e0e0e0;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            transition: all 0.2s;
        }

        .filter-btn:hover {
            background: #f5f5f5;
        }

        /* Buttons */
        .btn-container {
            display: flex;
            gap: 12px;
            position: sticky;
            bottom: 0;
            padding: 16px;
            background: white;
            border-top: 1px solid #f0f0f0;
        }

        .btn {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 14px;
        }

        .btn-danger {
            background: #f5f5f5;
            color: #ef4444;
        }

        .btn-danger:hover {
            background: #fee2e2;
        }

        .btn-success {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(16, 185, 129, 0.3);
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: #999;
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 12px;
        }

        .empty-state-text {
            font-size: 14px;
        }

        .category-pills {
            display: flex;
            gap: 8px;
            margin-bottom: 16px;
            overflow-x: auto;
            padding-bottom: 8px;
        }

        .category-pills::-webkit-scrollbar {
            height: 4px;
        }

        .category-pills::-webkit-scrollbar-thumb {
            background: #ddd;
            border-radius: 2px;
        }

        .pill {
            padding: 8px 16px;
            border-radius: 20px;
            background: white;
            border: 1px solid #e0e0e0;
            cursor: pointer;
            white-space: nowrap;
            font-size: 12px;
            transition: all 0.2s;
        }

        .pill.active {
            background: #10b981;
            color: white;
            border-color: #10b981;
        }

        .pill:hover {
            border-color: #10b981;
        }

        .notification {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #10b981;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            animation: slideUp 0.3s ease-out;
            z-index: 1000;
        }

        /* List Section for API Items */
        .list-section {
            margin-top: 16px;
        }

        .list-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px;
            border-radius: 8px;
            background: white;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
            margin-bottom: 12px;
        }

        .list-item-avatar {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 50%;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            font-weight: 700;
            margin-right: 12px;
        }

        .list-item-name {
            font-weight: 600;
            font-size: 14px;
            color: #1a1a1a;
            margin-bottom: 4px;
        }

        .list-item-detail {
            font-size: 12px;
            color: #666;
        }

        .btn-secondary {
            padding: 8px 12px;
            background: #10b981;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            background: #059669;
        }
    </style>
</head>
<body>
    <div class="mobile-container">
        <!-- Header -->
        <div class="header animate-slideUp" style="animation-delay: 0s;">
            <div class="header-title">💳 POS System</div>
            <div style="font-size: 14px;">🕐 {{ \Carbon\Carbon::now()->format('H:i') }}</div>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <!-- Cart Summary -->
            <div class="cart-summary animate-slideUp" style="animation-delay: 0.1s;">
                <div class="cart-summary-row">
                    <span class="cart-summary-label">Items</span>
                    <span id="itemCount">0</span>
                </div>
                <div class="cart-summary-row">
                    <span class="cart-summary-label">Subtotal</span>
                    <span id="subtotal">$0.00</span>
                </div>
                <div class="cart-summary-row">
                    <span class="cart-summary-label">Tax (10%)</span>
                    <span id="tax">$0.00</span>
                </div>
                <div class="cart-summary-divider"></div>
                <div class="cart-summary-total">
                    <span>Total</span>
                    <span class="total-amount" id="total">$0.00</span>
                </div>
            </div>

            <!-- Search and Filter -->
            <div class="input-section animate-slideUp" style="animation-delay: 0.15s;">
                <input type="text" class="search-input" placeholder="Search products...">
                <button class="filter-btn">🔍</button>
            </div>

            <!-- Category Pills -->
            <div class="category-pills animate-slideUp" style="animation-delay: 0.2s;">
                <div class="pill active">All</div>
                <div class="pill">🍔 Food</div>
                <div class="pill">☕ Beverages</div>
                <div class="pill">🍰 Desserts</div>
                <div class="pill">📦 Other</div>
            </div>

            <!-- Product Grid -->
            <div class="animate-slideUp" style="animation-delay: 0.25s;">
                <div style="margin-bottom: 12px; font-weight: 700; color: #1a1a1a;">Popular Items</div>
                <div class="product-grid" id="productGrid">
                    <div class="product-card" onclick="addProduct('Burger', 8.99)">
                        <div class="product-image">🍔</div>
                        <div class="product-name">Burger</div>
                        <div class="product-price">$8.99</div>
                    </div>
                    <div class="product-card" onclick="addProduct('Pizza', 12.99)">
                        <div class="product-image">🍕</div>
                        <div class="product-name">Pizza</div>
                        <div class="product-price">$12.99</div>
                    </div>
                    <div class="product-card" onclick="addProduct('Salad', 6.99)">
                        <div class="product-image">🥗</div>
                        <div class="product-name">Salad</div>
                        <div class="product-price">$6.99</div>
                    </div>
                    <div class="product-card" onclick="addProduct('Coffee', 4.99)">
                        <div class="product-image">☕</div>
                        <div class="product-name">Coffee</div>
                        <div class="product-price">$4.99</div>
                    </div>
                    <div class="product-card" onclick="addProduct('Juice', 3.99)">
                        <div class="product-image">🧃</div>
                        <div class="product-name">Juice</div>
                        <div class="product-price">$3.99</div>
                    </div>
                    <div class="product-card" onclick="addProduct('Cake', 5.99)">
                        <div class="product-image">🎂</div>
                        <div class="product-name">Cake</div>
                        <div class="product-price">$5.99</div>
                    </div>
                </div>
            </div>

            <!-- Cart Items -->
            <div class="animate-slideUp" style="animation-delay: 0.3s;">
                <div class="cart-items" id="cartItemsContainer">
                    <div class="cart-items-title">🛒 Shopping Cart</div>
                    <div class="empty-state" id="emptyState">
                        <div class="empty-state-icon">🛒</div>
                        <div class="empty-state-text">No items in cart</div>
                    </div>
                    <div id="cartItemsList" style="display: none;"></div>
                </div>
            </div>

            <!-- Section for API Items -->
            <div class="section-title" style="margin-top: 24px; font-weight: 700; color: #1a1a1a;">POS</div>
            <p style="color:#666">This page connects to the BizzSmart Items API to show available items for quick sale.</p>
            @if(isset($items) && count($items) > 0)
                <div class="list-section">
                    @foreach($items as $it)
                        <div class="list-item">
                            <div class="list-item-left">
                                <div class="list-item-avatar">{{ strtoupper(substr($it['name'] ?? 'Item', 0,2)) }}</div>
                                <div class="list-item-content">
                                    <div class="list-item-name">{{ $it['name'] ?? 'Unknown' }}</div>
                                    <div class="list-item-detail">Price: {{ $it['selling_price'] ?? 'N/A' }}</div>
                                </div>
                            </div>
                            <div><button class="btn btn-secondary">Add</button></div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-warning">No items found. Try refreshing.</div>
            @endif

            <div style="height: 20px;"></div>
        </div>

        <!-- Action Buttons -->
        <div class="btn-container animate-slideUp" style="animation-delay: 0.4s;">
            <button class="btn btn-danger" onclick="clearCart()">Clear</button>
            <button class="btn btn-success" onclick="checkout()">Checkout</button>
        </div>
    </div>

    <script>
        let cart = [];

        function addProduct(name, price) {
            const existingItem = cart.find(item => item.name === name);

            if (existingItem) {
                existingItem.quantity++;
            } else {
                cart.push({ name, price, quantity: 1 });
            }

            updateCart();
            showNotification(`${name} added to cart!`);
        }

        function removeProduct(index) {
            cart.splice(index, 1);
            updateCart();
        }

        function updateQuantity(index, change) {
            if (cart[index].quantity + change > 0) {
                cart[index].quantity += change;
                updateCart();
            }
        }

        function updateCart() {
            let subtotal = 0;
            let itemCount = 0;

            cart.forEach(item => {
                subtotal += item.price * item.quantity;
                itemCount += item.quantity;
            });

            const tax = subtotal * 0.1;
            const total = subtotal + tax;

            document.getElementById('itemCount').textContent = itemCount;
            document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
            document.getElementById('tax').textContent = '$' + tax.toFixed(2);
            document.getElementById('total').textContent = '$' + total.toFixed(2);

            const emptyState = document.getElementById('emptyState');
            const cartItemsList = document.getElementById('cartItemsList');

            if (cart.length === 0) {
                emptyState.style.display = 'block';
                cartItemsList.style.display = 'none';
            } else {
                emptyState.style.display = 'none';
                cartItemsList.style.display = 'block';
                cartItemsList.innerHTML = cart.map((item, index) => `
                    <div class="cart-item">
                        <div class="cart-item-left">
                            <div class="cart-item-name">${item.name}</div>
                            <div class="cart-item-qty">$${item.price.toFixed(2)} each</div>
                        </div>
                        <div class="cart-item-controls">
                            <button class="qty-btn" onclick="updateQuantity(${index}, -1)">-</button>
                            <div class="qty-display">${item.quantity}</div>
                            <button class="qty-btn" onclick="updateQuantity(${index}, 1)">+</button>
                        </div>
                        <div class="cart-item-price">$${(item.price * item.quantity).toFixed(2)}</div>
                        <span class="remove-btn" onclick="removeProduct(${index})">✕</span>
                    </div>
                `).join('');
            }
        }

        function clearCart() {
            if (cart.length === 0) {
                showNotification('Cart is already empty');
                return;
            }
            cart = [];
            updateCart();
            showNotification('Cart cleared');
        }

        function checkout() {
            if (cart.length === 0) {
                showNotification('Cart is empty');
                return;
            }

            const subtotal = cart.reduce((sum, item) => sum + (item.price * item.quantity), 0);
            const tax = subtotal * 0.1;
            const total = subtotal + tax;

            showNotification(`Payment: $${total.toFixed(2)} - Processing...`);

            setTimeout(() => {
                cart = [];
                updateCart();
                showNotification('✓ Transaction completed successfully!');
            }, 2000);
        }

        function showNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'notification';
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.style.animation = 'slideUp 0.3s ease-out reverse forwards';
                setTimeout(() => notification.remove(), 300);
            }, 2500);
        }

        // Category filtering
        document.querySelectorAll('.pill').forEach(pill => {
            pill.addEventListener('click', function() {
                document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
                this.classList.add('active');
            });
        });

        // Initialize
        updateCart();
    </script>
</body>
</html>
