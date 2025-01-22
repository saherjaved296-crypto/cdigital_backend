<x-admin-layout>
    @slot('style')
    <link
        href="{{ url('assets/plugins/summernote/summernote-bs4.css') }}"
        rel="stylesheet" />
    @endslot
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12 mt-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <div class="header-title">
                            <h4 class="card-title">Update Company</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('company.update',$company) }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf
                            @method('PUT')
                            <!-- end: Input Image -->
                            <!-- begin: Input Data -->
                            <div class=" row align-items-center">
                                <div class="form-group col-md-3">
                                    <label for="name">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name',$company->name) }}" required>
                                    @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="legal_name">Legal Name</label>
                                    <input type="text" class="form-control @error('legal_name') is-invalid @enderror" id="legal_name" name="legal_name" value="{{ old('legal_name',$company->legal_name) }}" required>
                                    @error('legal_name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="code">Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('code') is-invalid @enderror" id="code" name="code" value="{{ old('code',$company->code) }}" required>
                                    @error('code')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="logo">Logo</label>
                                    <input type="file" class="form-control @error('logo') is-invalid @enderror" id="logo" name="logo" value="{{ old('logo') }}">
                                    @error('logo')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="col-md-1">
                                    <div class="avatar nav-user">
                                        <a
                                            class="image-popup-vertical-fit"
                                            href="{{ $company->logo }}"><img
                                                class="img-responsive"
                                                src="{{ $company->logo }}"
                                                alt=""
                                                width="145" /></a>
                                    </div>
                                </div>
                                <div class="col-md-12 d-flex justify-content-between align-items-center">
                                    <h3 class="text-primary">Phone No</h3>
                                    <div class="float-right">
                                        <button class="btn btn-primary" id="addbtn" type="button">Add More</button>
                                    </div>
                                </div>
                                <div class="container" id="appendToDiv">


                                    @php
                                    $phones = old('phone', $company->contacts->pluck('telephone_no')->toArray() ?? ['']); // Default to an array with one empty string if no old value exists
                                    $faxes = old('fax', $company->contacts->pluck('fax_no')->toArray() ?? ['']); // Same for fax
                                    @endphp

                                    @foreach($phones as $index => $phone)
                                    <div class="row" id="nearestRow">
                                        <div class="form-group col-md-3">
                                            <label for="phone_{{ $index }}">Phone <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('phone.' . $index) is-invalid @enderror"
                                                id="phone_{{ $index }}"
                                                name="phone[]"
                                                value="{{ old('phone.' . $index, $phone) }}"
                                                required>
                                            @error('phone.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label for="fax_{{ $index }}">Fax <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('fax.' . $index) is-invalid @enderror"
                                                id="fax_{{ $index }}"
                                                name="fax[]"
                                                value="{{ old('fax.' . $index, $faxes[$index] ?? '') }}"
                                                required>
                                            @error('fax.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                    </div>

                                    @endforeach

                                </div>


                            </div>

                            <div class="form-group col-md-12">
                                <label for="description">Description</label>
                                <textarea type="text" class="form-control summernote @error('description') is-invalid @enderror" id="description" name="description" value="{{ old('description') }}">{{ $company->description }}</textarea>
                                @error('description')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>




                  
                    <!-- end: Input Data -->
                    <div class="mt-2 row mb-4">
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary mr-2">Save</button>
                            <a class="btn btn-danger" href="{{ route('company.index') }}">Cancel</a>
                        </div>
                    </div>
                    </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Page end  -->
    </div>

    @slot('scripts')
    <script src="{{ url('assets/plugins/summernote/summernote-bs4.min.js') }}"></script>
    <script src="{{ url('assets/pages/summernote.init.js') }}"></script>
    @endslot

</x-admin-layout>