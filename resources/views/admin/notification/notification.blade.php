@extends('admin.theme.default')
@php
    $modules = 'role_notification';
    $role_id = Auth::user()->role_id;
@endphp
@section('content')
    @include('admin.breadcrumb')
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="alert top-alert">
                    <i class="fa-regular fa-circle-exclamation"></i> {{ trans('labels.only_mobile') }}
                </div>
                <div class=" card border-0 box-shadow">
                    <div class="card-body">
                        <div class="table-responsive" id="table-display">
                            @include('admin.notification.notificationtable')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
