@extends('web.layout.default')
@section('page_title')
    | {{ trans('labels.favourite_list') }}
@endsection
@section('content')
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-sec-content">
                <nav class="text-dark d-flex breadcrumb-divider" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li
                            class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }}">
                            <a class="fw-bold text-dark" href="{{ route('home') }}">{{ trans('labels.home') }}</a>
                        </li>
                        <li class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }} text-primary fw-bold active"
                            aria-current="page">{{ trans('labels.favourite_list') }}</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="my-5">
        <div class="container">
            <div class="row">
                <div class="col-xl-3 col-lg-4">
                    @include('web.layout.usersidebar')
                </div>
                <div class="col-xl-9 col-lg-8 d-flex fav-menu">
                    <div class="user-content-wrapper">
                        <p class="title pb-2 border-bottom">{{ trans('labels.favourite_list') }}</p>
                        @if (count($getfavoritelist) > 0)
                            <div class="menu my-0">
                                <div class="row row-cols-xl-4 row-cols-md-3 row-cols-sm-2 row-cols-1 g-sm-3 g-2">
                                    @if (helper::appdata()->product_card_view == 1)
                                        @foreach ($getfavoritelist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_1')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 2)
                                        @foreach ($getfavoritelist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_2')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 3)
                                        @foreach ($getfavoritelist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_3')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 4)
                                        @foreach ($getfavoritelist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_4')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 5)
                                        @foreach ($getfavoritelist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_5')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 6)
                                        @foreach ($getfavoritelist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_6')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 7)
                                        @foreach ($getfavoritelist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_7')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 8)
                                        @foreach ($getfavoritelist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_8')
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            <div class="mt-2 d-flex justify-content-center">
                                {{ $getfavoritelist->links() }}
                            </div>
                        @else
                            @include('web.nodata')
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
