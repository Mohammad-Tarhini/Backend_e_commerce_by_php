
// API Configuration
const API_BASE_URL = 'http://localhost/backend/api';

const API_ENDPOINTS = {
    products: {
        getAll: `${API_BASE_URL}/products/`,
        getOne: (id) => `${API_BASE_URL}/products/show.php?id=${id}`,
        create: `${API_BASE_URL}/products/create.php`,
        update: `${API_BASE_URL}/products/update.php`,
        delete: (id) => `${API_BASE_URL}/products/delete.php?id=${id}`
    },
    auth: {
        login: `${API_BASE_URL}/auth/login.php`,
        register: `${API_BASE_URL}/auth/register.php`,
        logout: `${API_BASE_URL}/auth/logout.php`,
        me: `${API_BASE_URL}/auth/me.php`
    },
    cart: {
        getItems: `${API_BASE_URL}/cart/`,
        add: `${API_BASE_URL}/cart/add.php`,
        update: `${API_BASE_URL}/cart/update.php`,
        remove: (id) => `${API_BASE_URL}/cart/remove.php?id=${id}`
    },
    orders: {
        getAll: `${API_BASE_URL}/orders/`,
        create: `${API_BASE_URL}/orders/create.php`,
        getOne: (id) => `${API_BASE_URL}/orders/show.php?id=${id}`
    }
};

