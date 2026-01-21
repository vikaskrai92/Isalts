<!doctype html>
<html lang="en" dir="{{ session()->get('direction') }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title> {{ @helper::appdata()->title }} | {{ trans('labels.forgot_password') }} </title>
    <link rel="icon" href="{{ helper::image_path(@helper::appdata()->favicon) }}"><!-- Favicon -->
    <link rel="stylesheet" href="{{ url(env('ASSETSPATHURL') . 'web-assets/css/bootstrap.min.css') }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{ url(env('ASSETSPATHURL') . 'web-assets/css/font_awesome/all.css') }}">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="{{ url(env('ASSETSPATHURL') . 'web-assets/css/style.css') }}"><!-- Custom CSS -->
    <link rel="stylesheet" href="{{ url(env('ASSETSPATHURL') . 'web-assets/css/responsive.css') }}">
    <!-- Media Query Resposive CSS -->
    <!-- COMMON-CSS -->
    <link rel="stylesheet" href="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/css/toastr/toastr.min.css') }}">
    <!-- Toastr CSS -->
    <style>
        :root {
            --bs-primary: {{ helper::appdata()->web_primary_color }};
            --bs-secondary: {{ helper::appdata()->web_secondary_color }};

        }
    </style>
</head>

<body>

    <main>

        <section class="authentication_sec bg-light">
            <div class="container">
                <div class="d-flex align-items-center justify-content-center vh-100">
                    <div class="row gx-0 justify-content-center w-100">
                        <!----- authentication image ----->
                        <div class="col-xl-5 col-lg-6 col-12 d-none d-lg-block">
                            <img src="{{ helper::image_path(@helper::appdata()->auth_bg_image) }}"
                                alt="authentication image" class="h-100 object-fit-cover w-100 rounded-start-2">
                        </div>
                        <!----- authentication form ----->
                        <div class="col-xl-5 col-lg-6 col-12 form-content rounded-end-2">
                            <div class="p-3 p-md-4 w-100">
                                <a href="{{ route('home') }}">
                                    <img src="{{ helper::image_path(@helper::appdata()->logo) }}" class="logo mb-4"
                                        alt="">
                                </a>
                                <h2 class="mb-4 h3 fw-800">Hey there! <br>Welcome back <span
                                        class="text-secondary">Isalts</span>
                                </h2>
                                <form action="{{ URL::to('/changepassword') }}" method="POST" class="auth_form">
                                    @csrf
                                    <input type="hidden" value="{{ $checkuser->id }}" name="user_id">
                                    <div class="my-3">
                                        <label class="form-label fs-7">{{ trans('labels.old_password') }}</label>
                                        <div class="input-group flex-nowrap">
                                            <input type="password" name="old_password" class="form-control"
                                                placeholder="{{ trans('labels.old_password') }}" required>
                                        </div>
                                    </div>
                                    <div class="my-3">
                                        <label class="form-label fs-7">{{ trans('labels.new_password') }}</label>
                                        <div class="input-group flex-nowrap">
                                            <input type="password" name="new_password" class="form-control"
                                                placeholder="{{ trans('labels.new_password') }}" required>
                                        </div>
                                    </div>
                                    <div class="my-3">
                                        <label class="form-label fs-7">{{ trans('labels.confirm_password') }}</label>
                                        <div class="input-group flex-nowrap">
                                            <input type="password" name="confirm_password" class="form-control"
                                                placeholder="{{ trans('labels.confirm_password') }}" required>
                                        </div>
                                    </div>
                                    <div class="my-3 d-grid">
                                        <button
                                            @if (env('Environment') == 'sendbox') type="button" onclick="myFunction()" @else type="submit" @endif
                                            class="btn btn-primary mt-3 p-2">{{ trans('labels.submit') }}</button>
                                    </div>
                                </form>
                                <div class="my-3">
                                    <p class="mb-0 fs-7">
                                        {{ trans('labels.dont_account') }}
                                        <a href="{{ route('register') }}"
                                            class="text-primary fw-bold ">{{ trans('labels.signup') }}</a>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <script src="{{ url(env('ASSETSPATHURL') . 'web-assets/js/jquery/jquery-3.6.0.js') }}"></script><!-- jQuery JS -->
    <script src="{{ url(env('ASSETSPATHURL') . 'web-assets/js/bootstrap/bootstrap.bundle.min.js') }}"></script><!-- Bootstrap JS -->
    <!-- COMMON-JS -->
    <script src="{{ url(env('ASSETSPATHURL') . 'admin-assets/assets/js/toastr/toastr.min.js') }}"></script><!-- Toastr JS -->
    <script>
        toastr.options = {
            "closeButton": true,
        }
        @if (Session::has('success'))
            toastr.success("{{ session('success') }}");
        @endif
        @if (Session::has('error'))
            toastr.error("{{ session('error') }}");
        @endif
        // for-page-loader
        $(window).on('load', function() {
            "use strict";
            $("#preload").delay(600).fadeOut(500);
            $(".pre-loader").delay(600).fadeOut(500);
        })

        function myFunction() {
            "use strict";
            toastr.error("This operation was not performed due to demo mode");
        }
    </script>
</body>

</html>
