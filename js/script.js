/**
 * Food Management System - Main JavaScript
 * Handles client-side interactions and validations
 */

// Tab Switching Function
function switchTab(tabName) {
    // Hide all tab contents
    const contents = document.querySelectorAll('.tab-content');
    contents.forEach(content => {
        content.classList.remove('active');
    });

    // Remove active class from all buttons
    const buttons = document.querySelectorAll('.tab-btn');
    buttons.forEach(button => {
        button.classList.remove('active');
    });

    // Show selected tab
    const selectedTab = document.getElementById(tabName);
    if (selectedTab) {
        selectedTab.classList.add('active');
    }

    // Add active class to clicked button
    event.target.classList.add('active');
}

// Auth Tab Switching
function switchAuthTab(tabType) {
    const loginForm = document.getElementById('loginForm');
    const registerForm = document.getElementById('registerForm');
    const loginTab = document.getElementById('loginTab');
    const registerTab = document.getElementById('registerTab');

    if (tabType === 'login') {
        loginForm.classList.add('active');
        registerForm.classList.remove('active');
        loginTab.classList.add('active');
        registerTab.classList.remove('active');
    } else {
        registerForm.classList.add('active');
        loginForm.classList.remove('active');
        registerTab.classList.add('active');
        loginTab.classList.remove('active');
    }
}

// Validate Login Form
function validateLoginForm() {
    const username = document.getElementById('loginUsername');
    const password = document.getElementById('loginPassword');

    if (!username.value.trim()) {
        showAlert('Please enter username', 'danger');
        return false;
    }

    if (!password.value) {
        showAlert('Please enter password', 'danger');
        return false;
    }

    return true;
}

// Validate Register Form
function validateRegisterForm() {
    const username = document.getElementById('regUsername');
    const email = document.getElementById('regEmail');
    const password = document.getElementById('regPassword');
    const confirmPassword = document.getElementById('regConfirmPassword');
    const fullName = document.getElementById('regFullName');

    if (!username.value.trim()) {
        showAlert('Please enter username', 'danger');
        return false;
    }

    if (!email.value.trim() || !isValidEmail(email.value)) {
        showAlert('Please enter valid email', 'danger');
        return false;
    }

    if (!fullName.value.trim()) {
        showAlert('Please enter full name', 'danger');
        return false;
    }

    if (password.value.length < 6) {
        showAlert('Password must be at least 6 characters', 'danger');
        return false;
    }

    if (password.value !== confirmPassword.value) {
        showAlert('Passwords do not match', 'danger');
        return false;
    }

    return true;
}

// Email Validation
function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Add Inventory Item Form Validation
function validateAddItemForm() {
    const itemName = document.getElementById('itemName');
    const category = document.getElementById('category');
    const quantity = document.getElementById('quantity');
    const unit = document.getElementById('unit');
    const purchaseDate = document.getElementById('purchaseDate');
    const expirationDate = document.getElementById('expirationDate');

    if (!itemName.value.trim()) {
        showAlert('Please enter item name', 'danger');
        return false;
    }

    if (!category.value) {
        showAlert('Please select category', 'danger');
        return false;
    }

    if (!quantity.value || quantity.value <= 0) {
        showAlert('Please enter valid quantity', 'danger');
        return false;
    }

    if (!unit.value) {
        showAlert('Please select unit', 'danger');
        return false;
    }

    if (!purchaseDate.value) {
        showAlert('Please select purchase date', 'danger');
        return false;
    }

    if (!expirationDate.value) {
        showAlert('Please select expiration date', 'danger');
        return false;
    }

    // Check if expiration date is after purchase date
    if (new Date(expirationDate.value) <= new Date(purchaseDate.value)) {
        showAlert('Expiration date must be after purchase date', 'danger');
        return false;
    }

    return true;
}

// Update Item Form Validation
function validateUpdateItemForm() {
    const itemName = document.getElementById('updateItemName');
    const category = document.getElementById('updateCategory');
    const quantity = document.getElementById('updateQuantity');
    const unit = document.getElementById('updateUnit');
    const expirationDate = document.getElementById('updateExpirationDate');

    if (!itemName.value.trim()) {
        showAlert('Please enter item name', 'danger');
        return false;
    }

    if (!category.value) {
        showAlert('Please select category', 'danger');
        return false;
    }

    if (!quantity.value || quantity.value <= 0) {
        showAlert('Please enter valid quantity', 'danger');
        return false;
    }

    if (!unit.value) {
        showAlert('Please select unit', 'danger');
        return false;
    }

    if (!expirationDate.value) {
        showAlert('Please select expiration date', 'danger');
        return false;
    }

    return true;
}

// Share Item Form Validation
function validateShareForm() {
    const title = document.getElementById('shareTitle');
    const description = document.getElementById('shareDescription');
    const availableQuantity = document.getElementById('availableQuantity');
    const location = document.getElementById('shareLocation');
    const contactPhone = document.getElementById('shareContactPhone');

    if (!title.value.trim()) {
        showAlert('Please enter title', 'danger');
        return false;
    }

    if (!description.value.trim()) {
        showAlert('Please enter description', 'danger');
        return false;
    }

    if (!availableQuantity.value || availableQuantity.value <= 0) {
        showAlert('Please enter valid quantity', 'danger');
        return false;
    }

    if (!location.value.trim()) {
        showAlert('Please enter location', 'danger');
        return false;
    }

    if (!contactPhone.value.trim()) {
        showAlert('Please enter contact phone', 'danger');
        return false;
    }

    return true;
}

// Show Alert Message
function showAlert(message, type) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    
    const container = document.querySelector('.container') || document.body;
    container.insertBefore(alertDiv, container.firstChild);

    // Auto remove after 5 seconds
    setTimeout(() => {
        alertDiv.remove();
    }, 5000);
}

// Modal Functions
function openModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.add('active');
    }
}

function closeModal(modalId) {
    const modal = document.getElementById(modalId);
    if (modal) {
        modal.classList.remove('active');
    }
}

// Close modal when clicking outside
window.addEventListener('click', (event) => {
    if (event.target.classList.contains('modal')) {
        event.target.classList.remove('active');
    }
});

// Delete Confirmation
function confirmDelete(itemName) {
    return confirm(`Are you sure you want to delete "${itemName}"?`);
}

// Format Date
function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
}

// Calculate Days Until Expiration
function daysUntilExpiration(expirationDate) {
    const today = new Date();
    const expDate = new Date(expirationDate);
    const diffTime = expDate - today;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    return diffDays;
}

// Get Status Badge HTML
function getStatusBadge(status, expirationDate = null) {
    let badge = '';
    
    if (status === 'available') {
        if (expirationDate) {
            const days = daysUntilExpiration(expirationDate);
            if (days < 0) {
                badge = '<span class="badge badge-danger">Expired</span>';
            } else if (days <= 7) {
                badge = '<span class="badge badge-warning">Expiring Soon</span>';
            } else {
                badge = '<span class="badge badge-success">Available</span>';
            }
        } else {
            badge = '<span class="badge badge-success">Available</span>';
        }
    } else if (status === 'shared') {
        badge = '<span class="badge badge-info">Shared</span>';
    } else if (status === 'expired') {
        badge = '<span class="badge badge-danger">Expired</span>';
    }

    return badge;
}

// Update Inventory Item Modal
function openUpdateModal(itemId, itemName, category, quantity, unit, expirationDate, description) {
    document.getElementById('updateItemId').value = itemId;
    document.getElementById('updateItemName').value = itemName;
    document.getElementById('updateCategory').value = category;
    document.getElementById('updateQuantity').value = quantity;
    document.getElementById('updateUnit').value = unit;
    document.getElementById('updateExpirationDate').value = expirationDate;
    document.getElementById('updateDescription').value = description || '';

    openModal('updateItemModal');
}

// Share Item Modal
function openShareModal(itemId) {
    document.getElementById('shareItemId').value = itemId;
    openModal('shareItemModal');
}

// Request Item Modal
function openRequestModal(sharingId, maxQuantity) {
    document.getElementById('requestSharingId').value = sharingId;
    document.getElementById('requestQuantity').max = maxQuantity;
    openModal('requestItemModal');
}

// Populate Category Select
function populateCategories() {
    const categories = [
        'Vegetables',
        'Fruits',
        'Dairy',
        'Meat',
        'Grains',
        'Beverages',
        'Frozen',
        'Pantry',
        'Bakery',
        'Other'
    ];

    const categorySelects = document.querySelectorAll('select[id*="category"]');
    categorySelects.forEach(select => {
        if (select.options.length === 1) { // Only if empty
            categories.forEach(category => {
                const option = document.createElement('option');
                option.value = category;
                option.textContent = category;
                select.appendChild(option);
            });
        }
    });
}

// Populate Unit Select
function populateUnits() {
    const units = [
        'kg',
        'g',
        'liters',
        'ml',
        'pieces',
        'boxes',
        'bags',
        'bottles',
        'dozen',
        'pounds'
    ];

    const unitSelects = document.querySelectorAll('select[id*="unit"]');
    unitSelects.forEach(select => {
        if (select.options.length === 1) { // Only if empty
            units.forEach(unit => {
                const option = document.createElement('option');
                option.value = unit;
                option.textContent = unit;
                select.appendChild(option);
            });
        }
    });
}

// Initialize on Page Load
document.addEventListener('DOMContentLoaded', () => {
    populateCategories();
    populateUnits();
    
    // Set today's date as default for purchase date
    const purchaseDateInput = document.getElementById('purchaseDate');
    if (purchaseDateInput) {
        purchaseDateInput.valueAsDate = new Date();
    }

    // Set minimum date for expiration date
    const expirationDateInputs = document.querySelectorAll('input[id*="ExpirationDate"]');
    expirationDateInputs.forEach(input => {
        input.min = new Date().toISOString().split('T')[0];
    });
});

// Search/Filter functionality
function filterTable(inputId, tableId) {
    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);
    
    if (!input || !table) return;

    input.addEventListener('keyup', () => {
        const filter = input.value.toLowerCase();
        const rows = table.getElementsByTagName('tr');

        for (let i = 1; i < rows.length; i++) {
            const row = rows[i];
            const cells = row.getElementsByTagName('td');
            let found = false;

            for (let j = 0; j < cells.length; j++) {
                const cell = cells[j];
                if (cell.textContent.toLowerCase().includes(filter)) {
                    found = true;
                    break;
                }
            }

            row.style.display = found ? '' : 'none';
        }
    });
}

// Sort table by column
function sortTable(tableId, columnIndex) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const tbody = table.querySelector('tbody');
    const rows = Array.from(tbody.querySelectorAll('tr'));

    rows.sort((a, b) => {
        const aValue = a.cells[columnIndex].textContent.trim();
        const bValue = b.cells[columnIndex].textContent.trim();

        // Try to parse as number
        const aNum = parseFloat(aValue);
        const bNum = parseFloat(bValue);

        if (!isNaN(aNum) && !isNaN(bNum)) {
            return aNum - bNum;
        }

        // Sort as string
        return aValue.localeCompare(bValue);
    });

    rows.forEach(row => tbody.appendChild(row));
}

// Export to CSV
function exportTableToCSV(tableId, fileName) {
    const table = document.getElementById(tableId);
    if (!table) return;

    let csv = [];
    const rows = table.querySelectorAll('tr');

    rows.forEach(row => {
        const cells = row.querySelectorAll('th, td');
        const rowData = Array.from(cells).map(cell => {
            let text = cell.textContent.trim();
            text = text.replace(/"/g, '""'); // Escape quotes
            return `"${text}"`;
        });
        csv.push(rowData.join(','));
    });

    const csvContent = csv.join('\n');
    const blob = new Blob([csvContent], { type: 'text/csv' });
    const url = window.URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = fileName || 'export.csv';
    a.click();
    window.URL.revokeObjectURL(url);
}

// Print functionality
function printTable(tableId) {
    const table = document.getElementById(tableId);
    if (!table) return;

    const printWindow = window.open('', '', 'height=600,width=800');
    printWindow.document.write('<html><head><title>Print</title>');
    printWindow.document.write('<link rel="stylesheet" href="css/style.css">');
    printWindow.document.write('</head><body>');
    printWindow.document.write(table.outerHTML);
    printWindow.document.write('</body></html>');
    printWindow.document.close();
    printWindow.print();
}
