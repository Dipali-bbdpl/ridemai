@section('title', translate('subscription_details'))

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
        <h2 class="fs-22 mb-3">{{ translate('subscription') }} #{{ $subscriptions->id }}</h2>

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
                                    <span class="text-muted">{{ translate('user') }} -</span>
                                    <span class="text-dark"> {{ $finduser->first_name .'  '. $finduser->last_name ?? '-'}}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('plan') }} -</span>
                                    <span class="text-dark">{{ $subscriptions->plan->name }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('transaction_id') }} -</span>
                                    <span class="text-dark">{{ $subscriptions->transaction_id }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('amount') }} -</span>
                                    <span class="text-dark">${{ number_format ($subscriptions->amount , 2)}} </span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('status') }} -</span>
                                    <span class="text-dark">{{ $subscriptions->status }} </span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('starts_at') }} -</span>
                                    <span class="text-dark">{{ $subscriptions->starts_at }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('end_at') }} -</span>
                                    <span class="text-dark">{{ $subscriptions->ends_at }}</span>
                                </div>
                                <div class="col-sm-6">
                                    <span class="text-muted">{{ translate('request_id') }} -</span>
                                    <span class="text-dark">{{ $subscriptions->request_id }}</span>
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
                                    <span class="text-muted">{{ translate('subscription status') }} -</span>
                                    <span class="badge bg-{{ $subscriptions->status ? 'success' : 'danger' }}">
                                        {{ $subscriptions->status ? translate('active') : translate('inactive') }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        

        <!-- Optional: Service Categories -->
      
       

    </div>
</div>
<!-- End Main Content -->
@endsection

@push('script')
@endpush
