@extends('admin.theme.default')
@php
  $modules = "role_faq";
  $role_id = Auth::user()->role_id;
@endphp
@section('content')
@include('admin.breadcrumb')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class=" card border-0 box-shadow">
                <div class="card-body">
                    <div class="table-responsive" id="table-display">
                        @include('admin.faq.table')
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="{{url(env('ASSETSPATHURL').'admin-assets/assets/js/custom/faq.js') }}"></script>
@endsection