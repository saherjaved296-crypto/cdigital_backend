<x-admin-layout>
    <div class="container-fluid">
        <div class="row">
            <!--List-->
            <div class="col-md-12 mt-4">
                <div class="row">
                    <div class="col-md-6">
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
                                            <h4 class="mb-3">Chart OF Accounts</h4>
                                        </div>
                                        <div>
                                            {{-- <a href="{{ route('company.create') }}" class="btn btn-primary add-list"><i
                                                    class="fa fa-plus mr-3"></i>Create company</a>
                                            <a href="{{ route('chart-of-accounts.index') }}" class="btn btn-danger add-list"><i
                                                    class="fa fa-trash mr-3"></i>Clear Search</a> --}}
                                        </div>
                                    </div>
                                </div>
        
                                <div class="col-lg-12">
                                    <form action="{{ route('role.index') }}" method="get">
                                        <div class="d-flex flex-wrap align-items-center justify-content-between">
                                            <div class="form-group row">
                                                <label for="row" class="col-sm-5 align-self-center">Row:</label>
                                                <div class="col-sm-7">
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
                                        <!-- List of records-->
                                            <div class="table-responsive rounded mb-3">
                                                <span class="table-bordered">
        
                                                    <table class="table mb-0">
                                                        <thead class="bg-white text-uppercase">
                                                            <tr class="ligth ligth-data">
                                                                <th>No.</th>
                                                                <th>Code</th>
                                                                <th>Title</th>
                                                                <th>Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="ligth-body">
                                                            <tr>
                                                                <td>1</td>
                                                                <td>001</td>
                                                                <td>Chart of Account</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center list-action">
                                                                        <x-action-buttons />
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>2</td>
                                                                <td>002</td>
                                                                <td>Chart of Account</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center list-action">
                                                                        <x-action-buttons />
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>3</td>
                                                                <td>003</td>
                                                                <td>Chart of Account</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center list-action">
                                                                        <x-action-buttons />
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>4</td>
                                                                <td>004</td>
                                                                <td>Chart of Account</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center list-action">
                                                                        <x-action-buttons />
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>5</td>
                                                                <td>005</td>
                                                                <td>Chart of Account</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center list-action">
                                                                        <x-action-buttons />
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>6</td>
                                                                <td>006</td>
                                                                <td>Chart of Account</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center list-action">
                                                                        <x-action-buttons />
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>7</td>
                                                                <td>007</td>
                                                                <td>Chart of Account</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center list-action">
                                                                        <x-action-buttons />
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>8</td>
                                                                <td>008</td>
                                                                <td>Chart of Account</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center list-action">
                                                                        <x-action-buttons />
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>9</td>
                                                                <td>009</td>
                                                                <td>Chart of Account</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center list-action">
                                                                        <x-action-buttons />
                                                                </td>
                                                            </tr>
                                                            <tr>
                                                                <td>10</td>
                                                                <td>005</td>
                                                                <td>Chart of Account</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center list-action">
                                                                        <x-action-buttons />
                                                                </td>
                                                            </tr>
                                                            {{-- @forelse ($chart_of_accounts as $chart_of_account) --}}
                                                            {{-- <tr>
                                                                <td>{{ $chart_of_accounts->currentPage() * 10 - 10 + $loop->iteration }}</td>
                                                               
                                                                <td>{{ $chart_of_account->code }}</td>
                                                                <td>{{ $chart_of_account->name ?? 'N/A' }}</td>
                                                                <td>
                                                                    <div class="d-flex align-items-center list-action">
                                                                        <x-action-buttons :canEdit="auth()->user()->haspermission('company.edit')" :canDelete="auth()->user()->haspermission('company.destroy')" :editRoute="route('company.edit', $chart_of_account)"
                                                                            :deleteRoute="route('company.destroy', $chart_of_account)" :currentPage="$companies->currentPage()"  />
                                                                    </div>
                                                                </td>
                                                            </tr> --}}
                    
                                                            {{-- @empty --}}
                                                            {{-- <div class="alert text-white bg-danger" role="alert">
                                                                <div class="iq-alert-text">Data not Found.</div>
                                                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                                                    <i class="ri-close-line"></i>
                                                                </button>
                                                            </div>
                                                            @endforelse --}}
                                                        </tbody>
                                                    </table>
                                                </span>
                                            </div>
                                            {{ $chart_of_accounts->links() }}
                                        
                                       
                                    
                                </div>
        
                                <!--Form-->
                                
                            </div>
                        </div>
                    </div>
                     <!-- Form -->
                     <div class="col-md-6 pb-4">
                        <div class="card">
                            <div class="card-body">
                               <div class="col-lg-12">
                                <div class="d-flex flex-wrap align-items-center justify-content-between mb-4">
                                    <div>
                                        <h4 class="mb-3">Create New Record</h4>
                                    </div>
                                   
                                </div>
                               </div>
                                <div class="col-lg-12">
                                    <form action="{{ route('chart-of-accounts.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                                        @csrf
            
                                        <!-- end: Input Image -->
                                        <!-- begin: Input Data -->
                                        <div class=" row align-items-center">
                                            <div class="form-group col-md-6 mb-2">
                                                <label for="code">Account Code <span class="text-danger">*</span></label>
                                                <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code') }}" placeholder="Enter Account code">
                                                @error('code')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                             </div>
                                            <div class="form-group col-md-6 mb-2">
                                                    <label for="name">Title <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Enter Title" required>
                                                    @error('name')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                    @enderror
                                            </div>
                                            <div class="form-group col-md-5 mb-3 mt-3">
                                                <label for="type_id">Type <span class="text-danger mr-2">*</span></label>
                                                @foreach ($types as $type)
                                                {{$type->name}}    
                                                <input type="radio" class="@error('type_id') is-invalid @enderror" id="type_id" name="type_id" value="{{ old('type_id') }}"required>
                                                @endforeach
                                                @error('type_id')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-3 mb-3 mt-3">
                                                <label for="active">Active <span class="text-danger mr-2">*</span></label>
                                                <input type="checkbox" class="@error('active') is-invalid @enderror" id="active" name="active" value="{{ old('active') }}"required>
                                                @error('active')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-4 mb-3 mt-3">
                                                <label for="open_item">Open Item <span class="text-danger mr-2">*</span></label>
                                                <input type="checkbox" class="@error('open_item') is-invalid @enderror" id="open_item" name="open_item" value="{{ old('open_item') }}"required>
                                                @error('open_item')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
            
                                            <div class="form-group col-md-12 mb-3">
                                                <label for="natue_id">Nature <span class="text-danger mr-3">*</span></label>
                                                @foreach ($natures as $nature)
                                                <span class="m-1">
                                                    {{$nature->name}}    
                                                    <input type="radio" class="@error('natue_id') is-invalid @enderror" id="nature_id" name="naure_id" value="{{ old('natue_id') }}"required>
                                                </span>
                                                    @endforeach
                                                    @error('nature_id')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                    @enderror
                                            </div>
            
                                            <div class="form-group col-md-6">
                                                <label for="credit_days">Credit Days <span class="text-danger mr-3">*</span></label>
                                                    <input type="number" class="form-control @error('credit_days') is-invalid @enderror" id="credit_days" name="credit_days" value="{{ old('credit_days') }}" placeholder="Enter No. of days"  required>    
                                                    @error('credit_days')
                                                    <div class="invalid-feedback">
                                                        {{ $message }}
                                                    </div>
                                                    @enderror
                                            </div>
                                          
            
                                            <div class="form-group col-md-6">
                                                <label for="link_with">Link With</label>
                                                <select class="form-control @error('link_with') is-invalid @enderror" name="link_with">
                                                    <option selected="" disabled>-- None --</option>
                                                    @foreach ($types as $type)
                                                        <option value="{{ $type->id }}">{{ $type->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('link_with')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label for="company_id">Company</label>
                                                <select class="form-control @error('company_id') is-invalid @enderror" name="company_id">
                                                    <option selected="" disabled>-- Select Company --</option>
                                                    @foreach ($companies as $company)
                                                        <option value="{{ $company->id }}">{{ $company->name }}</option>
                                                    @endforeach
                                                </select>
                                                @error('company_id')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
            
                                            <div class="form-group col-md-6">
                                                <label for="allow_nagative_balance">Allow Negative Balance <span class="text-danger mr-2">*</span></label>
                                                <input type="checkbox" class="@error('allow_nagative_balance') is-invalid @enderror" id="allow_nagative_balance" name="allow_nagative_balance" value="{{ old('allow_nagative_balance') }}"required>
                                                @error('allow_nagative_balance')
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                            </div>
                                            
                                
                                        </div>
                                     
                                        <!-- end: Input Data -->
                                        <div class="mt-2">
                                            <button type="submit" class="btn btn-primary mr-2">Save</button>
                                            <a class="btn btn-danger" href="{{ route('company.index') }}">Cancel</a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
          

        </div>
        <!-- Page end  -->
    </div>
</x-admin-layout>