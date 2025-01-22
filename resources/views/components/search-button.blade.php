@props(['search'])
<div class="form-group row">
    <label class="control-label col-sm-3 align-self-center" for="search">Search:</label>
    <div class="col-sm-8">
        <div class="input-group">
            <input type="text" id="search" class="form-control" name="search"
                placeholder="Search" value="{{$search}}">
            <div class="input-group-append">
                <button type="submit" class="input-group-text btn-primary"><i
                        class="fas fa-search font-size-20"></i></button>
            </div>
        </div>
    </div>
</div>