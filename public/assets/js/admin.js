/**
 * IDReady (ID Tracker) - Admin Dashboard JavaScript
 * Handles CRUD operations, statistics, and admin UI interactions
 */

(function () {
    'use strict';

    var currentPage = 1;
    var currentSearch = '';

    // ============================================================
    // DOM Ready
    // ============================================================
    document.addEventListener('DOMContentLoaded', function () {

        // --- Load dashboard stats ---
        if (document.getElementById('dashboardStats')) {
            loadDashboardStats();
        }

        // --- Load records table ---
        if (document.getElementById('recordsTableBody')) {
            loadRecords();
        }

        // --- Search handler ---
        var searchInput = document.getElementById('searchRecords');
        if (searchInput) {
            searchInput.addEventListener('input', debounce(function () {
                currentSearch = searchInput.value.trim();
                currentPage = 1;
                loadRecords();
            }, 400));
        }

        // --- Add record form ---
        var addForm = document.getElementById('addRecordForm');
        if (addForm) {
            addForm.addEventListener('submit', handleAddRecord);
        }

        // --- Edit record form ---
        var editForm = document.getElementById('editRecordForm');
        if (editForm) {
            editForm.addEventListener('submit', handleEditRecord);
        }

        // --- Delete confirm ---
        var deleteConfirmBtn = document.getElementById('deleteConfirmBtn');
        if (deleteConfirmBtn) {
            deleteConfirmBtn.addEventListener('click', handleDeleteRecord);
        }

        // --- Login form ---
        var loginForm = document.getElementById('adminLoginForm');
        if (loginForm) {
            loginForm.addEventListener('submit', handleAdminLogin);
        }

        // --- Logout button ---
        var logoutBtn = document.getElementById('logoutBtn');
        if (logoutBtn) {
            logoutBtn.addEventListener('click', function () {
                window.location.href = 'logout.php';
            });
        }

        // --- Sidebar toggle (mobile) ---
        var sidebarToggle = document.getElementById('sidebarToggle');
        if (sidebarToggle) {
            sidebarToggle.addEventListener('click', function () {
                document.querySelector('.admin-sidebar').classList.toggle('show');
            });
        }
    });

    // ============================================================
    // Dashboard Statistics
    // ============================================================
    function loadDashboardStats() {
        fetch('../api/admin/stats.php')
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success && data.data) {
                    var d = data.data;

                    var totalEl = document.getElementById('statTotal');
                    var readyEl = document.getElementById('statReady');
                    var processingEl = document.getElementById('statProcessing');
                    var collectedEl = document.getElementById('statCollected');
                    var adminCountEl = document.getElementById('statAdmins');

                    if (totalEl) totalEl.textContent = d.total_records || 0;
                    if (readyEl) readyEl.textContent = d.by_status.ready || 0;
                    if (processingEl) processingEl.textContent = d.by_status.processing || 0;
                    if (collectedEl) collectedEl.textContent = d.by_status.collected || 0;
                    if (adminCountEl) adminCountEl.textContent = d.admin_count || 0;

                    // Activity log
                    var activityContainer = document.getElementById('recentActivity');
                    if (activityContainer && d.recent_activity) {
                        var html = '';
                        d.recent_activity.forEach(function (log) {
                            html += '<div class="activity-item">' +
                                '<div><strong>' + escapeHtml(log.username) + '</strong> ' +
                                escapeHtml(log.action) + '</div>' +
                                '<div class="activity-meta">' + escapeHtml(log.created_at) +
                                (log.ip_address ? ' &middot; ' + escapeHtml(log.ip_address) : '') +
                                '</div>' +
                                '</div>';
                        });
                        activityContainer.innerHTML = html;
                    }
                }
            })
            .catch(function (err) {
                console.error('Failed to load stats:', err);
            });
    }

    // ============================================================
    // Load Records (with pagination & search)
    // ============================================================
    function loadRecords() {
        var tbody = document.getElementById('recordsTableBody');
        if (!tbody) return;

        tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4">' +
            '<div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading...</td></tr>';

        var params = '?page=' + currentPage + '&per_page=20';
        if (currentSearch) {
            params += '&search=' + encodeURIComponent(currentSearch);
        }

        fetch('../api/admin/records.php' + params)
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success && data.data) {
                    renderRecordsTable(tbody, data.data.records);
                    renderPagination(data.data);
                } else {
                    tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">Failed to load records.</td></tr>';
                }
            })
            .catch(function () {
                tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">Connection error.</td></tr>';
            });
    }

    // ============================================================
    // Render Records Table
    // ============================================================
    function renderRecordsTable(tbody, records) {
        if (!records || records.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" class="text-center py-4 text-muted">No records found.</td></tr>';
            return;
        }

        var html = '';
        records.forEach(function (rec) {
            var statusBadge = 'processing';
            var statusLabel = 'Processing';
            if (rec.status === 'ready') { statusBadge = 'ready'; statusLabel = 'Ready'; }
            else if (rec.status === 'collected') { statusBadge = 'collected'; statusLabel = 'Collected'; }

            html += '<tr>' +
                '<td>' + escapeHtml(rec.id) + '</td>' +
                '<td><strong>' + escapeHtml(rec.national_id_number) + '</strong></td>' +
                '<td>' + escapeHtml(rec.applicant_name) + '</td>' +
                '<td>' + escapeHtml(rec.registration_center) + '</td>' +
                '<td>' + escapeHtml(rec.application_date) + '</td>' +
                '<td><span class="badge-status ' + statusBadge + '">' + statusLabel + '</span></td>' +
                '<td>' + (rec.collection_location ? escapeHtml(rec.collection_location) : '<span class="text-muted">-</span>') + '</td>' +
                '<td>' +
                '<button class="btn btn-sm btn-outline-primary btn-action me-1" onclick="openEditModal(' + rec.id + ')" title="Edit">' +
                '<i class="bi bi-pencil"></i></button>' +
                '<button class="btn btn-sm btn-outline-danger btn-action" onclick="openDeleteModal(' + rec.id + ')" title="Delete">' +
                '<i class="bi bi-trash"></i></button>' +
                '</td>' +
                '</tr>';
        });
        tbody.innerHTML = html;
    }

    // ============================================================
    // Render Pagination
    // ============================================================
    function renderPagination(data) {
        var container = document.getElementById('paginationControls');
        if (!container) return;

        var totalPages = data.total_pages || 1;
        if (totalPages <= 1) {
            container.innerHTML = '<span class="text-muted">Page ' + data.page + ' of ' + data.total_pages + '</span>';
            return;
        }

        var html = '<nav><ul class="pagination pagination-sm mb-0">';

        // Previous
        html += '<li class="page-item ' + (data.page <= 1 ? 'disabled' : '') + '">' +
            '<a class="page-link" href="#" onclick="changePage(' + (data.page - 1) + '); return false;">&laquo;</a></li>';

        for (var i = 1; i <= totalPages; i++) {
            if (i === data.page) {
                html += '<li class="page-item active"><span class="page-link">' + i + '</span></li>';
            } else {
                html += '<li class="page-item"><a class="page-link" href="#" onclick="changePage(' + i + '); return false;">' + i + '</a></li>';
            }
        }

        // Next
        html += '<li class="page-item ' + (data.page >= totalPages ? 'disabled' : '') + '">' +
            '<a class="page-link" href="#" onclick="changePage(' + (data.page + 1) + '); return false;">&raquo;</a></li>';

        html += '</ul></nav>';
        container.innerHTML = html;

        // Total info
        var infoEl = document.getElementById('paginationInfo');
        if (infoEl) {
            var from = ((data.page - 1) * data.per_page) + 1;
            var to = Math.min(data.page * data.per_page, data.total);
            infoEl.textContent = 'Showing ' + from + ' to ' + to + ' of ' + data.total + ' records';
        }
    }

    // ============================================================
    // Pagination helper (exposed globally)
    // ============================================================
    window.changePage = function (page) {
        currentPage = page;
        loadRecords();
    };

    // ============================================================
    // Add Record
    // ============================================================
    function handleAddRecord(e) {
        e.preventDefault();

        var data = getFormData('addRecordForm');
        if (!data) return;

        var submitBtn = e.target.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Saving...';

        fetch('../api/admin/records.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(function (res) { return res.json(); })
        .then(function (response) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-plus-lg me-2"></i>Add Record';

            if (response.success) {
                showAdminAlert('success', 'Record created successfully.');
                document.getElementById('addRecordModal').querySelector('[data-bs-dismiss="modal"]').click();
                document.getElementById('addRecordForm').reset();
                loadRecords();
                loadDashboardStats();
            } else {
                showAdminAlert('danger', response.message || 'Failed to create record.');
            }
        })
        .catch(function () {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-plus-lg me-2"></i>Add Record';
            showAdminAlert('danger', 'Connection error. Please try again.');
        });
    }

    // ============================================================
    // Edit Record
    // ============================================================
    window.openEditModal = function (id) {
        // Fetch record data
        fetch('../api/admin/records.php?search=' + id)
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.success && data.data.records) {
                    var rec = data.data.records.find(function (r) { return r.id == id; });
                    if (rec) {
                        document.getElementById('editId').value = rec.id;
                        document.getElementById('editNationalId').value = rec.national_id_number;
                        document.getElementById('editName').value = rec.applicant_name;
                        document.getElementById('editCenter').value = rec.registration_center;
                        document.getElementById('editDate').value = rec.application_date;
                        document.getElementById('editStatus').value = rec.status;
                        document.getElementById('editCollection').value = rec.collection_location || '';

                        var modal = new bootstrap.Modal(document.getElementById('editRecordModal'));
                        modal.show();
                    }
                }
            })
            .catch(function () {
                showAdminAlert('danger', 'Failed to load record details.');
            });
    };

    function handleEditRecord(e) {
        e.preventDefault();

        var data = getFormData('editRecordForm');
        if (!data) return;
        data.id = parseInt(document.getElementById('editId').value);

        var submitBtn = e.target.querySelector('button[type="submit"]');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Updating...';

        fetch('../api/admin/records.php', {
            method: 'PUT',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        })
        .then(function (res) { return res.json(); })
        .then(function (response) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check-lg me-2"></i>Update Record';

            if (response.success) {
                showAdminAlert('success', 'Record updated successfully.');
                document.getElementById('editRecordModal').querySelector('[data-bs-dismiss="modal"]').click();
                loadRecords();
                loadDashboardStats();
            } else {
                showAdminAlert('danger', response.message || 'Failed to update record.');
            }
        })
        .catch(function () {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check-lg me-2"></i>Update Record';
            showAdminAlert('danger', 'Connection error. Please try again.');
        });
    }

    // ============================================================
    // Delete Record
    // ============================================================
    var deleteRecordId = null;

    window.openDeleteModal = function (id) {
        deleteRecordId = id;
        document.getElementById('deleteRecordId').textContent = id;
        var modal = new bootstrap.Modal(document.getElementById('deleteRecordModal'));
        modal.show();
    };

    function handleDeleteRecord() {
        if (!deleteRecordId) return;

        var btn = document.getElementById('deleteConfirmBtn');
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Deleting...';

        fetch('../api/admin/records.php', {
            method: 'DELETE',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ id: deleteRecordId })
        })
        .then(function (res) { return res.json(); })
        .then(function (response) {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-trash me-2"></i>Delete';

            if (response.success) {
                showAdminAlert('success', 'Record deleted successfully.');
                document.getElementById('deleteRecordModal').querySelector('[data-bs-dismiss="modal"]').click();
                deleteRecordId = null;
                loadRecords();
                loadDashboardStats();
            } else {
                showAdminAlert('danger', response.message || 'Failed to delete record.');
            }
        })
        .catch(function () {
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-trash me-2"></i>Delete';
            showAdminAlert('danger', 'Connection error. Please try again.');
        });
    }

    // ============================================================
    // Admin Login
    // ============================================================
    function handleAdminLogin(e) {
        e.preventDefault();

        var username = document.getElementById('loginUsername').value.trim();
        var password = document.getElementById('loginPassword').value;
        var errorDiv = document.getElementById('loginError');
        var submitBtn = e.target.querySelector('button[type="submit"]');

        if (!username || !password) {
            if (errorDiv) errorDiv.textContent = 'Please enter both username and password.';
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Signing in...';

        fetch('../api/admin/login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username: username, password: password })
        })
        .then(function (res) { return res.json(); })
        .then(function (response) {
            if (response.success) {
                window.location.href = 'dashboard.php';
            } else {
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Sign In';
                if (errorDiv) errorDiv.textContent = response.message || 'Invalid credentials.';
            }
        })
        .catch(function () {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-box-arrow-in-right me-2"></i>Sign In';
            if (errorDiv) errorDiv.textContent = 'Connection error. Please try again.';
        });
    }

    // ============================================================
    // Utility Functions
    // ============================================================
    function getFormData(formId) {
        var form = document.getElementById(formId);
        if (!form) return null;

        var inputs = form.querySelectorAll('input, select, textarea');
        var data = {};
        var valid = true;

        inputs.forEach(function (input) {
            if (input.name) {
                data[input.name] = input.value.trim();
                if (input.required && !data[input.name]) {
                    input.classList.add('is-invalid');
                    valid = false;
                } else {
                    input.classList.remove('is-invalid');
                }
            }
        });

        return valid ? data : null;
    }

    function showAdminAlert(type, message) {
        var container = document.getElementById('adminAlertContainer');
        if (!container) return;

        var alertClass = type === 'success' ? 'alert-success' :
                         type === 'danger' ? 'alert-danger' : 'alert-info';
        var html = '<div class="alert ' + alertClass + ' alert-dismissible fade show" role="alert">' +
            escapeHtml(message) +
            '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' +
            '</div>';
        container.innerHTML = html;

        // Auto-dismiss after 5 seconds
        setTimeout(function () {
            var alert = container.querySelector('.alert');
            if (alert) {
                alert.classList.remove('show');
                setTimeout(function () { container.innerHTML = ''; }, 300);
            }
        }, 5000);
    }

    function escapeHtml(text) {
        if (!text) return '';
        var div = document.createElement('div');
        div.appendChild(document.createTextNode(String(text)));
        return div.innerHTML;
    }

    function debounce(fn, delay) {
        var timer = null;
        return function () {
            var context = this;
            var args = arguments;
            clearTimeout(timer);
            timer = setTimeout(function () {
                fn.apply(context, args);
            }, delay);
        };
    }

})();
