<!DOCTYPE html>
<html lang="en" dir="{{ session()->get('direction') ?? 'ltr' }}">

<head>
    @php($logo = getSession('header_logo'))
    @php($favicon = getSession('favicon'))
    @php($preloader = getSession('preloader'))
    <!-- Page Title -->
    <title>{{ translate('company_login') }}</title>
    <!-- Meta Data -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta http-equiv="content-type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <meta name="description" content=""/>
    <meta name="keywords" content=""/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ $favicon ? asset('storage/app/public/business/' . $favicon) : '' }}"/>

    <!-- Web Fonts -->
    <!-- Web Fonts -->
    <link href="{{ asset('public/assets/admin-module/css/fonts/google.css') }}" rel="stylesheet">

    <!-- ======= BEGIN GLOBAL MANDATORY STYLES ======= -->
    <link rel="stylesheet" href="{{ asset('public/assets/admin-module/css/bootstrap.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('public/assets/admin-module/css/bootstrap-icons.min.css') }}"/>
    <link rel="stylesheet"
          href="{{ asset('public/assets/admin-module/plugins/perfect-scrollbar/perfect-scrollbar.min.css') }}"/>
    <link rel="stylesheet" href="{{ asset('public/assets/admin-module/css/toastr.css') }}"/>
    <!-- ======= END BEGIN GLOBAL MANDATORY STYLES ======= -->

    <!-- ======= MAIN STYLES ======= -->
    <link rel="stylesheet" href="{{ asset('public/assets/admin-module/css/style.css') }}"/>
    <link rel="stylesheet" href="{{ asset('public/assets/admin-module/css/custom.css') }}"/>
    <!-- ======= END MAIN STYLES ======= -->
    @include('landing-page.layouts.css')

</head>

<body>
<!-- Offcanval Overlay -->
<div class="offcanvas-overlay"></div>
<!-- Offcanval Overlay -->
<!-- Preloader -->
<div class="preloader" id="preloader">
    @if ($preloader)
        <img class="preloader-img" loading="eager" width="160"
             src="{{ asset('storage/app/public/business/' . $preloader) }}" alt="">
    @else
        <div class="spinner-grow" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    @endif
</div>
<div class="resource-loader d-none" id="resource-loader">
    @if ($preloader)
        <img width="160" loading="eager" src="{{ asset('storage/app/public/business/' . $preloader) }}"
             alt="">
    @else
        <div class="spinner-grow" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    @endif
</div>
<!-- End Preloader -->
<!-- Login Form -->
<div class="login-form d-block">
  @if(session('show_otp_form') && session('otp_email'))


        {{-- ✅ OTP Verification Form --}}
        <form method="POST" action="{{ route('company.auth.otp-verify') }}" id="otp-verify-form">
            @csrf
            <input type="hidden" name="email" value="{{ session('otp_email') }}">
              <input type="hidden" name="otp_type" value="{{ session('otp_type') ?? 'login' }}">
            <div class="login-wrap">
                <div class="login-left py-4 d-flex justify-content-center align-items-center bg-center bg-img"
                     data-bg-img="{{ asset('public/assets/admin-module/img/media/login-bg.png') }}">
                    <div class="tf-box d-flex flex-column gap-3 align-items-center justify-content-center p-4 py-sm-5 p-md-5 mx-md-5 mx-4">
                        <img class="login-logo mb-2" src="{{ onErrorImage(
                            $logo,
                            asset('storage/app/public/business') . '/' . $logo,
                            asset('public/assets/admin-module/img/logo.png'),
                            'business/',
                        ) }}" alt="Logo">
                        <h2 class="text-center absolute-white">
                            {{ translate("Verify your") }} <strong>{{ translate("OTP") }}</strong><br>
                            {{ translate("to complete login") }}
                        </h2>
                    </div>
                </div>
                <div class="login-right-wrap">
                    <div class="login-right w-100 m-auto px-0 pb-5">
                        <div class="inner-div px-4">
                            <div class="text-center mb-4">
                                <h3 class="mb-2">{{ translate('OTP Verification') }}</h3>
                                <p class="opacity-75">
                                    {{ translate('Enter the 6-digit OTP sent to your email') }}
                                </p>
                            </div>

                            <input type="hidden" name="email" value="{{ session('otp_email') }}">
                            <div class="mb-4">
                                <label class="mb-2">{{ translate('OTP') }}</label>
                                <input type="text" name="otp" class="form-control" placeholder="Enter OTP" required>
                            </div>

                            <button type="submit"
                                    class="btn btn-primary radius-50 text-capitalize fw-semibold w-100 justify-content-center h-45 align-items-center">
                                {{ translate('Verify OTP') }}
                            </button>
                        </div>
                       <div class="text-center mt-3 d-flex justify-content-center align-items-center gap-3 flex-wrap">
    <a href="{{ route('company.auth.resend-otp', ['email' => session('otp_email')]) }}" class="btn btn-link p-0">
        {{ translate('Resend OTP') }}
    </a>
    <span class="text-muted">|</span>
    <a href="{{ route('company.auth.login.reset') }}" class="btn btn-outline-secondary">
        {{ translate('Back to Sign In') }}
    </a>
</div>


                    </div>
                </div>
            </div>
        </form>
    @else
    @if (session('pending_approval'))
    <div class="alert alert-warning text-center mb-4">
        <h4>{{ translate('Registration Successful!') }}</h4>
        <p>{{ translate('Your account is pending admin approval. You will be notified once it is approved.') }}</p>
    </div>
@endif
        {{-- Login Form --}}
        <form action="{{ route('company.auth.login.submit') }}" enctype="multipart/form-data" method="POST"
              id="login-form">
            @csrf
            <div class="login-wrap">
                <div class="login-left py-4 d-flex justify-content-center align-items-center bg-center bg-img"
                     data-bg-img="{{ asset('public/assets/admin-module/img/media/login-bg.png') }}">
                    <div class="tf-box d-flex flex-column gap-3 align-items-center justify-content-center p-4 py-sm-5 p-md-5 mx-md-5 mx-4">
                        <img class="login-logo mb-2" src="{{ onErrorImage(
                            $logo,
                            asset('storage/app/public/business') . '/' . $logo,
                            asset('public/assets/admin-module/img/logo.png'),
                            'business/',
                        ) }}" alt="Logo">
                        <h2 class="text-center absolute-white">
                            {{ translate("Share the") }} <strong>{{ translate("Ride") }}</strong><br>
                            {{ translate("Share the") }} <strong>{{ translate("Journey") }}</strong>
                        </h2>
                    </div>
                </div>
                <div class="login-right-wrap">
                    <div class="login-right w-100 m-auto px-0 pb-{{ env('APP_MODE') == 'demo' ? '3' : '5' }}">
                        <div class="inner-div px-4">
                            <div class="text-center mb-30">
                                <h2 class="text-uppercase mb-3">{{ businessConfig('business_name')->value ?? null }}</h2>
                                <h3 class="mb-2">{{ translate('Company Sign_In') }}</h3>
                                <p class="opacity-75">{{ translate('sign_in_to_stay_connected') }}</p>
                            </div>
                            <div class="mb-4">
                                <div class="mb-4">
                                    <label for="email" class="mb-2">{{ translate('email') }}</label>
                                    <input type="email" name="email" class="form-control"
                                           placeholder="{{ translate('email') }}" required
                                           id="email">
                                </div>
                                <div class="mb-4 input-group_tooltip">
                                    <label for="password" class="mb-2">{{ translate('password') }}</label>
                                    <input type="password" name="password" id="password" class="form-control"
                                           placeholder="{{ translate('ex') }}: ********" required>
                                    <i id="password-eye"
                                       class="mt-3 bi bi-eye-slash-fill text-muted tooltip-icon"></i>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <div class="d-flex gap-1 align-items-center">
                                        <input type="checkbox" name="remember" id="remember">
                                        <label class="lh-1" for="remember">{{ translate('remember_me') }}</label>
                                    </div>
                                </div>
                            </div>

                            {{-- CAPTCHA Section --}}
                            @includeIf('your.partial.recaptcha')

                            <button
                                class="btn btn-primary radius-50 text-capitalize fw-semibold w-100 justify-content-center h-45 align-items-center"
                                id="signInBtn"
                                type="submit">{{ translate('sign_in') }}</button>

                            <div class="text-center mt-3">
                                <p class="mb-2">{{ translate('Don’t have an account?') }}</p>
                                <a href="{{ route('company.auth.register') }}"
                                   class="btn btn-outline-secondary radius-50 text-capitalize fw-semibold w-100 justify-content-center h-45">
                                    {{ translate('Sign Up') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    @if (env('APP_MODE') == 'demo')
                        <div class="login-footer mt-auto d-flex align-items-center justify-content-between mt-3 px-xxl-5 py-xl-3">
                            <div>
                                <div>{{ translate('email') }} </div>
                                <div>{{ translate('password') }} </div>
                            </div>
                            <button type="button" class="btn btn-primary login-copy" onclick="copyCredentials()">
                                <i class="bi bi-copy"></i>
                            </button>
                            <a href="{{ route('otp.resend', ['email' => request()->query('email')]) }}" class="btn btn-link">{{ translate('Resend OTP') }}</a>

                        </div>
                    @endif
                </div>
            </div>
        </form>
    @endif
</div>

<!-- End Login Form -->

<!-- ======= BEGIN GLOBAL MANDATORY SCRIPTS ======= -->
<script src="{{ asset('public/assets/admin-module/js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('public/assets/admin-module/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('public/assets/admin-module/js/main.js') }}"></script>
<script src="{{ asset('public/assets/admin-module/js/toastr.js') }}"></script>
<script src="{{ asset('public/assets/admin-module/js/login.js') }}"></script>
<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<!-- ======= BEGIN GLOBAL MANDATORY SCRIPTS ======= -->

{!! Toastr::message() !!}

@if (env('APP_MODE') == 'demo')
    <script>
        "use strict";

        function copyCredentials() {
            document.getElementById('email').value = 'admin@admin.com';
            document.getElementById('password').value = '12345678'
            toastr.success('Copied successfully!', 'Success!', {
                CloseButton: true,
                ProgressBar: true
            });
        }
    </script>
@endif

@if ($errors->any())
    <script>
        "use strict";
        @foreach ($errors->all() as $error)
        toastr.error('{{ $error }}', Error, {
            CloseButton: true,
            ProgressBar: true
        });
        @endforeach
    </script>
@endif
@if(isset($recaptcha) && $recaptcha['status'] == 1)
    <script src="https://www.google.com/recaptcha/api.js?render={{$recaptcha['site_key']}}"></script>
    <script>
        $(document).ready(function () {
            $('#signInBtn').click(function (e) {

                if ($('#set_default_captcha_value').val() == 1) {
                    $('#login-form').submit();
                    return true;
                }

                e.preventDefault();

                if (typeof grecaptcha === 'undefined') {
                    toastr.error('Invalid recaptcha key provided. Please check the recaptcha configuration.');

                    $('#reload-captcha').removeClass('d-none');
                    $('#set_default_captcha_value').val('1');

                    return;
                }

                grecaptcha.ready(function () {
                    grecaptcha.execute('{{$recaptcha['site_key']}}', {action: 'submit'}).then(function (token) {
                        $('#g-recaptcha-response').value = token;
                        $('#login-form').submit();
                    });
                });

                window.onerror = function (message) {
                    var errorMessage = 'An unexpected error occurred. Please check the recaptcha configuration';
                    if (message.includes('Invalid site key')) {
                        errorMessage = 'Invalid site key provided. Please check the recaptcha configuration.';
                    } else if (message.includes('not loaded in api.js')) {
                        errorMessage = 'reCAPTCHA API could not be loaded. Please check the recaptcha API configuration.';
                    }

                    $('#reload-captcha').removeClass('d-none');
                    $('#set_default_captcha_value').val('1');

                    toastr.error(errorMessage)
                    return true;
                };
            });
        });

    </script>

@endif
<script type="text/javascript">
    $('.refresh-recaptcha').on('click', function () {
        let url = "{{ route('admin.auth.default-captcha',':tmp') }}";
        document.getElementById('default_recaptcha_id').src = url.replace(':tmp', Math.random());
    });
</script>

</body>

</html>
