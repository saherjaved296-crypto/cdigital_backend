<x-admin-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Create Role</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('role.update',[$role]) }}" method="POST" novalidate>
                            @csrf
                            @method('PUT')
                            <!-- begin: Input Data -->
                            <div class=" row align-items-center">
                                <div class="form-group col-md-3">
                                    <label for="name">Role Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                        id="name" name="name" value="{{ $role->name }}" required
                                        autocomplete="off">
                                    @error('name')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <!-- end: Input Data -->

                            <div class="row mt-4">
                                <div class="col-lg-12">
                                    <div class="table-responsives rounded mb-3">
                                        <table class="table mb-0">
                                            <thead class="bg-white text-uppercase">
                                                <tr class="ligth ligth-data">
                                                    <th>
                                                        <div class="custom-control custom-control-md custom-switch">
                                                            <input type="checkbox" class="custom-control-input"
                                                                id="checkAll" data-user-id="" />
                                                            <label class="custom-control-label"
                                                                for="checkAll">Module</label>
                                                        </div>
                                                    </th>
                                                    <th>Read</th>
                                                    <th>Create</th>
                                                    <th>Show</th>
                                                    <th>Edit</th>
                                                    <th>Update</th>
                                                    <th>Store</th>
                                                    <th>Delete</th>
                                                    <th>Approve</th>
                                                    <th>Download</th>
                                                    <th>All</th>
                                                </tr>
                                            </thead>
                                            <tbody class="ligth-body">

                                                @foreach ($modules as $index => $module)
                                                    <tr>
                                                        <td>
                                                            <h6 class="text-capitalize" id="{{ $index }}">
                                                                {{ $module->name }}

                                                            </h6>
                                                        </td>

                                                        @foreach ($module->permissions as $subindex => $permission)
                                                            <td>
                                                                <span class="tb-amount">
                                                                    <div
                                                                        class="custom-control custom-control-md custom-switch">
                                                                        <input type="checkbox"
                                                                            class="custom-control-input permissionCheckbox  {{ "$module->slug.all" == $permission->name ? 'ModuleAllCheckbox' : '' }}"
                                                                            name="permissions[]"
                                                                            value="{{ $permission->id }}"
                                                                            id="customSwitch2{{ $permission->id }}"
                                                                            {{ $permission->is_active ? 'checked' : '' }}
                                                                            {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}
                                                                            data-permission-id="{{ $permission->id }}" />
                                                                        <label class="custom-control-label"
                                                                            for="customSwitch2{{ $permission->id }}"></label>
                                                                    </div>
                                                                </span>
                                                            </td>
                                                        @endforeach
                                                    </tr>
                                                @endforeach
                                              
                                            </tbody>

                                        </table>
                                    </div>
                                </div>
                            </div>



                            <div class="mt-2">
                                <button type="submit" class="btn btn-primary mr-2">Save</button>
                                <a class="btn btn-danger" href="{{ route('role.index') }}">Cancel</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>
</x-admin-layout>
