<!DOCTYPE html>
<html lang="en" dir="{{ session()->get('direction') ?? 'ltr' }}">

<head>
    @php($logo = getSession('header_logo'))
    @php($favicon = getSession('favicon'))
    @php($preloader = getSession('preloader'))
    <!-- Page Title -->
    <title>{{ translate('company_register') }}</title>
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
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css" />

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
    
    @if(session('show_otp_form'))
        {{-- ✅ OTP Verification Form --}}
        <form method="POST" action="{{ route('company.auth.otp-verify') }}" id="otp-verify-form">
            @csrf
            <input type="hidden" name="email" value="{{ session('otp_email') }}">
            <input type="hidden" name="otp_type" value="{{ session('otp_type') ?? 'registration' }}">
            <div class="login-wrap">
                <div class="login-left py-4 d-flex justify-content-center align-items-center bg-center bg-img"
                     data-bg-img="{{ asset('public/assets/admin-module/img/media/login-bg.png') }}">
                    <div class="tf-box d-flex flex-column gap-3 align-items-center justify-content-center p-4 py-sm-5 p-md-5 mx-md-5 mx-4">
                        <img class="login-logo mb-2"
                             src="{{ onErrorImage($logo, asset('storage/app/public/business') . '/' . $logo, asset('public/assets/admin-module/img/logo.png'), 'business/') }}"
                             alt="Logo">
                        <h2 class="text-center absolute-white">{{ translate('Verify Your') }}
                            <strong>{{ translate('Email') }}</strong></h2>
                    </div>
                </div>

                <div class="login-right-wrap">
                    <div class="login-right w-100 m-auto px-0 pb-5">
                        <div class="inner-div px-4">
                            <div class="text-center mb-30">
                                <h2 class="text-uppercase mb-3">{{ businessConfig('business_name')->value ?? null }}</h2>
                                <h3 class="mb-2">{{ translate('Verify OTP') }}</h3>
                                <p class="opacity-75">{{ translate('Please enter the 6-digit OTP sent to your email') }}</p>
                            </div>

                            <div class="mb-4">
                                <label class="mb-2">{{ translate('Enter OTP') }}</label>
                                <input type="text" name="otp" class="form-control" placeholder="------" required maxlength="6">
                            </div>

                            <button class="btn btn-primary radius-50 w-100 h-45 fw-semibold" type="submit">
                                {{ translate('Verify OTP') }}
                            </button>
                        </div>
                        <div class="text-center mt-3 d-flex justify-content-center align-items-center gap-3 flex-wrap">
    <a href="{{ route('company.auth.resend-otp', ['email' => session('otp_email')]) }}" class="btn btn-link p-0">
        {{ translate('Resend OTP') }}
    </a>
    <span class="text-muted">|</span>
    <a href="{{ route('company.auth.login.reset') }}" class="btn btn-outline-secondary">
        {{ translate('Back to Sign Up') }}
    </a>
</div>


                    </div>
                </div>
            </div>
        </form>
        
    @else
    <form action="{{ route('company.auth.register') }}" enctype="multipart/form-data" method="POST"
          id="register-form">
        @csrf
        <div class="login-wrap">
            <div class="login-left py-4 d-flex justify-content-center align-items-center bg-center bg-img "
                 data-bg-img="{{ asset('public/assets/admin-module/img/media/login-bg.png') }}">
                <div
                    class="tf-box d-flex flex-column gap-3 align-items-center justify-content-center p-4 py-sm-5 p-md-5 mx-md-5 mx-4 ">
                    <img class="login-logo mb-2" src="{{ onErrorImage(
                                        $logo,
                                        asset('storage/app/public/business') . '/' . $logo,
                                        asset('public/assets/admin-module/img/logo.png'),
                                        'business/',
                                    ) }}" alt="Logo">
                    <h2 class="text-center absolute-white">{{ translate('Join the') }}
                        <strong>{{ translate('Ride') }}</strong> {{ translate('Network') }}</h2>
                </div>
            </div>

            <div class="login-right-wrap">
                <div class="d-flex justify-content-end mt-2 me-2">
                    <span class="badge badge-success fz-12 opacity-75">
                        {{ translate('Software_Version') }} : {{ env('SOFTWARE_VERSION') }}
                    </span>
                </div>

                <div class="login-right w-100 m-auto px-0 pb-5">
                    <div class="inner-div px-4">
                        <div class="text-center mb-30">
                            <h2 class="text-uppercase mb-3">{{ businessConfig('first_name')->value ?? null }}</h2>
                            <h3 class="mb-2">{{ translate('Company Registration') }}</h3>
                            <p class="opacity-75">{{ translate('Create your account to get started') }}</p>
                        </div>

                        <!-- Business Name -->
                        <div class="mb-4">
                            <label class="mb-2">{{ translate('Business Name') }}</label>
                            <input type="text" name="first_name" class="form-control" placeholder="{{ translate('Enter Business Name') }}" required>
                        </div>

                        <!-- Business Phone + Email -->
                        <div class="mb-4 row gx-3">
                            <div class="col-md-6">
                                <label class="mb-2">{{ translate('Business Phone Number') }}</label>
<input id="business_phone" type="tel" name="phone" class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="mb-2">{{ translate('Business Email') }}</label>
                                <input type="email" name="email" class="form-control" placeholder="{{ translate('Enter Email') }}" required>
                            </div>
                        </div>

                        <!-- Business Address -->
                        <div class="mb-4">
                            <label class="mb-2">{{ translate('Business Address') }}</label>
                            <input type="text" name="business_address" class="form-control" placeholder="{{ translate('Enter Address') }}" required>
                        </div>
  <!-- Contact Person Name (Optional) -->
                        <div class="mb-4">
                            <label class="mb-2">{{ translate('Contact Person Name (Optional)') }}</label>
                            <input type="text" name="contact_person" class="form-control" placeholder="{{ translate('Enter Contact Person Name') }}">
                        </div>
                       <div class="mb-4 row gx-3">
    <div class="col-md-6 position-relative">
        <label class="mb-2">{{ translate('Password') }}</label>
        <div class="position-relative">
            <input id="password" type="password" name="password" class="form-control pe-5" placeholder="{{ translate('Enter Password') }}" required>
            <span onclick="togglePasswordVisibility('password', 'togglePasswordIcon')"
                  class="position-absolute top-0 end-0 h-100 d-flex align-items-center pe-3"
                  style="cursor: pointer;">
                <i id="togglePasswordIcon" class="fas fa-eye"></i>
            </span>
        </div>
    </div>
    <div class="col-md-6 position-relative">
        <label class="mb-2">{{ translate('Confirm Password') }}</label>
        <div class="position-relative">
            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control pe-5" placeholder="{{ translate('Confirm Password') }}" required>
            <span onclick="togglePasswordVisibility('password_confirmation', 'toggleConfirmIcon')"
                  class="position-absolute top-0 end-0 h-100 d-flex align-items-center pe-3"
                  style="cursor: pointer;">
                <i id="toggleConfirmIcon" class="fas fa-eye"></i>
            </span>
        </div>
    </div>
</div>



                        <!-- TIN Number + Registration Document -->
                        <div class="mb-4 row gx-3">
                            <div class="col-md-6">
                                <label class="mb-2">{{ translate('TIN Number') }}</label>
                                <input type="text" name="tin_number" class="form-control" placeholder="{{ translate('Enter TIN Number') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="mb-2">{{ translate('Business Registration Document') }}</label>
                                <input type="file" name="other_documents" class="form-control" required>
                            </div>
                        </div>


<div class="mb-4">
    <label class="mb-2 d-block">{{ translate('Fleet Type') }}</label>
    <div class="d-flex gap-3">
        <div class="form-check form-check-inline">
            <input class="form-check1-input" type="radio" name="fleet_type" id="taxi" value="taxi" required>
            <label class="form-check-label" for="taxi">{{ translate('Taxi') }}</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check1-input" type="radio" name="fleet_type" id="lh_vehicle" value="lh_vehicle">
            <label class="form-check-label" for="lh_vehicle">{{ translate('LH Vehicle') }}</label>
        </div>
        <div class="form-check form-check-inline">
            <input class="form-check1-input" type="radio" name="fleet_type" id="both" value="both">
            <label class="form-check-label" for="both">{{ translate('Both') }}</label>
        </div>
    </div>
</div>


                        <button class="btn btn-primary radius-50 text-capitalize fw-semibold w-100 justify-content-center h-45 align-items-center"
                                type="submit">
                            {{ translate('Register') }}
                        </button>

                        <div class="text-center mt-3">
                            <p class="mb-2">{{ translate('Already have an account?') }}</p>
                            <a href="{{ route('company.auth.login') }}" class="btn btn-outline-secondary radius-50 text-capitalize fw-semibold w-100 justify-content-center h-45">
                                {{ translate('Sign In') }}
                            </a>
                        </div>
                    </div>
                </div>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"></script>

<script>
    const phoneInput = document.querySelector("#business_phone");
    const iti = window.intlTelInput(phoneInput, {
        separateDialCode: true,
        initialCountry: "in", // India as default
        preferredCountries: ["in", "us", "gb"],
        utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js"
    });

    // On submit: Replace value with full number
    document.getElementById("register-form").addEventListener("submit", function () {
        phoneInput.value = iti.getNumber(); // example: +919876543210
    });

    function togglePasswordVisibility(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon = document.getElementById(iconId);

        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("fa-eye");
            icon.classList.add("fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("fa-eye-slash");
            icon.classList.add("fa-eye");
        }
    }
</script>
</body>

</html>
