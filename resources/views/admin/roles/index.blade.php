@extends('admin.layouts.app')

@push('css')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.2/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
@endpush

@section('title', 'Admin Role')

@section('content')
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">Admin Role</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item active">Admin Role</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    <div class="content">
        <div class="container-fluid">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Admin Roles</h3>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addRoleModal">
                        <i class="bi bi-plus-circle me-1"></i> Create Role
                    </button>
                </div>

                <div class="card-body">
                    <table id="rolesTable" class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Role Name</th>
                                <th>Permissions</th>
                                <th>Created At</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($roles as $index => $role)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $role->name }}</td>
                                    <td>
                                        @foreach ($role->permissions as $perm)
                                            <span class="badge bg-primary">{{ $perm->name }}</span>
                                        @endforeach
                                    </td>
                                    <td>{{ $role->created_at?->format('Y-m-d') ?? '-' }}</td>
                                    <td>
                                        <div class="d-flex gap-1">
                                            <button type="button" class="btn btn-sm btn-outline-info"
                                                data-bs-toggle="modal" data-bs-target="#editUserModal{{ $role->id }}">
                                                <i class="bi bi-pencil-square"></i>
                                            </button>
                                            <form action="{{ route('admin.roles.destroy', $role->id) }}" method="POST"
                                                class="d-inline delete-form">
                                                @csrf @method('DELETE')
                                                <button type="button" class="btn btn-sm btn-outline-danger delete-btn"
                                                    data-name="{{ $role->name }}">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                               @include('admin.roles.partials.edit-modal', ['roles' => $roles])
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @include('admin.roles.partials.add-modal')
@endsection

@push('scripts')
    <!-- Bootstrap & DataTable -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/2.3.2/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Initialize DataTable
            new DataTable('#rolesTable');

            // Delete confirmation using SweetAlert
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function () {
                    const form = this.closest('form');
                    const roleName = this.getAttribute('data-name') || 'this role';

                    Swal.fire({
                        title: 'Are you sure?',
                        text: `Delete "${roleName}"? This action cannot be undone.`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Yes, delete it!'
                    }).then((result) => {
                        if (result.isConfirmed) form.submit();
                    });
                });
            });

            // Global "Select All" in Add Modal
            const globalCheckbox = document.getElementById('permission_all');
            if (globalCheckbox) {
                globalCheckbox.addEventListener('change', function () {
                    const checkboxes = document.querySelectorAll(
                        '#addRoleModal input[name="permissions[]"]');
                    checkboxes.forEach(cb => cb.checked = this.checked);
                });
            }

            // "Select All" in Edit Modals
            document.querySelectorAll('[id^="permission_all_edit_"]').forEach(masterCheckbox => {
                masterCheckbox.addEventListener('change', function () {
                    const roleId = this.id.replace('permission_all_edit_', '');
                    const modal = document.getElementById(`editUserModal${roleId}`);
                    if (!modal) return;

                    const checkboxes = modal.querySelectorAll('input[name="permissions[]"]');
                    checkboxes.forEach(cb => cb.checked = this.checked);
                });
            });
        });

        // Group-wise checkbox toggle (for Add Modal)
        function CheckPermissionByGroup(groupClass, masterCheckbox) {
            const checkboxes = document.querySelectorAll(`.${groupClass} input[type="checkbox"]`);
            checkboxes.forEach(cb => cb.checked = masterCheckbox.checked);
        }
    </script>
@endpush

