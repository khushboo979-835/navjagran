// admin.js - Admin dashboard scripts
document.addEventListener('DOMContentLoaded', function() {
    // 1. Mobile Sidebar toggle if toggle button exists
    const menuToggle = document.querySelector('.admin-menu-toggle');
    const adminSidebar = document.querySelector('.admin-sidebar');
    if (menuToggle && adminSidebar) {
        menuToggle.addEventListener('click', function() {
            adminSidebar.classList.toggle('active');
        });
    }

    // 2. Auto dismiss alert messages after 5s
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function() {
                if (alert.parentNode) {
                    alert.parentNode.removeChild(alert);
                }
            }, 500);
        }, 5000);
    });

    // 3. Confirm Delete action
    const deleteButtons = document.querySelectorAll('.btn-delete, [data-confirm], a[href*="delete"]');
    deleteButtons.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            const message = btn.getAttribute('data-confirm') || 'Are you sure you want to proceed with this deletion?';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });
});
