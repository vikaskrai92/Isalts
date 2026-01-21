@extends('admin.theme.default')
@section('content')
    @include('admin.breadcrumb')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class=" card border-0 box-shadow">
                    <div class="card-body">
                        <div class="form-validation">
                            <form action="{{ URL::to('admin/sub-category/update-' . $subcatdata->id) }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-form-label"
                                                for="">{{ trans('labels.subcategory_name') }} <span
                                                    class="text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="name"
                                                placeholder="{{ trans('labels.subcategory_name') }}"
                                                value="{{ $subcatdata->subcategory_name }}" required>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.category') }}
                                                <span class="text-danger">*</span> </label>
                                            <select class="form-select" name="category" required>
                                                <option value="" selected>{{ trans('labels.select') }}</option>
                                                @foreach ($getcategory as $category)
                                                    <option value="{{ $category->id }}"
                                                        {{ $subcatdata->cat_id == $category->id ? 'selected' : '' }}>
                                                        {{ $category->category_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="form-group mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">
                                    <a href="{{ URL::to('admin/sub-category') }}"
                                        class="btn btn-danger px-4">{{ trans('labels.cancel') }}</a>
                                    <button
                                        class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access('role_subcategories', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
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
