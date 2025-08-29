@section('title', translate('company_details'))

@extends('adminmodule::layouts.master')

@push('css_or_js')
@endpush

@section('content')
    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex gap-3 justify-content-between flex-wrap mb-4">
                <h2 class="fs-22 mb-3">{{ translate('company') }} #{{ $company->ref_id }}</h2>
                <div class="d-flex justify-content-center flex-wrap gap-3">

                    @if($company->company_request_status == PENDING)
                        <a
                            data-url="{{route('admin.company.requests.approve', [$company->id])}}"
                            data-icon="{{ asset('public/assets/admin-module/img/modal/mark.png') }}"
                            data-confirm-btn="{{translate("Approve")}}"
                            class="btn btn-primary min-w-120 d-flex justify-content-center approval-button-vehicle-request"
                        >
                            <i class="bi bi-check2 fs-16"></i>{{ translate('Approve') }}
                        </a>

                        <a
                            data-url="{{route('admin.company.requests.deny', [$company->id])}}"
                            data-icon="{{ asset('public/assets/admin-module/img/modal/delete.png') }}"
                            data-confirm-btn="{{translate("Deny")}}"
                            class="btn btn-danger min-w-120 d-flex justify-content-center deny-button-vehicle-request"
                        >
                            <i class="bi bi-x fs-16"></i>{{ translate('Deny') }}
                        </a>
                    @endif

                    @if($company->company_request_status == DENIED)
                        <a href="{{ route('admin.company.requests.edit', $company->id) }}"
                           class="btn btn-outline-link min-w-120 d-flex justify-content-center">
                            <i class="bi bi-pencil-fill"></i> {{ translate('Edit') }}
                        </a>
                    @endif
                </div>

            </div>
            <div class="card border analytical_data mb-3">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-lg-6">
                            <div class="">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-4">
                                    <h5 class="d-flex align-items-center gap-2 text-primary text-uppercase">
                                        <i class="bi bi-person-fill-gear"></i>
                                        {{ translate('company_info') }}
                                    </h5>
                                </div>

                            
                            </div>
                        </div>

                      
                    </div>
                </div>
            </div>

            <div class="card border analytical_data mb-3">
                <div class="card-body">
                    <h5 class="text-primary mb-3 d-flex gap-2 align-items-center"><i
                            class="bi bi-truck-front-fill"></i>{{ translate('vehicle_specification') }}</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered table-borderX-0 p-lg">
                            <tbody>
                            <tr>
                                <td>{{ translate('Business Name') }}</td>
                                <td>{{ trim($company->first_name . ' ' . $company->last_name) ?: 'N/A' }}</td>
                                <td>{{ translate('Email') }}</td>
                                <td>{{ $company->email }}</td>
                            </tr>
                            <tr>
                                <td>{{ translate('Phone') }}</td>
                                <td>{{$company->phone }}</td>
                                <td>{{ translate('Address') }}</td>
                                <td>{{$company->business_address  }}</td>
                            </tr>
                            <tr>
                                <td>{{ translate('TIN Number') }}</td>
                                <td>{{ $company->tin_number }}</td>
                                <td>{{ translate('Fleet Type') }}</td>
                                <td>{{ $company->fleet_type }}</td>
                            </tr>
                            <tr>
                                <td>{{ translate('contact_person') }}</td>
                                <td> {{ $company->contact_person_name ?? translate('N/A') }}</td>
                                <td>{{ translate('business_registration_document') }}  </td>
                                 @if($company->other_documents)
                     <!-- Trigger button -->
<td><button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#docModal{{ $company->id }}">
  {{ translate('View') }}
</button></td>
  </td>
<!-- Modal -->
<div class="modal fade" id="docModal{{ $company->id }}" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-sm">
    <div class="modal-content border-0">
      <div class="modal-header p-2">
        <h5 class="modal-title fs-6">{{ translate('Registration Document') }}</h5>
        <button type="button" class="btn-close btn-sm" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-0">
         @php
                            // Build the publicly‐accessible URL
                            $file = ltrim($company->other_documents, '/');
                            $url  = asset("storage/app/public/business/business_registration_document/{$file}");
                        @endphp

        @if(Str::endsWith($company->other_documents, ['.jpg', '.jpeg', '.png']))
          <img src="{{ $url }}" class="img-fluid d-block w-100" alt="Document">
        @else
          <iframe src="{{ $url }}" class="d-block w-100" style="height:75vh; border:none;"></iframe>
        @endif
      </div>
    </div>
  </div>
</div>
                    @else
                      <span class="text-muted">—</span>
                    @endif
                  
                            </tr>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
    <!-- End Main Content -->
@endsection

@push('script')
@endpush
