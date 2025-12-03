/**
 * Site İstek Şikayet Yönetim Sistemi - Ana JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    // Sidebar Toggle
    initSidebar();
    
    // Tooltips
    initTooltips();
    
    // Form Validation
    initFormValidation();
    
    // Auto-dismiss alerts
    initAlerts();
    
    // Confirmation dialogs
    initConfirmations();
    
    // File upload preview
    initFileUpload();
    
    // Search functionality
    initSearch();
    
    // Notification polling
    initNotifications();
});

/**
 * Sidebar Toggle
 */
function initSidebar() {
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.querySelector('.sidebar');
    
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', function() {
            sidebar.classList.toggle('show');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth < 992) {
                if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }
}

/**
 * Bootstrap Tooltips
 */
function initTooltips() {
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
}

/**
 * Form Validation
 */
function initFormValidation() {
    const forms = document.querySelectorAll('.needs-validation');
    
    Array.prototype.slice.call(forms).forEach(function(form) {
        form.addEventListener('submit', function(event) {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
}

/**
 * Auto-dismiss alerts
 */
function initAlerts() {
    const alerts = document.querySelectorAll('.alert-dismissible');
    
    alerts.forEach(function(alert) {
        setTimeout(function() {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });
}

/**
 * Confirmation dialogs
 */
function initConfirmations() {
    document.querySelectorAll('[data-confirm]').forEach(function(element) {
        element.addEventListener('click', function(e) {
            if (!confirm(this.dataset.confirm || 'Bu işlemi yapmak istediğinizden emin misiniz?')) {
                e.preventDefault();
            }
        });
    });
}

/**
 * File upload preview
 */
function initFileUpload() {
    document.querySelectorAll('input[type="file"]').forEach(function(input) {
        input.addEventListener('change', function() {
            const preview = document.getElementById(this.id + '-preview');
            if (preview) {
                preview.innerHTML = '';
                
                Array.from(this.files).forEach(function(file) {
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.className = 'img-thumbnail me-2';
                            img.style.maxHeight = '100px';
                            preview.appendChild(img);
                        };
                        reader.readAsDataURL(file);
                    } else {
                        const span = document.createElement('span');
                        span.className = 'badge bg-secondary me-2';
                        span.textContent = file.name;
                        preview.appendChild(span);
                    }
                });
            }
        });
    });
}

/**
 * Search functionality
 */
function initSearch() {
    const searchInput = document.getElementById('globalSearch');
    
    if (searchInput) {
        let timeout;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(timeout);
            const query = this.value;
            
            if (query.length >= 2) {
                timeout = setTimeout(function() {
                    fetch('/api/search?q=' + encodeURIComponent(query))
                        .then(response => response.json())
                        .then(data => {
                            displaySearchResults(data);
                        })
                        .catch(error => console.error('Search error:', error));
                }, 300);
            }
        });
    }
}

/**
 * Display search results
 */
function displaySearchResults(results) {
    const dropdown = document.getElementById('searchResults');
    if (!dropdown) return;
    
    dropdown.innerHTML = '';
    
    if (results.length === 0) {
        dropdown.innerHTML = '<div class="p-3 text-muted">Sonuç bulunamadı</div>';
    } else {
        results.forEach(function(result) {
            const item = document.createElement('a');
            item.href = result.url;
            item.className = 'dropdown-item';
            item.innerHTML = `<strong>${result.title}</strong><br><small class="text-muted">${result.description}</small>`;
            dropdown.appendChild(item);
        });
    }
    
    dropdown.classList.add('show');
}

/**
 * Notification polling
 */
function initNotifications() {
    const notificationBadge = document.getElementById('notificationBadge');
    const notificationList = document.getElementById('notificationList');
    
    if (notificationBadge && notificationList) {
        // Initial load
        loadNotifications();
        
        // Poll every 30 seconds
        setInterval(loadNotifications, 30000);
    }
}

/**
 * Load notifications
 */
function loadNotifications() {
    fetch('/api/notifications')
        .then(response => response.json())
        .then(data => {
            updateNotificationUI(data);
        })
        .catch(error => console.error('Notification error:', error));
}

/**
 * Update notification UI
 */
function updateNotificationUI(notifications) {
    const badge = document.getElementById('notificationBadge');
    const list = document.getElementById('notificationList');
    
    if (!badge || !list) return;
    
    const unreadCount = notifications.filter(n => !n.is_read).length;
    
    if (unreadCount > 0) {
        badge.textContent = unreadCount > 9 ? '9+' : unreadCount;
        badge.style.display = 'inline-block';
    } else {
        badge.style.display = 'none';
    }
    
    list.innerHTML = '';
    
    if (notifications.length === 0) {
        list.innerHTML = '<div class="p-3 text-center text-muted">Bildirim yok</div>';
    } else {
        notifications.slice(0, 10).forEach(function(notif) {
            const item = document.createElement('a');
            item.href = notif.url || '#';
            item.className = 'notification-item d-block text-decoration-none' + (notif.is_read ? '' : ' unread');
            item.innerHTML = `
                <div class="d-flex justify-content-between">
                    <strong class="text-dark">${notif.title}</strong>
                    <small class="text-muted">${formatDate(notif.created_at)}</small>
                </div>
                <p class="text-muted small mb-0">${notif.message}</p>
            `;
            
            item.addEventListener('click', function() {
                markNotificationAsRead(notif.id);
            });
            
            list.appendChild(item);
        });
    }
}

/**
 * Mark notification as read
 */
function markNotificationAsRead(id) {
    fetch('/api/notifications/' + id + '/read', { method: 'POST' })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                loadNotifications();
            }
        })
        .catch(error => console.error('Error marking notification as read:', error));
}

/**
 * Format date helper
 */
function formatDate(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const diff = (now - date) / 1000; // seconds
    
    if (diff < 60) {
        return 'Az önce';
    } else if (diff < 3600) {
        return Math.floor(diff / 60) + ' dk önce';
    } else if (diff < 86400) {
        return Math.floor(diff / 3600) + ' sa önce';
    } else if (diff < 604800) {
        return Math.floor(diff / 86400) + ' gün önce';
    } else {
        return date.toLocaleDateString('tr-TR');
    }
}

/**
 * Show toast notification
 */
function showToast(message, type = 'info') {
    const toastContainer = document.getElementById('toastContainer') || createToastContainer();
    
    const toast = document.createElement('div');
    toast.className = `toast align-items-center text-white bg-${type} border-0`;
    toast.setAttribute('role', 'alert');
    toast.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
        </div>
    `;
    
    toastContainer.appendChild(toast);
    
    const bsToast = new bootstrap.Toast(toast, { delay: 4000 });
    bsToast.show();
    
    toast.addEventListener('hidden.bs.toast', function() {
        toast.remove();
    });
}

/**
 * Create toast container
 */
function createToastContainer() {
    const container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
    container.style.zIndex = '1100';
    document.body.appendChild(container);
    return container;
}

/**
 * Export data to CSV
 */
function exportToCSV(data, filename) {
    const csv = convertToCSV(data);
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    
    if (navigator.msSaveBlob) {
        navigator.msSaveBlob(blob, filename);
    } else {
        link.href = URL.createObjectURL(blob);
        link.download = filename;
        link.click();
    }
}

/**
 * Convert array to CSV
 */
function convertToCSV(data) {
    if (!data || data.length === 0) return '';
    
    const headers = Object.keys(data[0]);
    const rows = data.map(obj => headers.map(header => {
        let cell = obj[header] || '';
        cell = cell.toString().replace(/"/g, '""');
        if (cell.includes(',') || cell.includes('"') || cell.includes('\n')) {
            cell = '"' + cell + '"';
        }
        return cell;
    }).join(','));
    
    return [headers.join(','), ...rows].join('\n');
}

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Copy to clipboard
 */
function copyToClipboard(text) {
    if (navigator.clipboard) {
        navigator.clipboard.writeText(text).then(function() {
            showToast('Kopyalandı!', 'success');
        });
    } else {
        const textarea = document.createElement('textarea');
        textarea.value = text;
        document.body.appendChild(textarea);
        textarea.select();
        document.execCommand('copy');
        document.body.removeChild(textarea);
        showToast('Kopyalandı!', 'success');
    }
}
