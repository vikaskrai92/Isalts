<!DOCTYPE html>
<html lang="en" dir="{{ session('direction') == 2 ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ @helper::appdata()->title }}</title>
    <link rel="icon" type="image/png" sizes="16x16" href="{{ helper::image_path(@helper::appdata()->favicon) }}">
    <!-- Favicon icon -->
    <link rel="stylesheet"
        href="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/css/bootstrap/bootstrap.min.css') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/css/fontawesome/all.min.css') }}">
    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/css/toastr/toastr.min.css') }}">
    <!-- FontAwesome CSS -->
    <link rel="stylesheet" href="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/css/style.css') }}">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/css/responsive.css') }}">
    <!-- Responsive CSS -->
    <style>
        :root {
            /* Color */
            --bs-primary: {{ helper::appdata('')->web_primary_color }};
            --bs-secondary: {{ helper::appdata('')->web_secondary_color }};
        }
    </style>
</head>

<body>
    @include('admin.theme.preloader')

    <div class="row align-items-center g-0 w-100 h-100vh position-relative">
        <div class="col-lg-7 col-md-6 d-md-block d-none">
            <div class="login-left-content">
                <img src="{{ helper::image_path(@helper::appdata()->admin_auth_bg_image) }}"
                    class="h-100 w-100 object-fit-cover" alt="">
            </div>
        </div>
        <div class="col-lg-5 col-md-6 overflow-hidden bg-white">
            <div class="login-right-content login-forgot-padding row">
                <div class="p-0">
                    <div class="login-logo mb-3">
                        <img src="{{ helper::image_path(@helper::appdata()->logo) }}" class="logo-img" alt="">
                    </div>
                    <div class="text-primary d-flex justify-content-between">
                        <div>
                            <h3 class="fw-bold title-text text-color mb-2">{{ trans('labels.forgot_password') }}</h3>
                            <p class="text-color">Enter Your Email To Forgot Your Password</p>
                        </div>
                        <!-- FOR SMALL DEVICE TOP CATEGORIES -->
                        <div class="lag-btn dropdown border-0 shadow-none login-lang">
                            <a class="btn btn-sm border-0 p-0" role="button" data-bs-toggle="dropdown"
                                aria-expanded="false">
                                <img src="{{ helper::image_path(session()->get('flag')) }}" alt=""
                                    class="rounded-5 language-width">
                            </a>
                            <ul
                                class="dropdown-menu rounded-1 p-0 mt-1 rounded-3 border-0 bg-body-secondary shadow overflow-hidden {{ session()->get('direction') == '2' ? 'min-dropdown-rtl' : 'min-dropdown' }}">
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
                    </div>
                    <form class="my-3" method="POST" action="{{ URL::to('admin/send-pass') }}">
                        @csrf
                        <div class="form-group">
                            <label for="email" class="form-label fs-7 text-color">Email <span class="text-danger"> *
                                </span></label>
                            <input id="email" type="email"
                                class="form-control extra-padding @error('email') is-invalid @enderror" name="email"
                                required="" autocomplete="email" autofocus placeholder="{{ trans('labels.email') }}"
                                @if (env('Environment') == 'sendbox') value="admin@gmail.com" readonly="" @endif>
                            @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <button class="btn btn-primary px-4 forgot-btn w-100 my-3"
                            @if (env('Environment') == 'sendbox') type="button" onclick="myFunction()" @else type="submit" @endif>{{ trans('labels.send') }}</button>
                        <p class="fs-6 text-center mt-1 text-color">Remember Password?
                            <a href="{{ URL::to('admin') }}"
                                class="text-primary fw-semibold">{{ trans('labels.signin') }}</a>
                        </p>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/js/jquery/jquery.min.js') }}"></script><!-- jQuery JS -->
    <script src="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script><!-- Bootstrap JS -->
    <script src="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/js/toastr/toastr.min.js') }}"></script><!-- Toastr JS -->
    <script>
        toastr.options = {
            "closeButton": true,
            "progressBar": true
        }
        @if (Session::has('success'))
            toastr.success("{{ session('success') }}");
        @endif
        @if (Session::has('error'))
            toastr.error("{{ session('error') }}");
        @endif
        $(window).on("load", function() {
            "use strict";
            $('#preloader').fadeOut('slow')
        });

        function myFunction() {
            "use strict";
            toastr.error("This operation was not performed due to demo mode");
        }
    </script>
</body>

</html>
