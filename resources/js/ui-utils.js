// UI Utilities for Islamic LMS
class UIUtils {
    // Loading states
    static showLoading(element, text = 'Loading...') {
        const btn = $(element);
        btn.data('original-text', btn.html());
        btn.html(`<i class="fas fa-spinner fa-spin"></i> ${text}`).prop('disabled', true);
    }

    static hideLoading(element) {
        const btn = $(element);
        btn.html(btn.data('original-text')).prop('disabled', false);
    }

    // Notifications
    static showNotification(message, type = 'success', duration = 5000) {
        // Sanitize message to prevent XSS
        const sanitizedMessage = $('<div>').text(message).html();
        
        const alertClass = type === 'success' ? 'alert-success' : 
                          type === 'error' ? 'alert-danger' : 
                          type === 'warning' ? 'alert-warning' : 'alert-info';
        
        const iconClass = type === 'success' ? 'check-circle' : 
                         type === 'error' ? 'exclamation-circle' : 'info-circle';
        
        const notification = $('<div>').addClass(`alert ${alertClass} alert-dismissible fade show notification-toast`)
            .attr('role', 'alert')
            .css({
                'position': 'fixed',
                'top': '20px',
                'right': '20px',
                'z-index': '9999',
                'min-width': '300px'
            })
            .html(`<i class="fas fa-${iconClass}"></i> ${sanitizedMessage}<button type="button" class="btn-close" data-bs-dismiss="alert"></button>`);
        
        $('body').append(notification);
        
        setTimeout(() => {
            notification.fadeOut(() => notification.remove());
        }, duration);
    }

    // Confirmation dialogs
    static confirm(message, callback, options = {}) {
        const defaults = {
            title: 'Confirm Action',
            confirmText: 'Yes',
            cancelText: 'Cancel',
            type: 'warning'
        };
        const opts = { ...defaults, ...options };
        
        // Sanitize all text inputs
        const sanitizedMessage = $('<div>').text(message).html();
        const sanitizedTitle = $('<div>').text(opts.title).html();
        const sanitizedConfirmText = $('<div>').text(opts.confirmText).html();
        const sanitizedCancelText = $('<div>').text(opts.cancelText).html();
        
        const iconClass = opts.type === 'danger' ? 'exclamation-triangle text-danger' : 'question-circle text-warning';
        const btnClass = opts.type === 'danger' ? 'danger' : 'primary';
        
        const modal = $('<div>').addClass('modal fade').attr('id', 'confirmModal').attr('tabindex', '-1')
            .html(`
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal-title">${sanitizedTitle}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-${iconClass} fa-2x me-3"></i>
                                <p class="mb-0">${sanitizedMessage}</p>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">${sanitizedCancelText}</button>
                            <button type="button" class="btn btn-${btnClass}" id="confirmBtn">${sanitizedConfirmText}</button>
                        </div>
                    </div>
                </div>
            `);
        
        $('body').append(modal);
        const modalInstance = new bootstrap.Modal(modal[0]);
        modalInstance.show();
        
        modal.find('#confirmBtn').click(() => {
            modalInstance.hide();
            callback();
        });
        
        modal.on('hidden.bs.modal', () => modal.remove());
    }

    // Form validation
    static validateForm(form) {
        let isValid = true;
        $(form).find('[required]').each(function() {
            const field = $(this);
            if (!field.val().trim()) {
                field.addClass('is-invalid');
                isValid = false;
            } else {
                field.removeClass('is-invalid');
            }
        });
        return isValid;
    }

    // AJAX error handler
    static handleAjaxError(xhr) {
        let message = 'An error occurred. Please try again.';
        if (xhr.responseJSON && xhr.responseJSON.message) {
            message = xhr.responseJSON.message;
        }
        this.showNotification(message, 'error');
    }
}

// Global AJAX setup
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// Export for use
window.UIUtils = UIUtils;