# 💻 Implementation Examples & Code Snippets

## Table of Contents
1. [Component Examples](#component-examples)
2. [Animation Examples](#animation-examples)
3. [JavaScript Patterns](#javascript-patterns)
4. [CSS Best Practices](#css-best-practices)
5. [Integration Guide](#integration-guide)

---

## Component Examples

### 1. Status Card
```html
<div class="stat-card">
    <div class="stat-value">24</div>
    <div class="stat-label">Orders Today</div>
</div>
```

**With Custom Styling:**
```html
<div class="stat-card" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
    <div class="stat-value">$2.5K</div>
    <div class="stat-label">Daily Revenue</div>
</div>
```

### 2. Product Card (POS)
```html
<div class="product-card" onclick="addProduct('Pizza', 12.99)">
    <div class="product-image">🍕</div>
    <div class="product-name">Pizza</div>
    <div class="product-price">$12.99</div>
</div>
```

### 3. Employee Card with Badge
```html
<div class="employee-card">
    <div class="employee-avatar" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">JD</div>
    <div class="employee-info">
        <div class="employee-name">John Doe</div>
        <div class="employee-detail">Senior Manager</div>
        <span class="employee-status status-online">Online</span>
        <span class="badge badge-manager">Manager</span>
    </div>
    <div class="employee-action">›</div>
</div>
```

### 4. Transaction Item
```html
<div class="list-item">
    <div class="list-item-left">
        <div class="list-item-avatar" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">AB</div>
        <div class="list-item-content">
            <div class="list-item-name">Alex Brown</div>
            <div class="list-item-detail">Sale - $150.50</div>
        </div>
    </div>
    <span class="badge badge-success">Completed</span>
</div>
```

### 5. Cart Item with Quantity Controls
```html
<div class="cart-item">
    <div class="cart-item-left">
        <div class="cart-item-name">Pizza Margherita</div>
        <div class="cart-item-qty">$12.99 each</div>
    </div>
    <div class="cart-item-controls">
        <button class="qty-btn" onclick="updateQuantity(0, -1)">-</button>
        <div class="qty-display">2</div>
        <button class="qty-btn" onclick="updateQuantity(0, 1)">+</button>
    </div>
    <div class="cart-item-price">$25.98</div>
    <span class="remove-btn" onclick="removeProduct(0)">✕</span>
</div>
```

### 6. Input Field
```html
<div class="form-group">
    <label class="form-label">Email Address</label>
    <input type="email" class="form-input" placeholder="user@example.com">
</div>
```

### 7. Select Dropdown
```html
<div class="form-group">
    <label class="form-label">Department</label>
    <select class="form-select">
        <option>Sales</option>
        <option>Marketing</option>
        <option>HR</option>
        <option>Operations</option>
    </select>
</div>
```

### 8. Status Badge
```html
<!-- Success Badge -->
<span class="badge badge-success">Completed</span>

<!-- Warning Badge -->
<span class="badge badge-warning">Pending</span>

<!-- Danger Badge -->
<span class="badge badge-danger">Cancelled</span>
```

### 9. Buttons
```html
<!-- Primary Button -->
<button class="btn btn-primary">Save Changes</button>

<!-- Secondary Button -->
<button class="btn btn-secondary">Cancel</button>

<!-- Danger Button -->
<button class="btn btn-danger">Delete</button>

<!-- Button with Icon -->
<button class="btn btn-primary">📥 Export Report</button>
```

### 10. Alert Box
```html
<div class="alert alert-info">
    <span>📊</span>
    <div>Weekly sales report is ready for review</div>
</div>

<div class="alert alert-warning">
    <span>⚠️</span>
    <div>Inventory running low for popular items</div>
</div>
```

---

## Animation Examples

### 1. Staggered List Animation
```html
<div class="list-section">
    <div class="list-item animate-slideUp" style="animation-delay: 0s;">Item 1</div>
    <div class="list-item animate-slideUp" style="animation-delay: 0.05s;">Item 2</div>
    <div class="list-item animate-slideUp" style="animation-delay: 0.1s;">Item 3</div>
    <div class="list-item animate-slideUp" style="animation-delay: 0.15s;">Item 4</div>
    <div class="list-item animate-slideUp" style="animation-delay: 0.2s;">Item 5</div>
</div>
```

### 2. Card Grid with Animation
```html
<div class="card-grid">
    <div class="card animate-slideUp" style="animation-delay: 0s;">
        <div class="card-icon">💳</div>
        <div class="card-title">Card 1</div>
    </div>
    <div class="card animate-slideUp" style="animation-delay: 0.1s;">
        <div class="card-icon">💰</div>
        <div class="card-title">Card 2</div>
    </div>
</div>
```

### 3. Header Slide Down Animation
```html
<div class="header animate-slideDown" style="animation-delay: 0s;">
    <div class="header-title">Page Title</div>
</div>
```

### 4. Fade In Animation
```html
<div class="alert alert-info animate-fadeIn" style="animation-delay: 0.2s;">
    <span>ℹ️</span>
    <div>Information message</div>
</div>
```

### 5. Custom Animation Duration
```html
<style>
    .custom-animation {
        animation: slideUp 1s ease-out forwards;
    }
</style>

<div class="custom-animation">Slower animation</div>
```

---

## JavaScript Patterns

### 1. Simple Function Call
```javascript
function addProduct(name, price) {
    console.log(`Added ${name} at $${price}`);
    updateCart();
}

// Usage
<div onclick="addProduct('Pizza', 12.99)">Add</div>
```

### 2. Array Management
```javascript
let cart = [];

function addProduct(name, price) {
    const existing = cart.find(item => item.name === name);
    
    if (existing) {
        existing.quantity++;
    } else {
        cart.push({ name, price, quantity: 1 });
    }
    
    updateCart();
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
```

### 3. DOM Manipulation
```javascript
function updateCart() {
    const container = document.getElementById('cartItemsList');
    
    if (cart.length === 0) {
        document.getElementById('emptyState').style.display = 'block';
        container.style.display = 'none';
    } else {
        document.getElementById('emptyState').style.display = 'none';
        container.style.display = 'block';
        
        container.innerHTML = cart.map((item, index) => `
            <div class="cart-item">
                <div class="cart-item-name">${item.name}</div>
                <div class="cart-item-price">$${(item.price * item.quantity).toFixed(2)}</div>
                <button onclick="removeProduct(${index})">Remove</button>
            </div>
        `).join('');
    }
}
```

### 4. Tab Switching
```javascript
function switchTab(tabName) {
    // Hide all tabs
    document.querySelectorAll('[id$="-tab"]').forEach(tab => {
        tab.style.display = 'none';
    });
    
    // Show selected tab
    document.getElementById(tabName + '-tab').style.display = 'block';
    
    // Update active button
    document.querySelectorAll('.tab').forEach(btn => {
        btn.classList.remove('active');
    });
    event.target.classList.add('active');
}

// HTML Usage
<div class="tabs">
    <button class="tab active" onclick="switchTab('dashboard')">Dashboard</button>
    <button class="tab" onclick="switchTab('attendance')">Attendance</button>
</div>

<div id="dashboard-tab">Dashboard content</div>
<div id="attendance-tab" style="display: none;">Attendance content</div>
```

### 5. Modal Operations
```javascript
function openModal(modalId) {
    document.getElementById(modalId).classList.add('active');
}

function closeModal(modalId) {
    document.getElementById(modalId).classList.remove('active');
}

// Close modal when clicking outside
document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', function(e) {
        if (e.target === this) {
            closeModal(this.id);
        }
    });
});
```

### 6. Toast Notifications
```javascript
function showNotification(message) {
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        background: #10b981;
        color: white;
        padding: 12px 20px;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        z-index: 2000;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideUp 0.3s ease-out reverse forwards';
        setTimeout(() => notification.remove(), 300);
    }, 2500);
}

// Usage
showNotification('✓ Item added to cart!');
```

### 7. Event Delegation
```javascript
// Single listener for multiple elements
document.querySelectorAll('.pill').forEach(pill => {
    pill.addEventListener('click', function() {
        // Remove active from all
        document.querySelectorAll('.pill').forEach(p => {
            p.classList.remove('active');
        });
        
        // Add active to clicked
        this.classList.add('active');
    });
});
```

### 8. Calculations
```javascript
function updateTotals() {
    let subtotal = 0;
    let itemCount = 0;

    cart.forEach(item => {
        subtotal += item.price * item.quantity;
        itemCount += item.quantity;
    });

    const tax = subtotal * 0.1;
    const total = subtotal + tax;

    // Update DOM
    document.getElementById('itemCount').textContent = itemCount;
    document.getElementById('subtotal').textContent = '$' + subtotal.toFixed(2);
    document.getElementById('tax').textContent = '$' + tax.toFixed(2);
    document.getElementById('total').textContent = '$' + total.toFixed(2);
}
```

### 9. Form Validation
```javascript
function validateForm(formId) {
    const form = document.getElementById(formId);
    const inputs = form.querySelectorAll('[required]');
    let isValid = true;

    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#ef4444';
            isValid = false;
        } else {
            input.style.borderColor = '#e0e0e0';
        }
    });

    return isValid;
}
```

### 10. Conditional Rendering
```javascript
function renderChart(data) {
    if (!data || data.length === 0) {
        document.getElementById('chartContainer').innerHTML = 
            '<div class="empty-state">No data available</div>';
        return;
    }

    // Initialize chart with data
    const ctx = document.getElementById('myChart').getContext('2d');
    new Chart(ctx, { /* chart config */ });
}
```

---

## CSS Best Practices

### 1. Mobile-First Breakpoints
```css
/* Default: Mobile (0px - 440px) */
.container {
    max-width: 440px;
    padding: 16px;
}

/* Tablet and larger */
@media (min-width: 641px) {
    .container {
        max-width: 640px;
    }
}

/* Desktop */
@media (min-width: 1025px) {
    .container {
        max-width: 1200px;
    }
}
```

### 2. Responsive Grid
```css
/* Mobile: 1 column or 2 columns */
.grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
}

/* Tablet: 3 columns */
@media (min-width: 641px) {
    .grid {
        grid-template-columns: 1fr 1fr 1fr;
    }
}

/* Desktop: 4 columns */
@media (min-width: 1025px) {
    .grid {
        grid-template-columns: repeat(4, 1fr);
    }
}
```

### 3. Gradient Pattern
```css
.gradient-primary {
    background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
}

.gradient-success {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.gradient-warning {
    background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
}

.gradient-purple {
    background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%);
}
```

### 4. Shadow Hierarchy
```css
/* Light shadow for subtle depth */
.card-light {
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
}

/* Medium shadow for more prominence */
.card-medium {
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
}

/* Dark shadow for maximum depth */
.card-dark {
    box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
}
```

### 5. Smooth Transitions
```css
/* Quick transition for most interactions */
.interactive {
    transition: all 0.2s ease;
}

/* Standard transition for animations */
.animated {
    transition: all 0.3s ease-out;
}

/* Slower transition for important changes */
.important-change {
    transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
}
```

### 6. Focus States
```css
input:focus,
select:focus,
textarea:focus {
    outline: none;
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}
```

### 7. Active States
```css
.btn:active {
    transform: scale(0.98);
}

.card:active {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}
```

### 8. Scrollbar Styling
```css
.scrollable::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

.scrollable::-webkit-scrollbar-track {
    background: transparent;
}

.scrollable::-webkit-scrollbar-thumb {
    background: #ddd;
    border-radius: 3px;
}

.scrollable::-webkit-scrollbar-thumb:hover {
    background: #999;
}
```

### 9. Text Truncation
```css
.truncate-single {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.truncate-multi {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
```

### 10. Accessibility
```css
/* High contrast mode support */
@media (prefers-contrast: more) {
    .text-primary {
        color: #000;
        font-weight: 700;
    }
}

/* Reduced motion support */
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}
```

---

## Integration Guide

### 1. Adding to Existing Laravel Project
```bash
# Copy blade files to resources/views/app/
cp dashboard.blade.php resources/views/app/
cp pos.blade.php resources/views/app/
cp hr.blade.php resources/views/app/
cp reports.blade.php resources/views/app/

# Update routes/web.php (see main documentation)
```

### 2. Using with NativePHP
```php
// In your NativePHP config
return [
    'windows' => [
        [
            'name' => 'main',
            'route' => '/app/dashboard',
        ],
    ],
];
```

### 3. Adding Authentication
```php
// Protect routes with auth middleware
Route::prefix('app')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'show'])->name('dashboard');
    Route::get('/pos', [POSController::class, 'show'])->name('pos');
    Route::get('/hr', [HRController::class, 'show'])->name('hr');
    Route::get('/reports', [ReportsController::class, 'show'])->name('reports');
});
```

### 4. API Integration
```javascript
// Example: Fetch real data from API
async function loadDashboard() {
    try {
        const response = await fetch('/api/dashboard');
        const data = await response.json();
        
        document.getElementById('orderCount').textContent = data.orders;
        document.getElementById('staffCount').textContent = data.staff;
        document.getElementById('revenue').textContent = `$${data.revenue}`;
    } catch (error) {
        console.error('Failed to load dashboard:', error);
    }
}

// Call on page load
window.addEventListener('load', loadDashboard);
```

### 5. Real-time Updates
```javascript
// Setup WebSocket or polling for updates
setInterval(async () => {
    const response = await fetch('/api/dashboard/summary');
    const data = await response.json();
    updateUI(data);
}, 5000); // Update every 5 seconds
```

---

## Performance Tips

### 1. Lazy Load Charts
```javascript
// Only load charts when visible
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            initChart(entry.target);
            observer.unobserve(entry.target);
        }
    });
});

document.querySelectorAll('.chart-container').forEach(el => {
    observer.observe(el);
});
```

### 2. Debounce Search
```javascript
function debounce(func, delay) {
    let timeoutId;
    return function(...args) {
        clearTimeout(timeoutId);
        timeoutId = setTimeout(() => func(...args), delay);
    };
}

const searchInput = document.querySelector('.search-input');
searchInput.addEventListener('input', debounce(function() {
    performSearch(this.value);
}, 300));
```

### 3. Throttle Scroll Events
```javascript
function throttle(func, limit) {
    let inThrottle;
    return function(...args) {
        if (!inThrottle) {
            func.apply(this, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    };
}

window.addEventListener('scroll', throttle(function() {
    updateStickyHeader();
}, 250));
```

---

**Ready to implement? Start with the Dashboard and build from there!** 🚀

