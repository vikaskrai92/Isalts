@extends('web.layout.default')
@section('page_title')
    | {{ trans('labels.terms_condition') }}
@endsection
@section('content')
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-sec-content">
                <nav class="text-dark d-flex breadcrumb-divider" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }}"> <a class="fw-bold text-dark" href="{{ URL::to('/') }}">{{ trans('labels.home') }}</a></li>
                        <li class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }}"> <a class="text-primary fw-bold" href="javascript:void(0)">{{ trans('labels.terms_condition') }}</a></li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="my-5">
        <div class="container cms-section text-justify">
            <h3 class="fw-bold fs-2 mb-4 truncate-2">{{ trans('labels.terms_condition') }}</h3>
            @if (@$gettermscondition->termscondition_content != '')
                <div class="cms-section">
                    <p>
                        {!! $gettermscondition->termscondition_content !!}
                    </p>
                </div>
            @else
                @include('web.nodata')
            @endif
        </div>
    </section>

@endsection
