document.getElementById("menu-toggle").addEventListener("click", function() {
    const navbar = document.getElementById("navbar");
    navbar.classList.toggle("active");
});

// --- Authentication UI & Logic ---
const $ = id => document.getElementById(id);

// Modal helpers
function showModal(modalId) {
    const m = $(modalId);
    if (m) m.setAttribute('aria-hidden', 'false');
}

function hideModal(modalId) {
    const m = $(modalId);
    if (m) m.setAttribute('aria-hidden', 'true');
}

document.querySelectorAll('[data-close]').forEach(btn => btn.addEventListener('click', e => {
    const modal = e.target.closest('.modal');
    if (modal) modal.setAttribute('aria-hidden', 'true');
}));

// Switch between forms
document.querySelectorAll('[data-switch]').forEach(btn => btn.addEventListener('click', e => {
    const to = e.target.getAttribute('data-switch');
    if (to === 'register') { hideModal('modal-login'); showModal('modal-register'); }
    if (to === 'login') { hideModal('modal-register'); showModal('modal-login'); }
}));

// Open buttons
const loginBtn = $('login-btn');
const registerBtn = $('register-btn');
loginBtn.addEventListener('click', () => showModal('modal-login'));
registerBtn.addEventListener('click', () => showModal('modal-register'));

// Simple storage helpers
const USERS_KEY = 'filo_users_v1';
const SESSION_KEY = 'filo_session_v1';

function loadUsers() {
    try {
        return JSON.parse(localStorage.getItem(USERS_KEY) || '{}');
    } catch (e) { return {}; }
}

function saveUsers(users) {
    localStorage.setItem(USERS_KEY, JSON.stringify(users));
}

function setSession(email) {
    localStorage.setItem(SESSION_KEY, JSON.stringify({ email, at: Date.now() }));
}

function clearSession() {
    localStorage.removeItem(SESSION_KEY);
}

function getSession() {
    try { return JSON.parse(localStorage.getItem(SESSION_KEY)); } catch (e) { return null; }
}

// Hash password with SHA-256 and return hex
async function hashPassword(password) {
    const enc = new TextEncoder();
    const data = enc.encode(password);
    const hash = await crypto.subtle.digest('SHA-256', data);
    const bytes = new Uint8Array(hash);
    return Array.from(bytes).map(b => b.toString(16).padStart(2,'0')).join('');
}

// Register
$('register-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    $('register-error').textContent = '';
    const name = $('reg-name').value.trim();
    const email = $('reg-email').value.trim().toLowerCase();
    const p1 = $('reg-password').value;
    const p2 = $('reg-password2').value;

    if (!name || !email || !p1) { $('register-error').textContent = 'Lengkapi semua field.'; return; }
    if (p1 !== p2) { $('register-error').textContent = 'Kata sandi tidak cocok.'; return; }
    if (p1.length < 6) { $('register-error').textContent = 'Kata sandi minimal 6 karakter.'; return; }

    const users = loadUsers();
    if (users[email]) { $('register-error').textContent = 'Email sudah terdaftar.'; return; }

    const hashed = await hashPassword(p1);
    users[email] = { name, email, password: hashed, created: Date.now() };
    saveUsers(users);
    setSession(email);
    updateAuthUI();
    hideModal('modal-register');
});

// Login
$('login-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    $('login-error').textContent = '';
    const email = $('login-email').value.trim().toLowerCase();
    const password = $('login-password').value;
    const users = loadUsers();
    const user = users[email];
    if (!user) { $('login-error').textContent = 'Email atau kata sandi salah.'; return; }
    const hashed = await hashPassword(password);
    if (hashed !== user.password) { $('login-error').textContent = 'Email atau kata sandi salah.'; return; }
    setSession(email);
    updateAuthUI();
    hideModal('modal-login');
});

// Logout
function logout() {
    clearSession();
    updateAuthUI();
}

// Update header UI
function updateAuthUI() {
    const authArea = $('auth-area');
    const session = getSession();
    authArea.innerHTML = '';
    if (session && session.email) {
        const users = loadUsers();
        const user = users[session.email] || { name: session.email };
        const span = document.createElement('span');
        span.textContent = 'Halo, ' + (user.name || user.email);
        span.className = 'user-greet';
        const out = document.createElement('button');
        out.textContent = 'Keluar';
        out.className = 'auth-btn';
        out.addEventListener('click', logout);
        authArea.appendChild(span);
        authArea.appendChild(out);
    } else {
        const l = document.createElement('button');
        l.id = 'login-btn'; l.className = 'auth-btn'; l.textContent = 'Masuk';
        l.addEventListener('click', () => showModal('modal-login'));
        const r = document.createElement('button');
        r.id = 'register-btn'; r.className = 'auth-btn outline'; r.textContent = 'Daftar';
        r.addEventListener('click', () => showModal('modal-register'));
        authArea.appendChild(l);
        authArea.appendChild(r);
    }
}

// Init
updateAuthUI();
