@extends('admin.theme.default')
@section('content')
    @include('admin.breadcrumb')
    <div class="container-fluid">
        <div class="row mb-3 justify-content-center">
            <div class="col-lg-12">
                <div class=" card border-0 box-shadow">
                    <div class="card-body">
                        <div class="form-validation">
                            <form action="{{ URL::to('admin/slider/store') }}" method="post" enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.title') }}
                                            </label>
                                            <input type="text" class="form-control" name="title"
                                                placeholder="{{ trans('labels.title') }}" value="{{ old('title') }}">
                                        </div>

                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.image') }}
                                                <span class="text-danger">*</span> </label>
                                            <input type="file" class="form-control" name="image" accept="image/*"
                                                required>
                                            @error('image')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="type">{{ trans('labels.type') }}</label>
                                            <select name="type" class="form-select type" data-live-search="true"
                                                id="type">
                                                <option value="" selected>{{ trans('labels.select') }}</option>
                                                <option value="1" {{ old('type') == 1 ? 'selected' : '' }}>
                                                    {{ trans('labels.category') }}</option>
                                                <option value="2" {{ old('type') == 2 ? 'selected' : '' }}>
                                                    {{ trans('labels.item') }}</option>
                                                <option value="3" {{ old('type') == 3 ? 'selected' : '' }}>
                                                    {{ trans('labels.custom_link') }}</option>
                                            </select>
                                        </div>
                                        <div class="form-group 1 gravity">
                                            <label class="col-form-label" for="">{{ trans('labels.category') }}
                                                <span class="text-danger">*</span> </label>
                                            <select name="cat_id" class="form-select" data-live-search="true"
                                                id="cat_id">
                                                <option value="" selected>{{ trans('labels.select') }}</option>
                                                @foreach ($getcategory as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ old('cat_id') == $category->id ? 'selected' : '' }}>
                                                        {{ $category->category_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group 2 gravity">
                                            <label class="col-form-label" for="">{{ trans('labels.item') }} <span
                                                    class="text-danger">*</span> </label>
                                            <select name="item_id" class="form-select" data-live-search="true"
                                                id="item_id">
                                                <option value="" selected>{{ trans('labels.select') }}</option>
                                                @foreach ($getitem as $item)
                                                    <option value="{{ $item->id }}"
                                                        {{ old('item_id') == $item->id ? 'selected' : '' }}>
                                                        {{ $item->item_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group 3 gravity">
                                            <label class="col-form-label" for="">{{ trans('labels.custom_link') }}
                                                <span class="text-danger">*</span> </label>
                                            <input type="text" name="custom_link" class="form-control"
                                                placeholder="{{ trans('labels.custom_link') }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.link_text') }}
                                            </label>
                                            <input type="text" class="form-control" name="link_text"
                                                placeholder="{{ trans('labels.link_text') }}"
                                                value="{{ old('link_text') }}">
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.description') }}
                                            </label>
                                            <textarea name="description" class="form-control" rows="5" placeholder="{{ trans('labels.description') }}">{{ old('description') }}</textarea>
                                        </div>
                                    </div>
                                    <div
                                        class="form-group mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }} ">
                                        <a href="{{ URL::to('admin/slider') }}"
                                            class="btn btn-danger px-4">{{ trans('labels.cancel') }}</a>
                                        <button
                                            class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access('role_sliders', Auth::user()->role_id, 'add') == 1 ? '' : 'd-none') : '' }}"
                                            @if (env('Environment') == 'sendbox') type="button" onclick="myFunction()" @else type="submit" @endif>{{ trans('labels.save') }}</button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/js/custom/slider.js') }}"></script>
@endsection
