/**
 * app.js — Theme toggle, language switcher UI, and shared utilities
 *
 * Theme: stored in localStorage as 'theme' → 'light' | 'dark'
 * The <html> element gets a data-theme attribute read by CSS.
 *
 * A tiny inline script in <head> (see partials/head.php) applies
 * the saved theme before paint to prevent flash of wrong theme.
 */

'use strict';

// ── Theme ──────────────────────────────────────────────────────

const THEME_KEY = 'rev_theme'; // rev = real estate valuations

function getStoredTheme() {
    return localStorage.getItem(THEME_KEY) || 'light';
}

function applyTheme(theme) {
    document.documentElement.setAttribute('data-theme', theme);
    localStorage.setItem(THEME_KEY, theme);
    updateThemeButton(theme);
}

function toggleTheme() {
    const current = document.documentElement.getAttribute('data-theme') || 'light';
    applyTheme(current === 'dark' ? 'light' : 'dark');
}

function updateThemeButton(theme) {
    const btn = document.getElementById('theme-toggle');
    if (!btn) return;

    const moonIcon = `<svg viewBox="0 0 24 24" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>
    </svg>`;

    const sunIcon = `<svg viewBox="0 0 24 24" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="5"/>
        <line x1="12" y1="1" x2="12" y2="3"/>
        <line x1="12" y1="21" x2="12" y2="23"/>
        <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
        <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
        <line x1="1" y1="12" x2="3" y2="12"/>
        <line x1="21" y1="12" x2="23" y2="12"/>
        <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
        <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
    </svg>`;

    btn.innerHTML = theme === 'dark' ? sunIcon : moonIcon;
    btn.setAttribute('aria-label', theme === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
    btn.title = btn.getAttribute('aria-label');
}

// ── Delete modal (AJAX) ────────────────────────────────────────

function initDeleteModal() {
    const backdrop = document.getElementById('delete-modal');
    if (!backdrop) return;

    const confirmBtn = document.getElementById('delete-confirm-btn');
    let pendingId  = null;
    let pendingRow = null;

    // Open modal when any delete button is clicked
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-delete-id]');
        if (!btn) return;
        e.preventDefault();

        pendingId  = btn.dataset.deleteId;
        pendingRow = btn.closest('tr');
        backdrop.classList.add('is-open');
        confirmBtn.focus();
    });

    // Close on backdrop click
    backdrop.addEventListener('click', (e) => {
        if (e.target === backdrop) closeModal();
    });

    // Close on Escape
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeModal();
    });

    // Cancel buttons
    document.querySelectorAll('[data-modal-close]').forEach(btn => {
        btn.addEventListener('click', closeModal);
    });

    // Confirm delete
    confirmBtn.addEventListener('click', async () => {
        if (!pendingId) return;

        confirmBtn.disabled = true;
        confirmBtn.textContent = '…';

        try {
            const res = await fetch('/api/delete_valuation.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${encodeURIComponent(pendingId)}`
            });

            const data = await res.json();

            if (data.success) {
                // Animate row out then remove
                if (pendingRow) {
                    pendingRow.style.transition = 'opacity .25s, transform .25s';
                    pendingRow.style.opacity    = '0';
                    pendingRow.style.transform  = 'translateX(8px)';
                    setTimeout(() => {
                        pendingRow.remove();
                        updateEmptyState();
                        updateStatCount(-1);
                    }, 260);
                }
                showToast(data.message || 'Deleted.', 'success');
            } else {
                showToast(data.message || 'Error deleting.', 'error');
            }
        } catch {
            showToast('Network error. Please try again.', 'error');
        } finally {
            closeModal();
            confirmBtn.disabled = false;
        }
    });

    function closeModal() {
        backdrop.classList.remove('is-open');
        pendingId  = null;
        pendingRow = null;
    }
}

/** If no rows remain, show the empty-state placeholder. */
function updateEmptyState() {
    const tbody = document.querySelector('tbody');
    if (!tbody) return;

    const rows = tbody.querySelectorAll('tr[data-valuation-row]');
    const emptyRow = document.getElementById('empty-row');

    if (rows.length === 0 && emptyRow) {
        emptyRow.style.display = '';
    }
}

/** Decrement the displayed total count in the stats bar. */
function updateStatCount(delta) {
    const el = document.getElementById('stat-total');
    if (!el) return;
    const current = parseInt(el.textContent, 10) || 0;
    el.textContent = Math.max(0, current + delta);
}

// ── Toast notifications ────────────────────────────────────────

function showToast(message, type = 'info') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.style.cssText = `
            position:fixed; bottom:1.5rem; right:1.5rem;
            display:flex; flex-direction:column; gap:.5rem;
            z-index:9999; max-width:340px;
        `;
        document.body.appendChild(container);
    }

    const colors = {
        success: { bg: 'var(--color-success-bg)', color: 'var(--color-success-text)', border: 'var(--color-success-border)' },
        error:   { bg: 'var(--color-error-bg)',   color: 'var(--color-error-text)',   border: 'var(--color-error-border)' },
        info:    { bg: 'var(--color-info-bg)',     color: 'var(--color-info-text)',    border: 'var(--color-info-border)' },
    };

    const c = colors[type] || colors.info;
    const toast = document.createElement('div');
    toast.style.cssText = `
        padding:.75rem 1rem; border-radius:8px; font-size:.875rem; font-family:var(--font-body);
        background:${c.bg}; color:${c.color}; border:1px solid ${c.border};
        box-shadow:var(--shadow-md); opacity:0; transform:translateY(8px);
        transition:opacity .2s,transform .2s;
    `;
    toast.textContent = message;
    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.style.opacity = '1';
        toast.style.transform = 'translateY(0)';
    });

    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(8px)';
        setTimeout(() => toast.remove(), 220);
    }, 3800);
}

// ── Client-side form validation ────────────────────────────────

function initFormValidation() {
    const forms = document.querySelectorAll('[data-validate]');

    forms.forEach(form => {
        form.addEventListener('submit', (e) => {
            let valid = true;

            // Clear previous errors
            form.querySelectorAll('.form-error').forEach(el => el.remove());
            form.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));

            form.querySelectorAll('[required]').forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    markInvalid(field, field.dataset.errorRequired || 'This field is required.');
                }
            });

            // Email validation
            form.querySelectorAll('[type="email"]').forEach(field => {
                if (field.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(field.value)) {
                    valid = false;
                    markInvalid(field, field.dataset.errorEmail || 'Please enter a valid email.');
                }
            });

            // Password min-length
            form.querySelectorAll('[data-min-length]').forEach(field => {
                const min = parseInt(field.dataset.minLength, 10);
                if (field.value && field.value.length < min) {
                    valid = false;
                    markInvalid(field, field.dataset.errorLength || `Minimum ${min} characters.`);
                }
            });

            if (!valid) e.preventDefault();
        });
    });

    function markInvalid(field, msg) {
        field.classList.add('is-invalid');
        const err = document.createElement('div');
        err.className = 'form-error';
        err.textContent = msg;
        field.parentNode.appendChild(err);
    }
}

// ── Init ───────────────────────────────────────────────────────

document.addEventListener('DOMContentLoaded', () => {
    // Apply stored theme (also done inline in head, this syncs the button)
    applyTheme(getStoredTheme());

    // Wire theme toggle button
    const themeBtn = document.getElementById('theme-toggle');
    if (themeBtn) themeBtn.addEventListener('click', toggleTheme);

    // Delete modal
    initDeleteModal();

    // Form validation
    initFormValidation();
});

// ── Duplicate valuation ────────────────────────────────────────

function initDuplicate() {
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest('[data-duplicate-id]');
        if (!btn) return;
        e.preventDefault();

        const id       = btn.dataset.duplicateId;
        const original = btn.textContent.trim();
        btn.disabled   = true;
        btn.textContent = '…';

        try {
            const res  = await fetch('/api/duplicate_valuation.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `id=${encodeURIComponent(id)}`
            });
            const data = await res.json();

            if (data.success) {
                showToast(data.message, 'success');
                // Reload after short delay so new row appears
                setTimeout(() => window.location.reload(), 900);
            } else {
                showToast(data.message || 'Error duplicating.', 'error');
                btn.disabled    = false;
                btn.textContent = original;
            }
        } catch {
            showToast('Network error. Please try again.', 'error');
            btn.disabled    = false;
            btn.textContent = original;
        }
    });
}

// Re-init on DOMContentLoaded (appended after original init block)
document.addEventListener('DOMContentLoaded', () => {
    initDuplicate();
});
