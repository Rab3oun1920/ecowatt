// =================================
// API Client Module
// =================================

const API_BASE_URL = 'http://localhost:8000/api';

class ApiClient {
    constructor(baseUrl) {
        this.baseUrl = baseUrl;
    }

    getToken() {
        return localStorage.getItem('jwt_token');
    }

    setToken(token) {
        localStorage.setItem('jwt_token', token);
    }

    removeToken() {
        localStorage.removeItem('jwt_token');
    }

    getHeaders(includeAuth = true) {
        const headers = {
            'Content-Type': 'application/json',
        };

        if (includeAuth && this.getToken()) {
            headers['Authorization'] = `Bearer ${this.getToken()}`;
        }

        return headers;
    }

    async request(endpoint, options = {}) {
        const url = `${this.baseUrl}${endpoint}`;
        const config = {
            ...options,
            headers: this.getHeaders(options.auth !== false)
        };

        try {
            const response = await fetch(url, config);

            if (response.status === 401) {
                this.removeToken();
                window.location.href = 'index.html';
                throw new Error('Session expired. Please login again.');
            }

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.error || 'An error occurred');
            }

            return data;
        } catch (error) {
            console.error('API Error:', error);
            throw error;
        }
    }

    // Generic HTTP methods
    async get(endpoint) {
        return this.request(endpoint, {
            method: 'GET'
        });
    }

    async post(endpoint, data) {
        return this.request(endpoint, {
            method: 'POST',
            body: JSON.stringify(data)
        });
    }

    async put(endpoint, data) {
        return this.request(endpoint, {
            method: 'PUT',
            body: JSON.stringify(data)
        });
    }

    async delete(endpoint) {
        return this.request(endpoint, {
            method: 'DELETE'
        });
    }

    // Authentication endpoints
    async login(email, password) {
        const data = await this.post('/login', { email, password }, { auth: false });
        if (data.token) {
            this.setToken(data.token);
        }
        return data;
    }

    async register(userData) {
        return this.post('/register', userData, { auth: false });
    }

    async logout() {
        this.removeToken();
    }

    async getMe() {
        return this.get('/me');
    }

    // Devices endpoints
    async getDevices() {
        return this.get('/devices');
    }

    async getDevice(id) {
        return this.get(`/devices/${id}`);
    }

    async createDevice(deviceData) {
        return this.post('/devices', deviceData);
    }

    async updateDevice(id, deviceData) {
        return this.put(`/devices/${id}`, deviceData);
    }

    async deleteDevice(id) {
        return this.delete(`/devices/${id}`);
    }

    async toggleDevice(id) {
        return this.post(`/devices/${id}/toggle`);
    }

    async getDeviceConsumption(id) {
        return this.get(`/devices/${id}/consumption`);
    }

    // Consumption endpoints
    async getCurrentConsumption() {
        return this.get('/consumption/current');
    }

    async getTodayConsumption() {
        return this.get('/consumption/today');
    }

    async getWeekConsumption() {
        return this.get('/consumption/week');
    }

    async getMonthConsumption() {
        return this.get('/consumption/month');
    }

    async getConsumptionStats() {
        return this.get('/consumption/stats');
    }

    async getConsumptionComparison() {
        return this.get('/consumption/compare');
    }
}

// Create global API instance
const api = new ApiClient(API_BASE_URL);
