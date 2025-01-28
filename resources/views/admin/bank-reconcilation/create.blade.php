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
                            <h4 class="card-title">Create Bank Reconcilation</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('bank-reconcilation.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf

                            <!-- end: Input Image -->
                            <!-- begin: Input Data -->
                            <div class=" row align-items-center">
                                <div class="form-group col-md-3">
                                    <label for="name">Bank Code | Bank Name <span class="text-danger">*</span></label>
                                    <select class="form-control" name="bank">
                                        <option value="" disabled>--Select Bank</option>
                                        <option value="">11-01-0001 | Habib Metro</option>
                                        <option value="">11-01-0002 | Askari</option>
                                        <option value="">11-01-0003 | Allied</option>
                                        <option value="">11-01-0004 | Alfalah</option>
                                    </select>
                                    @error('bank')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="email">Balance/Books <span class="text-danger">*</span></label>
                                    <input type="balance_books" class="form-control @error('balance_books') is-invalid @enderror" id="balance_books" name="balance_books" value="{{ old('balance_books') }}" required>
                                    @error('balance_books')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="cheque_no">Cheque #<span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('cheque_no') is-invalid @enderror" id="cheque_no" name="cheque_no" value="{{ old('cheque_no') }}" required>
                                    @error('cheque_no')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3 mb-0">
                                    <div class="custom-control custom-radio"><input type="radio" id="customRadio1" name="customRadio" value="presented" class="custom-control-input"> <label class="custom-control-label" for="customRadio1">Presented</label></div>
                                    <div class="custom-control custom-radio"><input type="radio" id="customRadio2" name="customRadio" value=" Not presented" class="custom-control-input"> <label class="custom-control-label" for="customRadio2">Not Presented</label></div>

                                </div>
                                <div class="col-md-2">
                                    <div class="mt-2">
                                        <button class="btn btn-primary">Search</button>
                                    </div>
                                </div>
                            </div>
                           

                            <div class="col-md-32 d-flex justify-content-between align-items-center">
                                <h3 class="text-primary">Bank Reconcilation Payments</h3>
                                <div class="float-right">
                                    <button class="btn btn-primary" id="addbtn" type="button">Add More</button>
                                </div>
                            </div>
                            <div class="container" id="appendToDiv">


                                @php
                                $phones = old('phone', ['']); // Default to an array with one empty string if no old value exists
                                $faxes = old('fax', ['']); // Same for fax
                                @endphp

                                @foreach($phones as $index => $phone)
                                <div class="row" id="nearestRow">
                                    <div class="form-group col-md-2">
                                        <label for="voucher_no_{{ $index }}">voucher_no Name<span class="text-danger">*</span></label>

                                        <select class="form-control" name="voucher_no[]">
                                            <option value>11-01-01-001 | Assets</option>
                                            <option value>11-01-01-002 | Equity</option>
                                            <option value>11-01-01-003 | Liabilities</option>
                                            <option value>11-01-01-004 | Income</option>
                                        </select>
                                        @error('voucher_no.' . $index)
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>

                                    <div class="form-group col-md-2">
                                        <label for="cheque_no_{{ $index }}">cheque_no <span class="text-danger">*</span></label>
                                        <input
                                            type="text"
                                            class="form-control @error('cheque_no.' . $index) is-invalid @enderror"
                                            id="cheque_no_{{ $index }}"
                                            name="cheque_no[]"
                                            value="{{ old('cheque_no.' . $index, $cheque_noes[$index] ?? '') }}"
                                            required>
                                        @error('cheque_no.' . $index)
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="date_{{ $index }}">date <span class="text-danger">*</span></label>
                                        <input
                                            type="text"
                                            class="form-control @error('date.' . $index) is-invalid @enderror"
                                            id="date_{{ $index }}"
                                            name="date[]"
                                            value="{{ old('date.' . $index, $datees[$index] ?? '') }}"
                                            required>
                                        @error('date.' . $index)
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="description_{{ $index }}">description <span class="text-danger">*</span></label>
                                        <textarea
                                            type="text"
                                            class="form-control @error('description.' . $index) is-invalid @enderror"
                                            id="description_{{ $index }}"
                                            name="description[]"
                                            value="{{ old('description.' . $index, $descriptiones[$index] ?? '') }}"
                                            required></textarea>
                                        @error('description.' . $index)
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="cheque_amount_{{ $index }}">cheque_amount <span class="text-danger">*</span></label>
                                        <input
                                            type="text"
                                            class="form-control @error('cheque_amount.' . $index) is-invalid @enderror"
                                            id="cheque_amount_{{ $index }}"
                                            name="cheque_amount[]"
                                            value="{{ old('cheque_amount.' . $index, $cheque_amountes[$index] ?? '') }}"
                                            required>
                                        @error('cheque_amount.' . $index)
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                        @enderror
                                    </div>
                                    <div class="form-group col-md-1 d-flex align-items-center mb-0">
                                        <div class="custom-control custom-control-md custom-switch">
                                            <input
                                                type="checkbox"
                                                class="form-control custom-control-input @error('presented.' . $index) is-invalid @enderror"
                                                id="presented_{{ $index }}"
                                                name="presented[]"
                                                value="{{ old('presented.' . $index, $presented[$index] ?? '') }}"
                                                required>
                                            @error('presented.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                            <label class="custom-control-label" for="presented_{{ $index }}">Presented</label>

                                        </div>

                                    </div>
                                </div>

                                @endforeach

                            </div>


                    





                    <!-- end: Input Data -->
                    <div class="mt-2">
                        <button type="submit" class="btn btn-primary mr-2">Save</button>
                        <a class="btn btn-danger" href="{{ route('bank-reconcilation.index') }}">Cancel</a>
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