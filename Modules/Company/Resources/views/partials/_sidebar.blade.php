<aside class="aside">
    <!-- Aside Header -->
    <div class="aside-header">
        <!-- Logo -->
        <a href="{{route('company.dashboard')}}" class="logo d-flex gap-2">
            <img width="115"
                src="{{$logo ? asset("storage/app/public/business/" . $logo) : asset('public/assets/admin-module/img/logo.png')}}"
                alt="" class="main-logo">
        </a>
        <!-- End Logo -->

        <!-- Aside Toggle Menu Button -->
        <button class="toggle-menu-button aside-toggle bg-white p-0 dark-color">
            <i class="bi bi-chevron-left"></i>
        </button>
        <!-- End Aside Toggle Menu Button -->
    </div>
    <!-- End Aside Header -->

    <!-- Aside Body -->
    @auth('company')
        <div class="position-relative flex-grow-1">
            <div class="aside-body" data-trigger="scrollbar">
                <div class="user-profile media gap-3 align-items-center my-3">
                    <div class="avatar rounded-circle">
                        <img class="fit-object dark-support rounded-circle" src="{{ onErrorImage(
            auth('company')->user()?->profile_image,
            asset('storage/app/public/employee/profile') . '/' . auth('company')->user()?->profile_image,
            asset('public/assets/admin-module/img/user.png'),
            'employee/profile/'
        ) }}" alt="">
                    </div>
                    <div class="media-body ">
                        <div class="card-title word-break fw-bold">{{ auth('company')->user()?->email }}</div>
                        <span class="card-text">{{ auth('company')->user()?->user_type }}</span>
                    </div>
                </div>
    @endauth
            <ul class="main-nav nav">
                <li class="nav-category" title="{{ translate('dashboard') }}">
                    {{ translate('dashboard') }}
                </li>
                <li class="{{Request::is('company') ? 'active open' : ''}}">
                    <a href="{{route('company.dashboard')}}">
                        <i class="bi bi-grid-fill"></i>
                        <span class="link-title">{{ translate('dashboard') }}</span>
                    </a>
                </li>
               <li class="{{Request::is('company/fleet-map/*') ?'active open':''}}">
                        <a href="{{route('company.fleet-map','all-driver')}}">
                            <i class="bi bi-pin-map"></i>
                            <span class="link-title">{{ translate('Fleet View') }}</span>
                        </a>
                    </li>
                <!----------------- Start Trip Management ------------------------>
                <li class="nav-category" title="{{ translate('trip_management')}}">{{ translate('trip_management')}}
                </li>
                <li
                    class="{{ Request::is('company/trip/log') || Request::is('company/trip/list/*') || Request::is('company/trip/details/*') ? 'active sub-menu-opened' : '' }} text-capitalize">
                    <a href="#">
                        <i class="bi bi-car-front"></i>
                        <span class="link-title">{{ translate('trips') }}</span>
                    </a>
                    <ul class="nav flex-column sub-menu text-capitalize">
                        <li
                            class="{{ Request::is('company/trip/list/all') || (Request::is('company/trip/details/*') && Request::get('type') == 'all') ? 'active open' : '' }}">
                            <a href="{{route('company.trip.index', ['all'])}}">
                                <i class="bi bi-car-front-fill"></i>
                                <span class="link-title">{{ translate('all_trip')}} </span> <span
                                    class="badge badge-primary float-end">{{$tripCount['all']}}</span>
                            </a>
                        </li>
                        <li
                            class="{{ Request::is('company/trip/list/pending') || (Request::is('company/trip/details/*') && Request::get('type') == PENDING) ? 'active open' : '' }}">
                            <a href="{{route('company.trip.index', [PENDING])}}">
                                <i class="bi bi-cloud-haze2-fill"></i>
                                <span class="link-title">{{ translate(PENDING)}}</span>
                                <span class="badge badge-primary float-end">{{$tripCount['pending']}}</span>
                            </a>
                        </li>
                        <li
                            class="{{ Request::is('company/trip/list/accepted') || (Request::is('company/trip/details/*') && Request::get('type') == ACCEPTED) ? 'active open' : '' }}">
                            <a href="{{route('company.trip.index', [ACCEPTED])}}">
                                <i class="bi bi-cloud-check-fill"></i>
                                <span class="link-title">{{ translate(ACCEPTED)}}</span>
                                <span class="badge badge-primary float-end">{{$tripCount['accepted']}}</span>
                            </a>
                        </li>
                        <li
                            class="{{ Request::is('company/trip/list/ongoing') || (Request::is('company/trip/details/*') && Request::get('type') == ONGOING) ? 'active open' : '' }}">
                            <a href="{{route('company.trip.index', [ONGOING])}}">
                                <i class="bi bi-clipboard-fill"></i>
                                <span class="link-title">{{ translate(ONGOING)}}</span>
                                <span class="badge badge-primary float-end">{{$tripCount['ongoing']}}</span>
                            </a>
                        </li>
                        <li
                            class="{{ Request::is('company/trip/list/completed') || (Request::is('company/trip/details/*') && Request::get('type') == COMPLETED) ? 'active open' : '' }}">
                            <a href="{{route('company.trip.index', [COMPLETED])}}">
                                <i class="bi bi-clipboard-check-fill"></i>
                                <span class="link-title">{{ translate(COMPLETED)}}</span>
                                <span class="badge badge-primary float-end">{{$tripCount['completed']}}</span>
                            </a>
                        </li>
                        <li
                            class="{{ Request::is('company/trip/list/cancelled') || (Request::is('company/trip/details/*') && Request::get('type') == CANCELLED) ? 'active open' : '' }}">
                            <a href="{{route('company.trip.index', [CANCELLED])}}">
                                <i class="bi bi-cloud-minus-fill"></i>
                                <span class="link-title">{{ translate(CANCELLED)}}</span>
                                <span class="badge badge-primary float-end">{{$tripCount['cancelled']}}</span>
                            </a>
                        </li>
                        <li
                            class="{{ Request::is('company/trip/list/returning') || (Request::is('company/trip/details/*') && Request::get('type') == RETURNING) ? 'active open' : '' }}">
                            <a href="{{route('company.trip.index', [RETURNING])}}">
                                <i class="bi bi-cloud-minus-fill"></i>
                                <span class="link-title">{{ translate(RETURNING)}}</span>
                                <span class="badge badge-primary float-end">{{$tripCount['returning']}}</span>
                            </a>
                        </li>
                        <li
                            class="{{ Request::is('company/trip/list/returned') || (Request::is('company/trip/details/*') && Request::get('type') == RETURNED) ? 'active open' : '' }}">
                            <a href="{{route('company.trip.index', [RETURNED])}}">
                                <i class="bi bi-cloud-minus-fill"></i>
                                <span class="link-title">{{ translate(RETURNED)}}</span>
                                <span class="badge badge-primary float-end">{{$tripCount['returned']}}</span>
                            </a>
                        </li>
                    </ul>

                </li>

                
                <!----------------- End Trip Management ------------------------>

                <!---------- Start User Management --------------->
                <li class="nav-category" title="{{ translate('driver_management')}}">{{ translate('driver_management')}}
                </li>
                <li class="{{Request::is('company/driver/level*')? 'active sub-menu-opened' : ''}}">
                </li>
                <li
                    class="has-sub-item {{Request::is('company/driver') || Request::is('company/driver/create') || Request::is('company/driver/edit/*') || Request::is('company/driver/show*') || Request::is('company/driver/trash')
    || Request::is('company/driver/edit/*') || Request::is('company/driver/profile-update-request-list') || Request::is('admin/driver/log*') || Request::is('company/driver/cash*') ? 'active sub-menu-opened' : ''}}">
                    <a href="#">
                        <i class="bi bi-people-fill"></i>
                        <span class="link-title text-capitalize">{{ translate('driver_setup')}}</span>
                    </a>
                    <!-- Sub Menu -->
                    <ul class="nav sub-menu">
                        <li
                            class="{{Request::is('company/driver') || Request::is('company/driver/edit/*') || Request::is('company/driver/log*') || Request::is('company/driver/cash*') ? 'active open' : ''}}">
                            <a class="text-capitalize" href="{{route('company.driver.index')}}">
                                <i class="bi bi-dash-lg"></i>
                                {{translate('driver_list')}}
                            </a>
                        </li>
                        <li class="{{Request::is('company/driver/create') ? 'active open' : ''}}">
                            <a class="text-capitalize" href="{{route('company.driver.create')}}">
                                <i class="bi bi-dash-lg"></i>
                                {{translate('add_new_driver')}}
                            </a>
                        </li>

                    </ul>
                    
                </li>
                <!---------- Start Vehicle Management --------------->

                <li class="nav-category" title="{{ translate('vehicles_management') }}">
                    {{ translate('vehicles_management') }}
                </li>

                <li
                    class="{{Request::is('company/vehicle/log') || Request::is('admin/vehicle') || Request::is('company/vehicle/show*') || Request::is('admin/vehicle/edit*')?'active open':''}}">
                    <a href="{{ route('company.vehicle.index') }}">
                        <i class="bi bi-car-front-fill"></i>
                        <span class="link-title text-capitalize">{{ translate('vehicle_list') }}</span>
                    </a>
                </li>


                <li class="{{Request::is('company/vehicle/create') ?'active open':''}}">
                    <a href="{{ route('company.vehicle.create') }}">
                        <i class="bi bi-truck-front-fill"></i>
                        <span class="link-title text-capitalize">{{ translate('add_new_vehicle') }}</span>
                    </a>
                </li>
                <!---------- End Vehicle Management --------------->

                @if(\Illuminate\Support\Facades\Gate::any(['chatting_view']))
                <!---------- Start Help and Support Management --------------->
                <li class="nav-category" title="{{ translate('help_&_support') }}">{{ translate('help_&_support') }}
                </li>
                <li class="{{Request::is('admin/chatting*') ?'active open':''}}">
                    <a href="{{route('admin.chatting')}}">
                        <i class="bi bi-chat-left-dots"></i>
                        <span class="link-title">{{ translate('chatting') }}</span>
                    </a>
                </li>
                <!---------- End Help and Support Management --------------->
                @endif

            </ul>
            <!-- End Nav -->
        </div>
    </div>
    <!-- End Aside Body -->
</aside>

@push('script')
    <script src="{{asset('public/assets/admin-module/js/admin-module/sidebar.js')}}"></script>
@endpush