@extends('admin.theme.default')
@section('content')
    @include('admin.breadcrumb')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class=" card border-0 box-shadow">
                    <div class="card-body">
                        <div class="form-validation">
                            <form action="{{ URL::to('admin/our-team/update-' . $teamdata->id) }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.name') }}
                                                <span class="text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="title"
                                                value="{{ $teamdata->title }}" placeholder="{{ trans('labels.name') }}"
                                                required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.designation') }}
                                                <span class="text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="subtitle"
                                                value="{{ $teamdata->subtitle }}"
                                                placeholder="{{ trans('labels.designation') }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.facebook_link') }}
                                                <span class="text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="fb"
                                                value="{{ $teamdata->fb }}"
                                                placeholder="{{ trans('labels.facebook_link') }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.youtube_link') }}
                                                <span class="text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="youtube"
                                                value="{{ $teamdata->youtube }}"
                                                placeholder="{{ trans('labels.youtube_link') }}" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label"
                                                for="">{{ trans('labels.instagram_link') }}
                                                <span class="text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="insta"
                                                value="{{ $teamdata->insta }}"
                                                placeholder="{{ trans('labels.instagram_link') }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.description') }}
                                                <span class="text-danger">*</span> </label>
                                            <textarea class="form-control" name="description" rows="5" placeholder="{{ trans('labels.description') }}"
                                                required>{{ $teamdata->description }}</textarea>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.image') }}
                                                <span class="text-danger">*</span> </label>
                                            <input type="file" class="form-control" name="image" accept="image/*">
                                            <img src="{{ helper::image_path($teamdata->image) }}" alt=""
                                                class="img-fluid rounded h-50px mt-1">
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="form-group mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">
                                    <a href="{{ URL::to('admin/our-team') }}"
                                        class="btn btn-danger px-4">{{ trans('labels.cancel') }}</a>
                                    <button
                                        class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access('role_our_team', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                                        @if (env('Environment') == 'sendbox') type="button" onclick="myFunction()" @else type="submit" @endif>{{ trans('labels.save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
