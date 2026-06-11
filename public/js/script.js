// ============================================
// Certificate Management JavaScript
// ============================================

document.addEventListener('DOMContentLoaded', function() {
    // Initialize tooltips if Bootstrap is available
    if (typeof bootstrap !== 'undefined') {
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
    }

    // Handle form submissions
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            // Disable submit button to prevent double submission
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.disabled = true;
            }
        });
    });

    // Handle delete confirmations
    document.querySelectorAll('form[onsubmit*="confirm"]').forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('هل تريد حذف هذا العنصر؟')) {
                e.preventDefault();
            }
        });
    });
});

// ============================================
// Certificate Functions
// ============================================

function previewCertificate(employeeId, typeId) {
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/certificates/preview';
    form.style.display = 'none';

    form.innerHTML = `
        <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
        <input type="hidden" name="employee_id" value="${employeeId}">
        <input type="hidden" name="certificate_type_id" value="${typeId}">
    `;

    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

function generateCertificate(employeeId, typeId) {
    if (!confirm('هل تريد إنشاء الشهادة؟')) {
        return false;
    }

    const form = document.createElement('form');
    form.method = 'POST';
    form.action = '/certificates/generate';
    form.style.display = 'none';

    form.innerHTML = `
        <input type="hidden" name="_token" value="${document.querySelector('meta[name="csrf-token"]').content}">
        <input type="hidden" name="employee_id" value="${employeeId}">
        <input type="hidden" name="certificate_type_id" value="${typeId}">
    `;

    document.body.appendChild(form);
    form.submit();
    document.body.removeChild(form);
}

function downloadCertificate(certificateId) {
    window.location.href = `/certificates/${certificateId}/download`;
}

function printCertificate(certificateId) {
    window.open(`/certificates/${certificateId}/print`, '_blank');
}

// ============================================
// Search and Filter Functions
// ============================================

function searchEmployees(query) {
    const table = document.querySelector('table tbody');
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        const name = row.cells[0].textContent.toLowerCase();
        const matricule = row.cells[1].textContent.toLowerCase();

        if (name.includes(query.toLowerCase()) || matricule.includes(query.toLowerCase())) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
}

// ============================================
// Form Validation
// ============================================

function validateForm(formId) {
    const form = document.getElementById(formId);
    if (form.checkValidity() === false) {
        event.preventDefault();
        event.stopPropagation();
    }
    form.classList.add('was-validated');
}

// ============================================
// Date Formatting
// ============================================

function formatDate(date) {
    const options = { year: 'numeric', month: '2-digit', day: '2-digit' };
    return new Date(date).toLocaleDateString('ar-MA', options);
}

// ============================================
// Notifications
// ============================================

function showNotification(message, type = 'info') {
    const alertClass = {
        'success': 'alert-success',
        'error': 'alert-danger',
        'warning': 'alert-warning',
        'info': 'alert-info'
    }[type] || 'alert-info';

    const alertHTML = `
        <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;

    const alertContainer = document.querySelector('.content-wrapper');
    if (alertContainer) {
        alertContainer.insertAdjacentHTML('afterbegin', alertHTML);

        // Auto-dismiss after 5 seconds
        setTimeout(() => {
            const alert = alertContainer.querySelector('.alert');
            if (alert) {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }
        }, 5000);
    }
}

// ============================================
// Print Functionality
// ============================================

function printPage() {
    window.print();
}

// Hide print buttons before printing
window.addEventListener('beforeprint', function() {
    document.querySelectorAll('.no-print').forEach(el => {
        el.style.display = 'none';
    });
});

window.addEventListener('afterprint', function() {
    document.querySelectorAll('.no-print').forEach(el => {
        el.style.display = '';
    });
});

// ============================================
// Export Functions
// ============================================

function exportTableToCSV(filename) {
    const table = document.querySelector('table');
    let csv = [];
    
    // Add headers
    const headers = [];
    table.querySelectorAll('thead th').forEach(th => {
        headers.push(th.textContent.trim());
    });
    csv.push(headers.join(','));

    // Add rows
    table.querySelectorAll('tbody tr').forEach(tr => {
        const row = [];
        tr.querySelectorAll('td').forEach((td, index) => {
            // Skip action columns
            if (index < headers.length - 1) {
                row.push('"' + td.textContent.trim() + '"');
            }
        });
        if (row.length > 0) {
            csv.push(row.join(','));
        }
    });

    // Download CSV
    const csvContent = 'data:text/csv;charset=utf-8,' + csv.join('\n');
    const link = document.createElement('a');
    link.setAttribute('href', encodeURI(csvContent));
    link.setAttribute('download', filename || 'export.csv');
    link.click();
}

// ============================================
// Modal Functions
// ============================================

function openModal(modalId) {
    if (typeof bootstrap !== 'undefined') {
        const modal = new bootstrap.Modal(document.getElementById(modalId));
        modal.show();
    }
}

function closeModal(modalId) {
    if (typeof bootstrap !== 'undefined') {
        const modal = bootstrap.Modal.getInstance(document.getElementById(modalId));
        if (modal) {
            modal.hide();
        }
    }
}
