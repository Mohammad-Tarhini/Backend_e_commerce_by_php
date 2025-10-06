async function apiCall(url, method = 'GET', data = null) {
    const options = {
        method: method,
        headers: {
            'Content-Type': 'application/json'
        }
    };

    // Add authentication token if exists
    const token = localStorage.getItem('token');
    if (token) {
        options.headers['Authorization'] = `Bearer ${token}`;
    }

    // Add body for POST/PUT requests
    if (data) {
        options.body = JSON.stringify(data);
    }

    try {
        const response = await fetch(url, options);
        const result = await response.json();
        return result;
    } catch (error) {
        console.error('API Error:', error);
        return { 
            success: false, 
            message: 'Network error. Please check your connection.' 
        };
    }
}

// Products API calls
async function getProducts(search = '', category = '') {
    let url = API_ENDPOINTS.products.getAll;
    const params = new URLSearchParams();
    
    if (search) params.append('search', search);
    if (category) params.append('category', category);
    
    if (params.toString()) {
        url += '?' + params.toString();
    }
    
    return await apiCall(url);
}

async function getProduct(id) {
    return await apiCall(API_ENDPOINTS.products.getOne(id));
}

async function createProduct(productData) {
    return await apiCall(API_ENDPOINTS.products.create, 'POST', productData);
}

// Auth API calls
async function login(username, password) {
    const result = await apiCall(API_ENDPOINTS.auth.login, 'POST', {
        username: username,
        password: password
    });
    
    if (result.success) {
        localStorage.setItem('token', result.data.token);
        localStorage.setItem('user', JSON.stringify(result.data));
    }
    
    return result;
}

async function register(username, email, password) {
    return await apiCall(API_ENDPOINTS.auth.register, 'POST', {
        username: username,
        email: email,
        password: password
    });
}

function logout() {
    localStorage.removeItem('token');
    localStorage.removeItem('user');
    window.location.href = 'login.html';
}

function isLoggedIn() {
    return localStorage.getItem('token') !== null;
}

function getCurrentUser() {
    const userStr = localStorage.getItem('user');
    return userStr ? JSON.parse(userStr) : null;
}

// Cart API calls
async function getCartItems() {
    return await apiCall(API_ENDPOINTS.cart.getItems);
}

async function addToCart(productId, quantity = 1) {
    return await apiCall(API_ENDPOINTS.cart.add, 'POST', {
        product_id: productId,
        quantity: quantity
    });
}

async function updateCartItem(cartId, quantity) {
    return await apiCall(API_ENDPOINTS.cart.update, 'PUT', {
        cart_id: cartId,
        quantity: quantity
    });
}

async function removeCartItem(cartId) {
    return await apiCall(API_ENDPOINTS.cart.remove(cartId), 'DELETE');
}

async function clearCart() {
    return await apiCall(`${API_BASE_URL}/cart/clear.php`, 'DELETE');
}

// Orders API calls
async function createOrder() {
    return await apiCall(API_ENDPOINTS.orders.create, 'POST');
}

async function getUserOrders() {
    return await apiCall(API_ENDPOINTS.orders.getAll);
}

async function getOrderDetails(orderId) {
    return await apiCall(API_ENDPOINTS.orders.getOne(orderId));
}

// Product Management (Admin)
async function updateProduct(id, productData) {
    return await apiCall(API_ENDPOINTS.products.update, 'PUT', {
        id: id,
        ...productData
    });
}

async function deleteProduct(id) {
    return await apiCall(API_ENDPOINTS.products.delete(id), 'DELETE');
}

// Auth Additional
async function getCurrentUserInfo() {
    return await apiCall(API_ENDPOINTS.auth.me);
}

async function logoutUser() {
    const result = await apiCall(API_ENDPOINTS.auth.logout, 'POST');
    if (result.success) {
        localStorage.removeItem('token');
        localStorage.removeItem('user');
    }
    return result;
}

// Utility functions
function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.remove();
    }, 3000);
}

function showLoading(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        element.innerHTML = '<div class="loading">Loading...</div>';
    }
}

function hideLoading(elementId) {
    const element = document.getElementById(elementId);
    if (element) {
        const loading = element.querySelector('.loading');
        if (loading) loading.remove();
    }
}