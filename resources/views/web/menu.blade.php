@extends('web.layout.default')
@section('page_title')
    | {{ trans('labels.menu') }} | {{ @$categorydata->category_name }}
@endsection
@section('content')
    @if (!empty($categorydata))
        <div class="breadcrumb-sec">
            <div class="container">
                <div class="breadcrumb-sec-content">
                    <nav class="text-dark d-flex breadcrumb-divider" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li
                                class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }}">
                                <a class="text-dark" href="{{ URL::to('/') }}">{{ trans('labels.home') }}</a>
                            </li>
                            <li class="breadcrumb-item {{ session()->get('direction') == '2' ? 'breadcrumb-item-rtl ps-0' : '' }} text-primary fw-bold active"
                                aria-current="page">{{ @$categorydata->category_name }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
        <section class="menu-section">
            <div class="container">
                <div class="row mb-5">
                    <div class="filter-sidebar mb-3">
                        <div class="sidebar-wrap" id="style-3">
                            @if (count($subcategories) > 0 || count($getitemlist) > 0)
                                <a href="{{ URL::to('/menu?category=' . $categorydata->slug) }}"
                                    class="@if (!isset($_GET['subcategory'])) active @endif">{{ trans('labels.all') }}</a>
                            @endif
                            @foreach ($subcategories as $key => $subcatdata)
                                <a href="{{ URL::to('/menu?category=' . $categorydata->slug . '&subcategory=' . $subcatdata->slug) }}"
                                    class="@if (isset($_GET['subcategory']) && $_GET['subcategory'] == $subcatdata->slug) active @endif">{{ ucfirst($subcatdata->subcategory_name) }}</a>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-3">
                        <div class="d-flex bg-secondary-rgb p-3 rounded-3 justify-content-between align-items-center">
                            <span class="fs-15 fw-600">Showing
                                1–20
                                Of
                                50 Results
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
                                    <a class="nav-link view-list-grid cursor-pointer text-dark border border-dark"
                                        id="grid" tooltip="List view">
                                        <i class="fa-solid fa-list-ul"></i>
                                    </a>
                                </li>
                                <!-- Tab item -->
                            </ul>
                        </div>
                    </div>
                    @if (count($getitemlist) > 0)
                        <div class="menu my-0">
                            <div class="listing-view">
                                <div class="row row-cols-xl-5 row-cols-lg-4 row-cols-md-3 row-cols-2 g-sm-3 g-2">
                                    @if (helper::appdata()->product_card_view == 1)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_1')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 2)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_2')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 3)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_3')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 4)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_4')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 5)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_5')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 6)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_6')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 7)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_7')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 8)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.grid_view.product_view_8')
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                            <div id="column-view" class="d-none">
                                <div class="row row-cols-xl-3 row-cols-lg-2 row-cols-md-2 row-cols-1 g-sm-3 g-2">
                                    @if (helper::appdata()->product_card_view == 1)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.list_view.listview_product_1')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 2)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.list_view.listview_product_2')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 3)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.list_view.listview_product_3')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 4)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.list_view.listview_product_4')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 5)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.list_view.listview_product_5')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 6)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.list_view.listview_product_6')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 7)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.list_view.listview_product_7')
                                        @endforeach
                                    @elseif (helper::appdata()->product_card_view == 8)
                                        @foreach ($getitemlist as $itemdata)
                                            @include('web.product_card.list_view.listview_product_8')
                                        @endforeach
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="mt-5 d-flex justify-content-center">
                            {{ $getitemlist->appends(request()->query())->links() }}
                        </div>
                    @else
                        @include('web.nodata')
                    @endif
                </div>
            </div>
        </section>
    @else
        @include('web.nodata')
    @endif

@endsection
