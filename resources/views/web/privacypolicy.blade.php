@extends('web.layout.default')
@section('page_title')
    | {{ trans('labels.privacy_policy') }}
@endsection
@section('content')
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-sec-content">
                <nav class="text-dark d-flex breadcrumb-divider" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li
                            class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }}">
                            <a class="fw-bold text-dark" href="{{ URL::to('/') }}">{{ trans('labels.home') }}</a> </li>
                        <li
                            class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }} text-primary fw-bold active">
                            {{ trans('labels.privacy_policy') }}
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="my-5">
        <div class="container cms-section text-justify">
            <h3 class="fw-bold fs-2 mb-4 truncate-2">{{ trans('labels.privacy_policy') }}</h3>
            @if (@$getprivacypolicy->privacypolicy_content != '')
                <div class="cms-section">
                    <p>
                        {!! $getprivacypolicy->privacypolicy_content !!}
                    </p>
                </div>
            @else
                @include('web.nodata')
            @endif
        </div>
    </section>

@endsection
