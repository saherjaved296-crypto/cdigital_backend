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
                            <h4 class="card-title">Create customer</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('customer.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf

                            <!-- end: Input Image -->
                            <!-- begin: Input Data -->
                            <div class=" row align-items-center">
                                <div class="form-group col-md-3">
                                    <label for="name">Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required>
                                    @error('email')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="phone_no">Telephone <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('phone_no') is-invalid @enderror" id="phone_no" name="phone_no" value="{{ old('phone_no') }}" required>
                                    @error('phone_no')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="ntn_no">NTN # <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('ntn_no') is-invalid @enderror" id="ntn_no" name="ntn_no" value="{{ old('ntn_no') }}" required>
                                    @error('ntn_no')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="designation">Designation</label>
                                    <input type="text" class="form-control @error('designation') is-invalid @enderror" id="designation" name="designation" value="{{ old('designation') }}" required>
                                    @error('designation')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="fax">Fax</label>
                                    <input type="text" class="form-control @error('fax') is-invalid @enderror" id="fax" name="fax" value="{{ old('fax') }}" required>
                                    @error('fax')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="fax">Contact Person</label>
                                    <input type="text" class="form-control @error('fax') is-invalid @enderror" id="fax" name="fax" value="{{ old('fax') }}" required>
                                    @error('fax')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="form-group col-md-3">
                                    <label for="role">Country</label>
                                    <select class="form-control @error('country') is-invalid @enderror" name="country">
                                        <option selected="" disabled>-- Select Country --</option>
                                        <option value="">Pakistan</option>
                                        <option value="">UAE</option>
                                        <option value="">China</option>
                                        <option value="">Argentina</option>

                                    </select>
                                    @error('country')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>


                                <div class="form-group col-md-3">
                                    <label for="role">City</label>
                                    <select class="form-control @error('city') is-invalid @enderror" name="city">
                                        <option selected="" disabled>-- Select City --</option>
                                        <option value="">Rawalpindi</option>
                                        <option value="">Lahore</option>
                                        <option value="">Multan</option>
                                        <option value="">Karachi</option>

                                    </select>
                                    @error('city')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="col-md-9"></div>

                                <div class="form-group col-md-6">
                                    <label for="address">Address</label>
                                    <textarea type="text" class="form-control summernote @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address') }}"></textarea>
                                    @error('address')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="description">Management Notes</label>
                                    <textarea type="text" class="form-control summernote @error('description') is-invalid @enderror" id="description" name="description" value="{{ old('description') }}"></textarea>
                                    @error('description')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>





                                <!-- end: Input Data -->
                                <div class="mt-2">
                                    <button type="submit" class="btn btn-primary mr-2">Save</button>
                                    <a class="btn btn-danger" href="{{ route('customer.index') }}">Cancel</a>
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