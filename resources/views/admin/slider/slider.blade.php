@extends('admin.theme.default')
@section('content')
    @php
        $modules = 'role_sliders';
        $role_id = Auth::user()->role_id;
    @endphp
    @include('admin.breadcrumb')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="alert top-alert">
                    <i class="fa-regular fa-circle-exclamation"></i> {{ trans('labels.only_website') }}
                </div>
                <div class=" card border-0 box-shadow">
                    <div class="card-body">
                        <div class="table-responsive" id="table-display">
                            @include('admin.slider.slidertable')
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
