@extends('web.layout.default')
<link rel="stylesheet" href="{{ url(env('ASSETSPATHURL') . 'web-assets/css/fancybox/fancybox-v4-0-27.css') }}"><!-- Fancybox 4.0 CSS -->

@section('page_title')
    | Certificates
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
                            Certificates
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="my-5">
        <div class="container mb-5">
            <h3 class="fw-bold fs-2 mb-4">Certificates</h3>
            <div id="certificates" class="row g-4">

                <!-- PDF Items Direct Open -->
                <div class="col-6 col-md-6 col-lg-6">
                    <a href="https://isalts.in/storage/app/public/web-assets/images/ISALT.pdf" target="_blank">
                        <img src="{{ url(env('ASSETSPATHURL') . 'web-assets/images/ISALT_page-0001.jpg') }}" alt="Certificate PDF 1" class="img-fluid rounded shadow-sm">
                        
                    </a>
                </div>

                <div class="col-6 col-md-6 col-lg-6">
                    <a href="https://isalts.in/storage/app/public/web-assets/images/certificateOfIEC.pdf" target="_blank">
                        <img src="{{ url(env('ASSETSPATHURL') . 'web-assets/images/certificateOfIEC_page-0001.jpg') }}" alt="Certificate PDF 2" class="img-fluid rounded shadow-sm">
                        
                    </a>
                </div>

                <div class="col-6 col-md-6 col-lg-6">
                    <a href="https://isalts.in/storage/app/public/web-assets/images/c9ed8d96-fdbf-45db-b62c-3e42f431b35e.pdf" target="_blank">
                        <img src="{{ url(env('ASSETSPATHURL') . 'web-assets/images/c9ed8d96-fdbf-45db-b62c-3e42f431b35e_page-0001.jpg') }}" alt="Certificate PDF 3" class="img-fluid rounded shadow-sm">
                        
                    </a>
                </div>

                <div class="col-6 col-md-6 col-lg-6">
                    <a href="https://isalts.in/storage/app/public/web-assets/images/11052024123721-e16e9c20-a64e-46d6-aaf1-2611c8c91954.pdf" target="_blank">
                        <img src="{{ url(env('ASSETSPATHURL') . 'web-assets/images/11052024123721-e16e9c20-a64e-46d6-aaf1-2611c8c91954_page-0001.jpg') }}" alt="Certificate PDF 4" class="img-fluid rounded shadow-sm">
                        
                    </a>
                </div>

            </div>
        </div>
    </section>
@endsection

@section('scripts')
    <!-- Fancybox JS ab zaroori nahi if only PDFs -->
@endsection
