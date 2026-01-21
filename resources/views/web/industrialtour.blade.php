@extends('web.layout.default')
<link rel="stylesheet" href="{{ url(env('ASSETSPATHURL') . 'web-assets/css/fancybox/fancybox-v4-0-27.css') }}"><!-- Fancybox 4.0 CSS -->

@section('page_title')
    | Industrial Tour
@endsection

@section('content')
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-sec-content">
                <nav class="text-dark d-flex breadcrumb-divider" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }}">
                            <a class="fw-bold text-dark" href="{{ route('home') }}">{{ trans('labels.home') }}</a>
                        </li>
                        <li class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }} text-primary fw-bold active" aria-current="page">
                            Industrial Tour
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="my-5">
        <div class="container mb-5">
            <h3 class="fw-bold fs-2 mb-4">Industrial Tour</h3>
            <div id="industrial-tour" class="row g-4">
                <!-- Static Industrial Tour Images -->
                <div class="col-6 col-md-4 col-lg-3">
                    <a data-fancybox="industrial-tour" href="https://isalts.in/storage/app/public/admin-assets/images/indu_images/islatss.jpg">
                        <img src="https://isalts.in/storage/app/public/admin-assets/images/indu_images/islatss.jpg" alt="Industrial Tour 1" class="img-fluid rounded shadow-sm">
                    </a>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <a data-fancybox="industrial-tour" href="https://isalts.in/storage/app/public/admin-assets/images/indu_images/isaltsss.jpg">
                        <img src="https://isalts.in/storage/app/public/admin-assets/images/indu_images/isaltsss.jpg" alt="Industrial Tour 2" class="img-fluid rounded shadow-sm">
                    </a>
                </div>
                  <div class="col-6 col-md-4 col-lg-3">
                    <a data-fancybox="industrial-tour" href="https://isalts.in/storage/app/public/admin-assets/images/indu_images/daiiisa.jpg">
                        <img src="https://isalts.in/storage/app/public/admin-assets/images/indu_images/daiiisa.jpg" alt="Industrial Tour 2" class="img-fluid rounded shadow-sm">
                    </a>
                </div>
                  <div class="col-6 col-md-4 col-lg-3">
                    <a data-fancybox="industrial-tour" href="https://isalts.in/storage/app/public/admin-assets/images/indu_images/b-7078a094c9.jpg">
                        <img src="https://isalts.in/storage/app/public/admin-assets/images/indu_images/b-7078a094c9.jpg" alt="Industrial Tour 2" class="img-fluid rounded shadow-sm">
                    </a>
                </div>
                <!--<div class="col-6 col-md-4 col-lg-3">-->
                <!--    <a data-fancybox="industrial-tour" href="{{ url(env('ASSETSPATHURL') . 'web-assets/images/industrialtour/tour3.jpg') }}">-->
                <!--        <img src="{{ url(env('ASSETSPATHURL') . 'web-assets/images/industrialtour/tour3.jpg') }}" alt="Industrial Tour 3" class="img-fluid rounded shadow-sm">-->
                <!--    </a>-->
                <!--</div>-->
                <!-- Add more images as needed -->
            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <script src="{{ url(env('ASSETSPATHURL') . 'web-assets/js/fancybox/fancybox-v4-0-27.js') }}"></script>
@endsection
