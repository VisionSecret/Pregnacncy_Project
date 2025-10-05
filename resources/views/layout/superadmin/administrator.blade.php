@extends('layout.app')

@section('title', 'Administrator Management')

@section('content')
    <style>
        .form-group {
            margin-bottom: 1rem;
        }

        .form-control {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        .btn-secondary {
            background-color: #6c757d;
            color: white;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        .table th,
        .table td {
            padding: 0.75rem;
            border: 1px solid #ddd;
            text-align: left;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .status-active {
            background-color: #d4edda;
            color: #155724;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 12px;
        }

        .status-inactive {
            background-color: #f8d7da;
            color: #721c24;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 12px;
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: #fefefe;
            margin: 5% auto;
            padding: 20px;
            border: 1px solid #888;
            width: 80%;
            max-width: 600px;
            border-radius: 8px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .close {
            color: #aaa;
            float: right;
            font-size: 28px;
            font-weight: bold;
            cursor: pointer;
        }

        .close:hover {
            color: black;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .alert {
            padding: 0.75rem 1rem;
            margin-bottom: 1rem;
            border: 1px solid transparent;
            border-radius: 4px;
        }

        .alert-success {
            color: #155724;
            background-color: #d4edda;
            border-color: #c3e6cb;
        }

        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
        }
    </style>

    <div class="container">
        <div class="header-section">
            <h1>Administrator Management</h1>
            <p>Manage administrator accounts and their permissions.</p>

            @can('edit-users')
                <button type="button" class="btn btn-primary" onclick="openModal('addModal')">
                    Add New Administrator
                </button>
            @endcan
        </div>

        <!-- Stats Section -->
        <div class="stats-section"
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1rem; margin: 2rem 0;">
            <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; text-align: center;">
                <h3>Total Admins</h3>
                <p style="font-size: 2rem; margin: 0; color: #007bff;">{{ $admins->total() }}</p>
            </div>
            <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; text-align: center;">
                <h3>Active Users</h3>
                <p style="font-size: 2rem; margin: 0; color: #28a745;">{{ $admins->where('status', 1)->count() }}</p>
            </div>
            <div style="background: #f8f9fa; padding: 1rem; border-radius: 8px; text-align: center;">
                <h3>Inactive Users</h3>
                <p style="font-size: 2rem; margin: 0; color: #dc3545;">{{ $admins->where('status', 0)->count() }}</p>
            </div>
        </div>

        <!-- Search and Filter Section -->
        <div class="filter-section" style="margin: 2rem 0;">
            <form method="GET" action=""
                style="display: grid; grid-template-columns: 1fr 1fr 1fr auto; gap: 1rem; align-items: end;">
                <div class="form-group">
                    <label>Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search by name, username, email"
                        value="{{ request('search') }}">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control">
                        <option value="">All Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Type</label>
                    <select name="type" class="form-control">
                        <option value="">All Types</option>
                        <option value="admin" {{ request('type') == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="manager" {{ request('type') == 'manager' ? 'selected' : '' }}>Manager</option>
                        <option value="editor" {{ request('type') == 'editor' ? 'selected' : '' }}>Editor</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Filter</button>
            </form>
        </div>

        <!-- Admins Table -->
        <div class="table-section">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <table class="table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Username</th>
                        <th>Email</th>
                        <th>Designation</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($admins as $admin)
                        <tr>
                            <td>{{ $admin->id }}</td>
                            <td>{{ $admin->first_name }} {{ $admin->last_name }}</td>
                            <td>{{ $admin->username }}</td>
                            <td>{{ $admin->email }}</td>
                            <td>{{ $admin->designation ?? 'N/A' }}</td>
                            <td>{{ $admin->type ?? 'N/A' }}</td>
                            <td>
                                @if ($admin->status == 1)
                                    <span class="status-active">Active</span>
                                @else
                                    <span class="status-inactive">Inactive</span>
                                @endif
                            </td>
                            <td>
                                <button class="btn btn-primary" onclick="viewAdmin({{ $admin->id }})">View</button>
                                @can('edit-users')
                                    <button class="btn btn-success" onclick="editAdmin({{ $admin->id }})">Edit</button>
                                    <button class="btn btn-danger" onclick="deleteAdmin({{ $admin->id }})">Delete</button>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" style="text-align: center; padding: 2rem;">No administrators found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <!-- Pagination -->
            @if ($admins->hasPages())
                <div style="margin-top: 2rem;">
                    {{ $admins->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Add Admin Modal -->
    <div id="addModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('addModal')">&times;</span>
            <h2>Add New Administrator</h2>

            <form action="{{ route('admins.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="grid-2">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label>Password *</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password *</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Designation</label>
                    <input type="text" name="designation" class="form-control">
                </div>

                <div class="form-group">
                    <label>Bio Data</label>
                    <textarea name="bio_data" class="form-control" rows="3"></textarea>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label>Type *</label>
                        <select name="type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="admin">Admin</option>
                            <option value="editor">Editor</option>
                            <option value="moderator">Moderator</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" class="form-control" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Assign Role *</label>
                    <select name="role" class="form-control" required>
                        <option value="">Select Role</option>
                        @foreach ($roles as $role)
                            <option value="{{ $role->name }}">{{ ucfirst($role->name) }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label>Profile Photo</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>

                <div style="text-align: right; margin-top: 2rem;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('addModal')">Cancel</button>
                    <button type="submit" class="btn btn-primary">Create Admin</button>
                </div>
            </form>
        </div>
    </div>


    <!-- Edit Admin Modal -->
    <div id="editModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('editModal')">&times;</span>
            <h2>Edit Administrator</h2>

            <form id="editForm" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="grid-2">
                    <div class="form-group">
                        <label>First Name *</label>
                        <input type="text" name="first_name" id="edit_first_name" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Last Name *</label>
                        <input type="text" name="last_name" id="edit_last_name" class="form-control" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Username *</label>
                    <input type="text" name="username" id="edit_username" class="form-control" required>
                </div>

                <div class="form-group">
                    <label>Email *</label>
                    <input type="email" name="email" id="edit_email" class="form-control" required>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label>Password (leave blank to keep current)</label>
                        <input type="password" name="password" class="form-control">
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>

                <div class="form-group">
                    <label>Designation</label>
                    <input type="text" name="designation" id="edit_designation" class="form-control">
                </div>

                <div class="form-group">
                    <label>Bio Data</label>
                    <textarea name="bio_data" id="edit_bio_data" class="form-control" rows="3"></textarea>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label>Type *</label>
                        <select name="type" id="edit_type" class="form-control" required>
                            <option value="">Select Type</option>
                            <option value="admin">Admin</option>
                            <option value="manager">Manager</option>
                            <option value="editor">Editor</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Status *</label>
                        <select name="status" id="edit_status" class="form-control" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label>Profile Photo</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                    <small>Leave empty to keep current photo</small>
                </div>

                <div style="text-align: right; margin-top: 2rem;">
                    <button type="button" class="btn btn-secondary" onclick="closeModal('editModal')">Cancel</button>
                    <button type="submit" class="btn btn-success">Update Admin</button>
                </div>
            </form>
        </div>
    </div>

    <!-- View Admin Modal -->
    <div id="viewModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('viewModal')">&times;</span>
            <h2>Administrator Details</h2>

            <div id="adminDetails">
                <!-- Admin details will be loaded here -->
            </div>

            <div style="text-align: right; margin-top: 2rem;">
                <button type="button" class="btn btn-secondary" onclick="closeModal('viewModal')">Close</button>
            </div>
        </div>
    </div>

    <script>
        // Modal functions
        function openModal(modalId) {
            document.getElementById(modalId).style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }

        // View admin details
        function viewAdmin(id) {
            fetch(`/admin/admins/${id}`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const admin = data.admin;
                        document.getElementById('adminDetails').innerHTML = `
                        <div class="grid-2">
                            <div>
                                <p><strong>Name:</strong> ${admin.first_name} ${admin.last_name}</p>
                                <p><strong>Username:</strong> ${admin.username}</p>
                                <p><strong>Email:</strong> ${admin.email}</p>
                                <p><strong>Designation:</strong> ${admin.designation || 'N/A'}</p>
                            </div>
                            <div>
                                <p><strong>Type:</strong> ${admin.type || 'N/A'}</p>
                                <p><strong>Status:</strong> <span class="status-${admin.status}">${admin.status}</span></p>
                                <p><strong>Created:</strong> ${admin.created_at || 'N/A'}</p>
                                <p><strong>Updated:</strong> ${admin.updated_at || 'N/A'}</p>
                            </div>
                        </div>
                        ${admin.bio_data ? `<div style="margin-top: 1rem;"><strong>Bio:</strong><p>${admin.bio_data}</p></div>` : ''}
                        ${admin.photo ? `<div style="margin-top: 1rem;"><strong>Photo:</strong><br><img src="${admin.photo}" alt="Profile Photo" style="max-width: 200px; border-radius: 8px;"></div>` : ''}
                    `;
                        openModal('viewModal');
                    } else {
                        alert('Failed to load admin details');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading admin details');
                });
        }

        // Edit admin
        function editAdmin(id) {
            fetch(`/admin/admins/${id}/edit`, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        const admin = data.admin;
                        document.getElementById('editForm').action = `/admin/admins/${id}`;
                        document.getElementById('edit_first_name').value = admin.first_name || '';
                        document.getElementById('edit_last_name').value = admin.last_name || '';
                        document.getElementById('edit_username').value = admin.username || '';
                        document.getElementById('edit_email').value = admin.email || '';
                        document.getElementById('edit_designation').value = admin.designation || '';
                        document.getElementById('edit_bio_data').value = admin.bio_data || '';
                        document.getElementById('edit_type').value = admin.type || '';
                        document.getElementById('edit_status').value = admin.status || '';
                        openModal('editModal');
                    } else {
                        alert('Failed to load admin data');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading admin data');
                });
        }

        // Delete admin
        function deleteAdmin(id) {
            if (confirm('Are you sure you want to delete this administrator? This action cannot be undone.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/admin/admins/${id}`;
                form.innerHTML = `
                    @csrf
                    @method('DELETE')
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

@endsection
