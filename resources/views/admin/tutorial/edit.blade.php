@extends('admin.theme.default')
@section('content')
    @include('admin.breadcrumb')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class=" card border-0 box-shadow">
                    <div class="card-body">
                        <div class="form-validation">
                            <form action="{{ URL::to('admin/tutorial/update-' . $tutorialdata->id) }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.title') }}
                                                <span class="text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="title"
                                                value="{{ $tutorialdata->title }}" placeholder="{{ trans('labels.title') }}"
                                                required>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.image') }}
                                                <span class="text-danger">*</span> </label>
                                            <input type="file" class="form-control" name="image" accept="image/*">
                                            <img src="{{ helper::image_path($tutorialdata->image) }}" alt=""
                                                class="img-fluid rounded h-50px mt-1">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.description') }}
                                                <span class="text-danger">*</span> </label>
                                            <textarea class="form-control" name="description" rows="5" placeholder="{{ trans('labels.description') }}"
                                                required>{{ $tutorialdata->description }}</textarea>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="form-group mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">
                                    <a href="{{ URL::to('admin/tutorial') }}"
                                        class="btn btn-danger px-4">{{ trans('labels.cancel') }}</a>
                                    <button
                                        class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access('role_tutorial', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                                        @if (env('Environment') == 'sendbox') type="button"
                                    onclick="myFunction()" @else type="submit" @endif>{{ trans('labels.save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
