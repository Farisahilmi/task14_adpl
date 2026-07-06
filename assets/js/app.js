document.addEventListener('DOMContentLoaded', () => {
    
    // Login Handling
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const errorMsg = document.getElementById('errorMsg');
            
            const res = await api.post('/login', { email, password });
            
            if (res.status === 'success') {
                localStorage.setItem('user', JSON.stringify(res.user));
                if (res.user.role === 'patient') window.location.href = 'patient-dashboard.html';
                else if (res.user.role === 'admin') window.location.href = 'admin-dashboard.html';
                else window.location.href = 'doctor-dashboard.html';
            } else {
                errorMsg.textContent = res.message;
                errorMsg.classList.remove('hidden');
            }
        });
    }
    
    // Registration Handling
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const full_name = document.getElementById('full_name').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const password = document.getElementById('password').value;
            const errorMsg = document.getElementById('errorMsg');
            
            const res = await api.post('/register', { full_name, email, phone, password });
            
            if (res.status === 'success') {
                alert('Pendaftaran Berhasil! Silakan login.');
                window.location.href = 'index.html';
            } else {
                errorMsg.textContent = res.message;
                errorMsg.classList.remove('hidden');
            }
        });
    }
    
    // Logout handling
    const logoutBtn = document.getElementById('logoutBtn');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', (e) => {
            e.preventDefault();
            logout();
        });
    }

    // Notification handling (Global)
    if (document.getElementById('notifBtn')) {
        loadNotifications();
        document.getElementById('notifBtn').addEventListener('click', () => {
            const dd = document.getElementById('notifDropdown');
            dd.classList.toggle('hidden');
            if (!dd.classList.contains('hidden')) {
                markNotificationsRead();
            }
        });
    }
});

async function loadNotifications() {
    const user = requireAuth();
    if (!user) return;
    const res = await api.get('/notifications?user_id=' + user.id);
    if (res.status === 'success') {
        const notifs = res.data;
        const unreadCount = notifs.filter(n => !n.is_read).length;
        document.getElementById('notifBadge').textContent = unreadCount > 0 ? unreadCount : '';
        
        let html = '';
        notifs.forEach(n => {
            html += `<div style="padding: 10px; border-bottom: 1px solid #eee; background: ${n.is_read ? '#fff' : '#f0f9ff'}">
                <p style="font-size: 0.85rem; margin:0">${n.message}</p>
                <small style="color: #888">${new Date(n.created_at).toLocaleString()}</small>
            </div>`;
        });
        document.getElementById('notifList').innerHTML = html || '<div style="padding: 10px;">Tidak ada notifikasi.</div>';
    }
}

async function markNotificationsRead() {
    const user = requireAuth();
    if (!user) return;
    await api.post('/notifications/read', { user_id: user.id });
    document.getElementById('notifBadge').textContent = '';
}
