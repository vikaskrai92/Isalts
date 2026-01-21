@extends('web.layout.default')
@section('page_title')
    | {{ trans('labels.search') }}
@endsection
@section('content')
    <div class="breadcrumb-sec">
        <div class="container">
            <div class="breadcrumb-sec-content">
                <nav class="text-dark d-flex breadcrumb-divider" aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li
                            class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }}">
                            <a class="fw-bold text-dark" href="{{ URL::to('/') }}">{{ trans('labels.home') }}</a>
                        </li>
                        <li
                            class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }}">
                            <a class="text-primary fw-bold" href="javascript:void(0)">{{ trans('labels.search') }}</a>
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="my-5">
        <div class="container">
            <h3 class="fw-bold fs-2 mb-4 truncate-2">{{ trans('labels.search') }}
            </h3>
            <div class="menu-section menu-section-header p-sm-3 p-2">
                <form action="{{ URL::to('/search') }}" method="get">
                    <div class="form-group">
                        <div class="input-group input-group-lg">
                            <input type="text" class="form-control rounded" name="itemname"
                                placeholder="{{ trans('labels.search_here') }}"
                                @isset($_GET['itemname']) value="{{ $_GET['itemname'] }}" @endisset>
                            <button
                                class="input-group-text btn btn-primary rounded mb-0 {{ session()->get('direction') == '2' ? ' me-2' : ' ms-2' }}"
                                type="submit" id="inputGroup-sizing-lg">
                                <p class="mx-2 fs-6 mb-0">search</p>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        <section class="mt-3 mb-4">
            <div class="container">
                <div class="d-flex bg-secondary-rgb p-3 rounded-3 justify-content-between align-items-center">
                    <span class="fs-15 fw-600">
                        {{ trans('labels.showing') }}
                        {{ $getsearchitems->firstItem() ? $getsearchitems->firstItem() : 0 }}–{{ $getsearchitems->lastItem() ? $getsearchitems->lastItem() : 0 }}
                        {{ trans('labels.of') }}
                        {{ $getsearchitems->total() }} {{ trans('labels.result') }}
                    </span>
                    <ul class="d-flex flex-nowrap justify-content-end gap-2 nav nav-pills nav-pills-dark"
                        id="tour-pills-tab" role="tablist">
                        <!-- Tab item -->
                        <li class="nav-item">
                            <a class="nav-link view-list-grid cursor-pointer text-dark border border-dark service-active"
                                id="column" tooltip="Grid view">
                                <i class="fa-solid fa-grid-2"></i>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link view-list-grid cursor-pointer text-dark border border-dark" id="grid"
                                tooltip="List view">
                                <i class="fa-solid fa-list-ul"></i>
                            </a>
                        </li>
                        <!-- Tab item -->
                    </ul>
                </div>
            </div>
        </section>
        <div class="container">
            <div class="row mb-5">
                <div class="menu m-0">
                    @if (count($getsearchitems) > 0)
                        <div class="listing-view">
                            <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-2 g-sm-3 g-2">
                                @if (helper::appdata()->product_card_view == 1)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.grid_view.product_view_1')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 2)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.grid_view.product_view_2')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 3)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.grid_view.product_view_3')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 4)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.grid_view.product_view_4')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 5)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.grid_view.product_view_5')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 6)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.grid_view.product_view_6')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 7)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.grid_view.product_view_7')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 8)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.grid_view.product_view_8')
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        <div id="column-view" class="d-none">
                            <div class="row row-cols-xl-3 row-cols-lg-2 row-cols-md-2 row-cols-1 g-sm-3 g-2">
                                @if (helper::appdata()->product_card_view == 1)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.list_view.listview_product_1')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 2)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.list_view.listview_product_2')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 3)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.list_view.listview_product_3')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 4)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.list_view.listview_product_4')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 5)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.list_view.listview_product_5')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 6)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.list_view.listview_product_6')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 7)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.list_view.listview_product_7')
                                    @endforeach
                                @elseif (helper::appdata()->product_card_view == 8)
                                    @foreach ($getsearchitems as $itemdata)
                                        @include('web.product_card.list_view.listview_product_8')
                                    @endforeach
                                @endif
                            </div>
                        </div>
                        <div class="mt-5 d-flex justify-content-center">
                            {{ $getsearchitems->appends(request()->query())->links() }}
                        </div>
                    @else
                        @include('web.nodata')
                    @endif
                </div>
            </div>
        </div>
    </section>

@endsection
