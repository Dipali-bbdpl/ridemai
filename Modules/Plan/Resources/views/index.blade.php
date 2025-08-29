@php
    $layout = auth()->guard('company')->check()
        ? 'company::partials.master'
        : 'adminmodule::layouts.master';
@endphp
@extends($layout)

@section('title', translate('Plans'))
@section('content')

    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            @can('user_view')
                <div class="d-flex justify-content-between gap-3 align-items-center mb-4">
                    <h2 class="fs-22">
                        {{ translate('Plans_Analytical_Data') }}
                    </h2>
                    <div>
                        <select class="js-select plan-statistics">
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
                        {{ translate('plan_Analytical_Data') }}
                    </h2>
                    <div>
                        <select class="js-select plan-statistics">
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
            <h2 class="fs-22 mt-4 text-capitalize">{{ translate('Plans') }}</h2>
            <div class="row g-4">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-between align-items-center my-3 gap-3">
                        <ul class="nav nav--tabs p-1 rounded bg-white" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a href="{{ url()->current() }}?status=all"
                                   class="nav-link {{ !request()->has('status') || request()->get('status') =='all'? 'active' : '' }}">{{ translate('all') }}</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="{{ url()->current() }}?status=active"
                                   class="nav-link {{ request()->get('status') =='active' ? 'active' : '' }}">{{ translate('active') }}</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="{{ url()->current() }}?status=inactive"
                                   class="nav-link {{ request()->get('status') =='inactive' ? 'active' : '' }}">{{ translate('inactive') }}</a>
                            </li>
                        </ul>

                        <div class="d-flex align-items-center gap-2">
                            <span class="text-muted">{{ translate('total_plans') }} : </span>
                            <span class="text-primary fs-16 fw-bold"
                                  id="total_record_count">{{ $plans->total() }}</span>
                        </div>
                    </div>

                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="plan_all" role="tabpanel">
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
                                                <a href="{{ route('module.plan.index', ['status' => request('status')]) }}"
                                                   class="btn btn-outline-primary px-3" data-bs-toggle="tooltip"
                                                   data-bs-title="{{ translate('refresh') }}">
                                                    <i class="bi bi-arrow-repeat"></i>
                                                </a>

                                                <a href="{{ route('module.plan.trash') }}"
                                                   class="btn btn-outline-primary px-3" data-bs-toggle="tooltip"
                                                   data-bs-title="{{ translate('manage_Trashed_Data') }}">
                                                    <i class="bi bi-recycle"></i>
                                                </a>
                                            @endcan
                                            @can('user_log')
                                                <a href="{{ route('module.plan.log') }}"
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
                                                               href="{{ route('module.plan.export') }}?status={{ request()->get('status') ?? "all" }}&file=excel">{{ translate('excel') }}</a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            @endcan
                                            @can('user_add')
                                                <a href="{{ route('module.plan.create') }}" type="button"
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
                                                <th class="name">{{ translate('Plan Name') }}</th>
                                                <th class="contact-info">{{ translate('Free Trial') }}</th>
                                                <th class="profile-status">{{ translate('Duration') }}</th>
                                                <th class="level">{{ translate('Price') }}</th>   
                                                 <th class="earning">{{ translate('Created At') }}</th>                                            
                                                @can('user_edit')
                                                    <th class="status">{{ translate('status') }}</th>
                                                     @endcan
                                               
                                                   @can('user_edit')
                                                     <th class="text-center action">{{ translate('action') }}</th>
                                               @else
                                                <th class="text-center action">{{ translate('action') }}</th>
                                                 @endcan
                                            </tr>
                                            </thead>
                                            <tbody>
                                            @forelse($plans as $plan)
                                                <tr id="hide-row-{{ $plan->id }}" class="record-row">
                                                     <td>{{ $loop->iteration + $plans->firstItem() - 1 }}
                                                    <td class="name">
                                                        <strong>{{ $plan->label ?? $plan->name }}</strong>
                                                    </td>
                                                    <td class="contact-info">
                                                        
                                                       {{ $plan->free_trial }}
                                                    </td>

                                                    <td class="profile-status"> @if ($plan->duration == 1)
                                {{ __('Daily') }}
                            @elseif ($plan->duration == 7)
                                {{ __('Weekly') }}
                            @elseif ($plan->duration == 30)
                                {{ __('Monthly') }}
                            @elseif ($plan->duration == 365)
                                {{ __('Yearly') }}
                            @else
                                {{ __('Unknown') }}
                            @endif
                        </td>
                                                    <td class="level">${{ number_format($plan->price, 2) }}</td>
                                                    
                                                     <td>{{ $plan->created_at->format('Y-m-d H:i A') }}</td>
                                                    @can('user_edit')
                                                       

                                                      <td class="status">
    <label class="switcher">
        <input class="switcher_input status-change"
               data-url="{{ route('module.plan.toggle-status', ['id' => $plan->id]) }}"
               id="{{ $plan->id }}"
               type="checkbox"
               {{ $plan->status ? 'checked' : '' }}>
        <span class="switcher_control"></span>
    </label>
</td>

                                                        @endcan
                                                       
                                                  
                                                    <td class="action">
                                                        <div
                                                            class="d-flex justify-content-center gap-2 align-items-center">
                                                            @can('user_log')
                                                                <a type="button"
                                                                   class="btn btn-outline-primary btn-action"
                                                                   href="{{ route('module.plan.log') }}?id={{ $plan->id }}">
                                                                    <i class="bi bi-clock-fill"></i>
                                                                </a>
                                                               
                                                            @endcan
                                                            @can('user_edit')
                                                                <a href="{{ route('module.plan.edit', $plan->id) }}"
                                                                   class="btn btn-outline-success btn-action">
                                                                    <i class="bi bi-pen"></i>
                                                                </a>
                                                                @else
                                                                   <a href=""
                                                                   class="btn btn-outline-success btn-action">
                                                                    <i class="bi bi-pen"></i>
                                                                </a>
                                                            @endcan
                                                            @can('user_view')
                                                                <a href="{{ route('module.plan.show', ['id' => $plan->id]) }}"
                                                                   class="btn btn-outline-info btn-action">
                                                                    <i class="bi bi-eye-fill"></i>
                                                                </a>
                                                                  @else
                                                                   <a href="{{ route('company.driver.show', ['id' => $plan->id]) }}"
                                                                   class="btn btn-outline-info btn-action">
                                                                    <i class="bi bi-eye-fill"></i>
                                                                </a>
                                                            @endcan

                                                             @can('user_delete')
                                                                    
                                                                        <button data-id="delete-{{ $plan->id }}"
                                                                                data-message="{{ translate('want_to_delete_this_plan?') }}"
                                                                                data-type="plan"
                                                                                type="button"
                                                                                class="btn btn-outline-danger btn-action form-alert">
                                                                            <i class="bi bi-trash-fill"></i>
                                                                        </button>
                                                                        <form
                                                                            action="{{ route('module.plan.delete', ['plan' => $plan->id]) }}"
                                                                            method="post" id="delete-{{ $plan->id }}">
                                                                            @csrf
                                                                            @method('delete')
                                                                        </form>
                                                            @endcan
                                                        </div>
                                                    </td>
                                                </tr>
                                            @empty
                                                <tr>
                                                    <td colspan="14">
                                                        <div
                                                            class="d-flex flex-column justify-content-center align-items-center gap-2 py-3">
                                                            <img
                                                                src="{{ asset('public/assets/admin-module/img/empty-icons/no-data-found.svg') }}"
                                                                alt="" width="100">
                                                            <p class="text-center">{{translate('no_data_available')}}</p>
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
                                            {!! $plans->links() !!}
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

        const planStatisticsRoute = @json(
            auth('company')->check()
                ? route('company.driver.statistics')
                : route('module.plan.statistics')
        );

        $(".plan-statistics").on('change', function () {
            let dateRange = $(this).val();
            loadPartialView(planStatisticsRoute + '?date_range=' + dateRange, '#statistics');
        });

        // Load initial data on page load
        loadPartialView(planStatisticsRoute + '?date_range=all_time', '#statistics');
    </script>
<script>
    let currentCheckbox = null;
    let currentStatus = null;
    let currentUrl = null;

    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.switcher_input ').forEach(function (checkbox) {
            checkbox.addEventListener('change', function (e) {
                // Prevent immediate status change
                e.preventDefault();
                this.checked = !this.checked; // revert immediately

                currentCheckbox = this;
                currentStatus = this.checked ? 1 : 0;
                currentUrl = this.dataset.url;

                // Show popup
                document.getElementById('statusConfirmPopup').style.display = 'flex';
            });
        });

       
            // Hide popup
            document.getElementById('statusConfirmPopup').style.display = 'none';

            // Apply status visually
            currentCheckbox.checked = currentStatus === 1;

            // Send request
            fetch(currentUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    id: currentCheckbox.id,
                    status: currentStatus
                })
            })
            .then(response => response.json())
            .then(data => {
                console.log("Status updated:", data);
            })
            .catch(error => {
                console.error("Error:", error);
                currentCheckbox.checked = !currentStatus;
            });
        });

        document.getElementById('confirmNoBtn').addEventListener('click', function () {
            // Hide popup
            document.getElementById('statusConfirmPopup').style.display = 'none';
            // Revert checkbox
            currentCheckbox.checked = !currentStatus;
        });
    });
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

