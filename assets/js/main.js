// =============================================================================
// UMP | Dental CAx Technology - Course Portal
// Main JavaScript
// =============================================================================

document.addEventListener('DOMContentLoaded', function() {
    // Initialize Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Initialize Bootstrap popovers
    var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
    var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
        return new bootstrap.Popover(popoverTriggerEl);
    });

    // Auto-dismiss alerts after 5 seconds
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // CSRF token for AJAX requests
    function getCsrfToken() {
        var meta = document.querySelector('meta[name="csrf-token"]');
        return meta ? meta.getAttribute('content') : '';
    }

    // AJAX helper
    window.apiRequest = function(url, method, data) {
        var headers = {
            'Content-Type': 'application/json',
            'X-CSRF-Token': getCsrfToken()
        };
        var options = {
            method: method,
            headers: headers
        };
        if (data && (method === 'POST' || method === 'PUT' || method === 'PATCH')) {
            options.body = JSON.stringify(data);
        }
        return fetch(url, options)
            .then(function(response) {
                return response.json();
            })
            .catch(function(error) {
                console.error('AJAX Error:', error);
                return { success: false, message: 'Lỗi kết nối mạng.' };
            });
    };

    // Handle enrollment form submission via AJAX
    var enrollForms = document.querySelectorAll('form[action*="/ajax/enroll.php"]');
    enrollForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(form);
            var data = {};
            formData.forEach(function(value, key) {
                data[key] = value;
            });
            window.apiRequest(form.action, 'POST', data)
                .then(function(result) {
                    if (result.success) {
                        location.reload();
                    } else {
                        alert(result.message || 'Đăng ký thất bại.');
                    }
                });
        });
    });

    // Handle announcement form submission via AJAX
    var announcementForms = document.querySelectorAll('form[action*="/ajax/create_announcement.php"]');
    announcementForms.forEach(function(form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            var formData = new FormData(form);
            var data = {};
            formData.forEach(function(value, key) {
                data[key] = value;
            });
            window.apiRequest(form.action, 'POST', data)
                .then(function(result) {
                    if (result.success) {
                        var modal = bootstrap.Modal.getInstance(document.getElementById('announcementModal'));
                        if (modal) modal.hide();
                        location.reload();
                    } else {
                        alert(result.message || 'Đăng thông báo thất bại.');
                    }
                });
        });
    });
});
