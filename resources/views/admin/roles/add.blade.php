@extends('admin.theme.default')
@section('content')
    @include('admin.breadcrumb')
    <div class="container-fluid roles-input">
        <div class="row g-2 justify-content-center">
            <div class="col-lg-12">
                <div class=" card border-0 box-shadow">
                    <div class="card-body">
                        <div class="form-validation roles-form">
                            <form action="{{ URL::to('admin/roles/save') }}" method="post">
                                @csrf
                                <div class="row g-2 g-3">
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label class="col-form-label" for="">{{ trans('labels.role') }} <span
                                                    class="text-danger">*</span> </label>
                                            <input type="text" class="form-control" name="name"
                                                placeholder="{{ trans('labels.role') }}" required>
                                            @error('name')
                                                <span class="text-danger">{{ $message }}</span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                                <h5 class="mb-2 fw-bold border-top text-dark pt-3 mt-3">{{ trans('labels.system_modules') }}
                                    <span class="text-danger">*</span>
                                </h5>
                                <div class="row bg-secondary-subtle py-3">
                                    <div class="col-sm-4 col-6 cursor-pointer d-block">
                                        <input class="form-check-input" type="checkbox" value="" name="checkall"
                                            id="checkall">
                                        <label
                                            class="form-check-label {{ session()->get('direction') == 2 ? 'ms-5' : 'me-5' }} fw-bolder"
                                            for="checkall">
                                            {{ trans('labels.modules') }}
                                        </label>
                                    </div>
                                    <div class="col-sm-8 col-6 d-block">
                                        <label
                                            class="form-check-label {{ session()->get('direction') == 2 ? 'ms-5' : 'me-5' }} fw-bolder">
                                            {{ trans('labels.permissions') }}
                                        </label>
                                    </div>
                                </div>
                                <div class="row g-2 mt-2">
                                    <div class="col-sm-4 col-6" id="checkboxes">
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value="" name="dashboard"
                                                id="dashboard">
                                            <label class="cursor-pointer" for="dashboard">
                                                {{ trans('labels.dashboard') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Addons Manager" id="addons_manager">
                                            <label class="cursor-pointer" for="addons_manager">
                                                {{ trans('labels.addons_manager') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('pos'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="POS (Point Of Sale)" id="pos">
                                                <label class="cursor-pointer" for="pos">
                                                    {{ trans('labels.pos') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value="" name="orders"
                                                id="orders">
                                            <label class="cursor-pointer" for="orders">
                                                {{ trans('labels.orders') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value="" name="report"
                                                id="report">
                                            <label class="cursor-pointer" for="report">
                                                {{ trans('labels.report') }}
                                            </label>
                                        </div>

                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value="" name="Categories"
                                                id="categories">
                                            <label class="cursor-pointer" for="categories">
                                                {{ trans('labels.categories') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Subcategories" id="subcategories">
                                            <label class="cursor-pointer" for="subcategories">
                                                {{ trans('labels.subcategories') }}
                                            </label>
                                        </div>

                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value="" name="Tax"
                                                id="tax">
                                            <label class="cursor-pointer" for="tax">
                                                {{ trans('labels.tax') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Global Extras" id="global_extras">
                                            <label class="cursor-pointer" for="global_extras">
                                                {{ trans('labels.global_extras') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Items" id="items">
                                            <label class="cursor-pointer" for="items">
                                                {{ trans('labels.items') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Product Reviews" id="product_reviews">
                                            <label class="cursor-pointer" for="product_reviews">
                                                {{ trans('labels.product_reviews') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="import_Products" id="import_products">
                                            <label class="cursor-pointer" for="import_products">
                                                {{ trans('labels.product_upload') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="shipping_management" id="shipping_management">
                                            <label class="cursor-pointer" for="shipping_management">
                                                {{ trans('labels.shipping_management') }}
                                            </label>
                                        </div>

                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Shopify" id="shopify">
                                            <label class="cursor-pointer" for="shopify">
                                                {{ trans('labels.shopify') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Sliders" id="sliders">
                                            <label class="cursor-pointer" for="sliders">
                                                {{ trans('labels.sliders') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Banner" id="banner">
                                            <label class="cursor-pointer" for="banner">
                                                {{ trans('labels.banner') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Promocode" id="promocode">
                                            <label class="cursor-pointer" for="promocode">
                                                {{ trans('labels.promocode') }}
                                            </label>
                                        </div>

                                        @if (@helper::checkaddons('firebase_notification'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Firebase" id="firebase">
                                                <label class="cursor-pointer" for="firebase">
                                                    {{ trans('labels.firebase_notification') }}
                                                </label>
                                            </div>
                                        @endif
                                        @if (@helper::checkaddons('top_deals'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Top Deals" id="top_deals">
                                                <label class="cursor-pointer" for="top_deals">
                                                    {{ trans('labels.top_deals') }}
                                                </label>
                                            </div>
                                        @endif

                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Working Hours" id="working_hours">
                                            <label class="cursor-pointer" for="working_hours">
                                                {{ trans('labels.working_hours') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('custom_status'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Custom Status" id="custom_status">
                                                <label class="cursor-pointer" for="custom_status">
                                                    {{ trans('labels.custom_status') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Payment Methods" id="payment_methods">
                                            <label class="cursor-pointer" for="payment_methods">
                                                {{ trans('labels.payment_methods') }}
                                            </label>
                                        </div>


                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Testimonials" id="testimonials">
                                            <label class="cursor-pointer" for="testimonials">
                                                {{ trans('labels.reviews') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Inquiries" id="inquiries">
                                            <label class="cursor-pointer" for="inquiries">
                                                {{ trans('labels.inquiries') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('product_inquiry'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="product_inquiry" id="product_inquiry">
                                                <label class="cursor-pointer" for="product_inquiry">
                                                    {{ trans('labels.product_inquiry') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Why Choose Us" id="choose_us">
                                            <label class="cursor-pointer" for="choose_us">
                                                {{ trans('labels.choose_us') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('customer_login'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Customers" id="customers">
                                                <label class="cursor-pointer" for="customers">
                                                    {{ trans('labels.customers') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Drivers" id="drivers">
                                            <label class="cursor-pointer" for="drivers">
                                                {{ trans('labels.drivers') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('employee'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Roles" id="roles">
                                                <label class="cursor-pointer" for="roles">
                                                    {{ trans('labels.employee_role') }}
                                                </label>
                                            </div>
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Employees" id="employees">
                                                <label class="cursor-pointer" for="employees">
                                                    {{ trans('labels.employee') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Cms Pages" id="cms_pages">
                                            <label class="cursor-pointer" for="cms_pages">
                                                {{ trans('labels.cms_pages') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('blog'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Blogs" id="blogs">
                                                <label class="cursor-pointer" for="blogs">
                                                    {{ trans('labels.blogs') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Our team" id="our_team">
                                            <label class="cursor-pointer" for="our_team">
                                                {{ trans('labels.our_team') }}
                                            </label>
                                        </div>
                                        {{-- <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Tutorial" id="tutorial">
                                            <label class="cursor-pointer" for="tutorial">
                                                {{ trans('labels.tutorial') }}
                                            </label>
                                        </div> --}}
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Faq" id="faq">
                                            <label class="cursor-pointer" for="faq">
                                                {{ trans('labels.faq') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Gallery" id="gallery">
                                            <label class="cursor-pointer" for="gallery">
                                                {{ trans('labels.gallery') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Email Subscriber" id="email_subscriber">
                                            <label class="cursor-pointer" for="email_subscriber">
                                                {{ trans('labels.subscribers') }}
                                            </label>
                                        </div>
                                        @if (@helper::checkaddons('whatsapp_message'))
                                            <div class="cursor-pointer d-block mb-3">
                                                <input class="form-check-input" type="checkbox" value=""
                                                    name="Whatsapp Settings" id="whatsapp_settings">
                                                <label class="cursor-pointer" for="whatsapp_settings">
                                                    {{ trans('labels.whatsapp_settings') }}
                                                </label>
                                            </div>
                                        @endif
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Share" id="share">
                                            <label class="cursor-pointer" for="whatsapp_settings">
                                                {{ trans('labels.share') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Language Settings" id="language_settings">
                                            <label class="cursor-pointer" for="language_settings">
                                                {{ trans('labels.language') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Settings" id="settings">
                                            <label class="cursor-pointer" for="settings">
                                                {{ trans('labels.general_settings') }}
                                            </label>
                                        </div>
                                        <div class="cursor-pointer d-block mb-3">
                                            <input class="form-check-input" type="checkbox" value=""
                                                name="Clear Cache" id="clear_cache">
                                            <label class="cursor-pointer" for="clear_cache">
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
                                                            name="modules[role_pos]" id="manage[role_pos]">
                                                        <label class="form-check-label" for="manage[role_pos]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox" value="role_pos"
                                                            name="add[role_pos]" id="add[role_pos]">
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
                                                        name="modules[role_orders]" id="manage[role_orders]">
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
                                                        name="modules[role_report]" id="manage[role_report]">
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
                                                        id="manage[role_categories]">
                                                    <label class="form-check-label" for="manage[role_categories]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_categories" name="add[role_categories]"
                                                        id="add[role_categories]">
                                                    <label class="form-check-label" for="add[role_categories]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_categories" name="edit[role_categories]"
                                                        id="edit[role_categories]">
                                                    <label class="form-check-label" for="edit[role_categories]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_categories" name="delete[role_categories]"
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
                                                        id="manage[role_subcategories]">
                                                    <label class="form-check-label" for="manage[role_subcategories]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_subcategories" name="add[role_subcategories]"
                                                        id="add[role_subcategories]">
                                                    <label class="form-check-label" for="add[role_subcategories]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_subcategories" name="edit[role_subcategories]"
                                                        id="edit[role_subcategories]">
                                                    <label class="form-check-label" for="edit[role_subcategories]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_subcategories" name="delete[role_subcategories]"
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
                                                        name="modules[role_tax]" id="manage[role_tax]">
                                                    <label class="form-check-label" for="manage[role_tax]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_tax"
                                                        name="add[role_tax]" id="add[role_tax]">
                                                    <label class="form-check-label" for="add[role_tax]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_tax"
                                                        name="edit[role_tax]" id="edit[role_tax]">
                                                    <label class="form-check-label" for="edit[role_tax]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_tax"
                                                        name="delete[role_tax]" id="delete[role_tax]">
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
                                                        id="manage[role_global_extras]">
                                                    <label class="form-check-label" for="manage[role_global_extras]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_global_extras" name="add[role_global_extras]"
                                                        id="add[role_global_extras]">
                                                    <label class="form-check-label" for="add[role_global_extras]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_global_extras" name="edit[role_global_extras]"
                                                        id="edit[role_global_extras]">
                                                    <label class="form-check-label" for="edit[role_global_extras]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_global_extras" name="delete[role_global_extras]"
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
                                                        name="modules[role_items]" id="manage[role_items]">
                                                    <label class="form-check-label" for="manage[role_items]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_items"
                                                        name="add[role_items]" id="add[role_items]">
                                                    <label class="form-check-label" for="add[role_items]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_items"
                                                        name="edit[role_items]" id="edit[role_items]">
                                                    <label class="form-check-label" for="edit[role_items]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_items"
                                                        name="delete[role_items]" id="delete[role_items]">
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
                                                        id="manage[role_product_reviews]">
                                                    <label class="form-check-label" for="manage[role_product_reviews]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_product_reviews" name="delete[role_product_reviews]"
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
                                                        id="manage[role_import_products]">
                                                    <label class="form-check-label" for="manage[role_import_products]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_import_products" name="add[role_import_products]"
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
                                                        name="modules[role_shopify]" id="manage[role_shopify]">
                                                    <label class="form-check-label" for="manage[role_shopify]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_shopify"
                                                        name="add[role_shopify]" id="add[role_shopify]">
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
                                                        name="modules[role_sliders]" id="manage[role_sliders]">
                                                    <label class="form-check-label" for="manage[role_sliders]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_sliders"
                                                        name="add[role_sliders]" id="add[role_sliders]">
                                                    <label class="form-check-label" for="add[role_sliders]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_sliders"
                                                        name="edit[role_sliders]" id="edit[role_sliders]">
                                                    <label class="form-check-label" for="edit[role_sliders]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_sliders"
                                                        name="delete[role_sliders]" id="delete[role_sliders]">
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
                                                        name="modules[role_banner]" id="manage[role_banner]">
                                                    <label class="form-check-label" for="manage[role_banner]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_banner"
                                                        name="add[role_banner]" id="add[role_banner]">
                                                    <label class="form-check-label" for="add[role_banner]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_banner"
                                                        name="edit[role_banner]" id="edit[role_banner]">
                                                    <label class="form-check-label" for="edit[role_banner]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_banner"
                                                        name="delete[role_banner]" id="delete[role_banner]">
                                                    <label class="form-check-label" for="delete[role_banner]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_promocode" name="modules[role_promocode]"
                                                        id="manage[role_promocode]">
                                                    <label class="form-check-label" for="manage[role_promocode]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_promocode" name="add[role_promocode]"
                                                        id="add[role_promocode]">
                                                    <label class="form-check-label" for="add[role_promocode]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_promocode" name="edit[role_promocode]"
                                                        id="edit[role_promocode]">
                                                    <label class="form-check-label" for="edit[role_promocode]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_promocode" name="delete[role_promocode]"
                                                        id="delete[role_promocode]">
                                                    <label class="form-check-label" for="delete[role_promocode]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>

                                        @if (@helper::checkaddons('firebase_notification'))
                                            <div class="d-block mb-3">
                                                <div class="row g-2">
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_firebase" name="modules[role_firebase]"
                                                            id="manage[role_firebase]">
                                                        <label class="form-check-label" for="manage[role_firebase]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_firebase" name="add[role_firebase]"
                                                            id="add[role_firebase]">
                                                        <label class="form-check-label" for="add[role_firebase]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_firebase" name="edit[role_firebase]"
                                                            id="edit[role_firebase]">
                                                        <label class="form-check-label" for="edit[role_firebase]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_firebase" name="delete[role_firebase]"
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
                                                            id="manage[role_top_deals]">
                                                        <label class="form-check-label" for="manage[role_top_deals]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-4 col-lg-6 col-md-6 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_top_deals" name="add[role_top_deals]"
                                                            id="add[role_top_deals]">
                                                        <label class="form-check-label" for="add[role_top_deals]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_top_deals" name="delete[role_top_deals]"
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
                                                        id="manage[role_working_hours]">
                                                    <label class="form-check-label" for="manage[role_working_hours]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_working_hours" name="edit[role_working_hours]"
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
                                                            id="manage[role_custom_status]">
                                                        <label class="form-check-label" for="manage[role_custom_status]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_custom_status" name="add[role_custom_status]"
                                                            id="add[role_custom_status]">
                                                        <label class="form-check-label" for="add[role_custom_status]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_custom_status" name="edit[role_custom_status]"
                                                            id="edit[role_custom_status]">
                                                        <label class="form-check-label" for="edit[role_custom_status]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_custom_status" name="delete[role_custom_status]"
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
                                                        id="manage[role_payment_methods]">
                                                    <label class="form-check-label" for="manage[role_payment_methods]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_payment_methods" name="add[role_payment_methods]"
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
                                                        id="manage[role_testimonials]">
                                                    <label class="form-check-label" for="manage[role_testimonials]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_testimonials" name="add[role_testimonials]"
                                                        id="add[role_testimonials]">
                                                    <label class="form-check-label" for="add[role_testimonials]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_testimonials" name="edit[role_testimonials]"
                                                        id="edit[role_testimonials]">
                                                    <label class="form-check-label" for="edit[role_testimonials]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_testimonials" name="delete[role_testimonials]"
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
                                                        id="manage[role_inquiries]">
                                                    <label class="form-check-label" for="manage[role_inquiries]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_inquiries" name="delete[role_inquiries]"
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
                                                        id="manage[role_choose_us]">
                                                    <label class="form-check-label" for="manage[role_choose_us]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_choose_us" name="add[role_choose_us]"
                                                        id="add[role_choose_us]">
                                                    <label class="form-check-label" for="add[role_choose_us]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_choose_us" name="edit[role_choose_us]"
                                                        id="edit[role_choose_us]">
                                                    <label class="form-check-label" for="edit[role_choose_us]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_choose_us" name="delete[role_choose_us]"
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
                                                            id="manage[role_customers]">
                                                        <label class="form-check-label" for="manage[role_customers]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_customers" name="add[role_customers]"
                                                            id="add[role_customers]">
                                                        <label class="form-check-label" for="add[role_customers]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_customers" name="edit[role_customers]"
                                                            id="edit[role_customers]">
                                                        <label class="form-check-label" for="edit[role_customers]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_customers" name="delete[role_customers]"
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
                                                        id="manage[role_drivers]">
                                                    <label class="form-check-label" for="manage[role_drivers]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_drivers" name="add[role_drivers]"
                                                        id="add[role_drivers]">
                                                    <label class="form-check-label" for="add[role_drivers]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_drivers" name="edit[role_drivers]"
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
                                                            id="manage[role_roles]">
                                                        <label class="form-check-label" for="manage[role_roles]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_roles" name="add[role_roles]"
                                                            id="add[role_roles]">
                                                        <label class="form-check-label" for="add[role_roles]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_roles" name="edit[role_roles]"
                                                            id="edit[role_roles]">
                                                        <label class="form-check-label" for="edit[role_roles]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_roles" name="delete[role_roles]"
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
                                                            id="manage[role_employees]">
                                                        <label class="form-check-label" for="manage[role_employees]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_employees" name="add[role_employees]"
                                                            id="add[role_employees]">
                                                        <label class="form-check-label" for="add[role_employees]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_employees" name="edit[role_employees]"
                                                            id="edit[role_employees]">
                                                        <label class="form-check-label" for="edit[role_employees]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_employees" name="delete[role_employees]"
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
                                                        id="manage[role_cms_pages]">
                                                    <label class="form-check-label" for="manage[role_cms_pages]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_cms_pages" name="add[role_cms_pages]"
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
                                                            id="manage[role_blogs]">
                                                        <label class="form-check-label" for="manage[role_blogs]">
                                                            {{ trans('labels.view') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_blogs" name="add[role_blogs]"
                                                            id="add[role_blogs]">
                                                        <label class="form-check-label" for="add[role_blogs]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_blogs" name="edit[role_blogs]"
                                                            id="edit[role_blogs]">
                                                        <label class="form-check-label" for="edit[role_blogs]">
                                                            {{ trans('labels.edit') }}
                                                        </label>
                                                    </div>
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_blogs" name="delete[role_blogs]"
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
                                                        id="manage[role_our_team]">
                                                    <label class="form-check-label" for="manage[role_our_team]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_our_team" name="add[role_our_team]"
                                                        id="add[role_our_team]">
                                                    <label class="form-check-label" for="add[role_our_team]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_our_team" name="edit[role_our_team]"
                                                        id="edit[role_our_team]">
                                                    <label class="form-check-label" for="edit[role_our_team]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_our_team" name="delete[role_our_team]"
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
                                                        id="manage[role_tutorial]">
                                                    <label class="form-check-label" for="manage[role_tutorial]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_tutorial" name="add[role_tutorial]"
                                                        id="add[role_tutorial]">
                                                    <label class="form-check-label" for="add[role_tutorial]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_tutorial" name="edit[role_tutorial]"
                                                        id="edit[role_tutorial]">
                                                    <label class="form-check-label" for="edit[role_tutorial]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_tutorial" name="delete[role_tutorial]"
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
                                                        name="modules[role_faq]" id="manage[role_faq]">
                                                    <label class="form-check-label" for="manage[role_faq]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_faq"
                                                        name="add[role_faq]" id="add[role_faq]">
                                                    <label class="form-check-label" for="add[role_faq]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_faq"
                                                        name="edit[role_faq]" id="edit[role_faq]">
                                                    <label class="form-check-label" for="edit[role_faq]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_faq"
                                                        name="delete[role_faq]" id="delete[role_faq]">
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
                                                        id="manage[role_gallery]">
                                                    <label class="form-check-label" for="manage[role_gallery]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_gallery" name="add[role_gallery]"
                                                        id="add[role_gallery]">
                                                    <label class="form-check-label" for="add[role_gallery]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_gallery" name="edit[role_gallery]"
                                                        id="edit[role_gallery]">
                                                    <label class="form-check-label" for="edit[role_gallery]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_gallery" name="delete[role_gallery]"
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
                                                        id="manage[role_email_subscriber]">
                                                    <label class="form-check-label" for="manage[role_email_subscriber]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>

                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_email_subscriber"
                                                        name="delete[role_email_subscriber]"
                                                        id="delete[role_email_subscriber]">
                                                    <label class="form-check-label" for="delete[role_email_subscriber]">
                                                        {{ trans('labels.delete') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                        @if (@helper::checkaddons('whatsapp_message'))
                                            <div class="d-block mb-3">
                                                <div class="row g-2">
                                                    <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                        <input class="form-check-input" type="checkbox"
                                                            value="role_whatsapp_settings"
                                                            name="modules[role_whatsapp_settings]"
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
                                                            id="add[role_whatsapp_settings]">
                                                        <label class="form-check-label"
                                                            for="add[role_whatsapp_settings]">
                                                            {{ trans('labels.add') }}
                                                        </label>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                        <div class="d-block mb-3">
                                            <div class="row g-2">
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox" value="role_share"
                                                        name="modules[role_share]" id="manage[role_share]">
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
                                                        id="add[role_language_settings]">
                                                    <label class="form-check-label" for="add[role_language_settings]">
                                                        {{ trans('labels.add') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_language_settings"
                                                        name="edit[role_language_settings]"
                                                        id="edit[role_language_settings]">
                                                    <label class="form-check-label" for="edit[role_language_settings]">
                                                        {{ trans('labels.edit') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_language_settings"
                                                        name="delete[role_language_settings]"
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
                                                        id="manage[role_settings]">
                                                    <label class="form-check-label" for="manage[role_settings]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                                <div class="col-xl-2 col-lg-3 col-md-3 col-6">
                                                    <input class="form-check-input" type="checkbox"
                                                        value="role_settings" name="edit[role_settings]"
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
                                                        id="manage[role_clear_cache]">
                                                    <label class="form-check-label" for="manage[role_clear_cache]">
                                                        {{ trans('labels.view') }}
                                                    </label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @error('modules')
                                        <br><span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div
                                    class="form-group mt-3 {{ session()->get('direction') == 2 ? 'text-start' : 'text-end' }}">
                                    <a href="{{ URL::to('admin/roles') }}"
                                        class="btn btn-danger px-4">{{ trans('labels.cancel') }}</a>
                                    <button
                                        class="btn btn-primary px-4 {{ Auth::user()->type == 4 ? (helper::check_access('role_roles', Auth::user()->role_id, 'add') == 1 ? '' : 'd-none') : '' }}"
                                        @if (env('Environment') == 'sendbox') type="button" onclick="myFunction()" @else type="submit" @endif>{{ trans('labels.save') }}</button>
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
        $('#checkall').on('click', function() {
            "use strict";
            var checked = $(this).prop('checked');
            $('input:checkbox').prop('checked', checked);
        }).change();
        $('#checkboxes input:checkbox').on('click', function() {
            var checked = $(this).prop('checked');

            var manageid = "manage[role_" + this.id + "]";
            var addid = "add[role_" + this.id + "]";
            var editid = "edit[role_" + this.id + "]";
            var deleteid = "delete[role_" + this.id + "]";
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
        });
    </script>
    <script src="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/js/custom/roles.js') }}"></script>
@endsection
