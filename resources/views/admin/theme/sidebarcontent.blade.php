@php
    if (Auth::user()->type == 4) {
        $role_id = Auth::user()->role_id;
    } else {
        $role_id = '';
    }
@endphp
<ul class="navbar-nav">
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_dashboard') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/home*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/home') }}" aria-expanded="false">
            <i class="fa-solid fa-house-user"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.dashboard') }}</span>
        </a>
    </li>
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_addons_manager') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/systemaddons*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/systemaddons') }}" aria-expanded="false">
            <i class="fa fa-puzzle-piece"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.addons_manager') }}</span>
            <!--<span class="rainbowText float-right mr-1 mt-1">{{ trans('labels.premium') }}</span>-->
        </a>
    </li>
    @if (@helper::checkaddons('pos'))
        <li
            class="nav-item mt-3 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_pos') == 1 ? 'd-block' : 'd-none') : '' }}">
            <h6 class="text-muted mb-2 fs-7 text-uppercase">{{ trans('labels.pos_system') }}</h6>
        </li>

        <li
            class="nav-item mb-2 fs-7 dropdown multimenu {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_pos') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link collapsed rounded d-flex align-items-center justify-content-between dropdown-toggle mb-1"
                href="#pos" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="pos">
                <span class="d-flex"><i class="fa-solid fa-bag-shopping"></i>
                    <span class="multimenu-title">{{ trans('labels.pos') }}
                        @if (env('Environment') == 'sendbox')
                            <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                        @endif
                    </span>
            </a>
            <ul class="collapse" id="pos">
                <li class="nav-item ps-4 mb-1">
                    <a class="nav-link rounded {{ request()->is('admin/pos/items*') ? 'active' : '' }}"
                        aria-current="page" href="{{ URL::to('/admin/pos/items') }}">
                        <span class="d-flex align-items-center multimenu-menu-indicator">
                            <i class="fa-solid fa-circle-small"></i>{{ trans('labels.items') }}</span>
                    </a>
                </li>
                <li class="nav-item ps-4 mb-1">
                    <a class="nav-link rounded {{ request()->is('admin/pos/orders*') ? 'active' : '' }}"
                        aria-current="page" href="{{ URL::to('/admin/pos/orders') }}">
                        <span class="d-flex align-items-center multimenu-menu-indicator">
                            <i class="fa-solid fa-circle-small"></i>{{ trans('labels.orders') }}</span>
                    </a>
                </li>
            </ul>
        </li>
    @endif
    @if (@helper::checkaddons('otp'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_otp_configuration') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex {{ request()->is('admin/otp-configuration*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/otp-configuration') }}" aria-expanded="false">
                <i class="fa-solid fa-key-skeleton"></i>
                <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.otp_configuration') }}
                    @if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif

    <li
        class="nav-item mt-3 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_orders') == 1 || helper::check_menu($role_id, 'role_report') == 1 ? 'd-block' : 'd-none') : '' }}">
        <h6 class="text-muted mb-2 fs-7 text-uppercase">{{ trans('labels.orders_management') }}</h6>
    </li>
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_orders') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/orders*') || request()->is('admin/invoice*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/orders') }}" aria-expanded="false">
            <i class="fa-solid fa-cart-shopping"></i><span
                class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.orders') }}</span>
        </a>
    </li>
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_report') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/report*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/report') }}" aria-expanded="false">
            <i class="fa-solid fa-chart-mixed"></i><span
                class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.report') }}</span>
        </a>
    </li>


    <li
        class="nav-item mt-3 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_categories') == 1 || helper::check_menu($role_id, 'role_subcategories') == 1 || helper::check_menu($role_id, 'role_tax') == 1 || helper::check_menu($role_id, 'role_global_extras') == 1 || helper::check_menu($role_id, 'role_items') == 1 || helper::check_menu($role_id, 'role_product_reviews') == 1 || helper::check_menu($role_id, 'role_import_products') == 1 ? 'd-block' : 'd-none') : '' }}">
        <h6 class="text-muted mb-2 fs-7 text-uppercase">{{ trans('labels.product_management') }}</h6>
    </li>
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_categories') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/category*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/category') }}" aria-expanded="false">
            <i class="fa-solid fa-store"></i><span
                class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.categories') }}</span>
        </a>
    </li>
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_subcategories') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/sub-category*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/sub-category') }}" aria-expanded="false">
            <i class="fa-solid fa-table"></i><span
                class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.subcategories') }}</span>
        </a>
    </li>


    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_tax') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/tax*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/tax') }}" aria-expanded="false">
            <i class="fa-solid fa-cash-register"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.tax') }}</span>
        </a>
    </li>
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_global_extras') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/extras*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/extras') }}" aria-expanded="false">
            <i class="fa-solid fa-globe"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.global_extras') }}</span>
        </a>
    </li>

    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_items') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/item*') && !request()->is('admin/item/import*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/item') }}" aria-expanded="false">
            <i class="fa-solid fa-list-timeline"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.items') }}</span>
        </a>
    </li>
    @if (@helper::checkaddons('product_review'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_product_reviews') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex {{ request()->is('admin/product_review*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/product_review') }}" aria-expanded="false">
                <i class="fa-regular fa-star"></i>
                <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.product_reviews') }}
                    @if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif
    @if (@helper::checkaddons('product_import'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_import_products') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex {{ request()->is('admin/item/import*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/item/import') }}" aria-expanded="false">
                <i class="fa-solid fa-right-to-bracket"></i>
                <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.product_upload') }}
                    @if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif

    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_shipping_management') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/shipping*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/shipping') }}" aria-expanded="false">
            <i class="fa-solid fa-truck-fast"></i>
            <span
                class="nav-text d-flex justify-content-between w-100">{{ trans('labels.shipping_management') }}</span>
        </a>
    </li>


    @if (@helper::checkaddons('shopify'))
        <li
            class="nav-item mb-2 fs-7 dropdown multimenu {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_shopify') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link collapsed rounded d-flex align-items-center justify-content-between dropdown-toggle mb-1"
                href="#shopify-menu" data-bs-toggle="collapse" role="button" aria-expanded="false"
                aria-controls="shopify-menu">
                <span class="d-flex"><i class="fa-brands fa-shopify"></i>
                    <span class="multimenu-title">{{ trans('labels.shopify') }}
                        @if (env('Environment') == 'sendbox')
                            <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                        @endif
                    </span>
                </span>
            </a>
            <ul class="collapse" id="shopify-menu">
                <li class="nav-item ps-4 mb-1">
                    <a class="nav-link rounded {{ request()->is('admin/shopify-category*') ? 'active' : '' }}"
                        aria-current="page" href="{{ URL::to('/admin/shopify-category') }}">
                        <span class="d-flex align-items-center multimenu-menu-indicator">
                            <i class="fa-solid fa-circle-small"></i>{{ trans('labels.shopify_category') }}</span>
                    </a>
                </li>
                <li class="nav-item ps-4 mb-1">
                    <a class="nav-link rounded {{ request()->is('admin/shopify-products*') ? 'active' : '' }}"
                        aria-current="page" href="{{ URL::to('/admin/shopify-products') }}">
                        <span class="d-flex align-items-center multimenu-menu-indicator">
                            <i class="fa-solid fa-circle-small"></i>{{ trans('labels.shopify_products') }}</span>
                    </a>
                </li>
            </ul>
        </li>
    @endif
    <li
        class="nav-item mt-3 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_sliders') == 1 || helper::check_menu($role_id, 'role_banner') == 1 || helper::check_menu($role_id, 'role_promocode') == 1 || helper::check_menu($role_id, 'role_firebase') == 1 || helper::check_menu($role_id, 'role_top_deals') == 1 ? 'd-block' : 'd-none') : '' }}">
        <h6 class="text-muted mb-2 fs-7 text-uppercase">{{ trans('labels.promotions') }}</h6>
    </li>


    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_sliders') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/slider*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/slider') }}" aria-expanded="false">
            <i class="fa-solid fa-images"></i><span
                class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.sliders') }}</span>
        </a>
    </li>
    <li
        class="nav-item mb-2 fs-7 dropdown multimenu {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_banner') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link collapsed rounded d-flex align-items-center justify-content-between dropdown-toggle mb-1"
            href="#banners" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="banners">
            <span class="d-flex"><i class="fa-solid fa-image"></i><span
                    class="multimenu-title">{{ trans('labels.banners') }}</span></span>
        </a>
        <ul class="collapse" id="banners">
            <li class="nav-item ps-4 mb-1">
                <a class="nav-link rounded {{ request()->is('admin/bannersection-1*') ? 'active' : '' }}"
                    aria-current="page" href="{{ URL::to('/admin/bannersection-1') }}">
                    <span class="d-flex align-items-center multimenu-menu-indicator"><i
                            class="fa-solid fa-circle-small"></i>{{ trans('labels.section-1') }}</span>
                </a>
            </li>
            <li class="nav-item ps-4 mb-1">
                <a class="nav-link rounded {{ request()->is('admin/bannersection-2*') ? 'active' : '' }}"
                    aria-current="page" href="{{ URL::to('/admin/bannersection-2') }}">
                    <span class="d-flex align-items-center multimenu-menu-indicator"><i
                            class="fa-solid fa-circle-small"></i>{{ trans('labels.section-2') }}</span>
                </a>
            </li>
            <li class="nav-item ps-4 mb-1">
                <a class="nav-link rounded {{ request()->is('admin/bannersection-3*') ? 'active' : '' }}"
                    aria-current="page" href="{{ URL::to('/admin/bannersection-3') }}">
                    <span class="d-flex align-items-center multimenu-menu-indicator"><i
                            class="fa-solid fa-circle-small"></i>{{ trans('labels.section-3') }}</span>
                </a>
            </li>
            <li class="nav-item ps-4 mb-1">
                <a class="nav-link rounded {{ request()->is('admin/bannersection-4*') ? 'active' : '' }}"
                    aria-current="page" href="{{ URL::to('/admin/bannersection-4') }}">
                    <span class="d-flex align-items-center multimenu-menu-indicator"><i
                            class="fa-solid fa-circle-small"></i>{{ trans('labels.section-4') }}</span>
                </a>
            </li>
        </ul>
    </li>
    @if (@helper::checkaddons('coupon'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_promocode') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex {{ request()->is('admin/promocode*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/promocode') }}" aria-expanded="false">
                <i class="fa-solid fa-tags"></i>
                <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.promocodes') }}</span>
            </a>
        </li>
    @endif

    @if (@helper::checkaddons('firebase_notification'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_firebase') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex {{ request()->is('admin/firebase*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/firebase') }}" aria-expanded="false">
                <i class="fa-sharp fa-solid fa-bell"></i>
                <span
                    class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.firebase_notification') }}
                    @if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif

    @if (@helper::checkaddons('top_deals'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_top_deals') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex {{ request()->is('admin/top_deals') ? 'active' : '' }}"
                href="{{ URL::to('/admin/top_deals') }}" aria-expanded="false">
                <i class="fa-solid fa-badge-percent"></i>
                <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.top_deal') }}
                    @if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif

    <li
        class="nav-item mt-3 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_working_hours') == 1 || helper::check_menu($role_id, 'role_custom_status') == 1 || helper::check_menu($role_id, 'role_payment_methods') == 1 || helper::check_menu($role_id, 'role_testimonials') == 1 || helper::check_menu($role_id, 'role_inquiries') == 1 || helper::check_menu($role_id, 'role_choose_us') == 1 ? 'd-block' : 'd-none') : '' }}">
        <h6 class="text-muted mb-2 fs-7 text-uppercase">{{ trans('labels.restaurant_management') }}</h6>
    </li>


    <!--<li-->
    <!--    class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_working_hours') == 1 ? 'd-block' : 'd-none') : '' }}">-->
    <!--    <a class="nav-link rounded d-flex {{ request()->is('admin/time*') ? 'active' : '' }}"-->
    <!--        href="{{ URL::to('/admin/time') }}" aria-expanded="false">-->
    <!--        <i class="fa-solid fa-business-time"></i>-->
    <!--        <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.working_hours') }}</span>-->
    <!--    </a>-->
    <!--</li>-->
    @if (@helper::checkaddons('custom_status'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_custom_status') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex {{ request()->is('admin/custom_status*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/custom_status') }}" aria-expanded="false">
                <i class="fa-solid fa-tags"></i>
                <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.custom_status') }}
                    @if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_payment_methods') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/payment*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/payment') }}" aria-expanded="false">
            <i class="fa-solid fa-money-check-dollar-pen"></i><span
                class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.payment_methods') }}</span>
        </a>
    </li>
    @if (@helper::checkaddons('store_review'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_testimonials') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex {{ request()->is('admin/reviews*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/reviews') }}" aria-expanded="false">
                <i class="fa-solid fa-star"></i>
                <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.reviews') }}
                    @if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_inquiries') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/contact*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/contact') }}" aria-expanded="false">
            <i class="fa-solid fa-solid fa-address-book"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.inquiries') }}</span>
        </a>
    </li>
    @if (@helper::checkaddons('product_inquiry'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_product_inquiry') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex {{ request()->is('admin/product_inquiry*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/product_inquiry') }}" aria-expanded="false">
                <i class="fa-solid fa-solid fa-address-book"></i>
                <span class="nav-text d-flex justify-content-between w-100">{{ trans('labels.product_inquiry') }}
                    @if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_choose_us') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/choose_us*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/choose_us') }}" aria-expanded="false">
            <i class="fa-solid fa-messages"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.choose_us') }}</span>
        </a>
    </li>

    <li
        class="nav-item mt-3 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_customers') == 1 || helper::check_menu($role_id, 'role_drivers') == 1 ? 'd-block' : 'd-none') : '' }}">
        <h6 class="text-muted mb-2 fs-7 text-uppercase">{{ trans('labels.user_management') }}</h6>
    </li>

    @if (@helper::checkaddons('customer_login'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_customers') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex {{ request()->is('admin/users*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/users') }}" aria-expanded="false">
                <i class="fa-solid fa-circle-user fs-6"></i>
                <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.customers') }}
                    @if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif
    <!--<li-->
    <!--    class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_drivers') == 1 ? 'd-block' : 'd-none') : '' }}">-->
    <!--    <a class="nav-link rounded d-flex {{ request()->is('admin/driver*') ? 'active' : '' }}"-->
    <!--        href="{{ URL::to('/admin/driver') }}" aria-expanded="false">-->
    <!--        <i class="fa-solid fa-motorcycle"></i><span-->
    <!--            class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.drivers') }}</span>-->
    <!--    </a>-->
    <!--</li>-->
    @if (@helper::checkaddons('employee'))
        <!--<li-->
        <!--    class="nav-item mt-3 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_roles') == 1 || helper::check_menu($role_id, 'role_employee') == 1 ? 'd-block' : 'd-none') : '' }}">-->
        <!--    <h6 class="text-muted mb-2 fs-7 text-uppercase">{{ trans('labels.employee_management') }}</h6>-->
        <!--</li>-->

        <!--<li-->
        <!--    class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_roles') == 1 ? 'd-block' : 'd-none') : '' }}">-->
        <!--    <a class="nav-link rounded d-flex {{ request()->is('admin/roles*') ? 'active' : '' }}"-->
        <!--        href="{{ URL::to('/admin/roles') }}" aria-expanded="false">-->
        <!--        <i class="fa-solid fa-user-secret"></i>-->
        <!--        <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.employee_role') }}-->
        <!--            @if (env('Environment') == 'sendbox')-->
        <!--                <small class="badge bg-danger">{{ trans('labels.addon') }}</small>-->
        <!--            @endif-->
        <!--        </span>-->
        <!--    </a>-->
        <!--</li>-->
        <!--<li-->
        <!--    class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_employees') == 1 ? 'd-block' : 'd-none') : '' }}">-->
        <!--    <a class="nav-link rounded d-flex {{ request()->is('admin/employees*') ? 'active' : '' }}"-->
        <!--        href="{{ URL::to('/admin/employees') }}" aria-expanded="false">-->
        <!--        <i class="fa fa-users"></i><span-->
        <!--            class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.employee') }}@if (env('Environment') == 'sendbox')-->
        <!--                <small class="badge bg-danger">{{ trans('labels.addon') }}</small>-->
        <!--            @endif-->
        <!--        </span>-->
        <!--    </a>-->
        <!--</li>-->
    @endif


    <li
        class="nav-item mt-3 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_cms_pages') == 1 || helper::check_menu($role_id, 'role_settings') == 1 || helper::check_menu($role_id, 'role_whatsapp_settings') == 1 || helper::check_menu($role_id, 'role_language_settings') == 1 || helper::check_menu($role_id, 'role_addons_manager') == 1 || helper::check_menu($role_id, 'role_clear_cache') == 1 ? 'd-block' : 'd-none') : '' }}">
        <h6 class="text-muted mb-2 fs-7 text-uppercase">{{ trans('labels.website_settings') }}</h6>
    </li>


    <li
        class="nav-item mb-2 fs-7 dropdown multimenu {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_cms_pages') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link collapsed rounded d-flex align-items-center justify-content-between dropdown-toggle mb-1"
            href="#pages" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="pages">
            <span class="d-flex"><i class="fa-solid fa-list-tree"></i><span
                    class="multimenu-title">{{ trans('labels.pages') }}</span></span>
        </a>
        <ul class="collapse" id="pages">
            <li class="nav-item ps-4 mb-1">
                <a class="nav-link rounded {{ request()->is('admin/aboutus*') ? 'active' : '' }}"
                    aria-current="page" href="{{ URL::to('/admin/aboutus') }}">
                    <span class="d-flex align-items-center multimenu-menu-indicator"><i
                            class="fa-solid fa-circle-small"></i>{{ trans('labels.about_us') }}</span>
                </a>
            </li>
            <li class="nav-item ps-4 mb-1">
                <a class="nav-link rounded {{ request()->is('admin/privacypolicy*') ? 'active' : '' }}"
                    aria-current="page" href="{{ URL::to('/admin/privacypolicy') }}">
                    <span class="d-flex align-items-center multimenu-menu-indicator"><i
                            class="fa-solid fa-circle-small"></i>{{ trans('labels.privacy_policy') }}</span>
                </a>
            </li>
            <li class="nav-item ps-4 mb-1">
                <a class="nav-link rounded {{ request()->is('admin/refundpolicy*') ? 'active' : '' }}"
                    aria-current="page" href="{{ URL::to('/admin/refundpolicy') }}">
                    <span class="d-flex align-items-center multimenu-menu-indicator"><i
                            class="fa-solid fa-circle-small"></i>{{ trans('labels.refund_policy') }}</span>
                </a>
            </li>
            <li class="nav-item ps-4 mb-1">
                <a class="nav-link rounded {{ request()->is('admin/termscondition*') ? 'active' : '' }}"
                    aria-current="page" href="{{ URL::to('/admin/termscondition') }}">
                    <span class="d-flex align-items-center multimenu-menu-indicator"><i
                            class="fa-solid fa-circle-small"></i>{{ trans('labels.terms_conditions') }}</span>
                </a>
            </li>
        </ul>
    </li>
    @if (@helper::checkaddons('blog'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_blogs') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex {{ request()->is('admin/blogs*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/blogs') }}" aria-expanded="false">
                <i class="fa-solid fa-blog"></i>
                <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.blogs') }}@if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_our_team') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/our-team*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/our-team') }}" aria-expanded="false">
            <i class="fa-solid fa-user"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.our_team') }}</span>
        </a>
    </li>
    {{-- <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_tutorial') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/tutorial*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/tutorial') }}" aria-expanded="false">
            <i class="fa-regular fa-tv-retro"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.tutorial') }}</span>
        </a>
    </li> --}}
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_faq') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/faq*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/faq') }}" aria-expanded="false">
            <i class="fa-solid fa-question"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.faq') }}</span>
        </a>
    </li>
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_gallery') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/gallery*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/gallery') }}" aria-expanded="false">
            <i class="fa-brands fa-envira"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.gallery') }}</span>
        </a>
    </li>
    <li
        class="nav-item mt-3 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_cms_pages') == 1 || helper::check_menu($role_id, 'role_settings') == 1 || helper::check_menu($role_id, 'role_whatsapp_settings') == 1 || helper::check_menu($role_id, 'role_language_settings') == 1 || helper::check_menu($role_id, 'role_addons_manager') == 1 || helper::check_menu($role_id, 'role_clear_cache') == 1 ? 'd-block' : 'd-none') : '' }}">
        <h6 class="text-muted mb-2 fs-7 text-uppercase">{{ trans('labels.other') }}</h6>
    </li>
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_email_subscriber') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/subscribers*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/subscribers') }}" aria-expanded="false">
            <i class="fa-solid fa-envelope"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.subscribers') }}</span>
        </a>
    </li>
    @if (@helper::checkaddons('whatsapp_message'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_whatsapp_settings') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex align-items-center {{ request()->is('admin/whatsapp_settings*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/whatsapp_settings') }}" aria-expanded="false">
                <i class="fa-brands fa-whatsapp fs-5"></i>
                <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.whatsapp_settings') }}
                    @if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif
    
    @if (@helper::checkaddons('telegram_message'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_telegram_settings') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex align-items-center {{ request()->is('admin/telegram_settings*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/telegram_settings') }}" aria-expanded="false">
                <i class="fa-brands fa-telegram fs-5"></i>
                <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.telegram_settings') }}
                    @if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif
    <!--<li-->
    <!--    class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_share') == 1 ? 'd-block' : 'd-none') : '' }}">-->
    <!--    <a class="nav-link rounded d-flex {{ request()->is('admin/share*') ? 'active' : '' }}"-->
    <!--        href="{{ URL::to('/admin/share') }}" aria-expanded="false">-->
    <!--        <i class="fa-solid fa-share-from-square"></i>-->
    <!--        <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.share') }}</span>-->
    <!--    </a>-->
    <!--</li>-->
    @if (@helper::checkaddons('language'))
        <li
            class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_language_settings') == 1 ? 'd-block' : 'd-none') : '' }}">
            <a class="nav-link rounded d-flex {{ request()->is('admin/language-settings*') ? 'active' : '' }}"
                href="{{ URL::to('/admin/language-settings') }}" aria-expanded="false">
                <i class="fa-solid fa-language"></i>
                <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.language') }}
                    @if (env('Environment') == 'sendbox')
                        <small class="badge bg-danger">{{ trans('labels.addon') }}</small>
                    @endif
                </span>
            </a>
        </li>
    @endif
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_settings') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/settings*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/settings') }}" aria-expanded="false">
            <i class="fa-solid fa-gears"></i>
            <span
                class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.general_settings') }}</span>
        </a>
    </li>
    <li
        class="nav-item mb-2 fs-7 {{ Auth::user()->type == 4 ? (helper::check_menu($role_id, 'role_clear_cache') == 1 ? 'd-block' : 'd-none') : '' }}">
        <a class="nav-link rounded d-flex {{ request()->is('admin/clear-cache*') ? 'active' : '' }}"
            href="{{ URL::to('/admin/clear-cache') }}" aria-expanded="false">
            <i class="fa fa-refresh"></i>
            <span class="nav-text d-flex justify-content-between w-100 ">{{ trans('labels.clear_cache') }}</span>
        </a>
    </li>
</ul>
