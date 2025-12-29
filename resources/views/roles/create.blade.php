@extends('layouts.app')

@section('title', 'Create Role - CRM')

@section('content')
    <!-- start page title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                <h4 class="mb-sm-0">Roles</h4>
                <div class="page-title-right">
                    <select class="form-select" id="roleFilter" onchange="filterRoles()">
                        <option value="all" {{ $filter == 'all' ? 'selected' : '' }}>All Roles</option>
                        @foreach($allRoleNames as $roleName)
                            <option value="{{ $roleName }}" {{ $filter == $roleName ? 'selected' : '' }}>{{ $roleName }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>
    </div>
    <!-- end page title -->

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="card-title">Roles List</h4>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createRoleModal">
                            <i class="uil uil-plus"></i> Create Role
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Role Name</th>
                                    <th>User Name</th>
                                    <th>User Email</th>
                                    <th>Created Date</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($roles as $role)
                                <tr>
                                    <td>{{ $role->role_name }}</td>
                                    <td>{{ $role->user_name }}</td>
                                    <td>{{ $role->user_email }}</td>
                                    <td>{{ $role->created_at->format('Y-m-d') }}</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary" onclick="editRole({{ $role->id }})">Edit</button>
                                        <button class="btn btn-sm btn-outline-danger" onclick="deleteRole({{ $role->id }})">Delete</button>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="uil uil-user-times font-size-24 mb-2"></i><br>
                                        No roles assigned yet
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    {{ $roles->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>

    <!-- Create Role Modal -->
    <div class="modal fade" id="createRoleModal" tabindex="-1" aria-labelledby="createRoleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="createRoleModalLabel">Create New Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="createRoleForm">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="role_name" class="form-label">Role Name</label>
                            <input type="text" class="form-control" id="role_name" name="role_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="user_name" class="form-label">User Name</label>
                            <input type="text" class="form-control" id="user_name" name="user_name" required>
                        </div>
                        <div class="mb-3">
                            <label for="user_email" class="form-label">User Email</label>
                            <input type="email" class="form-control" id="user_email" name="user_email" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Create Role</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet">
    
    <script>
        $('#createRoleForm').on('submit', function(e) {
            e.preventDefault();
            
            var id = $(this).attr('data-id');
            var url = id ? '/roles/' + id : '/roles';
            var method = id ? 'PUT' : 'POST';
            
            $.ajax({
                url: url,
                type: method,
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message);
                        $('#createRoleModal').modal('hide');
                        $('#createRoleForm')[0].reset();
                        $('#createRoleForm').removeAttr('data-id');
                        $('#createRoleModalLabel').text('Create New Role');
                        location.reload();
                    }
                },
                error: function(xhr) {
                    toastr.error('Error saving role');
                }
            });
        });
        
        function deleteRole(id) {
            if (confirm('Are you sure you want to delete this role?')) {
                $.ajax({
                    url: '/roles/' + id,
                    type: 'DELETE',
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message);
                            location.reload();
                        }
                    },
                    error: function(xhr) {
                        toastr.error('Error deleting role');
                    }
                });
            }
        }
        
        function editRole(id) {
            $.get('/roles/' + id + '/edit', function(role) {
                $('#role_name').val(role.role_name);
                $('#user_name').val(role.user_name);
                $('#user_email').val(role.user_email);
                $('#createRoleModalLabel').text('Edit Role');
                $('#createRoleForm').attr('data-id', id);
                $('#createRoleModal').modal('show');
            });
        }
        
        function filterRoles() {
            var selectedRole = $('#roleFilter').val();
            window.location.href = '{{ url("/create-role") }}?role=' + selectedRole;
        }
    </script>
@endpush