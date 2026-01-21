<header class="page-topbar">
    @if (env('Environment') == 'sendbox')
        <!--<div class="top-header-main">-->
        <!--    <div class="top-header">-->
        <!--        <div class="container">-->
        <!--            <div class="d-block d-md-flex justify-content-center align-items-center">-->
        <!--                <p class="text-center mb-0"> <a href="https://1.envato.market/AWQ5dN" target="_blank"-->
        <!--                        class="fs-7 text-white">This is a demo website - Buy genuine GroceryGo via using our-->
        <!--                        official link! Click Now >>> Buy Now</a></p>-->
        <!--            </div>-->
        <!--        </div>-->
        <!--    </div>-->
        <!--</div>-->
    @endif
    <div class="navbar-header">
        <button class="navbar-toggler d-lg-none d-md-block px-4" type="button" data-bs-toggle="collapse"
            data-bs-target="#sidebarcollapse" aria-expanded="false" aria-controls="sidebarcollapse">
            <i class="fa-regular fa-bars fs-4"></i>
        </button>
        <div class="px-sm-3 d-flex align-items-center">
            @if (Auth::user()->type == 1)
                @if (helper::check_restaurant_closed() == 1)
                    @php
                        $tooltiptitle = trans('messages.online_note');
                    @endphp
                    <input id="open-close-switch" type="checkbox" class="checkbox-switch" name="open-close"
                        value="1" checked
                        @if (env('Environment') == 'sendbox') onclick="myFunction()" disabled @else onclick="changeStatus(2,'{{ URL::to('admin/change-status') }}')" @endif>
                @else
                    @php
                        $tooltiptitle = trans('messages.offline_note');
                    @endphp
                    <input id="open-close-switch" type="checkbox" class="checkbox-switch" name="open-close"
                        value=""
                        @if (env('Environment') == 'sendbox') onclick="myFunction()" disabled @else onclick="changeStatus(1,'{{ URL::to('admin/change-status') }}')" @endif>
                @endif
                <label for="open-close-switch" class="switch me-3" data-bs-toggle="tooltip" data-placement="bottom"
                    title="{{ $tooltiptitle }}">
                    <span class="{{ session()->get('direction') == 2 ? 'switch__circle-rtl' : 'switch__circle' }}"><span
                            class="switch__circle-inner"></span></span>
                    <span
                        class="switch__left {{ session()->get('direction') == 2 ? 'pe-2' : 'ps-2' }}">{{ trans('labels.off') }}</span>
                    <span
                        class="switch__right {{ session()->get('direction') == 2 ? 'ps-2' : 'pe-2' }}">{{ trans('labels.on') }}</span>
                </label>
            @endif
            @if (@helper::checkaddons('language'))
                <div class="position-relative mx-1">
                    <div class="dropdown lag-btn d-lg-block d-none">
                        <a class="btn btn-sm border-primary dropdown-toggle" href="javascript:void(0)" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="{{ helper::image_path(session()->get('flag')) }}" alt=""
                                class="mx-1 rounded-5 language-width">
                            <span
                                class="{{ Session::get('theme') == 'dark' ? 'text-white' : '' }}">{{ session()->get('language') }}
                            </span>
                        </a>
                        <ul
                            class="dropdown-menu rounded-1 p-0 mt-1 rounded-3 border-0 bg-body-secondary shadow overflow-hidden {{ session()->get('direction') == '2' ? 'min-dropdown-rtl' : '' }}">
                            @foreach (helper::language() as $lang)
                                <li>
                                    <a class="dropdown-item text-dark d-flex gap-2 align-items-center text-left px-2 py-2"
                                        href="{{ URL::to('/language-' . $lang->code) }}">
                                        <img src="{{ helper::image_path($lang->image) }}" alt=""
                                            class="lag-img rounded-circle w-25">
                                        {{ $lang->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <!-- language-btn -->
                    <div class="lag-btn dropdown d-block d-lg-none">
                        <a class="btn lag-btn text-dark border-0 dropdown-toggle p-0 fs-6" type="button"
                            id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa-solid fa-globe fs-5"></i></a>
                        <ul
                            class="dropdown-menu rounded-1 p-0 mt-1 rounded-3 border-0 bg-body-secondary shadow overflow-hidden {{ session()->get('direction') == '2' ? 'min-dropdown-rtl' : '' }}">
                            @foreach (helper::language() as $lang)
                                <li>
                                    <a class="dropdown-item text-dark d-flex gap-2 align-items-center text-left px-2 py-2"
                                        href="{{ URL::to('/language-' . $lang->code) }}">
                                        <img src="{{ helper::image_path($lang->image) }}" alt=""
                                            class="lag-img rounded-circle w-25">
                                        {{ $lang->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        {{-- <ul class="dropdown-menu {{ session()->get('direction') == '2' ? 'min-dropdown-rtl' : 'min-dropdown' }}"
                            aria-labelledby="dropdownMenuButton1">
                            @foreach (helper::language() as $lang)
                                <li>
                                    <a class="dropdown-item text-dark d-flex gap-2 align-items-center text-left px-sm-3 px-2 py-2 bg-white2"
                                        href="{{ URL::to('/language-' . $lang->code) }}">
                                        <img src="{{ helper::image_path($lang->image) }}"
                                            class="img-fluid lag-img rounded-5 language-width"
                                            alt="">{{ $lang->name }}
                                    </a>
                                </li>
                            @endforeach
                        </ul> --}}
                    </div>
                    <!-- language-btn -->
                </div>
            @endif
            <div class="dropwdown d-inline-block">
                <button class="btn header-item" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="{{ helper::image_path(Auth::user()->profile_image) }}">
                    <span class="d-none d-xxl-inline-block d-xl-inline-block ms-1">{{ Auth::user()->name }}</span>
                    <i class="fa-regular fa-angle-down d-none d-xxl-inline-block d-xl-inline-block"></i>
                </button>
                <div class="dropdown-menu box-shadow">
                    <a class="dropdown-item d-flex align-items-center" href="javascript:void(0);" data-bs-toggle="modal"
                        data-bs-target="#editprofilemodal">
                        <i class="fa-regular fa-user mx-2"></i>{{ trans('labels.edit_profile') }} </a>
                    <a class="dropdown-item d-flex align-items-center" href="javascript:void(0);" data-bs-toggle="modal"
                        data-bs-target="#changepasswordmodal">
                        <i class="fa-regular fa-key mx-2"></i>{{ trans('labels.change_password') }} </a>
                    <a class="dropdown-item d-flex align-items-center cursor-pointer"
                        onclick="logout('{{ URL::to('/admin/logout') }}')">
                        <i class="fa-regular fa-arrow-right-from-bracket mx-2"></i>{{ trans('labels.logout') }} </a>
                </div>
            </div>
        </div>
    </div>
</header>
