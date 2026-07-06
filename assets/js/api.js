const API_BASE = 'http://localhost:8000/api';

const api = {
    async post(endpoint, data) {
        try {
            const res = await fetch(`${API_BASE}${endpoint}`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: new URLSearchParams(data).toString()
            });
            return await res.json();
        } catch (e) {
            console.error('API Error:', e);
            return { status: 'error', message: 'Network error occurred.' };
        }
    },
    
    async get(endpoint) {
        try {
            const res = await fetch(`${API_BASE}${endpoint}`);
            return await res.json();
        } catch (e) {
            console.error('API Error:', e);
            return { status: 'error', message: 'Network error occurred.' };
        }
    },

    async put(endpoint, data) {
        try {
            const res = await fetch(`${API_BASE}${endpoint}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            return await res.json();
        } catch (e) {
            console.error('API Error:', e);
            return { status: 'error', message: 'Network error occurred.' };
        }
    },

    async delete(endpoint) {
        try {
            const res = await fetch(`${API_BASE}${endpoint}`, {
                method: 'DELETE'
            });
            return await res.json();
        } catch (e) {
            console.error('API Error:', e);
            return { status: 'error', message: 'Network error occurred.' };
        }
    }
};

function requireAuth() {
    const user = JSON.parse(localStorage.getItem('user'));
    if (!user) {
        window.location.href = 'index.html';
    }
    return user;
}

function logout() {
    localStorage.removeItem('user');
    window.location.href = 'index.html';
}
