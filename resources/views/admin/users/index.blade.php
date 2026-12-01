@extends('super_admin_layout.main')

@section('template_title')
    Admin users management
@endsection

@section('content')
    @push('css_scr_link')
        <style>
            body {
                background-color: #f4f6f9;
            }

            .card {
                border-radius: 12px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
            }

            .card-header {
                background: #0d6efd;
                color: #fff;
                border-radius: 12px 12px 0 0;
            }

            .permission-card {
                background: #fff;
                border-radius: 10px;
                padding: 15px;
                box-shadow: 0 0 8px rgba(0, 0, 0, 0.05);
                margin-bottom: 15px;
                transition: 0.2s;
            }

            .permission-card:hover {
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            }

            .permission-card h5 {
                font-size: 16px;
                font-weight: 600;
                color: #0d6efd;
                margin-bottom: 10px;
            }

            .form-check-label {
                font-size: 14px;
            }

            .modal-body {
                max-height: 75vh;
                overflow-y: auto;
            }
        </style>
    @endpush

    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3 class="fw-bold"><i class="fa fa-users me-2"></i>User Management</h3>
            <button class="btn btn-primary" id="addUserBtn"><i class="fa fa-plus"></i> Add User</button>
        </div>

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-striped align-middle text-center" id="userTable">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th class="d-none">Permissions</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add/Edit User Modal -->
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Add User</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="userForm">
                        <input type="hidden" id="userId">
                        <div class="mb-3">
                            <label>Name</label>
                            <input type="text" id="name" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Email</label>
                            <input type="email" id="email" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label>Role</label>
                            <div class="d-flex align-items-center gap-2">
                                <select id="role" class="form-control" required>
                                    <option value="">Select Role</option>
                                    <option value="1">Admin</option>
                                    <option value="2">Manager</option>
                                    <option value="3">Staff</option>
                                    <option value="4" selected>User</option>
                                </select>
                                <a href="#" id="viewRolePerm"
                                    class="small text-primary text-decoration-none w-50 text-end d-none">View Permissions</a>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Save</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Permission Modal -->
    <div class="modal fade" id="permissionModal" tabindex="-1">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Assign Permissions</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">

                    <div class="row">
                        <!-- User Management -->
                        <div class="col-md-4">
                            <div class="permission-card">
                                <h5>👤 User Management</h5>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="view_users"><label class="form-check-label">View Users</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="add_users"><label class="form-check-label">Add Users</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="edit_users"><label class="form-check-label">Edit Users</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="delete_users"><label class="form-check-label">Delete Users</label></div>
                            </div>
                        </div>

                        <!-- Reports -->
                        <div class="col-md-4">
                            <div class="permission-card">
                                <h5>🧾 Reports</h5>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="view_reports"><label class="form-check-label">View Reports</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="download_reports"><label class="form-check-label">Download Reports</label>
                                </div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="export_reports"><label class="form-check-label">Export Reports</label></div>
                            </div>
                        </div>

                        <!-- Settings -->
                        <div class="col-md-4">
                            <div class="permission-card">
                                <h5>⚙️ Settings</h5>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="view_settings"><label class="form-check-label">View Settings</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="update_settings"><label class="form-check-label">Update Settings</label>
                                </div>
                            </div>
                        </div>

                        <!-- Transactions -->
                        <div class="col-md-4">
                            <div class="permission-card">
                                <h5>💰 Transactions</h5>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="add_transaction"><label class="form-check-label">Add Transaction</label>
                                </div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="view_transaction"><label class="form-check-label">View Transactions</label>
                                </div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="approve_transaction"><label class="form-check-label">Approve
                                        Transaction</label></div>
                            </div>
                        </div>

                        <!-- Roles -->
                        <div class="col-md-4">
                            <div class="permission-card">
                                <h5>🧩 Roles</h5>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="add_role"><label class="form-check-label">Add Role</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="edit_role"><label class="form-check-label">Edit Role</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="delete_role"><label class="form-check-label">Delete Role</label></div>
                            </div>
                        </div>

                        <!-- Misc -->
                        <div class="col-md-4">
                            <div class="permission-card">
                                <h5>🔧 Other</h5>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="backup_data"><label class="form-check-label">Backup Data</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="restore_data"><label class="form-check-label">Restore Data</label></div>
                                <div class="form-check"><input class="form-check-input perm-chk" type="checkbox"
                                        value="sync_server"><label class="form-check-label">Sync Server</label></div>
                            </div>
                        </div>
                    </div>

                    <button class="btn btn-primary mt-3 d-none" id="savePermissions">Save Permissions</button>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('scr')
    <script>
        let users = [];
        $(document).ready(function() {
            $("#addUserBtn").click(() => {
                $("#userForm")[0].reset();
                $("#userId").val("");
                $("#userModal .modal-title").text("Add User");
                $('#userModal').modal('show');
                $('#role').removeClass('is-invalid');
            });

            loadUsers();
            //loadRoles();

            function loadUsers() {
                $.ajax({
                    url: "{{ url('/') }}/api/users/list",
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        users = res;
                        let html = '';
                        res.forEach((u, i) => {
                            html += `
                    <tr>
                      <td>${i+1}</td>
                      <td>${u.name}</td>
                      <td>${u.email}</td>
                      <td>${u.role_name || '-'}</td>
                      <td class="d-none"><button class="btn btn-sm btn-warning assignPerm" data-id="${u.id}">View <i class="fa fa-lock"></i></button></td>
                      <td>
                        <button class="btn btn-sm btn-info editUser" data-id="${u.id}"><i class="fa fa-edit"></i></button>
                        <button class="btn btn-sm btn-danger deleteUser" data-id="${u.id}"><i class="fa fa-trash"></i></button>

                      </td>
                    </tr>`;
                        });
                        $('#userTable tbody').html(html);
                    },
                    error: function(xhr) {
                        toastr.error('Failed to load users: ' + xhr.statusText);
                    }
                });
            }

            function loadRoles() {
                $.ajax({
                    url: "{{ url('/') }}/api/roles/list",
                    type: 'GET',
                    dataType: 'json',
                    success: function(res) {
                        $('#role').empty().append(`<option value="">Select Role</option>`);
                        res.forEach(r => $('#role').append(
                            `<option value="${r.id}">${r.name}</option>`));
                    },
                    error: function(xhr) {
                        toastr.error('Failed to load roles: ' + xhr.statusText);
                    }
                });
            }

            $('#userForm').submit(function(e) {
                e.preventDefault();
                $.ajax({
                    url: "{{ url('/') }}/api/users/save",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: $('#userId').val(),
                        name: $('#name').val(),
                        email: $('#email').val(),
                        role_id: $('#role').val(),
                    },
                    dataType: 'json',
                    success: function(res) {
                        toastr.success(res.message || 'User saved successfully');
                        $('#userModal').modal('hide');
                        loadUsers();
                    },
                    error: function(xhr) {
                        toastr.error('Error saving user: ' + xhr.responseText);
                    }
                });
            });

            $(document).on('click', '.editUser', function() {
                const userId = $(this).data('id');

                // Get user data from API
                $.ajax({
                    url: `{{ url('/') }}/api/users/by-id/${userId}`,
                    type: "GET",
                    dataType: "json",
                    success: function(user) {
                        $("#userModal .modal-title").text(`Update User : ${user.name??''}`);
                        $('#userModal').modal('show');
                        $('#role').removeClass('is-invalid');

                        $('#userId').val(user.id);
                        $('#name').val(user.name);
                        $('#email').val(user.email);
                        $('#role').val(user.role_id);
                    },
                    error: function(xhr) {
                        alert('Failed to load user: ' + xhr.responseText);
                    }
                });
            });

            $(document).on('click', '.deleteUser', function() {
                if (!confirm('Delete this user?')) return;
                $.ajax({
                    url: "{{ url('/') }}/api/users/delete",
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: $(this).data('id')
                    },
                    dataType: 'json',
                    success: function(res) {
                        toastr.success(res.message || 'User deleted');
                        loadUsers();
                    },
                    error: function(xhr) {
                        toastr.error('Error deleting user: ' + xhr.responseText);
                    }
                });
            });

            // View Role Permissions
            $('#viewRolePerm').click(function(e) {
                e.preventDefault();
                const roleId = $('#role').val();
                if (!roleId) {
                    $('#role').focus().addClass('is-invalid');
                    return toastr.error('Select a role first!');
                }

                $('#permissionModal .modal-body').html('<div class="row">Loading...</div>');
                $.get(`{{ url('/') }}/api/permissions/by-role/${roleId}`, function(res) {
                    renderPermissionsModal(res, roleId);
                });
            });

            // Assign permissions button for each user
            $(document).on("click", ".assignPerm", function() {
                let userId = $(this).data("id");
                let user = users.find(u => u.id == userId);
                if (!user) return toastr.error("User not found!");
                if (!user.role_id) return toastr.error("Assign role first!");

                $.get("{{ url('/') }}/api/permissions/by-role/" + user.role_id, function(res) {
                    renderPermissionsModal(res, user.role_id);
                });
            });

            // Render permissions modal dynamically
            function renderPermissionsModal(res, roleId) {
                console.log(res);

                let html = '<div class="row">';
                res.modules.forEach(m => {
                    html += `<div class="col-md-4"><div class="permission-card"><h5>${m.module}</h5>`;
                    m.permissions.forEach(p => {
                        html += `<div class="form-check">
                            <input type="checkbox" class="form-check-input perm-chk" value="${p.id}" ${p.checked ? 'checked' : ''}>
                            <label class="form-check-label">${p.name}</label>
                         </div>`;
                    });
                    html += '</div></div>';
                });
                html += '</div>';
                html +=
                    `<button class="btn btn-primary mt-3 d-none" id="savePermissions" data-role-id="${roleId}">Save Permissions</button>`;
                $('#permissionModal .modal-body').html(html);

                const permissionModal = new bootstrap.Modal(document.getElementById('permissionModal'));
                permissionModal.show();
            }

            // Save role permissions
            $(document).on('click', '#savePermissions', function() {
                const roleId = $(this).data('role-id');
                if (!roleId) return toastr.error('Role not found!');
                const perms = [];
                $('.perm-chk:checked').each(function() {
                    perms.push($(this).val());

                });

                $.post("{{ url('/') }}/api/permissions/save-role", {
                    _token: '{{ csrf_token() }}',
                    role_id: roleId,
                    permissions: perms
                }, function(res) {
                    toastr.success(res.message || 'Permissions saved successfully');
                    $('#permissionModal').modal('hide');
                    loadUsers();
                });
            });
        });
    </script>
@endpush
