<!DOCTYPE html>
<html lang="en" dir="{{ session('direction') == 2 ? 'rtl' : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}" />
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
    <div class="row align-items-center g-0 w-100 h-100vh position-relative">
        <div class="col-lg-7 col-md-6 d-md-block d-none">
            <div class="login-left-content">
                <img src="{{ helper::image_path(@helper::appdata()->admin_auth_bg_image) }}"
                    class="h-100 w-100 object-fit-cover" alt="">
            </div>
        </div>
        <div class="col-lg-5 col-md-6 overflow-hidden bg-white">
            <div class="login-right-content login-forgot-padding row m-0">
                <div class="pb-0 px-0">
                    <div class="login-logo mb-3">
                        <img src="{{ helper::image_path(@helper::appdata()->logo) }}" class="logo-img" alt="">
                    </div>
                    <div class="text-primary d-flex justify-content-between">
                        <div>
                            <h3 class="fw-bold text-color title-text mb-2">Enter verification details</h3>
                            <p class="text-color">Please enter your details to verify your license</p>
                        </div>
                    </div>
                    <form class="my-3" method="POST" action="{{ URL::to('admin/auth') }}">
                        @csrf
                        <div class="form-group">
                            <input id="envato_username" type="text" class="form-control @error('envato_username') is-invalid @enderror" name="envato_username" value="{{ old('envato_username')}}" required autocomplete="envato_username" autofocus placeholder="Envato Username">
                            @error('envato_username')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span> 
                            @enderror
                        </div>
                        <div class="form-group">
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email')}}" required autocomplete="email" autofocus placeholder="Email">
                            @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <input id="purchase_key" type="text" class="form-control @error('purchase_key') is-invalid @enderror" name="purchase_key" required autocomplete="current-purchase_key" placeholder="Purchase Key">
                            @error('purchase_key')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>
                        <?php
                        $text = str_replace('auth', 'admin', url()->current());
                        ?>
                        <div class="form-group">
                            <input id="domain" type="hidden" class="form-control @error('domain') is-invalid @enderror" name="domain" required autocomplete="current-domain" value="{{$text}}" placeholder="domain" readonly="">
                        </div>
                        <button class="btn btn-primary px-4 w-100 my-3 py-2"
                            type="submit">{{ trans('labels.submit') }}</button>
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
    </script>
</body>

</html>
