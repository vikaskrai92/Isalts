@extends('admin.theme.default')
@section('content')
    @include('admin.breadcrumb')
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-lg-12">
                <div class=" card border-0 box-shadow">
                    <div class="card-body">
                        <div class="form-validation">
                            <form action="{{ URL::to('admin/promocode/update-' . $getpromocode->id) }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.offer_name') }}
                                                <span class="text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="offer_name"
                                                value="{{ $getpromocode->offer_name }}" id="offer_name"
                                                placeholder="{{ trans('labels.offer_name') }}" required>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="col-form-label"
                                                        for="">{{ trans('labels.offer_type') }} <span
                                                            class="text-danger">*</span> </label>
                                                    <select class="form-select" name="offer_type" required>
                                                        <option value="" selected>{{ trans('labels.select') }}
                                                        </option>
                                                        <option value="1"
                                                            {{ $getpromocode->offer_type == '1' ? 'selected' : '' }}>
                                                            {{ trans('labels.fixed') }}</option>
                                                        <option value="2"
                                                            {{ $getpromocode->offer_type == '2' ? 'selected' : '' }}>
                                                            {{ trans('labels.percentage') }}</option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="col-form-label"
                                                        for="">{{ trans('labels.discount') }} <span
                                                            class="text-danger">*</span> </label>
                                                    <input type="text" class="form-control numbers_only"
                                                        name="offer_amount" value="{{ $getpromocode->offer_amount }}"
                                                        id="price" placeholder="{{ trans('labels.discount') }}"
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.usage_type') }}
                                                <span class="text-danger">*</span> </label>
                                            <select class="form-select usage_type" name="usage_type" required>
                                                <option value="" selected>{{ trans('labels.select') }}</option>
                                                <option value="1"
                                                    {{ $getpromocode->usage_type == '1' ? 'selected' : '' }}>
                                                    {{ trans('labels.once_time') }}</option>
                                                <option value="2"
                                                    {{ $getpromocode->usage_type == '2' ? 'selected' : '' }}>
                                                    {{ trans('labels.multiple_times') }}</option>
                                            </select>
                                        </div>
                                        <div class="form-group" id="usage_limit_input">
                                            <label class="form-label">{{ trans('labels.usage_limit') }}<span
                                                    class="text-danger">* </span></label>
                                            <input type="text" class="form-control" name="usage_limit"
                                                value="{{ $getpromocode->usage_limit }}"
                                                placeholder="{{ trans('labels.usage_limit') }}">
                                            @error('usage_limit')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="col-form-label"
                                                        for="">{{ trans('labels.offer_code') }}
                                                        <span class="text-danger">*</span> </label>
                                                    <input type="text" class="form-control" name="offer_code"
                                                        value="{{ $getpromocode->offer_code }}" id="offer_code"
                                                        placeholder="{{ trans('labels.offer_code') }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="col-form-label"
                                                        for="">{{ trans('labels.min_amount') }}
                                                        <span class="text-danger">*</span> </label>
                                                    <input type="text" class="form-control numbers_only"
                                                        name="min_amount" value="{{ $getpromocode->min_amount }}"
                                                        id="min_amount" placeholder="{{ trans('labels.min_amount') }}"
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <label class="col-form-label"
                                                        for="">{{ trans('labels.start_date') }} <span
                                                            class="text-danger">*</span> </label>
                                                    <input type="date" class="form-control" name="start_date"
                                                        value="{{ $getpromocode->start_date }}" id="start_date"
                                                        placeholder="{{ trans('labels.start_date') }}" required>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="col-form-label"
                                                        for="">{{ trans('labels.end_date') }} <span
                                                            class="text-danger">*</span> </label>
                                                    <input type="date" class="form-control" name="expire_date"
                                                        value="{{ $getpromocode->expire_date }}" id="expire_date"
                                                        placeholder="{{ trans('labels.expire_date') }}" required>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="col-form-label"
                                                for="">{{ trans('labels.description') }} <span
                                                    class="text-danger">*</span> </label>
                                            <textarea class="form-control" name="description" rows="4" id="description" required
                                                placeholder="{{ trans('labels.description') }}">{{ $getpromocode->description }}</textarea>
                                        </div>
                                    </div>
                                    <div
                                        class="form-group mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">
                                        <a href="{{ URL::to('admin/promocode') }}"
                                            class="btn btn-danger px-4">{{ trans('labels.cancel') }}</a>
                                        <button
                                            class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access('role_promocode', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                                            @if (env('Environment') == 'sendbox') type="button" onclick="myFunction()" @elseif(Auth::user()->type == 5)  type="submit" @endif>{{ trans('labels.save') }}</button>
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
    <script src="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/js/custom/promocode.js') }}"></script>
@endsection
