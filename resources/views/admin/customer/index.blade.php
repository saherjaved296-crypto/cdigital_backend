<x-admin-layout>
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 mt-4">
                <div class="card">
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
                                    <h4 class="mb-3">Customer List</h4>
                                </div>
                                <div>
                                    <a href="{{ route('customer.create') }}" class="btn btn-primary add-list"><i
                                            class="fa fa-plus mr-3"></i>Create Customer</a>
                                    <a href="{{ route('customer.index') }}" class="btn btn-danger add-list"><i
                                            class="fa fa-trash mr-3"></i>Clear Search</a>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <form action="{{ route('customer.index') }}" method="get">
                                <div class="d-flex flex-wrap align-items-center justify-content-between">
                                    <div class="form-group row col-md-3">
                                        <label for="row" class="col-md-3 align-self-center">Row:</label>
                                        <div class="col-md-6">
                                            <select class="form-control" name="row" id="filter">
                                                <option value="10" @if (request('row')=='10' ) selected="selected" @endif>10
                                                </option>
                                                <option value="25" @if (request('row')=='25' ) selected="selected" @endif>25
                                                </option>
                                                <option value="50" @if (request('row')=='50' ) selected="selected" @endif>50
                                                </option>
                                                <option value="100" @if (request('row')=='100' ) selected="selected" @endif>100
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
                                            <th>NTN #</th>
                                            <th>Email</th>
                                            <th>Phone No</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="ligth-body">
                                        @forelse ($customers as $item)
                                        <tr>
                                            <td>{{ $customers->currentPage() * 10 - 10 + $loop->iteration }}</td>
                                           
                                            <td>{{ $item->name ?? 'N/A' }}</td>
                                            <td>{{ $item->ntn_no }}</td>
                                            <td>
                                                <div class="avatar nav-user">
                                                    <!-- <img src="{{ $item->logo }}" class="rounded-circle"/> -->
                                                    <a
                                                        class="image-popup-vertical-fit"
                                                        href="{{ $item->logo }}"
                                                        ><img
                                                            class="img-responsive"
                                                            src="{{ $item->logo }}"
                                                            alt=""
                                                            width="145"
                                                    /></a>
                                                </div>
                                            </td>
                                         
                                            <td>{{ $item->email ?? 'N/A' }}</td>
                                            <td>{{ $item->phone_no ?? 'N/A' }}</td>
                                           
                                            <td>
                                                <div class="d-flex align-items-center list-action">
                                                    <x-action-buttons :canEdit="auth()->user()->haspermission('customer.edit')" :canDelete="auth()->user()->haspermission('customer.destroy')" :editRoute="route('customer.edit', $item)"
                                                        :deleteRoute="route('customer.destroy', $item)" :currentPage="$customers->currentPage()"  />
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
                            {{ $customers->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Page end  -->
    </div>

</x-admin-layout>