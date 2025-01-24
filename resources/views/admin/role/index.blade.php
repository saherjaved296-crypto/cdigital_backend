<x-admin-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mt-3 card">
                <div class="card-body">
                    <div class="col-lg-12">
                        @if (session()->has('success'))
                        <div class="alert text-white bg-success" role="alert">
                            <div class="iq-alert-text">{{ session('success') }}</div>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <i class="ri-close-line"></i>
                            </button>
                        </div>
                        @endif
                        @if (session()->has('error'))
                        <div class="alert text-white bg-error" role="alert">
                            <div class="iq-alert-text">{{ session('error') }}</div>
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <i class="ri-close-line"></i>
                            </button>
                        </div>
                        @endif
                        <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                            <div>
                                <h4 class="mb-3">Role List</h4>
                                <p class="mb-0">A role dashboard lets you easily gather and visualize role data from optimizing <br>
                                    the role experience, ensuring role retention. </p>
                            </div>
                            <div>
                                <a href="{{ route('role.create') }}" class="btn btn-primary add-list"><i class="fa fa-plus mr-3"></i>Add Role</a>
                            </div>
                        </div>
                    </div>

                     <div class="col-lg-12">
                <form action="{{ route('role.index') }}" method="get">
                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                        <div class="form-group row">
                            <label for="row" class="col-sm-3 align-self-center">Row:</label>
                            <div class="col-sm-9">
                                <select class="form-control" name="row" id="filter">
                                    <option value="10" @if(request('row')=='10' )selected="selected" @endif>10</option>
                                    <option value="25" @if(request('row')=='25' )selected="selected" @endif>25</option>
                                    <option value="50" @if(request('row')=='50' )selected="selected" @endif>50</option>
                                    <option value="100" @if(request('row')=='100' )selected="selected" @endif>100</option>
                                </select>
                            </div>
                        </div>

                        <x-search-button :search="request('search')"></x-search-button>

                    </div>
                    </form>
                </div> 

                <div class="col-lg-12">
                    <div class="table-responsive rounded mb-3">
                        <table class="table mb-0">
                            <thead class="bg-white text-uppercase">
                                <tr class="ligth ligth-data">
                                    <th>No.</th>
                                    <th>Role Name</th>
                                    <th>Created By</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody class="ligth-body">
                                @foreach ($roles as $role)
                                <tr>
                                    <td>{{ (($roles->currentPage() * 10) - 10) + $loop->iteration  }}</td>
                                    <td>{{ $role->name }}</td>
                                    <td>
                                        <span class="badge bg-warning">{{ $role->created_by ? $role->creator->name: 'Admin' }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center list-action">
                                            <x-action-buttons :canEdit="auth()->user()->haspermission('role.edit')" :canDelete="auth()->user()->haspermission('role.destroy')" :editRoute="route('role.edit', $role->id)"
                                                :deleteRoute="route('role.destroy', $role->id)" :currentPage="$roles->currentPage()" />
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    {{ $roles->links() }}
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
    </div>
</x-admin-layout>