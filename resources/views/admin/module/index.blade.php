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
                <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                    <div>
                        <h4 class="mb-3">Module List</h4>

                    </div>
                    <div>
                        @if(auth()->user()->hasPermission('module.create'))
                        <a href="{{ route('module.create') }}" class="btn btn-primary add-list"><i
                                class="fas fa-plus mr-3"></i>Create Module</a>
                        @endif
                        <a href="{{ route('module.index') }}" class="btn btn-danger add-list"><i
                                class="fa fa-trash mr-3"></i>Clear Search</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <form action="{{ route('module.index') }}" method="get">
                    <div class="d-flex flex-wrap align-items-center justify-content-between">
                        <div class="form-group row w-25 mt-3 mb-3">
                            <label for="row" class="col-sm-3 align-self-center">Row:</label>
                            <div class="col-sm-9">
                                <select class="form-control" name="row" id="filter">
                                    <option value="10" @if (request('row') == '10') selected="selected" @endif>10
                                    </option>
                                    <option value="25" @if (request('row') == '25') selected="selected" @endif>25
                                    </option>
                                    <option value="50" @if (request('row') == '50') selected="selected" @endif>50
                                    </option>
                                    <option value="100" @if (request('row') == '100') selected="selected" @endif>100
                                    </option>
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
                                <th>Name</th>
                                <th>SLug</th>
                                <th>Created By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody class="ligth-body">

                            @forelse ($modules as $module)
                                <tr>
                                    <td>{{ $module->id }}</td>
                                    <td>{{ $module->name }}</td>
                                    <td>{{ $module->slug }}</td>
                                    <td>
                                        <span
                                            class="badge bg-warning">{{ $module->created_by ? $module->creator->name : 'Admin' }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center list-action">
                                            <x-action-buttons :canEdit="auth()->user()->haspermission('module.edit')" :canDelete="auth()->user()->haspermission('module.destroy')" :editRoute="route('module.edit', $module->id)"
                                                :deleteRoute="route('module.destroy', $module->id)" :currentPage="$modules->currentPage()" />
                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <div class="alert text-white bg-danger" role="alert">
                                    <div class="iq-alert-text">Data not Found.</div>
                                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                        <i class="ri-close-line"></i>
                                    </button>
                                </div>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                {{ $modules->links() }}
            </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>
    </x-admin-layout>
