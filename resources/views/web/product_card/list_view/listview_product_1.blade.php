<div class="col">
    @php
        if ($itemdata['variation']->count() > 0) {
            if ($itemdata['top_deals'] == 1 && @helper::top_deals() != null) {
                if (@helper::top_deals()->offer_type == 1) {
                    $price = $itemdata['variation'][0]->price - @helper::top_deals()->offer_amount;
                } else {
                    $price =
                        $itemdata['variation'][0]->price -
                        $itemdata['variation'][0]->price * (@helper::top_deals()->offer_amount / 100);
                }
                $original_price = $itemdata['variation'][0]->price;
            } else {
                $price = $itemdata['variation'][0]->price;
                $original_price = $itemdata['variation'][0]->original_price;
            }
        } else {
            if ($itemdata->top_deals == 1 && @helper::top_deals() != null) {
                if (@helper::top_deals()->offer_type == 1) {
                    $price = $itemdata->price - @helper::top_deals()->offer_amount;
                } else {
                    $price = $itemdata->price - $itemdata->price * (@helper::top_deals()->offer_amount / 100);
                }

                $original_price = $itemdata->price;
            } else {
                $price = $itemdata->price;
                $original_price = $itemdata->original_price;
            }
        }
        $off = $original_price > 0 ? number_format(100 - ($price * 100) / $original_price, 1) : 0;
    @endphp

    <div class="card pro-item rounded h-100 rounded-4 card-hover overflow-hidden">
        <div class="d-flex h-100">
            <div class="card-image card-second d-flex align-items-center col-auto position-relative">
                <a href="{{ URL::to('item-' . $itemdata->slug) }}">
                    <img src="{{ $itemdata['item_image']->image_url }}" class="card-img-top border-0 rounded-4 p-1"
                        alt="dishes">
                </a>
                <ul class="option-wrap-2 p-0 gap-2">
                    {{-- <a href="product_detail.php"> --}}
                    @if (Auth::user() && Auth::user()->type == 2)
                        <li class="tooltip-left option-round m-0" data-bs-toggle="tooltip" data-bs-title="Wishlist">
                            @if ($itemdata->is_favorite == 1)
                                <a class="heart-icon btn btn-wishlist p-1" href="javascript:void(0)"
                                    onclick="managefavorite('{{ $itemdata->id }}',0,'{{ URL::to('/managefavorite') }}','{{ request()->url() }}')"
                                    title="{{ trans('labels.remove_wishlist') }}">
                                    <i class="fa-solid fa-heart fs-7"></i>
                                </a>
                            @else
                                <a class="heart-icon btn btn-wishlist p-1" href="javascript:void(0)"
                                    onclick="managefavorite('{{ $itemdata->id }}',1,'{{ URL::to('/managefavorite') }}','{{ request()->url() }}')"
                                    title="{{ trans('labels.add_wishlist') }}">
                                    <i class="fa-regular fa-heart fs-7"></i>
                                </a>
                            @endif
                        </li>
                    @endif
                    <li class="tooltip-left option-round m-0" data-bs-toggle="tooltip" data-bs-title="View">
                        <a href="{{ URL::to('item-' . $itemdata->slug) }}" class="wishlist-btn">
                            <i class="fa-regular fa-eye"></i>
                        </a>
                    </li>
                    @if (@helper::appdata()->online_order == 1)
                        <li class="tooltip-left option-round m-0" data-bs-toggle="tooltip" data-bs-title="Add To Cart">

                            <a class="addtocart-btn  wishlist-btn"
                                onclick="showitem('{{ $itemdata->slug }}','{{ URL::to('/show-item') }}')"> <i
                                    class="fa-solid fa-basket-shopping fs-7"></i>
                            </a>

                        </li>
                    @endif
                    {{-- </a> --}}
                </ul>
            </div>
            <div class="card-body py-2 col-auto">
                <div class="d-flex flex-column w-100 justify-content-center h-100">
                    <div>
                        @if ($original_price > $price)
                            <div class="d-flex item-offer-2 mb-1">
                                <div class="badge">
                                    <p class="m-0">{{ $off }}% {{ trans('labels.off') }}</p>
                                </div>
                            </div>
                        @endif
                        <div class="pb-1 cat-span d-flex justify-content-between">
                            <span class="text-muted">{{ @$itemdata['category_info']->category_name }}</span>
                            @if (helper::appdata()->review_approved_status == 1)
                                <div class="d-flex align-items-center gap-1 pro_item_rating">
                                    <i class="fa-solid fa-star text-warning"></i>
                                    <a href="{{ URL::to('/item-' . $itemdata->slug . '#review-tab') }}"
                                        class="cursor-pointer text-dark">
                                        <p class="m-0 fs-8 fw-600">
                                            {{ number_format(helper::getavgreviews($itemdata->id)->ratings_average, 1) }}
                                        </p>
                                    </a>
                                </div>
                            @endif
                        </div>
                        <a href="{{ URL::to('item-' . $itemdata->slug) }}">
                            <h5 class="item-card-title fs-7 fw-600">
                                @if ($itemdata->item_type == 1)
                                    <img src="{{ helper::image_path('veg.svg') }}" alt=""
                                        class="{{ session()->get('direction') == '2' ? 'ms-1' : 'me-1' }} mb-1 item-type-img">
                                @else
                                    <img src="{{ helper::image_path('nonveg.svg') }}" alt=""
                                        class="{{ session()->get('direction') == '2' ? 'ms-1' : 'me-1' }} mb-1 item-type-img">
                                @endif
                                {{ $itemdata->item_name }}
                            </h5>
                        </a>
                        @if ($itemdata->stock_management == 1)
                            @if ($itemdata->qty <= 0 && $itemdata->has_variation == 2)
                                <p class="m-0 fs-8 text-danger fw-600">{{ trans('labels.out_of_stock') }}</p>
                            @else
                                <p class="m-0 fs-8 text-success fw-600">{{ trans('labels.in_stock') }}</p>
                            @endif
                        @endif
                    </div>
                    <div class="item-card-footer-2 pt-md-1 pt-0">
                        <div class="d-flex justify-content-between align-items-center pro_price">
                            <p class="fs-6 m-0">{{ helper::currency_format($price) }}
                                @if ($original_price > $price)
                                    <span><del
                                            class="text-muted">{{ helper::currency_format($original_price) }}</del></span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
