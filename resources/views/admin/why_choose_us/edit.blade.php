@extends('admin.theme.default')
@section('content')
@include('admin.breadcrumb')

        <div class="row">

            <div class="col-12">

                <div class="card border-0 box-shadow">

                    <div class="card-body">

                        <form action="{{URL::to('/admin/choose_us/update-'.$editwork->id)}}" method="POST" enctype="multipart/form-data">

                            @csrf

                            <div class="row g-3">

                                <div class="form-group col-md-6">

                                    <label class="form-label">{{trans('labels.title')}}<span class="text-danger"> * </span></label>

                                    <input type="text" class="form-control" name="title" value="{{$editwork->title}}" placeholder="{{trans('labels.title')}}" required>

                                   

                                </div>
                                <div class="form-group col-md-6">

                                    <label class="form-label">{{trans('labels.subtitle')}}<span class="text-danger"> * </span></label>

                                    <textarea name="subtitle" id="subtitle"rows="1" class="form-control" placeholder="{{ trans('labels.subtitle') }}" required>{{$editwork->subtitle}}</textarea>
                                   

                                </div>

                                <div class="col-md-6 form-group">

                                        <label class="form-label">{{trans('labels.image')}}<span class="text-danger"> * </span></label>

                                        <input type="file" class="form-control" name="image">

                                     

                                    <img src="{{helper::image_path($editwork->image)}}" class="img-fluid rounded hw-70 mt-1" alt="">

                                </div>

                            </div>

                            <div class="form-group mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">

                                <a href="{{ URL::to('admin/choose_us') }}"

                                    class="btn btn-danger px-4">{{ trans('labels.cancel') }}</a>

                                <button

                                    @if (env('Environment') == 'sendbox') type="button" onclick="myFunction()" @else type="submit" @endif

                                    class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access('role_choose_us', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}">{{ trans('labels.save') }}</button>

                            </div>

                        </form>

                    </div>

                </div>

            </div>

        </div>

@endsection