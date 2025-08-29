@section('title', translate('dashboard'))

@extends('company::partials.master')

@push('css_or_js')
    <link rel="stylesheet" href="{{asset('public/assets/admin-module/plugins/apex/apexcharts.css')}}"/>
@endpush

@section('content')
    <div class="main-content">
        <div class="container-fluid">
            <div class="row align-items-center mb-3 g-2">
                <div class="col-12">
                    <div class="media gap-3">
                        <img width="38" src="{{asset('public/assets/admin-module/img/media/car.png')}}" loading="eager"
                             alt="">
                        <div class="media-body text-dark">
                            <h4 class="mb-1">{{ translate('welcome')}} </h4>
                            <p class="fs-12 text-capitalize">{{ translate('monitor_your')}}
                                <strong>{{ getSession('business_name') ?? 'DriveMond' }}</strong> {{ translate('business_statistics')}}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            
           
                <div class="row gy-4">
                    <div class="col-md-7">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="card">
                                    <div class="p-30">
                                        <div class="d-flex flex-column gap-2">
                                            <div class="level-status fs-5 p-2 bg-info w-48 aspect-1 mb-3">
                                                <img width="24"
                                                     src="{{asset('public/assets/admin-module/img/svg/driver2.svg')}}"
                                                     class="svg" alt="">
                                            </div>
                                           <h3 class="fs-24">{{ abbreviateNumber($totalActiveVehicles) }}</h3> <!-- For total vehicles -->
                                            <div class="title-color text-capitalize">{{ translate('Total Active Vehicles')}}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="card">
                                    <div class="p-30">
                                        <div class="d-flex flex-column gap-2">
                                            <div class="level-status text-white fs-5 p-2 w-48 aspect-1 mb-3">
                                                
                                                      <img src="{{asset('public/assets/admin-module/img/svg/user-grp.svg')}}"
                                                     class="svg" alt="">
                                            </div>
                                            <h3 class="fs-24">{{ abbreviateNumber($drivers) }}</h3> <!-- For total active drivers -->
                                            <div class="title-color text-capitalize">{{ translate('Total Active Drivers')}}</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                          <div class="col-sm-6">
                                <div class="card">
                                    <div class="p-30">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="level-status fs-5 p-2 bg-success w-48 aspect-1">
                                                <img src="{{asset('public/assets/admin-module/img/svg/ride-sharing.svg')}}" class="svg" alt="">
                                            </div>
                                            <div>
                                                <h3 class="fs-20">
                                                   
                                                    <small class="fw-normal fs-14">{{translate('Car ')}}</small>
                                                </h3>
                                              <h3 class="fs-24">{{ abbreviateNumber($activeCars) }}</h3> <!-- For active cars -->
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="level-status fs-5 p-2 bg-purple w-48 aspect-1">
                                                <img src="{{asset('public/assets/admin-module/img/svg/parcel.svg')}}" class="svg" alt="">
                                            </div>
                                            <div>
                                                <h3 class="fs-20">
                                                   
                                                    <small class="fw-normal fs-14">{{translate('Bike ')}}</small>
                                                </h3>
                                                 <h3 class="fs-24">{{ abbreviateNumber($activeBikes) }}</h3> <!-- For active bikes -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="card">
                                    <div class="p-30">
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="level-status fs-5 p-2 bg-success w-48 aspect-1">
                                                <img src="{{asset('public/assets/admin-module/img/svg/ride-sharing.svg')}}" class="svg" alt="">
                                            </div>
                                            <div>
                                                <h3 class="fs-20">
                                                   
                                                    <small class="fw-normal fs-14">{{translate('Car driver')}}</small>
                                                </h3>
                                               <h3 class="fs-24">{{ abbreviateNumber($carDrivers) }}</h3> <!-- For car drivers -->
                                            </div>
                                        </div>
                                        <hr>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="level-status fs-5 p-2 bg-purple w-48 aspect-1">
                                                <img src="{{asset('public/assets/admin-module/img/svg/parcel.svg')}}" class="svg" alt="">
                                            </div>
                                            <div>
                                                <h3 class="fs-20">
                                                   
                                                    <small class="fw-normal fs-14">{{translate('Motorbike driver')}}</small>
                                                </h3>
                                                 <h3 class="fs-24">{{ abbreviateNumber($bikeDrivers) }}</h3> <!-- For bike drivers -->
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
           
                   
                    <div class="col-lg-5">
                        <!-- Recent Trips Activity -->
                       <div class="card recent-activities max-h-460px">
    <div class="card-header d-flex justify-content-between gap-10">
        <div class="d-flex flex-column gap-1">
            <h5 class="text-capitalize">{{translate('recent_trips_activity')}}</h5>
            <p class="text-capitalize">{{translate('all_activities')}}</p>
        </div>
        <a href="{{route('company.trip.index', ['all'])}}" class="btn-link text-capitalize">{{translate('view_all')}}</a>
    </div>


    <div class="card-body overflow-y-auto" id="recent_trips_activity">
    @if($recentTrips->count())
        @foreach($recentTrips as $trip)
            <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                <div>
                    <strong class="text-dark">Trip# {{ $trip->ref_id ?? $trip->id }}</strong>
                    <div class="fs-12 text-muted">{{ \Carbon\Carbon::parse($trip->created_at)->format('d/m/Y') }}</div>
                </div>
                <span class="badge bg-{{ 
                    $trip->current_status === 'completed' ? 'success' : 
                    ($trip->current_status === 'cancelled' ? 'danger' : 'secondary') }}">
                    {{ ucfirst($trip->current_status) }}
                </span>
            </div>
        @endforeach
    @else
        <p class="text-center text-muted my-4">{{ translate('no_recent_trips_found') }}</p>
    @endif
</div>
</div>

                        <!-- End Recent Trips Activity -->
                    </div>
                </div>
           
        </div>
    </div>
@endsection


