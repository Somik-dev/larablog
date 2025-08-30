<!-- Add Role Modal -->
<div class="modal fade" id="addRoleModal" tabindex="-1" aria-labelledby="addRoleModal" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" style="max-width: 95%; margin: 1rem auto;">
        <div class="modal-content">
            <div class="card card-primary mb-0" style="border: none; border-radius: 8px;">
                <div class="card-header" style="background-color: #007bff; color: #fff; padding: 1rem;">
                    <h5 class="card-title mb-0">Add New Role</h5>
                </div>

                <form method="POST" action="{{ route('roles.store') }}">
                    @csrf
                    <div class="card-body">
                        <!-- Role Name -->
                        <div class="mb-3">
                            <label for="name" class="form-label">Role Name</label>
                            <input value="{{ old('name') }}" type="text" class="form-control" name="name"
                                placeholder="Name" required>
                        </div>

                        <!-- All Permission Toggle -->
                        <div class="mb-3">
                            <div class="row">
                                <div class="col-3">
                                    <div class="custom-control custom-checkbox">
                                        <input value="1" type="checkbox" class="custom-control-input"
                                            name="permission_all" id="permission_all" />
                                        <label for="permission_all" class="custom-control-label text-capitalize">All
                                            Permission</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Dynamic Permissions Group -->
                        <div class="mb-3">
                            @php $groupIndex = 1; @endphp
                            @foreach ($permissions as $groupName => $perms)
                                <div class="row">
                                    <!-- Group Header -->
                                    <div class="col-3">
                                        <div class="custom-control custom-checkbox">
                                            <input class="custom-control-input" type="checkbox"
                                                id="group{{ $groupIndex }}management"
                                                onclick="CheckPermissionByGroup('group-{{ $groupIndex }}-permissions', this)">
                                            <label for="group{{ $groupIndex }}management"
                                                class="custom-control-label text-capitalize">
                                                {{ $groupName }}
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Permissions under Group -->
                                    <div class="col-9 group-{{ $groupIndex }}-permissions">
                                        @foreach ($perms as $permission)
                                            <div class="custom-control custom-checkbox">
                                                <input name="permissions[]" class="custom-control-input" type="checkbox"
                                                    id="permission_{{ Str::slug($permission->name) }}"
                                                    value="{{ $permission->name }}">
                                                <label for="permission_{{ Str::slug($permission->name) }}"
                                                    class="custom-control-label">
                                                    {{ $permission->name }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                                <hr>
                                @php $groupIndex++; @endphp
                            @endforeach
                        </div>
                    </div>

                    <!-- Submit Buttons -->
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Submit</button>
                        <button type="reset" class="btn btn-secondary">Reset</button>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    </div>
                </form>


            </div>
        </div>
    </div>
</div>
