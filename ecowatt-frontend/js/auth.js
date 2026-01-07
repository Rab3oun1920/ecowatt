// =================================
// Authentication Module
// =================================

document.addEventListener('DOMContentLoaded', () => {
    const loginForm = document.getElementById('loginForm');
    const errorMessage = document.getElementById('errorMessage');

    if (loginForm) {
        loginForm.addEventListener('submit', handleLogin);
    }

    // Check if already logged in
    if (api.getToken() && window.location.pathname.endsWith('index.html')) {
        window.location.href = 'dashboard.html';
    }
});

async function handleLogin(event) {
    event.preventDefault();

    const email = document.getElementById('email').value;
    const password = document.getElementById('password').value;
    const errorMessage = document.getElementById('errorMessage');

    try {
        const data = await api.login(email, password);

        if (data.token) {
            // Store user info
            localStorage.setItem('user', JSON.stringify(data.user));

            // Redirect to dashboard
            window.location.href = 'dashboard.html';
        }
    } catch (error) {
        errorMessage.textContent = error.message || 'Email ou mot de passe incorrect';
        errorMessage.style.display = 'block';
    }
}

function logout() {
    api.logout();
    localStorage.removeItem('user');
    window.location.href = 'index.html';
}

// Check authentication on protected pages
function checkAuth() {
    if (!api.getToken()) {
        window.location.href = 'index.html';
        return false;
    }
    return true;
}
