
@auth('company')
<header class="header fixed-top">
    <div class="container-fluid">
        <div class="row align-items-center justify-content-between">
            <div class="col-2">
                <!-- Header Menu -->
                <div class="header-toogle-menu d-xl-none">
                    <button class="toggle-menu-button aside-toggle border-0 bg-transparent p-0 dark-color">
                        <i class="bi bi-list fs-3"></i>
                    </button>
                </div>
                <!-- End Header Menu -->
            </div>
            <div class="col-10">
                <!-- Header Right -->
                <div class="header-right">
                    <ul class="nav justify-content-end align-items-center gap-30">

                        {{-- Language Selector --}}
                        <li>
                            <div class="messages">
                                @php($languages = businessConfig(SYSTEM_LANGUAGE)?->value ?? [['code' => 'en']])
                                <a href="#" class="header-icon count-btn" data-bs-toggle="dropdown">
                                    <img class="dark-support"
                                         src="{{ asset('public/assets/admin-module/img/language.png') }}"
                                         height="24px" width="24px" alt="language">
                                </a>
                                <ul class="dropdown-menu dropdown-menu-right">
                                    <li class="d-flex flex-column gap-2">
                                        @foreach($languages as $language)
                                            <a href="{{ route('lang', [$language['code']]) }}"
                                               class="dropdown-item media gap-3 align-items-center {{ session('locale') === $language['code'] ? 'active' : '' }}">
                                                <div class="media-body">
                                                    <span class="card-text fz-12">{{ $language['code'] }}</span>
                                                </div>
                                            </a>
                                        @endforeach
                                    </li>
                                </ul>
                            </div>
                        </li>

                        {{-- Notification (if applicable) --}}
                        <li>
                            <div class="notification" id="notification"></div>
                        </li>

                        {{-- Company User Info --}}
                        <li>
                            <div class="user mt-n1">
                                <a href="#" class="avatar avatar-sm rounded-circle" data-bs-toggle="dropdown">
                                    <img src="{{ onErrorImage(
                                        auth('company')->user()?->profile_image,
                                        asset('storage/app/public/employee/profile') . '/' . auth('company')->user()?->profile_image,
                                        asset('public/assets/admin-module/img/user.png'),
                                        'employee/profile/'
                                    ) }}" alt="" loading="lazy" class="fit-object rounded-circle">
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <a href="{{ route('company.settings') }}"
                                       class="dropdown-item-text media gap-3 align-items-center">
                                        <div class="avatar avatar-sm rounded-circle"></div>
                                        <div class="media-body">
                                            <h6 class="card-title">{{ auth('company')->user()?->first_name }}</h6>
                                            <span class="card-text">{{ auth('company')->user()?->email }}</span>
                                        </div>
                                    </a>
                                    <a class="dropdown-item" href="{{ route('company.settings') }}">
                                        <span class="text-truncate" title="Settings">{{ translate('settings') }}</span>
                                    </a>
                                    <a class="dropdown-item" href="{{ route('company.logout') }}">
                                        <span class="text-truncate text-capitalize" title="Sign Out">{{ translate('sign_out') }}</span>
                                    </a>
                                </div>
                            </div>
                        </li>

                    </ul>
                </div>
                <!-- End Header Right -->
            </div>
        </div>
    </div>
</header>
@endauth
