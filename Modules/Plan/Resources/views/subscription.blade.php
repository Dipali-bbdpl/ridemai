@php
    $layout = auth()->guard('company')->check()
        ? 'company::partials.master'
        : 'adminmodule::layouts.master';
@endphp
@extends($layout)

@section('title', translate('Subscription'))
@section('content')

    <!-- Main Content -->
     <div class="main-content">
        <div class="container-fluid">
            @can('user_view')
                <div class="d-flex justify-content-between gap-3 align-items-center mb-4">
                    <h2 class="fs-22">
                        {{ translate('Subscription_Analytical_Data') }}
                    </h2>
                    <div>
                        <select class="js-select driver-statistics">
                            <option value="{{ALL_TIME}}" selected>{{ translate(ALL_TIME) }} </option>
                            <option value="{{TODAY}}">{{ translate(TODAY) }} </option>
                            <option value="{{THIS_WEEK}}">{{ translate(THIS_WEEK) }} </option>
                            <option value="{{THIS_MONTH}}">{{ translate(THIS_MONTH) }} </option>
                            <option value="{{THIS_YEAR}}">{{ translate(THIS_YEAR) }} </option>
                        </select>
                    </div>
                </div>
                <div id="statistics">
                </div>
            @else
                <div class="d-flex justify-content-between gap-3 align-items-center mb-4">
                    <h2 class="fs-22">
                        {{ translate('driver_Analytical_Data') }}
                    </h2>
                    <div>
                        <select class="js-select driver-statistics">
                            <option value="{{ALL_TIME}}" selected>{{ translate(ALL_TIME) }} </option>
                            <option value="{{TODAY}}">{{ translate(TODAY) }} </option>
                            <option value="{{THIS_WEEK}}">{{ translate(THIS_WEEK) }} </option>
                            <option value="{{THIS_MONTH}}">{{ translate(THIS_MONTH) }} </option>
                            <option value="{{THIS_YEAR}}">{{ translate(THIS_YEAR) }} </option>
                        </select>
                    </div>
                </div>
                <div id="statistics">
                </div>
            @endcan
            <h2 class="fs-22 mt-4 text-capitalize">{{ translate('Subscription') }}</h2>
            <div class="row g-4">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-between align-items-center my-3 gap-3">
                        <ul class="nav nav--tabs p-1 rounded bg-white" role="tablist">
                           <li class="nav-item">
    <a href="{{ request()->fullUrlWithQuery(['status' => 'all']) }}"
        class="nav-link {{ request()->get('status', 'all') === 'all' ? 'active' : 'expired' }}">All</a>
</li>
<li class="nav-item">
    <a href="{{ request()->fullUrlWithQuery(['status' => 'active']) }}"
        class="nav-link {{ request()->get('status') === 'active' ? 'active' : '' }}">Active</a>
</li>
<li class="nav-item">
    <a href="{{ request()->fullUrlWithQuery(['status' => 'pending']) }}"
        class="nav-link {{ request()->get('status') === 'pending' ? 'active' : '' }}">Pending</a>
</li>
<li class="nav-item">
    <a href="{{ request()->fullUrlWithQuery(['status' => 'expired']) }}"
        class="nav-link {{ request()->get('status') === 'expired' ? 'active' : '' }}">Expired</a>
</li>

                        </ul>

                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted">{{ translate('total_subscription') }} : </span>
                            <span class="text-primary fs-16 fw-bold"
                                  id="total_record_count">{{ $subscriptions->total() }}</span>
                        </div>
                    </div>

                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="subscription_all" role="tabpanel">
                            <div class="card">
                                <div class="card-body">
                                    <div class="table-top d-flex flex-wrap gap-10 justify-content-between">
                                        <form action="javascript:;" method="GET"
                                              class="search-form search-form_style-two">
                                            <div class="input-group search-form__input_group">
                                                <span class="search-form__icon">
                                                    <i class="bi bi-search"></i>
                                                </span>
                                                <input type="search" name="search"
                                                       value="{{ request()->get('search') }}"
                                                       id="search" class="theme-input-style search-form__input"
                                                       placeholder="{{ translate('search_here_by_name') }}">
                                            </div>
                                            <button type="submit" class="btn btn-primary search-submit"
                                                    data-url="{{ url()->full() }}">{{ translate('search') }}</button>
                                        </form>

                                        <div class="d-flex flex-wrap gap-3">
                                            @can('super-admin')
                                                <a href="{{ route('module.plan.subscription.index', ['status' => request('status')]) }}"
                                                   class="btn btn-outline-primary px-3" data-bs-toggle="tooltip"
                                                   data-bs-title="{{ translate('refresh') }}">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </a>

                                               
                                            @endcan
                                            @can('user_log')
                                                <a href="{{ route('module.plan.subscription.log') }}"
                                                   class="btn btn-outline-primary px-3" data-bs-toggle="tooltip"
                                                   data-bs-title="{{ translate('view_Log') }}">
                                                    <i class="bi bi-clock-fill"></i>
                                                </a>
                                            @endcan
                                            @can('user_export')
                                                <div class="dropdown">
                                                    <button type="button" class="btn btn-outline-primary"
                                                            data-bs-toggle="dropdown">
                                                        <i class="bi bi-download"></i>
                                                        {{ translate('download') }}
                                                        <i class="bi bi-caret-down-fill"></i>
                                                    </button>
                                                    <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                                                        <li><a class="dropdown-item"
                                                               href="{{ route('module.plan.subscription.export') }}?status={{ request()->get('status') ?? "all" }}&file=excel">{{ translate('excel') }}</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                                
                                            @endcan
                                            @can('user_add')
                                                <a href="{{ route('module.plan.subscription.create') }}" type="button"
                                                   class="btn btn-primary text-capitalize">
                                                    <i class="bi bi-plus fs-16"></i> {{ translate('add_plan') }}
                                                </a>
                                            @endcan
                                        </div>
                                    </div>

                                    <div class="table-responsive mt-3">
                                        <table class="table table-borderless align-middle table-hover">
                                            <thead class="table-light align-middle text-capitalize">
                                            <tr>
                                                    <th>{{ translate('SL') }}</th>
                                                    <th>{{ translate('User') }}</th>
                                                    <th>{{ translate('Plan Name') }}</th>
                                                    <th>{{ translate('Transaction ID') }}</th>
                                                    <th>{{ translate('Amount') }}</th>
                                                     <th>{{ translate('Subscription Status ') }}</th>
                                                    <th>{{ translate('Starts At') }}</th>
                                                    <th>{{ translate('Ends At') }}</th>
                                                    <th>{{ translate('Created At') }}</th>
                                                      <th>{{ translate('PDF') }}</th>
                                                       <th>{{ translate('Status') }}</th>
                                                        <th>{{ translate('Action') }}</th>
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @forelse($subscriptions as $key => $subscription)
                                                    <tr>
                                                        <td>{{ $loop->iteration + $subscriptions->firstItem() - 1 }}</td>
                                                        @php
                $user = $subscription->user ?? ($users[$subscription->user_id] ?? null);
            @endphp

            <td>
                <strong>
                    {{ $user?->first_name ?? '-' }} {{ $user?->last_name ?? '' }}
                </strong>
            </td>
                                                        </td>
                                                        <td><strong>{{ $subscription->plan->name ?? '-' }}</strong></td>
                                                        <td>{{ $subscription->transaction_id }}</td>
                                                        
                                                        <td>${{ number_format($subscription->amount, 2) }}</td>
                                                       @php
    $status = $subscription->status;
    $style = match ($status) {
        'active' => 'background-color: #28a745; color: white;',  // green
        'pending' => 'background-color: #FFD700; color: black;', // gold
        default => 'background-color: #020c14ff; color: white;',   // gray
    };
@endphp
                 
     <td>
                 

              <span class="badge" style="{{ $style }}">{{ ucfirst($status) }}</span>
                 </td>


                                                        <td>{{ $subscription->starts_at }}</td>
                                                        <td>{{ $subscription->ends_at }}</td>
                                                        <td>{{ $subscription->created_at->format('Y-m-d H:i A') }}</td>

                                                          <td><a target="_blank"
                                href="{{ route('module.plan.subscription.invoice', $subscription->id) }}?file=pdf"
                                class="btn-link text-primary text-capitalize">
                                    <i class="bi bi-file-earmark-arrow-down"></i>
                                    {{ translate('download_invoice') }}
                                </a>
                    </td>
                     <td class="status">
    <label class="switcher">
        <input class="switcher_input status-change"
               data-url="{{ route('module.plan.subscription.toggle-status', ['id' => $subscription->id]) }}"
               id="{{ $subscription->id }}"
               type="checkbox"
               {{ $subscription->subscription_status ? 'checked' : '' }}>
        <span class="switcher_control"></span>
    </label>
</td>
                    <td class="action">
                                                        <div
                                                            class="d-flex justify-content-center gap-2 align-items-center">
                                                            @can('user_log')
                                                                <a type="button"
                                                                   class="btn btn-outline-primary btn-action"
                                                                   href="{{ route('module.plan.subscription.log') }}?id={{ $subscription->id }}">
                                                                    <i class="bi bi-clock-fill"></i>
                                                                </a>
                                                               
                                                            @endcan
                                                           
                                                            @can('user_view')
                                                                <a href="{{ route('module.plan.subscription.show', ['id' => $subscription->id]) }}"
                                                                   class="btn btn-outline-info btn-action">
                                                                    <i class="bi bi-eye-fill"></i>
                                                                </a>
                                                                  @else
                                                                   <a href="{{ route('company.driver.show', ['id' => $subscription->id]) }}"
                                                                   class="btn btn-outline-info btn-action">
                                                                    <i class="bi bi-eye-fill"></i>
                                                                </a>
                                                            @endcan

                                                          
                                                        </div>
                                                    </td>
                </tr>

                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="11">
                                                            <div
                                                                class="d-flex flex-column justify-content-center align-items-center gap-2 py-3">
                                                                <img src="{{ asset('public/assets/admin-module/img/empty-icons/no-data-found.svg') }}"
                                                                    alt="" width="100">
                                                                <p class="text-center">{{ translate('no_data_available') }}</p>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>

                                        </table>
                                    </div>

                                    <div
                                        class="table-bottom d-flex flex-column flex-sm-row justify-content-sm-between align-items-center gap-2">
                                        <p class="mb-0"></p>

                                        <div
                                            class="d-flex flex-wrap align-items-center justify-content-center justify-content-sm-end gap-3 gap-sm-4">
                                            <div class="d-flex align-items-center gap-1">
                                            </div>
                                            {!! $subscriptions->links() !!}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Main Content -->

@endsection


@push('script')
    <script>
        "use strict";

        const driverStatisticsRoute = @json(
            auth('company')->check()
            ? route('company.driver.statistics')
            : route('module.plan.subscription.statistics')
        );

        $(".driver-statistics").on('change', function () {
            let dateRange = $(this).val();
            loadPartialView(driverStatisticsRoute + '?date_range=' + dateRange, '#statistics');
        });

        // Load initial data on page load
        loadPartialView(driverStatisticsRoute + '?date_range=all_time', '#statistics');
    </script>
 
    <script>
        $(document).on('click', '.delete-button', function (e) {
            e.preventDefault();

            const formId = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(formId).submit();
                }
            });
        });

    </script>
@endpush

