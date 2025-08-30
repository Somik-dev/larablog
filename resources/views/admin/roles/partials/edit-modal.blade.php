@foreach ($roles as $role)
    <div class="modal fade" id="editUserModal{{ $role->id }}" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <form action="{{ route('admin.roles.update', $role->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5>Edit Role - {{ $role->name }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <!-- Role Name Input -->
                        <div class="mb-3">
                            <label class="form-label">Role Name</label>
                            <input type="text" class="form-control" name="name" value="{{ $role->name }}" required>
                        </div>

                        <!-- Permissions Checkbox -->
                        <div class="form-check form-switch mb-2">
                            <input class="form-check-input" type="checkbox" id="permission_all_edit_{{ $role->id }}">
                            <label class="form-check-label" for="permission_all_edit_{{ $role->id }}">Select All</label>
                        </div>

                        <div class="row">
                            @foreach ($permissions as $group => $groupPermissions)
                                <div class="col-md-4 mb-3">
                                    <strong>{{ ucfirst($group) }}</strong>
                                    <div class="ms-3 {{ $group }}">
                                        @foreach ($groupPermissions as $perm)
                                            <div class="form-check">
                                                <input class="form-check-input"
                                                       type="checkbox"
                                                       name="permissions[]"
                                                       value="{{ $perm->name }}"
                                                       id="edit_{{ $perm->id }}_{{ $role->id }}"
                                                       {{ $role->permissions->contains('name', $perm->name) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="edit_{{ $perm->id }}_{{ $role->id }}">
                                                    {{ $perm->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary">Update Role</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endforeach

