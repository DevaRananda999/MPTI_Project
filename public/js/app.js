/**
 * Toko Sembako Nurbaya - Main JavaScript
 * SweetAlert2, Sidebar Toggle, Dark Mode, Formatters
 */

// ==========================================
// SIDEBAR TOGGLE (MOBILE)
// ==========================================
function toggleSidebar() {
    const sidebar = document.querySelector('.sidebar');
    const overlay = document.querySelector('.sidebar-overlay');
    sidebar?.classList.toggle('show');
    overlay?.classList.toggle('show');
}

document.addEventListener('DOMContentLoaded', function () {
    // Close sidebar on overlay click
    document.querySelector('.sidebar-overlay')?.addEventListener('click', toggleSidebar);

    // Close sidebar on mobile when link clicked
    document.querySelectorAll('.sidebar-menu-item a').forEach(link => {
        link.addEventListener('click', () => {
            if (window.innerWidth < 992) {
                toggleSidebar();
            }
        });
    });
});

// ==========================================
// SWEETALERT2 HELPERS
// ==========================================
function showSuccess(message) {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: message,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        customClass: { popup: 'rounded-xl' }
    });
}

function showError(message) {
    Swal.fire({
        icon: 'error',
        title: 'Gagal!',
        text: message,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 4000,
        timerProgressBar: true,
        customClass: { popup: 'rounded-xl' }
    });
}

function showToast(message, icon = 'info') {
    Swal.fire({
        icon: icon,
        text: message,
        toast: true,
        position: 'top-end',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
    });
}

function confirmDelete(formId, itemName = 'item ini') {
    Swal.fire({
        title: 'Hapus Data?',
        html: `Apakah Anda yakin ingin menghapus <strong>${itemName}</strong>? Tindakan ini tidak dapat dibatalkan.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#64748b',
        confirmButtonText: '<i class="bi bi-trash3"></i> Ya, Hapus!',
        cancelButtonText: 'Batal',
        customClass: {
            popup: 'rounded-xl',
            confirmButton: 'rounded-lg',
            cancelButton: 'rounded-lg',
        }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}

function confirmAction(formId, title, text, confirmText = 'Ya, Lanjutkan') {
    Swal.fire({
        title: title,
        text: text,
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#4f46e5',
        cancelButtonColor: '#64748b',
        confirmButtonText: confirmText,
        cancelButtonText: 'Batal',
        customClass: { popup: 'rounded-xl' }
    }).then((result) => {
        if (result.isConfirmed) {
            document.getElementById(formId).submit();
        }
    });
}

// Show loading overlay
function showLoading(message = 'Memproses...') {
    Swal.fire({
        title: message,
        allowOutsideClick: false,
        allowEscapeKey: false,
        showConfirmButton: false,
        didOpen: () => { Swal.showLoading(); },
        customClass: { popup: 'rounded-xl' }
    });
}

function hideLoading() {
    Swal.close();
}

// ==========================================
// FORMAT HELPERS
// ==========================================
function formatRupiah(number) {
    return new Intl.NumberFormat('id-ID', {
        style: 'currency',
        currency: 'IDR',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0,
    }).format(number);
}

function formatNumber(number) {
    return new Intl.NumberFormat('id-ID').format(number);
}

function formatDate(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', {
        day: 'numeric', month: 'short', year: 'numeric'
    });
}

function formatDateTime(dateStr) {
    if (!dateStr) return '-';
    const d = new Date(dateStr);
    return d.toLocaleDateString('id-ID', {
        day: 'numeric', month: 'short', year: 'numeric',
        hour: '2-digit', minute: '2-digit'
    });
}

// ==========================================
// DARK MODE TOGGLE
// ==========================================
function toggleDarkMode() {
    const current = document.documentElement.getAttribute('data-theme');
    const next = current === 'dark' ? 'light' : 'dark';
    document.documentElement.setAttribute('data-theme', next);
    localStorage.setItem('theme', next);
}

// Apply saved theme
(function () {
    const saved = localStorage.getItem('theme');
    if (saved) {
        document.documentElement.setAttribute('data-theme', saved);
    }
})();

// ==========================================
// AUTO-SUBMIT SEARCH (debounced)
// ==========================================
function debounce(func, wait = 500) {
    let timeout;
    return function (...args) {
        clearTimeout(timeout);
        timeout = setTimeout(() => func.apply(this, args), wait);
    };
}

document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.querySelector('.search-realtime');
    if (searchInput) {
        searchInput.addEventListener('input', debounce(function () {
            this.closest('form').submit();
        }, 600));
    }
});

// ==========================================
// SESSION FLASH MESSAGES (auto-show on load)
// ==========================================
document.addEventListener('DOMContentLoaded', function () {
    const successMsg = document.querySelector('meta[name="flash-success"]');
    const errorMsg = document.querySelector('meta[name="flash-error"]');

    if (successMsg && successMsg.content) {
        showSuccess(successMsg.content);
    }
    if (errorMsg && errorMsg.content) {
        showError(errorMsg.content);
    }
});
