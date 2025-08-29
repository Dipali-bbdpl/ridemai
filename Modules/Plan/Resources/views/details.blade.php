@section('title', translate('plan_details'))

@php
    $layout = auth()->guard('company')->check()
        ? 'company::partials.master'
        : 'adminmodule::layouts.master';
@endphp
@extends($layout)

@push('css_or_js')
@endpush

@section('content')
<!-- Main Content -->
<div class="main-content">
    <div class="container-fluid">
        <h2 class="fs-22 mb-3">{{ translate('plan') }} #{{ $plan->id }}</h2>

        <!-- Plan Info Card -->
        <div class="card border analytical_data mb-3">
            <div class="card-body">
                <div class="row gy-4">
                    <div class="col-lg-6">
                        <div class="">
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-4">
                                <h5 class="d-flex align-items-center gap-2 text-primary">
                                    <i class="bi bi-file-earmark-text"></i>
                                    {{ translate('plan_information') }}
                                </h5>
                            </div>

                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('name') }} -</span>
                                    <span class="text-dark">{{ $plan->name }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('label') }} -</span>
                                    <span class="text-dark">{{ $plan->label }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('price') }} -</span>
                                    <span class="text-dark">${{ number_format($plan->price, 2) }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('duration') }} -</span>
                                    <span class="text-dark">{{ $plan->duration }} {{ translate('days') }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('free_trial') }} -</span>
                                    <span class="text-dark">{{ $plan->free_trial }} {{ translate('days') }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('commission_rate') }} -</span>
                                    <span class="text-dark">{{ $plan->commission_rate }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status and Features -->
                    <div class="col-lg-6">
                        <div class="">
                            <div class="d-flex align-items-start justify-content-between gap-2 mb-4">
                                <h5 class="d-flex align-items-center gap-2">
                                    <i class="bi bi-check-circle-fill text-primary"></i>
                                    {{ translate('features_status') }}
                                </h5>
                            </div>

                            <div class="row g-2">
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('priority_dispatch') }} -</span>
                                    <span class="text-dark">{{ $plan->priority_dispatch ? translate('enabled') : translate('disabled') }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('recommended') }} -</span>
                                    <span class="text-dark">{{ $plan->recommended ? translate('yes') : translate('no') }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('frontend_show') }} -</span>
                                    <span class="text-dark">{{ $plan->frontend_show ? translate('yes') : translate('no') }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('status') }} -</span>
                                    <span class="badge bg-{{ $plan->status ? 'success' : 'danger' }}">
                                        {{ $plan->status ? translate('active') : translate('inactive') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Description -->
        <div class="card border analytical_data mb-3">
            <div class="card-body">
                <h5 class="text-primary mb-3 d-flex gap-2 align-items-center">
                    <i class="bi bi-journal-text"></i> {{ translate('plan_description') }}
                </h5>
                <p class="mb-0">{!! nl2br(e($plan->description)) !!}</p>
            </div>
        </div>

        <!-- Optional: Service Categories -->
        @php
            $categories = is_array($plan->service_categories)
                ? $plan->service_categories
                : json_decode($plan->service_categories, true);
        @endphp

        @if(!empty($categories))
        <div class="card border analytical_data mb-3">
            <div class="card-body">
                <h5 class="text-primary mb-3 d-flex gap-2 align-items-center">
                    <i class="bi bi-tags-fill"></i> {{ translate('service_categories') }}
                </h5>
                <div class="d-flex flex-wrap gap-2">
                    @foreach($categories as $cat)
                        <span class="badge bg-secondary text-capitalize">{{ $cat }}</span>
                    @endforeach
                </div>
            </div>
        </div>
        @endif

    </div>
</div>
<!-- End Main Content -->
@endsection

@push('script')
@endpush
