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
    // focus first input in modal after it's visible
    setTimeout(() => {
        const first = m ? m.querySelector('input, button, textarea, select') : null;
        if (first) first.focus();
    }, 200);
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

// Close modal when clicking outside content
document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('click', (e) => {
        if (e.target === modal) hideModal(modal.id);
    });
});

// Close on ESC
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') document.querySelectorAll('.modal[aria-hidden="false"]').forEach(m => m.setAttribute('aria-hidden','true'));
});

// Update header UI using server-side session. This client-side code assumes
// the server will render the correct auth buttons when the page loads.
function updateAuthUI() {
    // No-op: keep page markup rendered by PHP. This placeholder exists so
    // older calls to updateAuthUI() won't throw.
}

// Logout should redirect to server logout endpoint
function logout() {
    window.location.href = 'logout.php';
}

// Init: ensure auth buttons work (they're rendered in HTML)
updateAuthUI();
