<div class="row page-titles mx-0 mb-3">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center">
        <ol class="breadcrumb mb-0">
            @if (request()->is('admin/home'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('/admin/home') }}">{{ trans('labels.welcome_to') }}</a>
                </li>
            @endif
            @if (request()->is('admin/slider*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/slider') }}">{{ trans('labels.sliders') }}</a></li>
            @endif
            @if (request()->is('admin/category*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/category') }}">{{ trans('labels.categories') }}</a></li>
            @endif
            @if (request()->is('admin/sub-category*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/sub-category') }}">{{ trans('labels.subcategories') }}</a></li>
            @endif

            @if (request()->is('admin/banner*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ @$table_url }}">{{ @$title }}</a></li>
            @endif
            @if (request()->is('admin/shipping*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/shipping') }}">{{ trans('labels.shipping_management') }}</a></li>
            @endif
            @if (request()->is('admin/promocode*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/promocode') }}">{{ trans('labels.promocodes') }}</a></li>
            @endif
            @if (request()->is('admin/time*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/time') }}">{{ trans('labels.working_hours') }}</a></li>
            @endif
            @if (request()->is('admin/payment*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/payment') }}">{{ trans('labels.payment_methods') }}</a></li>
            @endif
            @if (request()->is('admin/orders*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/orders') }}">{{ trans('labels.orders') }}</a>
                </li>
            @endif
            @if (request()->is('admin/invoice*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ request()->url() }}">{{ trans('labels.invoice') }}</a></li>
            @endif
            @if (request()->is('admin/reviews*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/reviews') }}">{{ trans('labels.reviews') }}</a>
                </li>
            @endif
            @if (request()->is('admin/report*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/report') }}">{{ trans('labels.report') }}</a>
                </li>
            @endif
            @if (request()->is('admin/notification*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/notification') }}">{{ trans('labels.notification') }}</a></li>
            @endif
            @if (request()->is('admin/contact*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/contact') }}">{{ trans('labels.inquiries') }}</a></li>
            @endif
            @if (request()->is('admin/product_inquiry*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/product_inquiry') }}">{{ trans('labels.product_inquiry') }}</a></li>
            @endif
            @if (request()->is('admin/driver*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/driver') }}">{{ trans('labels.drivers') }}</a>
                </li>
            @endif
            @if (request()->is('admin/users*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/users') }}">{{ trans('labels.customers') }}</a>
                </li>
            @endif
            @if (request()->is('admin/aboutus*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/aboutus') }}">{{ trans('labels.about_us') }}</a></li>
            @endif
            @if (request()->is('admin/privacypolicy*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/privacypolicy') }}">{{ trans('labels.privacy_policy') }}</a></li>
            @endif
            @if (request()->is('admin/refundpolicy*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/refundpolicy') }}">{{ trans('labels.refund_policy') }}</a></li>
            @endif
            @if (request()->is('admin/termscondition*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/termscondition') }}">{{ trans('labels.terms_conditions') }}</a></li>
            @endif
            @if (request()->is('admin/share*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/share') }}">{{ trans('labels.share') }}</a>
                </li>
            @endif
            @if (request()->is('admin/blogs*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/blogs') }}">{{ trans('labels.blogs') }}</a>
                </li>
            @endif
            @if (request()->is('admin/our-team*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/our-team') }}">{{ trans('labels.our_team') }}</a></li>
            @endif
            @if (request()->is('admin/tutorial*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/tutorial') }}">{{ trans('labels.tutorial') }}</a></li>
            @endif
            @if (request()->is('admin/faq*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/faq') }}">{{ trans('labels.faq') }}</a></li>
            @endif
            @if (request()->is('admin/gallery*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/gallery') }}">{{ trans('labels.gallery') }}</a>
                </li>
            @endif
            @if (request()->is('admin/whatsapp_settings*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/whatsapp_settings') }}">{{ trans('labels.whatsapp_settings') }}</a>
                </li>
            @endif
            @if (request()->is('admin/telegram_settings*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/telegram_settings') }}">{{ trans('labels.telegram_settings') }}</a>
                </li>
            @endif
            @if (request()->is('admin/settings*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/settings') }}">{{ trans('labels.general_settings') }}</a></li>
            @endif
            @if (request()->is('admin/roles*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/roles') }}">{{ trans('labels.employee_role') }}</a></li>
            @endif
            @if (request()->is('admin/employees*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/employees') }}">{{ trans('labels.employee') }}</a></li>
            @endif
            @if (request()->is('admin/tax*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/tax') }}">{{ trans('labels.tax') }}</a></li>
            @endif
            @if (request()->is('admin/firebase*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/firebase') }}">{{ trans('labels.firebase_notification') }}</a></li>
            @endif
            @if (request()->is('admin/item*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/item') }}">{{ trans('labels.items') }}</a></li>
            @endif
            <!-- reviews -->
            @if (request()->is('admin/product_review'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        class="{{ URL::to('admin/product_review') }}">{{ trans('labels.product_reviews') }}</a></li>
            @endif
            @if (request()->is('admin/custom_status*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/custom_status') }}">{{ trans('labels.custom_status') }}</a></li>
            @endif
            @if (request()->is('admin/choose_us*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/choose_us') }}">{{ trans('labels.choose_us') }}</a></li>
            @endif
            @if (request()->is('admin/top_deals'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/top_deals') }}">{{ trans('labels.top_deal') }}</a></li>
            @endif
            @if (request()->is('admin/extras*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/extras') }}">{{ trans('labels.global_extras') }}</a></li>
            @endif
            @if (request()->is('admin/subscribers'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="{{ URL::to('admin/subscribers') }}">{{ trans('labels.subscribers') }}</a></li>
            @endif
            {{-- common-for-add-update-title --}}
            @if (substr(request()->url(), strrpos(request()->url(), '/') + 1) == 'add')
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="javascript:void(0)">{{ trans('labels.add_new') }}</a></li>
            @endif

            @if (request()->is('admin/slider-*') ||
                    request()->is('admin/category-*') ||
                    request()->is('admin/sub-category-*') ||
                    request()->is('admin/addons-*') ||
                    request()->is('admin/bannersection-*-*') ||
                    request()->is('admin/promocode-*') ||
                    request()->is('admin/driver-*') ||
                    request()->is('admin/users-*') ||
                    request()->is('admin/blogs-*') ||
                    request()->is('admin/our-team-*') ||
                    request()->is('admin/tutorial-*') ||
                    request()->is('admin/faq-*') ||
                    request()->is('admin/gallery-*') ||
                    request()->is('admin/roles/edit*') ||
                    request()->is('admin/employees/edit-*') ||
                    request()->is('admin/item-*') ||
                    request()->is('admin/tax/edit*') ||
                    request()->is('admin/extars-*') ||
                    request()->is('admin/custom_status/edit*') ||
                    request()->is('admin/choose_us/edit*') ||
                    request()->is('admin/shipping/edit*') ||
                    request()->is('admin/extras/edit*') ||
                    request()->is('admin/reviews/edit*'))
                <li class="breadcrumb-item {{ session()->get('direction') == 2 ? 'rtl' : '' }}"><a
                        href="javascript:void(0)">{{ trans('labels.update') }}</a></li>
            @endif
        </ol>
        {{-- ADD BUTTON --}}
        @if (request()->is('admin/bannersection-1') ||
                request()->is('admin/bannersection-2') ||
                request()->is('admin/bannersection-3') ||
                request()->is('admin/bannersection-4'))
            <a href="{{ @$add_url }}"
                class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access($modules, $role_id, 'add') == 1 ? '' : 'd-none') : '' }}"><i
                    class="fa-regular fa-plus mx-1"></i>{{ trans('labels.add_new') }}</a>
        @endif
        @if (request()->is('admin/slider') ||
                request()->is('admin/addons') ||
                request()->is('admin/category') ||
                request()->is('admin/sub-category') ||
                request()->is('admin/promocode') ||
                request()->is('admin/driver') ||
                request()->is('admin/blogs') ||
                request()->is('admin/our-team') ||
                request()->is('admin/tutorial') ||
                request()->is('admin/faq') ||
                request()->is('admin/gallery') ||
                request()->is('admin/roles') ||
                request()->is('admin/item') ||
                request()->is('admin/notification') ||
                request()->is('admin/zone') ||
                request()->is('admin/tax') ||
                request()->is('admin/users') ||
                request()->is('admin/extras') ||
                request()->is('admin/employees') ||
                request()->is('admin/custom_status') ||
                request()->is('admin/reviews'))
            @if (request()->is('admin/item'))
                <div class="d-flex">
                    <a href="{{ request()->url() . '/add' }}"
                        class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access(@$modules, @$role_id, 'add') == 1 ? '' : 'd-none') : '' }}">
                        <i class="fa-regular fa-plus mx-1"></i>{{ trans('labels.add_new') }}</a>
                    @if (@helper::checkaddons('product_import'))
                        <a href="{{ URL::to('/admin/exportproduct') }}"
                            class="btn btn-primary px-4 mx-2">{{ trans('labels.export') }} @if (env('Environment') == 'sendbox')
                                <small class="badge bg-danger">Addon</small>
                            @endif
                        </a>
                    @endif
                </div>
            @else
                <a href="{{ request()->url() . '/add' }}"
                    class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access($modules, $role_id, 'add') == 1 ? '' : 'd-none') : '' }}"><i
                        class="fa-regular fa-plus mx-1"></i>{{ trans('labels.add_new') }}</a>
            @endif
        @endif
    </div>
</div>
