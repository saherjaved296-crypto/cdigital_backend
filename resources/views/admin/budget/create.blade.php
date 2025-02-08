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
                            <h4 class="card-title">Create Budget</h4>
                        </div>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('budget.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                            @csrf

                            <!-- end: Input Image -->
                            <!-- begin: Input Data -->
                            <div class=" row align-items-center">
                                <div class="form-group col-md-3">
                                    <label for="name">Budget No <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('budget_no') is-invalid @enderror" id="budget_no" name="budget_no" value="{{ old('budget_no') }}" required>
                                    @error('budget_no')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="email">date <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date') }}" required>
                                    @error('date')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="year">Year <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('year') is-invalid @enderror" id="year" name="year" value="{{ old('year') }}" required>
                                    @error('year')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="prepared_by">Prepared By<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('prepared_by') is-invalid @enderror" id="prepared_by" name="prepared_by" value="{{ old('prepared_by') }}" required>
                                    @error('prepared_by')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="designation">Budget Type <span class="text-danger">*</span></label>
                                    <select class="form-control" name="bdget_type">
                                        <option value="" disabled>--Select Budget Type</option>
                                        <option value="">1 Year</option>
                                        <option value="">2 Year</option>
                                        <option value="">3 Year</option>
                                        <option value="">4 Year</option>
                                        <option value="">5 Year</option>
                                    </select>
                                    @error('designation')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="markup">Markup % <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control @error('markup') is-invalid @enderror" id="markup" name="markup" value="{{ old('markup') }}" required>
                                    @error('markup')
                                    <div class="invalid-feedback">
                                        {{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                <div class="col-md-12 d-flex justify-content-between align-items-center">
                                    <h3 class="text-primary">Yearly Budget</h3>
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
                                        <div class="form-group col-md-3">
                                            <label for="account_{{ $index }}">Account Name<span class="text-danger">*</span></label>

                                            <select class="form-control" name="account[]">
                                                <option value>11-01-01-001 | Assets</option>
                                                <option value>11-01-01-002 | Equity</option>
                                                <option value>11-01-01-003 | Liabilities</option>
                                                <option value>11-01-01-004 | Income</option>
                                            </select>
                                            @error('account.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-1">
                                            <label for="july_{{ $index }}">july <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('july.' . $index) is-invalid @enderror"
                                                id="july_{{ $index }}"
                                                name="july[]"
                                                value="{{ old('july.' . $index, $julyes[$index] ?? '') }}"
                                                required>
                                            @error('july.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-1">
                                            <label for="aug_{{ $index }}">aug <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('aug.' . $index) is-invalid @enderror"
                                                id="aug_{{ $index }}"
                                                name="aug[]"
                                                value="{{ old('aug.' . $index, $auges[$index] ?? '') }}"
                                                required>
                                            @error('july.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-1">
                                            <label for="sep_{{ $index }}">sep <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('sep.' . $index) is-invalid @enderror"
                                                id="sep_{{ $index }}"
                                                name="sep[]"
                                                value="{{ old('sep.' . $index, $sepes[$index] ?? '') }}"
                                                required>
                                            @error('sep.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-1">
                                            <label for="oct_{{ $index }}">oct <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('oct.' . $index) is-invalid @enderror"
                                                id="oct_{{ $index }}"
                                                name="oct[]"
                                                value="{{ old('oct.' . $index, $octes[$index] ?? '') }}"
                                                required>
                                            @error('oct.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-1">
                                            <label for="nov_{{ $index }}">nov <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('nov.' . $index) is-invalid @enderror"
                                                id="nov_{{ $index }}"
                                                name="nov[]"
                                                value="{{ old('nov.' . $index, $noves[$index] ?? '') }}"
                                                required>
                                            @error('nov.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-1">
                                            <label for="dec_{{ $index }}">dec <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('dec.' . $index) is-invalid @enderror"
                                                id="dec_{{ $index }}"
                                                name="dec[]"
                                                value="{{ old('dec.' . $index, $deces[$index] ?? '') }}"
                                                required>
                                            @error('dec.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-1">
                                            <label for="jan_{{ $index }}">jan <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('jan.' . $index) is-invalid @enderror"
                                                id="jan_{{ $index }}"
                                                name="jan[]"
                                                value="{{ old('jan.' . $index, $janes[$index] ?? '') }}"
                                                required>
                                            @error('july.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-1">
                                            <label for="feb_{{ $index }}">feb <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('feb.' . $index) is-invalid @enderror"
                                                id="feb_{{ $index }}"
                                                name="feb[]"
                                                value="{{ old('feb.' . $index, $febes[$index] ?? '') }}"
                                                required>
                                            @error('feb.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>

                                        <div class="form-group col-md-1">
                                            <label for="amount_{{ $index }}">amount <span class="text-danger">*</span></label>
                                            <input
                                                type="text"
                                                class="form-control @error('amount.' . $index) is-invalid @enderror"
                                                id="amount_{{ $index }}"
                                                name="amount[]"
                                                value="{{ old('amount.' . $index, $amount[$index] ?? '') }}"
                                                required>
                                            @error('amount.' . $index)
                                            <div class="invalid-feedback">
                                                {{ $message }}
                                            </div>
                                            @enderror
                                        </div>
                                        <div class="form-group col-md-3">
                                            <div class="custom-control custom-control-md custom-switch">
                                                <input
                                                    type="checkbox"
                                                    class="form-control custom-control-input @error('evenly.' . $index) is-invalid @enderror"
                                                    id="evenly_{{ $index }}"
                                                    name="evenly[]"
                                                    value="{{ old('evenly.' . $index, $evenly[$index] ?? '') }}"
                                                    required>
                                                @error('evenly.' . $index)
                                                <div class="invalid-feedback">
                                                    {{ $message }}
                                                </div>
                                                @enderror
                                                <label class="custom-control-label" for="evenly_{{ $index }}">Evenly Distribute <span class="text-danger">*</span></label>

                                            </div>

                                        </div>
                                    </div>

                                    @endforeach

                                </div>


                            </div>





                            <!-- end: Input Data -->
                            <div class="mt-2">
                                <button type="submit" class="btn btn-primary mr-2">Save</button>
                                <a class="btn btn-danger" href="{{ route('budget.index') }}">Cancel</a>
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