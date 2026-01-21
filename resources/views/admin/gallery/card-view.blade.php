@if (count($getgalleries) > 0)
    <div class="row g-3 row-cols-xl-5 row-cols-lg-3 row-cols-md-3 row-cols-sm-3 row-cols-2">
        @foreach ($getgalleries as $gallery)
        <div class="col">
            <div class="card box-shadow border-0 text-center">
                <div class="card-body p-2 border-0">
                    <img src="{{helper::image_path($gallery->image)}}" class="img-fluid gallery-img rounded" alt="">
                    <div class="mt-2 d-flex justify-content-center gap-1">
                        <a tooltip="{{ trans('labels.edit') }}" class="btn btn-sm btn-info square {{ Auth::user()->type == 4 ? (helper::check_access('role_gallery', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}" href="{{URL::to('admin/gallery-'.$gallery->id)}}" ><i class="fa-solid fa-pen-to-square"></i></a>
                        <a tooltip="{{ trans('labels.delete') }}" class="btn btn-sm btn-danger square {{ Auth::user()->type == 4 ? (helper::check_access('role_gallery', Auth::user()->role_id, 'delete') == 1 ? '' : 'd-none') : '' }}" href="#" @if (env('Environment')=='sendbox') onclick="myFunction()" @else onclick="Delete('{{$gallery->id}}','{{URL::to('admin/gallery/delete')}}')" @endif ><i class="fa fa-trash"></i></a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
@include('admin.nodata')
@endif