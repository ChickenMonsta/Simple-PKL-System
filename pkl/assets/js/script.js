// ===== MODERN JAVASCRIPT ENHANCEMENTS =====

document.addEventListener('DOMContentLoaded', function() {
    // Enhanced auto-hide alerts dengan animasi
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transform = 'translateX(100%)';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // Advanced form validation dengan real-time feedback
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        const inputs = form.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            // Real-time validation
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            // Clear validation on focus
            input.addEventListener('focus', function() {
                this.classList.remove('is-invalid', 'is-valid');
            });
        });

        form.addEventListener('submit', function(e) {
            let isValid = true;
            const requiredFields = form.querySelectorAll('[required]');
            
            requiredFields.forEach(field => {
                if (!validateField(field)) {
                    isValid = false;
                }
            });
            
            if (!isValid) {
                e.preventDefault();
                showNotification('Harap isi semua field yang wajib dengan benar!', 'error');
                
                // Shake animation untuk form error
                form.style.animation = 'shake 0.5s ease-in-out';
                setTimeout(() => form.style.animation = '', 500);
            }
        });
    });

    // Enhanced date validation
    const tanggalMulai = document.querySelector('input[name="tanggal_mulai"]');
    const tanggalSelesai = document.querySelector('input[name="tanggal_selesai"]');
    
    if (tanggalMulai && tanggalSelesai) {
        tanggalMulai.addEventListener('change', validateDates);
        tanggalSelesai.addEventListener('change', validateDates);
    }

    // Add hover effects to cards
    const cards = document.querySelectorAll('.card, .stat-card');
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0) scale(1)';
        });
    });

    // Table row hover effects
    const tableRows = document.querySelectorAll('.table tbody tr');
    tableRows.forEach(row => {
        row.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#f8fafc';
            this.style.transform = 'scale(1.01)';
        });
        
        row.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
            this.style.transform = 'scale(1)';
        });
    });

    // Loading states untuk buttons
    const buttons = document.querySelectorAll('.btn');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            if (this.type === 'submit' || this.getAttribute('type') === 'submit') {
                const originalText = this.innerHTML;
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                this.disabled = true;
                
                setTimeout(() => {
                    this.innerHTML = originalText;
                    this.disabled = false;
                }, 2000);
            }
        });
    });

    // Smooth scrolling untuk anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });

    // Dynamic background particles untuk login page
    if (document.body.classList.contains('login-body')) {
        createParticles();
    }
});

// ===== VALIDATION FUNCTIONS =====
function validateField(field) {
    const value = field.value.trim();
    const isValid = value !== '';
    
    if (!isValid) {
        field.classList.add('is-invalid');
        field.classList.remove('is-valid');
        return false;
    } else {
        field.classList.add('is-valid');
        field.classList.remove('is-invalid');
        return true;
    }
}

function validateDates() {
    const mulai = document.querySelector('input[name="tanggal_mulai"]');
    const selesai = document.querySelector('input[name="tanggal_selesai"]');
    
    if (mulai.value && selesai.value) {
        const startDate = new Date(mulai.value);
        const endDate = new Date(selesai.value);
        
        if (endDate < startDate) {
            showNotification('Tanggal selesai tidak boleh sebelum tanggal mulai!', 'error');
            selesai.value = '';
            selesai.classList.add('is-invalid');
            return false;
        } else {
            selesai.classList.remove('is-invalid');
            selesai.classList.add('is-valid');
            return true;
        }
    }
    return true;
}

// ===== NOTIFICATION SYSTEM =====
function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `alert alert-${type} alert-dismissible fade show`;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 9999;
        min-width: 300px;
        animation: slideInRight 0.5s ease-out;
    `;
    
    notification.innerHTML = `
        ${message}
        <button type="button" class="btn-close" onclick="this.parentElement.remove()"></button>
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        if (notification.parentElement) {
            notification.style.animation = 'slideOutRight 0.5s ease-in';
            setTimeout(() => notification.remove(), 500);
        }
    }, 5000);
}

// ===== PARTICLE BACKGROUND =====
function createParticles() {
    const container = document.querySelector('.login-body');
    if (!container) return;
    
    for (let i = 0; i < 50; i++) {
        const particle = document.createElement('div');
        particle.style.cssText = `
            position: absolute;
            width: 4px;
            height: 4px;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            animation: floatParticle ${Math.random() * 10 + 10}s linear infinite;
            left: ${Math.random() * 100}%;
            top: ${Math.random() * 100}%;
        `;
        
        container.appendChild(particle);
    }
    
    // Add animation keyframes
    const style = document.createElement('style');
    style.textContent = `
        @keyframes floatParticle {
            0% { transform: translateY(0) rotate(0deg); opacity: 0; }
            10% { opacity: 1; }
            90% { opacity: 1; }
            100% { transform: translateY(-100vh) rotate(360deg); opacity: 0; }
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            10%, 30%, 50%, 70%, 90% { transform: translateX(-5px); }
            20%, 40%, 60%, 80% { transform: translateX(5px); }
        }
        
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
        
        .is-valid {
            border-color: #10b981 !important;
            box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1) !important;
        }
        
        .is-invalid {
            border-color: #ef4444 !important;
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
        }
    `;
    
    document.head.appendChild(style);
}

// ===== UTILITY FUNCTIONS =====
function formatDate(dateString) {
    const options = { 
        year: 'numeric', 
        month: 'long', 
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    };
    return new Date(dateString).toLocaleDateString('id-ID', options);
}

function showLoading(button = null) {
    if (button) {
        const originalText = button.innerHTML;
        button.dataset.originalText = originalText;
        button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
        button.disabled = true;
    }
    
    document.body.style.opacity = '0.7';
    document.body.style.pointerEvents = 'none';
}

function hideLoading(button = null) {
    if (button && button.dataset.originalText) {
        button.innerHTML = button.dataset.originalText;
        button.disabled = false;
    }
    
    document.body.style.opacity = '';
    document.body.style.pointerEvents = '';
}

// ===== CONFIRMATION DIALOG =====
function showConfirmation(message, callback) {
    const modal = document.createElement('div');
    modal.style.cssText = `
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        z-index: 9999;
    `;
    
    modal.innerHTML = `
        <div class="card" style="max-width: 400px; margin: 1rem;">
            <div class="card-header">
                <h5 class="mb-0">Konfirmasi</h5>
            </div>
            <div class="card-body">
                <p class="mb-4">${message}</p>
                <div class="d-flex gap-2 justify-content-end">
                    <button class="btn btn-secondary" onclick="this.closest('.modal').remove()">Batal</button>
                    <button class="btn btn-danger" onclick="this.closest('.modal').remove(); callback()">Ya, Lanjutkan</button>
                </div>
            </div>
        </div>
    `;
    
    modal.classList.add('modal');
    document.body.appendChild(modal);
    
    // Override callback untuk remove modal
    window.callback = function() {
        modal.remove();
        callback();
    };
}

// ===== TABLE ENHANCEMENTS =====
function sortTable(table, column, type = 'string') {
    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));
    const isAscending = tbody.dataset.sortOrder === 'asc';
    
    rows.sort((a, b) => {
        let aValue = a.cells[column].textContent.trim();
        let bValue = b.cells[column].textContent.trim();
        
        if (type === 'number') {
            aValue = parseFloat(aValue) || 0;
            bValue = parseFloat(bValue) || 0;
        } else if (type === 'date') {
            aValue = new Date(aValue);
            bValue = new Date(bValue);
        }
        
        if (isAscending) {
            return aValue > bValue ? 1 : -1;
        } else {
            return aValue < bValue ? 1 : -1;
        }
    });
    
    // Remove existing rows
    while (tbody.firstChild) {
        tbody.removeChild(tbody.firstChild);
    }
    
    // Add sorted rows
    rows.forEach(row => tbody.appendChild(row));
    
    // Toggle sort order
    tbody.dataset.sortOrder = isAscending ? 'desc' : 'asc';
    
    // Update header sort indicators
    table.querySelectorAll('th').forEach((th, index) => {
        th.classList.remove('sort-asc', 'sort-desc');
        if (index === column) {
            th.classList.add(isAscending ? 'sort-desc' : 'sort-asc');
        }
    });
}

// Auto-initialize table sorting
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('table thead th').forEach((th, index) => {
        th.style.cursor = 'pointer';
        th.addEventListener('click', () => {
            const table = th.closest('table');
            sortTable(table, index);
        });
    });
});