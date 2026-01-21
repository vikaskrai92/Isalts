@extends('admin.theme.default')
@section('content')
    @include('admin.breadcrumb')
    <div class="container-fluid roles-input">
        <div class="row g-2 justify-content-center">
            <div class="col-lg-12">
                <div class=" card border-0 box-shadow">
                    <div class="card-body">
                        <div class="form-validation roles-form">
                            <form action="{{ URL::to('admin/roles/update-' . $data->id) }}" method="post">
                                @csrf
                                {{-- <div class="row g-2"> --}}
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="col-form-label" for="">{{ trans('labels.role') }} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" name="name"
                                            placeholder="{{ trans('labels.role') }}" value="{{ $data->role }}">
                                        @error('name')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <label class="col-form-label" for="">{{ trans('labels.system_modules') }} <span
                                        class="text-danger">*</span> </label>
                                <div class="row bg-secondary-subtle py-3">
                                    <div class="col-sm-4 col-6 cursor-pointer d-block">
                                        <input class="form-check-input" type="checkbox" value="" name="checkall"
                                            id="checkall">
                                        <label class="form-check-label fw-bolder" for="checkall">
                                            {{ trans('labels.modules') }}
                                        </label>
                                    </div>
                                    <div class="col-sm-8 col-6 d-block">
                                        <label class="form-check-label fw-bolder">
                                            {{ trans('labels.permissions') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="row g-2 mt-2">
                                    <div class="col-sm-4 col-6" id="checkboxes">
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value="" name="dashboard"
                                                id="role_dashboard">
                                            <label class="cursor-pointer" for="role_dashboard">
                                                {{ trans('labels.dashboard') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Language Settings" id="role_addons_manager">
                                            <label class="cursor-pointer" for="role_addons_manager">
                                                {{ trans('labels.addons_manager') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('pos'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="POS (Point Of Sale)" id="role_pos">
                                                <label class="cursor-pointer" for="role_pos">
                                                    {{ trans('labels.pos') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value="" name="orders"
                                                id="role_orders">
                                            <label class="cursor-pointer" for="role_orders">
                                                {{ trans('labels.orders') }}
                                            </label>
                                        </div>

                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value="" name="report"
                                                id="role_report">
                                            <label class="cursor-pointer" for="role_report">
                                                {{ trans('labels.report') }}
                                            </label>
                                        </div>


                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value="" name="Categories"
                                                id="role_categories">
                                            <label class="cursor-pointer" for="role_categories">
                                                {{ trans('labels.categories') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Sub categories" id="role_subcategories">
                                            <label class="cursor-pointer" for="role_subcategories">
                                                {{ trans('labels.subcategories') }}
                                            </label>
                                        </div>

                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value="" name="Tax"
                                                id="role_tax">
                                            <label class="cursor-pointer" for="role_tax">
                                                {{ trans('labels.tax') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Global Extras" id="role_global_extras">
                                            <label class="cursor-pointer" for="role_global_extras">
                                                {{ trans('labels.global_extras') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Items" id="role_items">
                                            <label class="cursor-pointer" for="role_items">
                                                {{ trans('labels.items') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Product Reviews" id="role_product_reviews">
                                            <label class="cursor-pointer" for="role_product_reviews">
                                                {{ trans('labels.product_reviews') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="import_products" id="role_import_products">
                                            <label class="cursor-pointer" for="role_import_products">
                                                {{ trans('labels.product_upload') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="shipping_management" id="role_shipping_management">
                                            <label class="cursor-pointer" for="role_shipping_management">
                                                {{ trans('labels.shipping_management') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Shopify" id="role_shopify">
                                            <label class="cursor-pointer" for="role_shopify">
                                                {{ trans('labels.shopify') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Sliders" id="role_sliders">
                                            <label class="cursor-pointer" for="role_sliders">
                                                {{ trans('labels.sliders') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Banner" id="role_banner">
                                            <label class="cursor-pointer" for="role_banner">
                                                {{ trans('labels.banner') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('coupon'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Coupons" id="role_promocode">
                                                <label class="cursor-pointer" for="role_promocode">
                                                    {{ trans('labels.promocode') }}
                                                </label>
                                            </div>
                                        @endif

                                        @if (@helper::checkaddons('firebase_notification'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Firebase Notification" id="role_firebase">
                                                <label class="cursor-pointer" for="role_firebase">
                                                    {{ trans('labels.firebase_notification') }}
                                                </label>
                                            </div>
                                        @endif

                                        @if (@helper::checkaddons('top_deals'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Top Deals" id="role_top_deals">
                                                <label class="cursor-pointer" for="role_top_deals">
                                                    {{ trans('labels.top_deals') }}
                                                </label>
                                            </div>
                                        @endif

                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Working Hours" id="role_working_hours">
                                            <label class="cursor-pointer" for="role_working_hours">
                                                {{ trans('labels.working_hours') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('custom_status'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Custom Status" id="role_custom_status">
                                                <label class="cursor-pointer" for="role_custom_status">
                                                    {{ trans('labels.custom_status') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Payment Methods" id="role_payment_methods">
                                            <label class="cursor-pointer" for="role_payment_methods">
                                                {{ trans('labels.payment_methods') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Testimonials" id="role_testimonials">
                                            <label class="cursor-pointer" for="role_testimonials">
                                                {{ trans('labels.reviews') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Inquiries" id="role_inquiries">
                                            <label class="cursor-pointer" for="role_inquiries">
                                                {{ trans('labels.inquiries') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('product_inquiry'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Product_inquiry" id="role_product_inquiry">
                                                <label class="cursor-pointer" for="role_product_inquiry">
                                                    {{ trans('labels.product_inquiry') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Why Choose Us" id="role_choose_us">
                                            <label class="cursor-pointer" for="role_choose_us">
                                                {{ trans('labels.choose_us') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('customer_login'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Customers" id="role_customers">
                                                <label class="cursor-pointer" for="role_customers">
                                                    {{ trans('labels.customers') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Drivers" id="role_drivers">
                                            <label class="cursor-pointer" for="role_drivers">
                                                {{ trans('labels.drivers') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('employee'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Roles" id="role_roles">
                                                <label class="cursor-pointer" for="role_roles">
                                                    {{ trans('labels.employee_role') }}
                                                </label>
                                            </div>

                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Employees" id="role_employees">
                                                <label class="cursor-pointer" for="role_employees">
                                                    {{ trans('labels.employee') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Cms Pages" id="role_cms_pages">
                                            <label class="cursor-pointer" for="role_cms_pages">
                                                {{ trans('labels.cms_pages') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('blog'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Blogs" id="role_blogs">
                                                <label class="cursor-pointer" for="role_blogs">
                                                    {{ trans('labels.blogs') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Our team" id="role_our_team">
                                            <label class="cursor-pointer" for="role_our_team">
                                                {{ trans('labels.our_team') }}
                                            </label>
                                        </div>
                                        {{-- <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Tutorial" id="role_tutorial">
                                            <label class="cursor-pointer" for="role_tutorial">
                                                {{ trans('labels.tutorial') }}
                                            </label>
                                        </div> --}}
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Faqs" id="role_faq">
                                            <label class="cursor-pointer" for="role_faq">
                                                {{ trans('labels.faq') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Gallery" id="role_gallery">
                                            <label class="cursor-pointer" for="role_gallery">
                                                {{ trans('labels.gallery') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Email Subscriber" id="role_email_subscriber">
                                            <label class="cursor-pointer" for="role_email_subscriber">
                                                {{ trans('labels.subscribers') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('whatsapp_message'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Whatsapp Settings" id="role_whatsapp_settings">
                                                <label class="cursor-pointer" for="role_whatsapp_settings">
                                                    {{ trans('labels.whatsapp_settings') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Share" id="role_share">
                                            <label class="cursor-pointer" for="role_share">
                                                {{ trans('labels.share') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Language Settings" id="role_language_settings">
                                            <label class="cursor-pointer" for="role_language_settings">
                                                {{ trans('labels.language') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Settings" id="role_settings">
                                            <label class="cursor-pointer" for="role_settings">
                                                {{ trans('labels.general_settings') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Language Settings" id="role_clear_cache">
                                            <label class="cursor-pointer" for="role_clear_cache">
                                                {{ trans('labels.clear_cache') }}
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-sm-8 col-6" id="permissioncheckbox">

                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_dashboard" name="modules[role_dashboard]"
                                                        {{ helper::check_access('role_dashboard', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_dashboard]">
                                                    <label class="form-check-label" for="manage[role_dashboard]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_addons_manager" name="modules[role_addons_manager]"
                                                        {{ helper::check_access('role_addons_manager', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_addons_manager]">
                                                    <label class="form-check-label" for="manage[role_addons_manager]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @if (@helper::checkaddons('pos'))
                                            <div class="d-block mb-3">
                                                <div class="row g-2">
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox" value="role_pos"
                                                            name="modules[role_pos]"
                                                            {{ helper::check_access('role_pos', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                            id="manage[role_pos]">
                                                        <label class="form-check-label" for="manage[role_pos]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox" value="role_pos"
                                                            name="add[role_pos]"
                                                            {{ helper::check_access('role_pos', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                            id="add[role_pos]">
                                                        <label class="form-check-label" for="add[role_pos]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_orders"
                                                        name="modules[role_orders]"
                                                        {{ helper::check_access('role_orders', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_orders]">
                                                    <label class="form-check-label" for="manage[role_orders]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_report"
                                                        name="modules[role_report]"
                                                        {{ helper::check_access('role_report', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_report]">
                                                    <label class="form-check-label" for="manage[role_report]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_categories" name="modules[role_categories]"
                                                        {{ helper::check_access('role_categories', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_categories]">
                                                    <label class="form-check-label" for="manage[role_categories]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_categories" name="add[role_categories]"
                                                        {{ helper::check_access('role_categories', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_categories]">
                                                    <label class="form-check-label" for="add[role_categories]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_categories" name="edit[role_categories]"
                                                        {{ helper::check_access('role_categories', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_categories]">
                                                    <label class="form-check-label" for="edit[role_categories]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_categories" name="delete[role_categories]"
                                                        {{ helper::check_access('role_categories', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_categories]">
                                                    <label class="form-check-label" for="delete[role_categories]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_subcategories" name="modules[role_subcategories]"
                                                        {{ helper::check_access('role_subcategories', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_subcategories]">
                                                    <label class="form-check-label" for="manage[role_subcategories]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_subcategories" name="add[role_subcategories]"
                                                        {{ helper::check_access('role_subcategories', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_subcategories]">
                                                    <label class="form-check-label" for="add[role_subcategories]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_subcategories" name="edit[role_subcategories]"
                                                        {{ helper::check_access('role_subcategories', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_subcategories]">
                                                    <label class="form-check-label" for="edit[role_subcategories]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_subcategories" name="delete[role_subcategories]"
                                                        {{ helper::check_access('role_subcategories', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_subcategories]">
                                                    <label class="form-check-label" for="delete[role_subcategories]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_tax"
                                                        name="modules[role_tax]"
                                                        {{ helper::check_access('role_tax', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_tax]">
                                                    <label class="form-check-label" for="manage[role_tax]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_tax"
                                                        name="add[role_tax]"
                                                        {{ helper::check_access('role_tax', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_tax]">
                                                    <label class="form-check-label" for="add[role_tax]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_tax"
                                                        name="edit[role_tax]"
                                                        {{ helper::check_access('role_tax', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_tax]">
                                                    <label class="form-check-label" for="edit[role_tax]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_tax"
                                                        name="delete[role_tax]"
                                                        {{ helper::check_access('role_tax', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_tax]">
                                                    <label class="form-check-label" for="delete[role_tax]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_global_extras" name="modules[role_global_extras]"
                                                        {{ helper::check_access('role_global_extras', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_global_extras]">
                                                    <label class="form-check-label" for="manage[role_global_extras]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_global_extras" name="add[role_global_extras]"
                                                        {{ helper::check_access('role_global_extras', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_global_extras]">
                                                    <label class="form-check-label" for="add[role_global_extras]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_global_extras" name="edit[role_global_extras]"
                                                        {{ helper::check_access('role_global_extras', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_global_extras]">
                                                    <label class="form-check-label" for="edit[role_global_extras]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_global_extras" name="delete[role_global_extras]"
                                                        {{ helper::check_access('role_global_extras', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_global_extras]">
                                                    <label class="form-check-label" for="delete[role_global_extras]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_items"
                                                        name="modules[role_items]"
                                                        {{ helper::check_access('role_items', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_items]">
                                                    <label class="form-check-label" for="manage[role_items]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_items"
                                                        name="add[role_items]"
                                                        {{ helper::check_access('role_items', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_items]">
                                                    <label class="form-check-label" for="add[role_items]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_items"
                                                        name="edit[role_items]"
                                                        {{ helper::check_access('role_items', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_items]">
                                                    <label class="form-check-label" for="edit[role_items]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_items"
                                                        name="delete[role_items]"
                                                        {{ helper::check_access('role_items', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_items]">
                                                    <label class="form-check-label" for="delete[role_items]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_product_reviews" name="modules[role_product_reviews]"
                                                        {{ helper::check_access('role_product_reviews', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_product_reviews]">
                                                    <label class="form-check-label" for="manage[role_product_reviews]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_product_reviews" name="delete[role_product_reviews]"
                                                        {{ helper::check_access('role_product_reviews', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_product_reviews]">
                                                    <label class="form-check-label" for="delete[role_product_reviews]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_import_products" name="modules[role_import_products]"
                                                        {{ helper::check_access('role_import_products', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_import_products]">
                                                    <label class="form-check-label" for="manage[role_import_products]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_import_products" name="add[role_import_products]"
                                                        {{ helper::check_access('role_import_products', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_import_products]">
                                                    <label class="form-check-label" for="add[role_import_products]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_shipping_management"
                                                        name="modules[role_shipping_management]"
                                                        {{ helper::check_access('role_shipping_management', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_shipping_management]">
                                                    <label class="form-check-label"
                                                        for="manage[role_shipping_management]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_shipping_management"
                                                        name="add[role_shipping_management]"
                                                        {{ helper::check_access('role_shipping_management', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_shipping_management]">
                                                    <label class="form-check-label" for="add[role_shipping_management]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                @if (@helper::checkaddons('shipping_area'))
                                                    @if (helper::appdata()->shipping_area == 1)
                                                        <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="role_shipping_management"
                                                                name="edit[role_shipping_management]"
                                                                {{ helper::check_access('role_shipping_management', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                                id="edit[role_shipping_management]">
                                                            <label class="form-check-label"
                                                                for="edit[role_shipping_management]">
                                                                {{ trans('labels.edit') }}
                                                            </label>
                                                        </div>
                                                        <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                            <input class="form-check-input" type="checkbox"
                                                                value="role_shipping_management"
                                                                name="delete[role_shipping_management]"
                                                                {{ helper::check_access('role_shipping_management', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                                id="delete[role_shipping_management]">
                                                            <label class="form-check-label"
                                                                for="delete[role_shipping_management]">
                                                                {{ trans('labels.delete') }}
                                                            </label>
                                                        </div>
                                                    @endif
                                                @endif
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_shopify"
                                                        name="modules[role_shopify]"
                                                        {{ helper::check_access('role_shopify', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_shopify]">
                                                    <label class="form-check-label" for="manage[role_shopify]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_shopify"
                                                        name="add[role_shopify]"
                                                        {{ helper::check_access('role_shopify', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_shopify]">
                                                    <label class="form-check-label" for="add[role_shopify]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>

                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_sliders"
                                                        name="modules[role_sliders]"
                                                        {{ helper::check_access('role_sliders', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_sliders]">
                                                    <label class="form-check-label" for="manage[role_sliders]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_sliders"
                                                        name="add[role_sliders]"
                                                        {{ helper::check_access('role_sliders', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_sliders]">
                                                    <label class="form-check-label" for="add[role_sliders]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_sliders"
                                                        name="edit[role_sliders]"
                                                        {{ helper::check_access('role_sliders', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_sliders]">
                                                    <label class="form-check-label" for="edit[role_sliders]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_sliders"
                                                        name="delete[role_sliders]"
                                                        {{ helper::check_access('role_sliders', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_sliders]">
                                                    <label class="form-check-label" for="delete[role_sliders]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_banner"
                                                        name="modules[role_banner]"
                                                        {{ helper::check_access('role_banner', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_banner]">
                                                    <label class="form-check-label" for="manage[role_banner]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_banner"
                                                        name="add[role_banner]"
                                                        {{ helper::check_access('role_banner', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_banner]">
                                                    <label class="form-check-label" for="add[role_banner]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_banner"
                                                        name="edit[role_banner]"
                                                        {{ helper::check_access('role_banner', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_banner]">
                                                    <label class="form-check-label" for="edit[role_banner]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_banner"
                                                        name="delete[role_banner]"
                                                        {{ helper::check_access('role_banner', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_banner]">
                                                    <label class="form-check-label" for="delete[role_banner]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @if (@helper::checkaddons('coupon'))
                                            <div class="d-block mb-3">
                                                <div class="row g-2">
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_promocode" name="modules[role_promocode]"
                                                            {{ helper::check_access('role_promocode', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                            id="manage[role_promocode]">
                                                        <label class="form-check-label" for="manage[role_promocode]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_promocode" name="add[role_promocode]"
                                                            {{ helper::check_access('role_promocode', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                            id="add[role_promocode]">
                                                        <label class="form-check-label" for="add[role_promocode]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_promocode" name="edit[role_promocode]"
                                                            {{ helper::check_access('role_promocode', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                            id="edit[role_promocode]">
                                                        <label class="form-check-label" for="edit[role_promocode]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_promocode" name="delete[role_promocode]"
                                                            {{ helper::check_access('role_promocode', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                            id="delete[role_promocode]">
                                                        <label class="form-check-label" for="delete[role_promocode]">
                                                            {{ trans('labels.delete') }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif

                                        @if (@helper::checkaddons('firebase_notification'))
                                            <div class="d-block mb-3">
                                                <div class="row g-2">
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_firebase" name="modules[role_firebase]"
                                                            {{ helper::check_access('role_firebase', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                            id="manage[role_firebase]">
                                                        <label class="form-check-label" for="manage[role_firebase]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_firebase" name="add[role_firebase]"
                                                            {{ helper::check_access('role_firebase', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                            id="add[role_firebase]">
                                                        <label class="form-check-label" for="add[role_firebase]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_firebase" name="edit[role_firebase]"
                                                            {{ helper::check_access('role_firebase', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                            id="edit[role_firebase]">
                                                        <label class="form-check-label" for="edit[role_firebase]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_firebase" name="delete[role_firebase]"
                                                            {{ helper::check_access('role_firebase', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                            id="delete[role_firebase]">
                                                        <label class="form-check-label" for="delete[role_firebase]">
                                                            {{ trans('labels.delete') }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        @if (@helper::checkaddons('top_deals'))
                                            <div class="d-block mb-3">
                                                <div class="row g-2">
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_top_deals" name="modules[role_top_deals]"
                                                            {{ helper::check_access('role_top_deals', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                            id="manage[role_top_deals]">
                                                        <label class="form-check-label" for="manage[role_top_deals]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-6 col-md-6 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_top_deals" name="add[role_top_deals]"
                                                            {{ helper::check_access('role_top_deals', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                            id="add[role_top_deals]">
                                                        <label class="form-check-label" for="add[role_top_deals]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>

                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_top_deals" name="delete[role_top_deals]"
                                                            {{ helper::check_access('role_top_deals', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                            id="delete[role_top_deals]">
                                                        <label class="form-check-label" for="delete[role_top_deals]">
                                                            {{ trans('labels.delete') }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-4 col-lg-6 col-md-6 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_working_hours" name="modules[role_working_hours]"
                                                        {{ helper::check_access('role_working_hours', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_working_hours]">
                                                    <label class="form-check-label" for="manage[role_working_hours]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>

                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_working_hours" name="edit[role_working_hours]"
                                                        {{ helper::check_access('role_working_hours', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_working_hours]">
                                                    <label class="form-check-label" for="edit[role_working_hours]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @if (@helper::checkaddons('custom_status'))
                                            <div class="d-block mb-3">
                                                <div class="row g-2">
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_custom_status" name="modules[role_custom_status]"
                                                            {{ helper::check_access('role_custom_status', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                            id="manage[role_custom_status]">
                                                        <label class="form-check-label" for="manage[role_custom_status]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_custom_status" name="add[role_custom_status]"
                                                            {{ helper::check_access('role_custom_status', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                            id="add[role_custom_status]">
                                                        <label class="form-check-label" for="add[role_custom_status]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_custom_status" name="edit[role_custom_status]"
                                                            {{ helper::check_access('role_custom_status', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                            id="edit[role_custom_status]">
                                                        <label class="form-check-label" for="edit[role_custom_status]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_custom_status" name="delete[role_custom_status]"
                                                            {{ helper::check_access('role_custom_status', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                            id="delete[role_custom_status]">
                                                        <label class="form-check-label" for="delete[role_custom_status]">
                                                            {{ trans('labels.delete') }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_payment_methods" name="modules[role_payment_methods]"
                                                        {{ helper::check_access('role_payment_methods', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_payment_methods]">
                                                    <label class="form-check-label" for="manage[role_payment_methods]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_payment_methods" name="add[role_payment_methods]"
                                                        {{ helper::check_access('role_payment_methods', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_payment_methods]">
                                                    <label class="form-check-label" for="add[role_payment_methods]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_testimonials" name="modules[role_testimonials]"
                                                        {{ helper::check_access('role_testimonials', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_testimonials]">
                                                    <label class="form-check-label" for="manage[role_testimonials]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_testimonials" name="add[role_testimonials]"
                                                        {{ helper::check_access('role_testimonials', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_testimonials]">
                                                    <label class="form-check-label" for="add[role_testimonials]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_testimonials" name="edit[role_testimonials]"
                                                        {{ helper::check_access('role_testimonials', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_testimonials]">
                                                    <label class="form-check-label" for="edit[role_testimonials]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_testimonials" name="delete[role_testimonials]"
                                                        {{ helper::check_access('role_testimonials', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_testimonials]">
                                                    <label class="form-check-label" for="delete[role_testimonials]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_inquiries" name="modules[role_inquiries]"
                                                        {{ helper::check_access('role_inquiries', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_inquiries]">
                                                    <label class="form-check-label" for="manage[role_inquiries]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_inquiries" name="delete[role_inquiries]"
                                                        {{ helper::check_access('role_inquiries', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_inquiries]">
                                                    <label class="form-check-label" for="delete[role_inquiries]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @if (@helper::checkaddons('product_inquiry'))
                                            <div class="d-block mb-3">
                                                <div class="row g-2">
                                                    <div class="col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_product_inquiry"
                                                            name="modules[role_product_inquiry]"
                                                            {{ helper::check_access('role_product_inquiry', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                            id="manage[role_product_inquiry]">
                                                        <label class="form-check-label"
                                                            for="manage[role_product_inquiry]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_product_inquiry"
                                                            name="delete[role_product_inquiry]"
                                                            {{ helper::check_access('role_product_inquiry', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                            id="delete[role_product_inquiry]">
                                                        <label class="form-check-label"
                                                            for="delete[role_product_inquiry]">
                                                            {{ trans('labels.delete') }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_choose_us" name="modules[role_choose_us]"
                                                        {{ helper::check_access('role_choose_us', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_choose_us]">
                                                    <label class="form-check-label" for="manage[role_choose_us]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_choose_us" name="add[role_choose_us]"
                                                        {{ helper::check_access('role_choose_us', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_choose_us]">
                                                    <label class="form-check-label" for="add[role_choose_us]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_choose_us" name="edit[role_choose_us]"
                                                        {{ helper::check_access('role_choose_us', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_choose_us]">
                                                    <label class="form-check-label" for="edit[role_choose_us]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_choose_us" name="delete[role_choose_us]"
                                                        {{ helper::check_access('role_choose_us', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_choose_us]">
                                                    <label class="form-check-label" for="delete[role_choose_us]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @if (@helper::checkaddons('customer_login'))
                                            <div class="d-block mb-3">
                                                <div class="row g-2">
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_customers" name="modules[role_customers]"
                                                            {{ helper::check_access('role_customers', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                            id="manage[role_customers]">
                                                        <label class="form-check-label" for="manage[role_customers]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_customers" name="add[role_customers]"
                                                            {{ helper::check_access('role_customers', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                            id="add[role_customers]">
                                                        <label class="form-check-label" for="add[role_customers]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_customers" name="edit[role_customers]"
                                                            {{ helper::check_access('role_customers', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                            id="edit[role_customers]">
                                                        <label class="form-check-label" for="edit[role_customers]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_customers" name="delete[role_customers]"
                                                            {{ helper::check_access('role_customers', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                            id="delete[role_customers]">
                                                        <label class="form-check-label" for="delete[role_customers]">
                                                            {{ trans('labels.delete') }}
                                                        </label>
                                                    </div>
                                                </div>

                                            </div>
                                        @endif
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_drivers" name="modules[role_drivers]"
                                                        {{ helper::check_access('role_drivers', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_drivers]">
                                                    <label class="form-check-label" for="manage[role_drivers]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_drivers" name="add[role_drivers]"
                                                        {{ helper::check_access('role_drivers', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_drivers]">
                                                    <label class="form-check-label" for="add[role_drivers]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_drivers" name="edit[role_drivers]"
                                                        {{ helper::check_access('role_drivers', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_drivers]">
                                                    <label class="form-check-label" for="edit[role_drivers]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>

                                            </div>
                                        </div>
                                        @if (@helper::checkaddons('employee'))
                                            <div class="d-block mb-3">
                                                <div class="row g-2">
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_roles" name="modules[role_roles]"
                                                            {{ helper::check_access('role_roles', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                            id="manage[role_roles]">
                                                        <label class="form-check-label" for="manage[role_roles]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_roles" name="add[role_roles]"
                                                            {{ helper::check_access('role_roles', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                            id="add[role_roles]">
                                                        <label class="form-check-label" for="add[role_roles]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_roles" name="edit[role_roles]"
                                                            {{ helper::check_access('role_roles', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                            id="edit[role_roles]">
                                                        <label class="form-check-label" for="edit[role_roles]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_roles" name="delete[role_roles]"
                                                            {{ helper::check_access('role_roles', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                            id="delete[role_roles]">
                                                        <label class="form-check-label" for="delete[role_roles]">
                                                            {{ trans('labels.delete') }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="d-block mb-3">
                                                <div class="row g-2">
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_employees" name="modules[role_employees]"
                                                            {{ helper::check_access('role_employees', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                            id="manage[role_employees]">
                                                        <label class="form-check-label" for="manage[role_employees]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_employees" name="add[role_employees]"
                                                            {{ helper::check_access('role_employees', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                            id="add[role_employees]">
                                                        <label class="form-check-label" for="add[role_employees]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_employees" name="edit[role_employees]"
                                                            {{ helper::check_access('role_employees', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                            id="edit[role_employees]">
                                                        <label class="form-check-label" for="edit[role_employees]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_employees" name="delete[role_employees]"
                                                            {{ helper::check_access('role_employees', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                            id="delete[role_employees]">
                                                        <label class="form-check-label" for="delete[role_employees]">
                                                            {{ trans('labels.delete') }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_cms_pages" name="modules[role_cms_pages]"
                                                        {{ helper::check_access('role_cms_pages', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_cms_pages]">
                                                    <label class="form-check-label" for="manage[role_cms_pages]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_cms_pages" name="add[role_cms_pages]"
                                                        {{ helper::check_access('role_cms_pages', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_cms_pages]">
                                                    <label class="form-check-label" for="add[role_cms_pages]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @if (@helper::checkaddons('blog'))
                                            <div class="d-block mb-3">
                                                <div class="row g-2">
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_blogs" name="modules[role_blogs]"
                                                            {{ helper::check_access('role_blogs', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                            id="manage[role_blogs]">
                                                        <label class="form-check-label" for="manage[role_blogs]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_blogs" name="add[role_blogs]"
                                                            {{ helper::check_access('role_blogs', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                            id="add[role_blogs]">
                                                        <label class="form-check-label" for="add[role_blogs]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_blogs" name="edit[role_blogs]"
                                                            {{ helper::check_access('role_blogs', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                            id="edit[role_blogs]">
                                                        <label class="form-check-label" for="edit[role_blogs]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_blogs" name="delete[role_blogs]"
                                                            {{ helper::check_access('role_blogs', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                            id="delete[role_blogs]">
                                                        <label class="form-check-label" for="delete[role_blogs]">
                                                            {{ trans('labels.delete') }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_our_team" name="modules[role_our_team]"
                                                        {{ helper::check_access('role_our_team', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_our_team]">
                                                    <label class="form-check-label" for="manage[role_our_team]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_our_team" name="add[role_our_team]"
                                                        {{ helper::check_access('role_our_team', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_our_team]">
                                                    <label class="form-check-label" for="add[role_our_team]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_our_team" name="edit[role_our_team]"
                                                        {{ helper::check_access('role_our_team', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_our_team]">
                                                    <label class="form-check-label" for="edit[role_our_team]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_our_team" name="delete[role_our_team]"
                                                        {{ helper::check_access('role_our_team', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_our_team]">
                                                    <label class="form-check-label" for="delete[role_our_team]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        {{-- <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_tutorial" name="modules[role_tutorial]"
                                                        {{ helper::check_access('role_tutorial', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_tutorial]">
                                                    <label class="form-check-label" for="manage[role_tutorial]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_tutorial" name="add[role_tutorial]"
                                                        {{ helper::check_access('role_tutorial', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_tutorial]">
                                                    <label class="form-check-label" for="add[role_tutorial]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_tutorial" name="edit[role_tutorial]"
                                                        {{ helper::check_access('role_tutorial', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_tutorial]">
                                                    <label class="form-check-label" for="edit[role_tutorial]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_tutorial" name="delete[role_tutorial]"
                                                        {{ helper::check_access('role_tutorial', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_tutorial]">
                                                    <label class="form-check-label" for="delete[role_tutorial]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div> --}}
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_faq"
                                                        name="modules[role_faq]"
                                                        {{ helper::check_access('role_faq', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_faq]">
                                                    <label class="form-check-label" for="manage[role_faq]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_faq"
                                                        name="add[role_faq]"
                                                        {{ helper::check_access('role_faq', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_faq]">
                                                    <label class="form-check-label" for="add[role_faq]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_faq"
                                                        name="edit[role_faq]"
                                                        {{ helper::check_access('role_faq', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_faq]">
                                                    <label class="form-check-label" for="edit[role_faq]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_faq"
                                                        name="delete[role_faq]"
                                                        {{ helper::check_access('role_faq', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_faq]">
                                                    <label class="form-check-label" for="delete[role_faq]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_gallery" name="modules[role_gallery]"
                                                        {{ helper::check_access('role_gallery', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_gallery]">
                                                    <label class="form-check-label" for="manage[role_gallery]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_gallery" name="add[role_gallery]"
                                                        {{ helper::check_access('role_gallery', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_gallery]">
                                                    <label class="form-check-label" for="add[role_gallery]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_gallery" name="edit[role_gallery]"
                                                        {{ helper::check_access('role_gallery', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_gallery]">
                                                    <label class="form-check-label" for="edit[role_gallery]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_gallery" name="delete[role_gallery]"
                                                        {{ helper::check_access('role_gallery', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_gallery]">
                                                    <label class="form-check-label" for="delete[role_gallery]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-6 col-lg-6 col-md-6 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_email_subscriber"
                                                        name="modules[role_email_subscriber]"
                                                        {{ helper::check_access('role_email_subscriber', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_email_subscriber]">
                                                    <label class="form-check-label" for="manage[role_email_subscriber]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_email_subscriber"
                                                        name="delete[role_email_subscriber]"
                                                        {{ helper::check_access('role_email_subscriber', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_email_subscriber]">
                                                    <label class="form-check-label" for="delete[role_email_subscriber]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_whatsapp_settings"
                                                        name="modules[role_whatsapp_settings]"
                                                        {{ helper::check_access('role_whatsapp_settings', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_whatsapp_settings]">
                                                    <label class="form-check-label"
                                                        for="manage[role_whatsapp_settings]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_whatsapp_settings"
                                                        name="add[role_whatsapp_settings]"
                                                        {{ helper::check_access('role_whatsapp_settings', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_whatsapp_settings]">
                                                    <label class="form-check-label" for="add[role_whatsapp_settings]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>

                                            </div>
                                        </div>

                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_share"
                                                        name="modules[role_share]"
                                                        {{ helper::check_access('role_share', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_share]">
                                                    <label class="form-check-label" for="manage[role_share]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_language_settings"
                                                        name="modules[role_language_settings]"
                                                        {{ helper::check_access('role_language_settings', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_language_settings]">
                                                    <label class="form-check-label"
                                                        for="manage[role_language_settings]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_language_settings"
                                                        name="add[role_language_settings]"
                                                        {{ helper::check_access('role_language_settings', $data->id, 'add') == 1 ? 'checked' : '' }}
                                                        id="add[role_language_settings]">
                                                    <label class="form-check-label" for="add[role_language_settings]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_language_settings"
                                                        name="edit[role_language_settings]"
                                                        {{ helper::check_access('role_language_settings', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_language_settings]">
                                                    <label class="form-check-label" for="edit[role_language_settings]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_language_settings"
                                                        name="delete[role_language_settings]"
                                                        {{ helper::check_access('role_language_settings', $data->id, 'delete') == 1 ? 'checked' : '' }}
                                                        id="delete[role_language_settings]">
                                                    <label class="form-check-label"
                                                        for="delete[role_language_settings]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-4 col-lg-6 col-md-6 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_settings" name="modules[role_settings]"
                                                        {{ helper::check_access('role_settings', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_settings]">
                                                    <label class="form-check-label" for="manage[role_settings]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_settings" name="edit[role_settings]"
                                                        {{ helper::check_access('role_settings', $data->id, 'edit') == 1 ? 'checked' : '' }}
                                                        id="edit[role_settings]">
                                                    <label class="form-check-label" for="edit[role_settings]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_clear_cache" name="modules[role_clear_cache]"
                                                        {{ helper::check_access('role_clear_cache', $data->id, 'manage') == 1 ? 'checked' : '' }}
                                                        id="manage[role_clear_cache]">
                                                    <label class="form-check-label" for="manage[role_clear_cache]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @error('modules')
                                    <br><span class="text-danger">{{ $message }}</span>
                                @enderror
                                {{-- </div> --}}
                                <div
                                    class="form-group mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">
                                    <a href="{{ URL::to('admin/roles') }}"
                                        class="btn btn-danger px-4">{{ trans('labels.cancel') }}</a>
                                    <button
                                        class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access('role_roles', Auth::user()->role_id, 'edit') == 1 ? '' : 'd-none') : '' }}"
                                        @if (env('Environment') == 'sendbox') type="button" onclick="myFunction()" @else
                                    type="submit" @endif>{{ trans('labels.save') }}</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script>
        $(document).ready(function() {
            $('#permissioncheckbox input:checkbox').each(function(e) {
                "use strict";

                var id = $(this).val();
                var manageid = "manage[" + id + "]";
                var addid = "add[" + id + "]";
                var editid = "edit[" + id + "]";
                var deleteid = "delete[" + id + "]";
                if ($("[id='" + manageid + "']").prop('checked') == true ||
                    $("[id='" + addid + "']").prop('checked') == true ||
                    $("[id='" + editid + "']").prop('checked') == true ||
                    $("[id='" + deleteid + "']").prop('checked') == true) {
                    $($('#' + id)).prop('checked', $(this).prop('checked'));
                }
                $('#checkall').prop('checked', $(this).prop('checked'));
            });
        });

        $('#checkall').on('click', function() {
            "use strict";
            var checked = $(this).prop('checked');
            $('input:checkbox').prop('checked', checked);
        }).change();

        $('#checkboxes input:checkbox').on('click', function() {

            var checked = $(this).prop('checked');
            var manageid = "manage[" + this.id + "]";
            var addid = "add[" + this.id + "]";
            var editid = "edit[" + this.id + "]";
            var deleteid = "delete[" + this.id + "]";
            $("[id='" + manageid + "']").prop('checked', checked);
            $("[id='" + addid + "']").prop('checked', checked);
            $("[id='" + editid + "']").prop('checked', checked);
            $("[id='" + deleteid + "']").prop('checked', checked);
        });

        $('#permissioncheckbox input:checkbox').on('click', function() {

            var checked = $(this).prop('checked');
            var value = $(this).val();
            var manageid = "manage[" + $(this).val() + "]";
            var addid = "add[" + $(this).val() + "]";
            var editid = "edit[" + $(this).val() + "]";
            var deleteid = "delete[" + $(this).val() + "]";
            if ($("[id='" + addid + "']").prop('checked') == true || $("[id='" + editid + "']").prop('checked') ==
                true || $("[id='" + deleteid + "']").prop('checked') == true) {
                $("[id='" + manageid + "']").prop('checked', true);
            }

        }).change();
    </script>
    <script src="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/js/custom/roles.js') }}"></script>
@endsection
