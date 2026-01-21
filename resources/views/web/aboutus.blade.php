@extends('web.layout.default')
@section('page_title')
| {{ trans('labels.about_us') }}
@endsection
@section('content')
<div class="breadcrumb-sec">
    <div class="container">
        <div class="breadcrumb-sec-content">
            <nav class="text-dark d-flex breadcrumb-divider" aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }}"> <a class="text-dark fw-bold" href="{{ URL::to('/') }}">{{ trans('labels.home') }}</a> </li>
                    <li class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }}"> <a class="text-primary fw-bold" href="javascript:void(0)">{{ trans('labels.about_us') }}</a> </li>
                </ol>
            </nav>
        </div>
    </div>
</div>
<section class="my-5">
    <div class="container  text-justify mb-5">
        <h3 class="fw-bold fs-2 mb-4 truncate-2">{{ trans('labels.about_us') }}</h3>
        @if (@$getaboutus->about_content != '')
        <div class="cms-section">
            <p>
                {!! $getaboutus->about_content !!}
            </p>
        </div>
        @else
        @include('web.nodata')
        @endif
    </div>
</section>
@endsection