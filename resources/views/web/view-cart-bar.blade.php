<div class="view-cart-bar-2">
    <section class="view-cart-bar d-none">
        <div class="container">
            <div class="row g-2 align-items-center">
                <div class="col-xl-6 col-lg-5 col-md-6">
                    <div class="d-flex gap-3 align-items-center">
                        <div class="product-img">
                            <img src="{{ $firstimage->image_url }}" class="rounded border">
                        </div>
                        <div>
                            <div class="d-flex gap-2 align-items-start align-items-center">
                                <img @if (@$getitemdata->item_type == 1) src="{{ helper::image_path('veg.svg') }}" @else src="{{ helper::image_path('nonveg.svg') }}" @endif
                                    alt="">
                                <span class="fs-6 line-2 fw-600">{{ @$getitemdata->item_name }}</span>
                            </div>

                            @if ($getitemdata['item_status'] != 2 && $getitemdata['is_deleted'] != 1)
                                <div class="d-flex gap-2 mt-2 align-items-center" id="detail_price_section">
                                    <p class="text-dark fs-15 fw-bold detail_item_price mb-0">
                                        {{ helper::currency_format($price) }}</p>
                                    <del class="text-muted fs-8 fw-bold {{ $original_price > $price ? '' : 'd-none' }}"
                                        id="detail_original_price">
                                        {{ helper::currency_format($original_price) }}
                                    </del>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="col-xl-6 col-lg-7 col-md-6">
                    <div class="row g-2 justify-content-end align-items-center">
                        <div class="col-xl-2 col-lg-2 col-12">
                            <div class="btn w-100 px-2 item-quantity view-cart-bar-qty rounded-3">
                                <button class="btn btn-sm item-quantity-minus mb-0 detail_item_quantity" id="minus"
                                    data-type="minus" data-item_id="{{ @$getitemdata->id }}"
                                    onclick="detailchangeqty($(this).attr('data-item_id'),'minus')" value="minus value">
                                    <i class="fa-solid fa-minus fs-10"></i>
                                </button>
                                <input class="item-quantity-input mb-0 detail_item_qty" name="number" value="1"
                                    readonly="">
                                <button class="btn btn-sm item-quantity-plus mb-0 detail_item_quantity" id="plus"
                                    data-item_id="{{ @$getitemdata->id }}"
                                    onclick="detailchangeqty($(this).attr('data-item_id'),'plus')" data-type="plus"
                                    value="plus value">
                                    <i class="fa-solid fa-plus fs-10"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-5 col-12">
                            <button
                                class="btn btn-outline-primary btn-lg w-100 m-0 fs-15 d-flex gap-3 justify-content-center align-items-center add_to_cart {{ $getitemdata['item_status'] != 2 && $getitemdata['is_deleted'] != 1 ? '' : 'disabled' }}"
                                id="addcart" onclick="detailaddtocart('{{ URL::to('addtocart') }}',0)">
                                {{ trans('labels.add_to_cart') }}
                                <div class="loader d-none add_to_cart_loader"></div>
                            </button>
                        </div>
                        <div class="col-xl-4 col-lg-4 col-md-5 col-12">
                            <button
                                class="btn btn-primary btn-lg w-100 m-0 fs-15 d-flex gap-3 justify-content-center align-items-center buy_now"
                                id="buynow" onclick="detailaddtocart('{{ URL::to('addtocart') }}',1)">
                                {{ trans('labels.buy_now') }}
                                <div class="loader d-none buy_now_loader"></div>
                            </button>
                        </div>
                        <div class="col-auto">
                            <button class="border rounded m-0 close-btn-view" id="close-btn-view">
                                <i class="fa-regular fa-xmark fs-4"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
