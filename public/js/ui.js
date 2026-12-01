const status = document.getElementById('appStatus');

function showStatus(message) {
    if (!status) return;
    status.textContent = message;
    status.classList.remove('d-none');
}

function restoreForms() {
    document.querySelectorAll('form[aria-busy="true"]').forEach(form => {
        form.removeAttribute('aria-busy');
        form.querySelectorAll('[data-submitting]').forEach(button => {
            button.disabled = false;
            button.removeAttribute('data-submitting');
        });
    });
    status?.classList.add('d-none');
    if (!navigator.onLine) showStatus('Koneksi terputus. Periksa jaringan sebelum menyimpan atau membuka halaman.');
}

window.addEventListener('pageshow', restoreForms);
window.addEventListener('online', restoreForms);
window.addEventListener('offline', () => showStatus('Koneksi terputus. Periksa jaringan sebelum menyimpan atau membuka halaman.'));

document.addEventListener('click', event => {
    const link = event.target.closest('a[href]');
    if (!link || event.defaultPrevented || event.button !== 0 || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey || link.target || link.hasAttribute('download')) return;
    const url = new URL(link.href, location.href);
    if (url.origin !== location.origin || url.hash) return;
    if (!navigator.onLine) {
        event.preventDefault();
        showStatus('Halaman belum dibuka. Sambungkan jaringan, lalu coba kembali.');
        return;
    }
    showStatus('Sedang membuka halaman. Mohon tunggu.');
});

document.addEventListener('submit', event => {
    if (!navigator.onLine) {
        event.preventDefault();
        showStatus('Data belum dikirim. Sambungkan jaringan, lalu coba simpan kembali.');
        return;
    }
    const form = event.target;
    form.setAttribute('aria-busy', 'true');
    showStatus('Sedang mengirim data. Tunggu sampai halaman berikutnya terbuka.');
    form.querySelectorAll('button[type="submit"]').forEach(button => {
        button.disabled = true;
        button.dataset.submitting = '';
    });
});

document.getElementById('appSidebar')?.addEventListener('shown.bs.offcanvas', () => {
    document.querySelector('.offcanvas-header .btn-close')?.focus();
});
