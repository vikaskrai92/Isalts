@extends('web.layout.default')
@section('page_title')
    | {{ trans('labels.home') }}
@endsection
@section('content')
    <!-- Slider Area Start Here -->
    @if (count($sliders) > 0)
        <section class="my-0 mb-0 px-0">
            <div class="container-fluid px-0">
                <div class="slider-area overflow-hidden rounded-4">
                    <div id="slidercarousel" class="carousel slide" data-bs-ride="carousel">

                        <div class="carousel-inner">
                            @foreach ($sliders as $key => $sliderdata)
                                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                    @if ($sliderdata->link_text == '' || $sliderdata->link_text == null)
                                        @if ($sliderdata['item_info'] != '')
                                            <a href="{{ URL::to('/item-' . $sliderdata['item_info']->slug) }}">
                                            @elseif($sliderdata['category_info'] != '')
                                                <a
                                                    href="{{ URL::to('/menu/?category=' . $sliderdata['category_info']->slug) }}">
                                                @elseif($sliderdata->custom_link != '')
                                                    <a href="{{ $sliderdata->custom_link }}" target="_blank">
                                                    @else
                                                        <a href="javascript:void(0)">
                                        @endif
                                        <img src="{{ helper::image_path($sliderdata->image) }}" class="d-block img-fluid"
                                            alt="slider"></a>
                                        <div
                                            class="carousel-caption d-flex h-100 text-start justify-content-center flex-column">
                                            <h5>{{ $sliderdata->title }}</h5>
                                            <p>{{ $sliderdata->description }}</p>

                                        </div>
                                    @else
                                        <img src="{{ helper::image_path($sliderdata->image) }}" class="d-block img-fluid"
                                            alt="slider">
                                        <div
                                            class="carousel-caption d-flex h-100 text-start justify-content-center flex-column">
                                            <h5>{{ $sliderdata->title }}</h5>
                                            <p>{{ $sliderdata->description }}</p>
                                            <div>
                                                @if ($sliderdata['item_info'] != '')
                                                    <a href="{{ URL::to('/item-' . $sliderdata['item_info']->slug) }}"
                                                        class="btn btn-primary fw-bold px-4 py-2">{{ trans('labels.explore') }}
                                                        <i class="fa-solid fa-circle-arrow-right"></i> </a>
                                                @endif
                                                @if ($sliderdata['category_info'] != '')
                                                    <a href="{{ URL::to('/menu/?category=' . $sliderdata['category_info']->slug) }}"
                                                        class="btn btn-primary fw-bold px-4 py-2">{{ trans('labels.explore') }}
                                                        <i class="fa-solid fa-circle-arrow-right"></i> </a>
                                                @endif
                                                @if ($sliderdata->custom_link != '')
                                                    <a href="{{ $sliderdata->custom_link }}" target="_blank"
                                                        class="btn btn-primary fw-bold px-4 py-2">{{ trans('labels.explore') }}
                                                        <i class="fa-solid fa-circle-arrow-right"></i> </a>
                                                @endif
                                            </div>
                                        </div>
                                    @endif

                                </div>
                            @endforeach
                        </div>
                        @if (count($sliders) > 1)
                            <div class="carousel-indicators">
                                @foreach ($sliders as $key => $sliderdata)
                                    <button type="button" data-bs-target="#slidercarousel"
                                        data-bs-slide-to="{{ $key }}"
                                        class="@if ($key == 0) active @endif" aria-current="true"
                                        aria-label="Slide 1"></button>
                                @endforeach
                            </div>
                        @endif
                        <button class="carousel-control-prev btn-none {{ count($sliders) == 1 ? 'd-none' : '' }}"
                            type="button" data-bs-target="#slidercarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true">
                                <i class="fa-regular fa-angle-left"></i>
                            </span>
                        </button>
                        <button class="carousel-control-next btn-none {{ count($sliders) == 1 ? 'd-none' : '' }}"
                            type="button" data-bs-target="#slidercarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true">
                                <i class="fa-regular fa-angle-right"></i>
                            </span>
                        </button>
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- Slider Area End Here -->
    @if (@helper::checkaddons('coupon'))
        @if (count(@helper::getcoupons()) > 0)
            <section class="sec-padding pb-0">
                <div class="offer-slider owl-carousel owl-theme bg-primary1 py-3">
                    @foreach (helper::getcoupons() as $item)
                        <div class="item">
                            <p class="m-0 py-1 text-center text-white whitespace-nowrap">{{ $item->offer_name }} :
                                {{ $item->offer_code }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    @endif
    <!-- Features start Here -->
    @if (count(helper::footer_features()) > 0)
        <section class="sec-padding">
            <div class="container">
                <div class="d-lg-block d-none">
                    <div class="row justify-content-center g-4">
                        @foreach (helper::footer_features() as $feature)
                            <div class="col-sm-6 col-lg-3 col-xl-3 d-md-flex justify-content-center border-end">
                                <div class="quality h-100">
                                    <div class="quality-wrapper d-flex align-items-center">
                                        <div class="quality-icon"> {!! $feature->icon !!} </div>
                                        <div class="quality-content px-3">
                                            <h3 class="mb-0">{{ $feature->title }}</h3>
                                            <p>{{ $feature->description }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="footer-fiechar-slider owl-carousel owl-theme d-lg-none">
                    @foreach (helper::footer_features() as $feature)
                        <div class="item">
                            <div class="col">
                                <div class="quality w-100 h-100">
                                    <div class="quality-wrapper d-flex gap-3 align-items-center justify-content-center">
                                        <div class="quality-icon"> {!! $feature->icon !!} </div>
                                        <div class="quality-content">
                                            <h3 class="mb-0">{{ $feature->title }}</h3>
                                            <p>{{ $feature->description }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
    <!-- Features End Here -->
    
     {{-- -------------- about-product start -------------- --}}
    <section class="about-product sec-padding">
        <div class="container">
            <div class="row g-2 align-items-center justify-content-between pt-4">
                <div class="col-lg-6 col-md-12">
                    <div class="position-relative">
                        <img src="{{ url('storage/app/public/admin-assets/images/fruit-mask-2.png') }}" alt="fruit-mask"
                            class="w-100">
                        <img src="{{ helper::image_path($setting->why_choose_image) }}" alt="fruits"
                            class="fruits-img position-absolute top-50 start-50 translate-middle w-100">
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <h5 class="truncate-1">{{ $setting->why_choose_title }}</h5>
                    <h3 class="fw-bold fs-2 mb-2 truncate-2">{{ $setting->why_choose_subtitle }}</h3>
                    <p class="text-muted fw-700 truncate-3">{{ $setting->why_choose_description }}</p>
                    <div class="row g-md-4 g-3 mt-3">
                        @foreach ($choose as $item)
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <div class="fruit_list col-4">
                                        <img src="{{ helper::image_path($item->image) }}" class="w-100 h-100"
                                            class="w-100 h-100">
                                    </div>
                                    <div class="px-3">
                                        <h5 class="mb-2 fs-6 fw-bold truncate-1">{{ $item->title }}</h5>
                                        <p class="fs-7 fw-500 mb-0 text-muted"> {{ Str::limit($item->subtitle, 50) }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </div>
            </div>
        </div>
    </section>
    {{-- -------------- about-product end -------------- --}}
    
     <!-- Category Section Start Here -->
    @if (count(helper::get_categories()) > 0)
        <section class="category">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div class="row align-items-center justify-content-between mb-5 g-3">
                            <div class="col-auto">
                                <h2 class="sec-title fw-800 text-capitalize">{{ trans('labels.featured_categories') }}
                                </h2>
                                <p class="sub-title text-capitalize m-0">{{ trans('labels.categories_text') }}</p>
                            </div>
                            
                        </div>
                        <div id="category" class="owl-carousel mt-2">
                            @foreach (helper::get_categories() as $categorydata)
                                <div class="category-wrapper card">
                                    <a href="{{ URL::to('/menu/?category=' . $categorydata->slug) }}">
                                        <div class="cat rounded-circle d-flex m-auto">
                                            <img src="{{ helper::image_path($categorydata->image) }}"
                                                class="rounded-circle" alt="category">
                                        </div>
                                        <div class="card-body p-0">
                                            <p class="text-dark text-center my-2">{{ $categorydata->category_name }}</p>
                                        </div>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                                 <div class="col-auto mt-4 mb-4">
                                <a href="{{ route('categories') }}"
                                    class="btn btn-secondary px-4">{{ trans('labels.view_all') }} <i
                                        class="fa-regular fa-arrow-{{ session()->get('direction') == '2' ? 'left' : 'right' }}"></i></a>
                            </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- Category Section End Here -->
    <!-- Promotional topbanners Start Here -->
    @if (count($banners['topbanners']) > 0)
        <section class="banner1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <div id="news-slider" class="owl-carousel">
                            @foreach ($banners['topbanners'] as $bannerdata)
                                <div class="post-slide">
                                    <div class="post-img">
                                        @if ($bannerdata['item_info'] != '')
                                            <a href="{{ URL::to('/item-' . $bannerdata['item_info']->slug) }}">
                                            @elseif($bannerdata['category_info'] != '')
                                                <a
                                                    href="{{ URL::to('/menu/?category=' . $bannerdata['category_info']->slug) }}">
                                                @else
                                                    <a href="javascript:void(0);">
                                        @endif
                                        <img src="{{ $bannerdata['image'] }}" alt="banner">
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif
    <!-- Promotional topbanners End Here -->


   

   
    <!-- topitemlist dishes Section Start Here -->
    @if (count($topitemlist) > 0)
        <section class="menu sec-padding">
            <div class="container">
                <div class="row align-items-center justify-content-between mb-5 g-3">
                    <div class="col-auto menu-heading">
                        <h2 class="sec-title fw-800 text-capitalize">{{ trans('labels.popular_products') }}</h2>
                        <p class="sub-title text-capitalize m-0">{{ trans('labels.top_trending') }}</p>
                    </div>
                    
                </div>
                <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-2 g-sm-3 g-2">
                    @if (helper::appdata()->product_card_view == 1)
                        @foreach ($topitemlist as $itemdata)
                            @include('web.product_card.grid_view.product_view_1')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 2)
                        @foreach ($topitemlist as $itemdata)
                            @include('web.product_card.grid_view.product_view_2')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 3)
                        @foreach ($topitemlist as $itemdata)
                            @include('web.product_card.grid_view.product_view_3')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 4)
                        @foreach ($topitemlist as $itemdata)
                            @include('web.product_card.grid_view.product_view_4')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 5)
                        @foreach ($topitemlist as $itemdata)
                            @include('web.product_card.grid_view.product_view_5')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 6)
                        @foreach ($topitemlist as $itemdata)
                            @include('web.product_card.grid_view.product_view_6')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 7)
                        @foreach ($topitemlist as $itemdata)
                            @include('web.product_card.grid_view.product_view_7')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 8)
                        @foreach ($topitemlist as $itemdata)
                            @include('web.product_card.grid_view.product_view_8')
                        @endforeach
                    @endif
                </div>
                          <div class="col-auto mt-4">
                        <a href="{{ URL::to('/view-all?type=topitems') }}"
                            class="btn btn-secondary px-4">{{ trans('labels.view_all') }} <i
                                class="fa-regular fa-arrow-{{ session()->get('direction') == '2' ? 'left' : 'right' }}"></i></a>
                    </div>
            </div>
        </section>
    @endif
    <!-- topitemlist dishes Section End Here -->
    <!-- Promotional bannersection1 Start Here -->
    @if (count($banners['bannersection1']) > 0)
        <section class="banner2">
            <div class="container">
                <div id="banner1" class="carousel slide carousel-fade" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach ($banners['bannersection1'] as $key => $bannerdata)
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                @if ($bannerdata['item_info'] != '')
                                    <a href="{{ URL::to('/item-' . $bannerdata['item_info']->slug) }}">
                                    @elseif($bannerdata['category_info'] != '')
                                        <a
                                            href=" {{ URL::to('/menu/?category=' . $bannerdata['category_info']->slug) }} ">
                                        @else
                                            <a href="javascript:void(0)">
                                @endif
                                <img src="{{ $bannerdata['image'] }}" height="400" alt="banner2">
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev {{ count($banners['bannersection1']) == 1 ? 'd-none' : '' }}"
                        type="button" data-bs-target="#banner1" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next {{ count($banners['bannersection1']) == 1 ? 'd-none' : '' }}"
                        type="button" data-bs-target="#banner1" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </div>
        </section>
    @endif
    <!-- Promotional bannersection1 End Here -->
    <!-- todayspecial Dishes Section Start Here -->
    @if (count($todayspecial) > 0)
        <section class="menu sec-padding">
            <div class="container">
                <div class="row align-items-center justify-content-between mb-5 g-3">
                    <div class="col-auto menu-heading">
                        <h2 class="sec-title fw-800 text-capitalize">{{ trans('labels.daily_best_products') }}</h2>
                        <p class="sub-title text-capitalize m-0">{{ trans('labels.top_special') }}</p>
                    </div>
                    
                </div>
                <div class="row row-cols-xl-3 row-cols-lg-2 row-cols-sm-2 row-cols-1 g-sm-3 g-2">
                    @if (helper::appdata()->product_card_view == 1)
                        @foreach ($todayspecial as $itemdata)
                            @include('web.product_card.list_view.listview_product_1')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 2)
                        @foreach ($todayspecial as $itemdata)
                            @include('web.product_card.list_view.listview_product_2')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 3)
                        @foreach ($todayspecial as $itemdata)
                            @include('web.product_card.list_view.listview_product_3')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 4)
                        @foreach ($todayspecial as $itemdata)
                            @include('web.product_card.list_view.listview_product_4')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 5)
                        @foreach ($todayspecial as $itemdata)
                            @include('web.product_card.list_view.listview_product_5')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 6)
                        @foreach ($todayspecial as $itemdata)
                            @include('web.product_card.list_view.listview_product_6')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 7)
                        @foreach ($todayspecial as $itemdata)
                            @include('web.product_card.list_view.listview_product_7')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 8)
                        @foreach ($todayspecial as $itemdata)
                            @include('web.product_card.list_view.listview_product_8')
                        @endforeach
                    @endif
                </div>
                
                   <div class="col-auto mt-4">
                        <a href="{{ URL::to('/view-all?type=todayspecial') }}"
                            class="btn btn-secondary px-4">{{ trans('labels.view_all') }} <i
                                class="fa-regular fa-arrow-{{ session()->get('direction') == '2' ? 'left' : 'right' }}"></i></a>
                    </div>
            </div>
        </section>
    @endif
    <!-- todayspecial Dishes Section End Here -->
    <!-- Promotional bannersection2 Start Here -->
    @if (count($banners['bannersection2']) > 0)
        <section class="banner1">
            <div class="container">
                <div id="bannersection2" class="owl-carousel">
                    @foreach ($banners['bannersection2'] as $bannerdata)
                        <div class="post-slide">
                            <div class="post-img-">
                                @if ($bannerdata['item_info'] != '')
                                    <a href="{{ URL::to('/item-' . $bannerdata['item_info']->slug) }}">
                                    @elseif($bannerdata['category_info'] != '')
                                        <a href="{{ URL::to('/menu/?category=' . $bannerdata['category_info']->slug) }}">
                                        @else
                                            <a href="javascript:void(0);">
                                @endif
                                <img src="{{ $bannerdata['image'] }}" class="h-100 w-100 object-fit-cover"
                                    alt="banner">
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif
    <!-- Promotional bannersection2 End Here -->
    <!-- recommended Section Start Here -->
    @if (count($recommended) > 0)
        <section class="menu sec-padding">
            <div class="container">
                <div class="row align-items-center justify-content-between mb-5 g-3">
                    <div class="col-auto menu-heading">
                        <h2 class="sec-title fw-800 text-capitalize">{{ trans('labels.recently_added') }}</h2>
                        <p class="sub-title text-capitalize m-0">{{ trans('labels.top_recommended') }}</p>
                    </div>
                   
                </div>
                <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-2 g-sm-3 g-2">
                    @if (helper::appdata()->product_card_view == 1)
                        @foreach ($recommended as $itemdata)
                            @include('web.product_card.grid_view.product_view_1')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 2)
                        @foreach ($recommended as $itemdata)
                            @include('web.product_card.grid_view.product_view_2')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 3)
                        @foreach ($recommended as $itemdata)
                            @include('web.product_card.grid_view.product_view_3')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 4)
                        @foreach ($recommended as $itemdata)
                            @include('web.product_card.grid_view.product_view_4')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 5)
                        @foreach ($recommended as $itemdata)
                            @include('web.product_card.grid_view.product_view_5')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 6)
                        @foreach ($recommended as $itemdata)
                            @include('web.product_card.grid_view.product_view_6')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 7)
                        @foreach ($recommended as $itemdata)
                            @include('web.product_card.grid_view.product_view_7')
                        @endforeach
                    @elseif (helper::appdata()->product_card_view == 8)
                        @foreach ($recommended as $itemdata)
                            @include('web.product_card.grid_view.product_view_8')
                        @endforeach
                    @endif
                </div>
                
                    <div class="col-auto mt-4">
                        <a href="{{ URL::to('/view-all?type=recommended') }}"
                            class="btn btn-secondary px-4">{{ trans('labels.view_all') }} <i
                                class="fa-regular fa-arrow-{{ session()->get('direction') == '2' ? 'left' : 'right' }}"></i></a>
                    </div>
                
            </div>
        </section>
    @endif
    <!-- recommended Section End Here -->
    <!-- Promotional bannersection3 Start Here -->
    @if (count($banners['bannersection3']) > 0)
        <section class="banner2">
            <div class="container">
                <div id="banner3" class="carousel slide carousel-fade" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        @foreach ($banners['bannersection3'] as $key => $bannerdata)
                            <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                @if ($bannerdata['item_info'] != '')
                                    <a href="{{ URL::to('/item-' . $bannerdata['item_info']->slug) }}">
                                    @elseif($bannerdata['category_info'] != '')
                                        <a
                                            href=" {{ URL::to('/menu/?category=' . $bannerdata['category_info']->slug) }} ">
                                        @else
                                            <a href="javascript:void(0)">
                                @endif
                                <img src="{{ $bannerdata['image'] }}" height="400" alt="banner3">
                                </a>
                            </div>
                        @endforeach
                    </div>
                    <button class="carousel-control-prev {{ count($banners['bannersection3']) == 1 ? 'd-none' : '' }}"
                        type="button" data-bs-target="#banner3" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">{{ trans('labels.previous') }}</span>
                    </button>
                    <button class="carousel-control-next {{ count($banners['bannersection3']) == 1 ? 'd-none' : '' }}"
                        type="button" data-bs-target="#banner3" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">{{ trans('labels.next') }}</span>
                    </button>
                </div>
            </div>
        </section>
    @endif
    <!-- Promotional bannersection3 End Here -->
    <!-- top deal Section End Here -->

    @if (@helper::checkaddons('top_deals'))
        @if (count($topdealsproducts) > 0 && @helper::top_deals() != null)
            <section class="top-deal menu position-relative sec-padding">
                <div class="container">
                    <img class="bg-img-1 tomato d-xl-block d-none"
                        src="{{ url('storage/app/public/web-assets/images/group-f.png') }}" alt="img">
                    <img class="bg-img-2 leaf" src="{{ url('storage/app/public/web-assets/images/Leaf1.png') }}"
                        alt="img">
                    <img class="bg-img-2 slice" src="{{ url('storage/app/public/web-assets/images/tomato1.png') }}"
                        alt="img">
                    <div class="">
                        <div class="row g-4">
                            <div class="col-xl-4 col-lg-5">
                                <div class="countdown px-3 py-4 rounded-4 overflow-hidden">
                                    <div class="">
                                        <div
                                            class="row align-items-center text-center justify-content-center mb-lg-5 mb-4">
                                            <div class="col-auto menu-heading mx-auto">
                                                <h2 class="sec-title fw-800 text-capitalize">
                                                    {{ trans('labels.top_deal') }}
                                                </h2>
                                                <p class="sub-title text-capitalize m-0">
                                                    {{ trans('labels.top_deals') }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="countdown-counter" id="countdown" class="mb-4"></div>

                                        <div class="mt-lg-5 mt-4">
                                            <div class="row align-items-center text-center justify-content-center">
                                                <div class="col-auto">
                                                    <a href="{{ URL::to('/view-all?type=topdeals') }}"
                                                        class="btn btn-outline-primary">{{ trans('labels.view_all') }}
                                                        <i
                                                            class="fa-solid {{ session()->get('direction') == '2' ? 'fa-arrow-left' : 'fa-arrow-right' }}"></i>
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-8 col-lg-7">
                                <div class="row row-cols-xl-2 row-cols-lg-2 row-cols-sm-2 row-cols-1 g-md-3 g-2">
                                    @if (helper::appdata()->product_card_view == 1)
                                        @foreach ($topdealsproducts as $itemdata)
                                            @include('web.product_card.list_view.listview_product_1')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 2)
                                        @foreach ($topdealsproducts as $itemdata)
                                            @include('web.product_card.list_view.listview_product_2')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 3)
                                        @foreach ($topdealsproducts as $itemdata)
                                            @include('web.product_card.list_view.listview_product_3')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 4)
                                        @foreach ($topdealsproducts as $itemdata)
                                            @include('web.product_card.list_view.listview_product_4')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 5)
                                        @foreach ($topdealsproducts as $itemdata)
                                            @include('web.product_card.list_view.listview_product_5')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 6)
                                        @foreach ($topdealsproducts as $itemdata)
                                            @include('web.product_card.list_view.listview_product_6')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 7)
                                        @foreach ($topdealsproducts as $itemdata)
                                            @include('web.product_card.list_view.listview_product_7')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 8)
                                        @foreach ($topdealsproducts as $itemdata)
                                            @include('web.product_card.list_view.listview_product_8')
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endif
    <!-- top deal Section End Here -->


    <!-- App Download Section Start Here -->
    @if (@helper::checkaddons('mobile_app'))
        @if (!empty(@helper::appdata()->mobile_app_image))
            <section>
                <div class="app_download sec-padding py-0">
                    <div class="container">
                        <div class="app-download rounded-5 bg-light p-md-5 p-4">
                            <div class="row align-items-center justify-content-between">
                                <div class="col-lg-6 col-md-8 col-12 d-flex align-items-center order-md-0 order-2">
                                    <div class="app_content">
                                        <h2 class="mb-2">{{ @helper::appdata()->mobile_app_title }}</h2>
                                        <span
                                            class="sub-title text-capitalize m-0">{{ @helper::appdata()->mobile_app_description }}</span>
                                        <div class="my-4 d-flex">
                                            @if (!@helper::appdata()->android == '')
                                                <a href="{{ @helper::appdata()->android }}" target="_blank">
                                                    <img src="{{ helper::image_path('playstore.png') }}" width="153"
                                                        height="46" alt="">
                                                </a>
                                            @endif
                                            @if (!@helper::appdata()->ios == '')
                                                <a class="ms-2" href="{{ @helper::appdata()->ios }}" target="_blank">
                                                    <img src="{{ helper::image_path('appstore.svg') }}" width="153"
                                                        height="46" alt="">
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div
                                    class="col-md-4 col-6 mx-auto d-flex justify-content-center align-items-center app-screen">
                                    <img src="{{ helper::image_path(@helper::appdata()->mobile_app_image) }}"
                                        alt="app-screen" class="w-100 object-fit-cover">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endif
    <!-- App Download Section End Here -->

    <!-- Testimonials Section Start Here -->
    @if (@helper::checkaddons('store_review'))
        @if (count($testimonials) > 0)
            <section class="testimonial">
                <div class="container">
                    <div class="col-12">
                        <div class="row testimonial-heading align-items-center mb-5">
                            <h2 class="sec-title fw-800 text-capitalize">{{ trans('labels.reviews') }}</h2>
                            <p class="sub-title text-capitaliz m-0">{{ trans('labels.top_testimonial') }}</p>
                        </div>
                        <div class="testimonial-1 owl-carousel owl-theme">
                            @foreach ($testimonials as $key => $testimonialdata)
                                <div class="item h-100">
                                    <div class="mx-auto bg-gray px-3 py-4 rounded-3">
                                        <img src="{{ helper::image_path($testimonialdata->image) }}"
                                            class="img-circle img-responsive mx-auto mb-2" />
                                        <p class="m-0 text-center text-muted mx-auto mb-3 line-3">
                                            {{ Str::limit($testimonialdata->description, 100) }}
                                        </p>
                                        <h6 class="text-capitalize fw-bold mb-1 text-center">
                                            {{ $testimonialdata->name }}</h6>
                                        <div class="review-star text-center">
                                            @php
                                                $count = (int) $testimonialdata->star;
                                            @endphp
                                            @for ($i = 0; $i < 5; $i++)
                                                @if ($i < $count)
                                                    <i class="fa-solid fa-star fs-8"></i>
                                                @else
                                                    <i class="fa-regular fa-star fs-8"></i>
                                                @endif
                                            @endfor

                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    @endif
    <!-- Testimonials Section End Here -->

    <!-- Blog Section Start Here -->
    @if (@helper::checkaddons('blog'))
        @if (count($getblogs) > 0)
            <section>
                <div class="blog-wrapper sec-padding pb-0">
                    <div class="container">
                        <div class="row align-items-center justify-content-between mb-5 g-3">
                            <div class="col-auto blog-heading">
                                <h2 class="sec-title fw-800 text-capitalize">{{ trans('labels.latest_blogs') }}</h2>
                                <p class="sub-title text-capitalize m-0">{{ trans('labels.top_blogs') }}</p>
                            </div>
                            
                        </div>
                        <div class="blog-slider owl-carousel owl-theme">
                            @foreach ($getblogs as $bloglist)
                                <div class="item m-2">
                                    <div class="card card-hover rounded-4 overflow-hidden">
                                        <a href="{{ URL::to('/blogs-' . $bloglist->slug) }}"><img
                                                src="{{ helper::image_path($bloglist->image) }}" class="card-img-top"
                                                alt="..."></a>
                                        <div class="card-body px-3 pb-0">
                                            <h5 class="card-title fw-bold dark_color"><a
                                                    href="{{ URL::to('/blogs-' . $bloglist->slug) }}"
                                                    class="dark_color">{{ $bloglist->title }}</a></h5>
                                            <p class="fs-7 text-muted m-0">{{ Str::limit($bloglist->description, 80) }}
                                            </p>
                                        </div>

                                        <div class="card-footer border-0 bg-transparent px-3">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div class="col-auto mb-0 blog-date">
                                                    <span
                                                        class="text-muted fw-600">{{ helper::date_format($bloglist->created_at) }}</span>
                                                </div>
                                                <a href="{{ URL::to('/blogs-' . $bloglist->slug) }}"
                                                    class="text-primary border-0 fw-500 fs-7 {{ session()->get('direction') == '2' ? 'float-start' : 'float-end' }}">{{ trans('labels.read_more') }}
                                                    <i
                                                        class="fa-regular fa-arrow-{{ session()->get('direction') == '2' ? 'left' : 'right' }}"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        
                        <div class="col-auto mt-4">
                                <a href="{{ route('blogs') }}"
                                    class="btn btn-secondary px-4">{{ trans('labels.view_all') }}
                                    <i
                                        class="fa-regular fa-arrow-{{ session()->get('direction') == '2' ? 'left' : 'right' }}"></i></a>
                            </div>
                    </div>
                </div>
            </section>
        @endif
    @endif
    <!-- Blog Section End Here -->

@endsection
@section('scripts')
    <!-- JS For Promotional Banner Section 1 -->
    <script>
        $(document).ready(function() {
            "use strict";
            $("#news-slider ").owlCarousel({
                rtl: "{{ session('direction') == 2 }}" ? true : false,
                loop: true,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 2,
                        nav: false,
                        dots: false,
                        arrow: true,
                        margin: 10,
                        loop: false,
                        // rewind: true
                    },
                    400: {
                        items: 2,
                        nav: false,
                        dots: false,
                        arrow: true,
                        margin: 10,
                        loop: false,
                        // rewind: true
                    },
                    600: {
                        items: 2,
                        nav: false,
                        dots: false,
                        arrow: true,
                        margin: 10,
                        loop: false,
                        // rewind: true
                    },
                    800: {
                        items: 2,
                        nav: false,
                        dots: false,
                        arrow: true,
                        margin: 10,
                        loop: false,
                        // rewind: true
                    },
                    1000: {
                        items: 3,
                        nav: false,
                        dots: false,
                        arrow: true,
                        margin: 10,
                        loop: false,
                        // rewind: true
                    },
                    1200: {
                        items: 3,
                        nav: false,
                        dots: false,
                        arrow: true,
                        margin: 10,
                        loop: false,
                        // rewind: true
                    }
                }
            });
            $("#category").owlCarousel({
                rtl: "{{ session('direction') == 2 }}" ? true : false,
                loop: false,
                navText: [
                    "<i class='fa-regular fa-arrow-{{ session()->get('direction') == '2' ? 'right' : 'left' }}'></i>",
                    "<i class='fa-regular fa-arrow-{{ session()->get('direction') == '2' ? 'left' : 'right' }}'></i>"
                ],
                responsiveClass: true,
                dots: false,
                margin: 20,
                responsive: {
                    0: {
                        items: 2,
                        nav: false,
                        margin: 10,

                    },
                    400: {
                        items: 3,
                        nav: false,
                        margin: 15,

                    },
                    600: {
                        items: 4,
                        nav: true,

                    },
                    800: {
                        items: 5,
                        nav: true,

                    },
                    1000: {
                        items: 6,
                        nav: true,

                    },
                }
            });
            $("#bannersection2").owlCarousel({
                rtl: "{{ session('direction') == 2 }}" ? true : false,
                navText: [
                    "<i class='fa-regular fa-arrow-{{ session()->get('direction') == '2' ? 'right' : 'left' }}'></i>",
                    "<i class='fa-regular fa-arrow-{{ session()->get('direction') == '2' ? 'left' : 'right' }}'></i>"
                ],
                loop: true,
                dots: false,
                autoplay: true,
                autoplayTimeout: 6000,
                autoplaySpeed: 3000,
                responsiveClass: true,
                responsive: {
                    0: {
                        items: 2,
                        nav: false,
                        margin: 5,

                    },
                    576: {
                        items: 3,
                        nav: false,
                        margin: 10,

                    },
                    1200: {
                        items: 3,
                        nav: false,
                        margin: 10,


                    }
                }
            });
            $('.testimonial-1').owlCarousel({
                rtl: "{{ session('direction') == 2 }}" ? true : false,
                loop: true,
                margin: 20,
                nav: false,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplaySpeed: 3000,
                responsive: {
                    0: {
                        items: 1,
                        nav: false,
                    },
                    600: {
                        items: 2
                    },
                    1000: {
                        items: 3
                    }
                }
            });
            $('.blog-slider').owlCarousel({
                rtl: "{{ session('direction') == 2 }}" ? true : false,
                loop: true,
                margin: 10,
                nav: false,
                autoplay: true,
                autoplayTimeout: 4000,
                autoplaySpeed: 3000,
                dots: false,
                responsive: {
                    0: {
                        items: 1,
                        margin: 5,
                        nav: false,

                    },
                    576: {
                        items: 2,
                        margin: 5,
                    },
                    769: {
                        items: 3,
                        margin: 5,
                    },
                    1025: {
                        items: 4,
                        margin: 5,
                    }
                }
            });

            $('.footer-fiechar-slider').owlCarousel({
                loop: false,
                margin: 10,
                nav: false,
                rtl: "{{ session('direction') == 2 }}" ? true : false,
                autoplay: true,
                autoplayTimeout: 4000,
                autoplaySpeed: 3000,
                dots: true,
                responsive: {
                    0: {
                        items: 1
                    },
                    600: {
                        items: 1
                    },
                    768: {
                        items: 2
                    },
                    991: {
                        items: 2
                    }
                }
            });
            $('.offer-slider').owlCarousel({
                rtl: true,
                loop: true,
                margin: 15,
                nav: false,
                dots: false,
                center: true,
                autoplay: true,
                slideTransition: 'linear',
                autoplayTimeout: 4000,
                autoplaySpeed: 4000,
                responsive: {
                    0: {
                        items: 1,
                        margin: 25,
                        nav: false,

                    },
                    600: {
                        items: 2,
                        nav: false,
                    },
                    1024: {
                        items: 3
                    },
                    1260: {
                        items: 4
                    }
                }
            })
        });


        // PWA js
        $(".mobile-menu-active li").click(function() {
            $(".mobile-menu-active li a").removeClass("active").eq($(this).index()).addClass("active");
        });

        // boostrap tooltip js
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    </script>
@endsection
