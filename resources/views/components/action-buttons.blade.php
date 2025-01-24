
@props(['canEdit', 'canDelete', 'editRoute', 'deleteRoute','canShow','showRoute','currentPage'])

        @if(isset($canShow) && !empty($canShow))
        <a class="btn btn-info mr-2" data-toggle="tooltip" data-placement="top"
            title="" data-original-title="Show"
            href="{{ $showRoute }}"><i
                class="fa fa-eye mr-0"></i>
        </a>
        @endif
        @if(isset($canEdit) && !empty($canEdit))
        <a class="btn btn-success mr-2" data-toggle="tooltip" data-placement="top"
            title="" data-original-title="Edit"
            href="{{ $editRoute }}"><i
                class="fa fa-edit mr-0"></i>
        </a>
        @endif
        @if(isset($canDelete) && !empty($canDelete))
        <form action="{{$deleteRoute}}"
            method="POST" style="">
            @method('delete')
            @csrf
            <input type="hidden" name="page" value="{{ $currentPage }}" />
            <button type="submit" class="btn btn-warning mr-2 border-none"
                onclick="return deleteItem($(this))" data-toggle="tooltip"
                data-placement="top" title="" data-original-title="Delete"><i
                    class="fa fa-trash mr-0"></i></button>
        </form>
        @endif
    