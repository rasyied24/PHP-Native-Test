// ============================================================
// assets/js/app.js
// ============================================================

(function () {
    'use strict';

    // ── Sidebar toggle (mobile) ───────────────────────────
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar   = document.getElementById('sidebar');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 992 &&
                sidebar.classList.contains('open') &&
                !sidebar.contains(e.target) &&
                e.target !== toggleBtn) {
                sidebar.classList.remove('open');
            }
        });
    }

    // ── Auto-dismiss Bootstrap alerts ────────────────────
    document.querySelectorAll('.alert').forEach((alert) => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 5000);
    });

    // ── Image preview on file input change ───────────────
    const photoInput   = document.getElementById('photoInput');
    const photoPreview = document.getElementById('photoPreview');

    if (photoInput && photoPreview) {
        photoInput.addEventListener('change', () => {
            const file = photoInput.files[0];
            if (!file) return;

            if (!['image/jpeg'].includes(file.type)) {
                alert('Only JPG/JPEG images are allowed.');
                photoInput.value = '';
                return;
            }

            if (file.size > 300 * 1024) {
                alert('File size must not exceed 300 KB.');
                photoInput.value = '';
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                photoPreview.src = e.target.result;
                photoPreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }

    // ── Confirm before delete ─────────────────────────────
    document.querySelectorAll('[data-confirm]').forEach((el) => {
        el.addEventListener('click', (e) => {
            const msg = el.dataset.confirm || 'Are you sure?';
            if (!confirm(msg)) e.preventDefault();
        });
    });

})();
