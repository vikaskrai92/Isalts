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
    <div class="card rounded-4 pro-item card-hover overflow-hidden h-100">
        @if ($original_price > $price)
            <div class="p-2 item-offer {{ session()->get('direction') == '2' ? 'rtl' : '' }}">
                <div class="badge">
                    <p class="m-0">{{ $off }}% OFF</p>
                </div>
            </div>
        @endif
        <div class="card-image card-one position-relative">
            <a href="{{ URL::to('item-' . $itemdata->slug) }}">
                <img src="{{ helper::image_path($itemdata['item_images'][0]->image_name) }}"
                    class="card-img-top img1 border-0 rounded-0 rounded-top" alt="dishes">
                @if (count($itemdata['item_images']) > 1)
                    <img src="{{ helper::image_path($itemdata['item_images'][1]->image_name) }}"
                        class="card-img-top img2 border-0 rounded-0 rounded-top" alt="dishes">
                @else
                    <img src="{{ helper::image_path($itemdata['item_images'][0]->image_name) }}"
                        class="card-img-top img2 border-0 rounded-0 rounded-top" alt="dishes">
                @endif
            </a>
            <ul
                class="option-wrap p-0 d-flex flex-column gap-sm-2 gap-2 {{ session()->get('direction') == '2' ? 'rtl' : '' }}">
                @if (Auth::user() && Auth::user()->type == 2)
                    <li class="option-round m-0" data-bs-toggle="tooltip" data-bs-title="Wishlist"
                        data-bs-placement="left">
                        @if ($itemdata->is_favorite == 1)
                            <a class="heart-icon btn btn-wishlist p-1 fs-7" href="javascript:void(0)"
                                onclick="managefavorite('{{ $itemdata->id }}',0,'{{ URL::to('/managefavorite') }}','{{ request()->url() }}')"
                                title="{{ trans('labels.remove_wishlist') }}">
                                <i class="fa-solid fa-heart"></i>
                            </a>
                        @else
                            <a class="heart-icon btn btn-wishlist p-1 fs-7" href="javascript:void(0)"
                                onclick="managefavorite('{{ $itemdata->id }}',1,'{{ URL::to('/managefavorite') }}','{{ request()->url() }}')"
                                title="{{ trans('labels.add_wishlist') }}">
                                <i class="fa-regular fa-heart"></i>
                            </a>
                        @endif
                    </li>
                @endif
                <li class="option-round m-0" data-bs-toggle="tooltip" data-bs-placement="left" data-bs-title="View">
                    <a href="{{ URL::to('item-' . $itemdata->slug) }}" class="wishlist-btn fs-7">
                        <i class="fa-regular fa-eye"></i>
                    </a>
                </li>
                @if (@helper::appdata()->online_order == 1)
                    <li class="option-round m-0" data-bs-toggle="tooltip" data-bs-placement="left"
                        data-bs-title="Add To Cart">

                        <a class="addtocart-btn  wishlist-btn fs-7"
                            onclick="showitem('{{ $itemdata->slug }}','{{ URL::to('/show-item') }}')">
                            <i class="fa-solid fa-basket-shopping"></i>
                        </a>
                    </li>
                @endif
            </ul>
        </div>
        <div class="card-body pb-0">
            <div class="pb-1 cat-span d-flex justify-content-between">
                <span class="text-muted">{{ @$itemdata['category_info']->category_name }}</span>
                @if (helper::appdata()->review_approved_status == 1)
                    <div class="d-flex align-items-center gap-1 pro_item_rating">
                        <i class="fa-solid fa-star text-warning"></i>
                        <a href="{{ URL::to('/item-' . $itemdata->slug . '#review-tab') }}"
                            class="cursor-pointer text-dark">
                            <p class="m-0 fs-8 fw-600">
                                {{ number_format(helper::getavgreviews($itemdata->id)->ratings_average, 1) }}</p>
                        </a>
                    </div>
                @endif
            </div>
            <h5 class="item-card-title fs-7 fw-600">
                @if ($itemdata->item_type == 1)
                    <img src="{{ helper::image_path('veg.svg') }}" alt=""
                        class="{{ session()->get('direction') == '2' ? 'ms-1' : 'me-1' }} mb-1 item-type-img">
                @else
                    <img src="{{ helper::image_path('nonveg.svg') }}"
                        class="{{ session()->get('direction') == '2' ? 'ms-1' : 'me-1' }} mb-1 item-type-img"
                        alt="">
                @endif
                {{ $itemdata->item_name }}
            </h5>
            @if ($itemdata->stock_management == 1)
                @if ($itemdata->qty <= 0 && $itemdata->has_variation == 2)
                    <p class="m-0 fs-8 text-danger fw-600">{{ trans('labels.out_of_stock') }}</p>
                @else
                    <p class="m-0 fs-8 text-success fw-600">{{ trans('labels.in_stock') }}</p>
                @endif
            @endif
        </div>
        <div class="card-footer p-3 border-0 bg-transparent pt-0">
            <div class="d-flex mt-2 justify-content-between align-items-center pro_price">
                <p class="m-0">{{ helper::currency_format($price) }}
                    @if ($original_price > $price)
                        <span> <del class="text-muted">{{ helper::currency_format($original_price) }}</del></span>
                    @endif
                </p>
            </div>
        </div>
    </div>
</div>
