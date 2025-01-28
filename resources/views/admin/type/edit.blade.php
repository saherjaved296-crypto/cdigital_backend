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
                        <h4 class="card-title">Edit Type</h4>
                    </div>
                </div>

                <div class="card-body">
                    <form action="{{ route('type.update',$typeData) }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')
                        
                        <!-- end: Input Image -->
                        <!-- begin: Input Data -->
                        <div class=" row align-items-center">
                            <div class="form-group col-md-3">
                                <label for="name">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name',$typeData->name) }}" required>
                                @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                          
                            <div class="form-group col-md-3">
                                <label for="role">Parent</label>
                                <select class="form-control @error('parent_id') is-invalid @enderror" name="parent_id">
                                    <option selected="" disabled>-- Select Parent --</option>
                                    @foreach ($parents as $parent)
                                        <option value="{{ $parent->id }}" {{ $parent->id == $typeData->parent_id ? 'selected':'' }}>{{ $parent->name }}</option>
                                    @endforeach
                                </select>
                                @error('parent_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                          
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <label>description</label>
                                <textarea class="summernote" name="description" id="description" >{{ $typeData->description }}</textarea>
                            </div>
                        </div>
                        <!-- end: Input Data -->
                        <div class="mt-2">
                            <button type="submit" class="btn btn-primary mr-2">Save</button>
                            <a class="btn btn-danger" href="{{ route('type.index') }}">Cancel</a>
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



