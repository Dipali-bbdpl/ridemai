@section('title', translate('New company Request List'))

@extends('adminmodule::layouts.master')

@push('css_or_js')
@endpush

@section('content')
    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-20">
                <h2 class="fs-20 text-capitalize">{{ translate('New company Request List') }}</h2>
                <div class="d-flex align-items-center gap-2">
                    <span class="text-muted text-capitalize">{{ translate('Total Pending Request') }} : </span>
                    <span class="text-primary fs-16 fw-bold" id="total_record_count">{{ $companies?->count() }}</span>
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center my-3 gap-3">
                <ul class="nav nav--tabs p-1 rounded bg-white" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a class="nav-link {{ !request()->has('company_request_status') || request()->get('company_request_status') == 'pending' ? 'active' : '' }}"
                           href="{{ url()->current() }}?company_request_status=pending">
                            {{ translate('Pending Request') }}
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a class="nav-link {{ request()->get('company_request_status') == 'denied' ? 'active' : '' }}"
                           href="{{ url()->current() }}?company_request_status=denied">
                            {{ translate('Denied Request') }}
                        </a>
                    </li>
                </ul>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="table-top d-flex flex-wrap gap-10 justify-content-between">
                        <form action="javascript:;" class="search-form search-form_style-two"
                              method="GET">
                            <div class="input-group search-form__input_group">
                                                <span class="search-form__icon">
                                                    <i class="bi bi-search"></i>
                                                </span>
                                <input type="search" class="theme-input-style search-form__input"
                                       value="{{ request()->get('search') }}" name="search" id="search"
                                       placeholder="{{ translate('search_here_by_Vin_&_License') }}">
                            </div>
                            <button type="submit" class="btn btn-primary search-submit"
                                    data-url="{{ url()->full() }}">{{ translate('search') }}</button>
                        </form>

                        <div class="d-flex flex-wrap gap-3">
                            <a href="{{ route('admin.company.requests.list') }}"
                                class="btn btn-outline-primary px-3" data-bs-toggle="tooltip"
                                data-bs-title="{{ translate('refresh') }}">
                                <i class="bi bi-arrow-repeat"></i>
                            </a>

                            <div class="dropdown">
                                <button type="button" class="btn btn-outline-primary" data-bs-toggle="dropdown">
                                    <i class="bi bi-download"></i>
                                    {{ translate('download') }}
                                    <i class="bi bi-caret-down-fill"></i>
                                </button>
                                <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
                                    <li><a class="dropdown-item"
                                            href="?search={{ request()->get('search') }}&&file=excel">{{ translate('excel') }}</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive mt-3">
                         <table class="table table-hover align-middle text-nowrap">
            <thead class="table-light">
              <tr>
                <th class="sl">{{ translate('SL') }}</th>
                <th>{{ translate('Business Name') }}</th>
                <th>{{ translate('Email') }}</th>
                <th>{{ translate('Phone') }}</th>
                <th>{{ translate('Address') }}</th>
                <th>{{ translate('TIN Number') }}</th>
                <th>{{ translate('Fleet Type') }}</th>
                <th>{{ translate('Contact Person') }}</th>
                <th>{{ translate('Document') }}</th>
               
                <th class="text-center">{{ translate('Action') }}</th>
              </tr>
            </thead>
            <tbody>
              @forelse($companies as $i => $company)
                <tr>
                  <td>{{ $companies->firstItem() + $i }}</td>
                <td>{{ trim($company->first_name . ' ' . $company->last_name) ?: 'N/A' }}</td>
                  <td>{{ $company->email }}</td>
                  <td>{{ $company->phone }}</td>
                  <td>{{ $company->business_address }}</td>
                  <td>{{ $company->tin_number }}</td>
                  <td>{{ ucfirst($company->fleet_type) }}</td>
                  <td>{{ $company->contact_person_name ?? '—' }}</td>
                  <td>
                    @if($company->other_documents)
                     <!-- Trigger button -->
<button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#docModal{{ $company->id }}">
  {{ translate('View') }}
</button>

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
                            $url  = asset("storage/app/public/business_registration_document/{$file}");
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
                  </td>
                                          
                                    </td>
                                    <td class="action">
                                        <div class="d-flex justify-content-center gap-2 align-items-center">
                                            <div class="d-flex justify-content-center gap-2 align-items-center">
                                                <a href="{{ route('admin.company.requests.show', $company->id) }}"
                                                   class="btn btn-outline-link btn-action" data-bs-toggle="tooltip"
                                                   title="View Details">
                                                    <i class="bi bi-eye-fill"></i>
                                                </a>

                                                @if($company->company_request_status == PENDING)
                                                    <a
                                                        data-url="{{route('admin.company.requests.approve', [$company->id])}}"
                                                        data-icon="{{ asset('public/assets/admin-module/img/modal/mark.png') }}"
                                                        data-confirm-btn="{{translate("Approve")}}"
                                                        class="btn btn-outline-success btn-action d-flex justify-content-center align-items-center approval-button-vehicle-request"
                                                        data-bs-toggle="tooltip" title="{{translate("Approve")}}">
                                                        <i class="bi bi-check2 fs-16"></i>
                                                    </a>


                                                    <a
                                                        data-url="{{route('admin.company.requests.deny', [$company->id])}}"
                                                        data-icon="{{ asset('public/assets/admin-module/img/modal/mark.png') }}"
                                                        data-confirm-btn="{{translate("Deny")}}"
                                                        class="btn btn-outline-danger btn-action d-flex justify-content-center align-items-center deny-button-vehicle-request"
                                                        data-bs-toggle="tooltip" title="{{translate("Deny")}}">
                                                        <i class="bi bi-x-lg"></i>
                                                    </a>
                                                @endif

                                                @if($company->company_request_status == DENIED)
                                                    <a href="{{ route('admin.company.requests.edit', $company->id) }}"
                                                       class="btn btn-outline-info btn-action">
                                                        <i class="bi bi-pencil-fill"></i>
                                                    </a>

                                                    <a
                                                        data-url="{{route('admin.company.requests.permanent-delete', [$company->id])}}"
                                                        data-icon="{{ asset('public/assets/admin-module/img/trash.png') }}"
                                                        data-title="{{ translate('Are you sure to delete this Request')."?" }}"
                                                        data-sub-title="{{ translate('Once you delete it') . ', ' . translate('This will permanently remove from the Vehicle Request list.') }}"
                                                        data-confirm-btn="{{translate("Yes Delete")}}"
                                                        data-cancel-btn="{{translate("Not Now")}}"
                                                        class="btn btn-outline-danger btn-action d-flex justify-content-center align-items-center delete-button"
                                                        data-bs-toggle="tooltip" title="{{translate("Delete")}}">
                                                        <i class="bi bi-trash-fill"></i>
                                                    </a>
                                                @endif
                                            </div>
                                        </div>
                                    </td>

                                </tr>
                            @empty
                                <tr>
                                    <td colspan="14">
                                        <div class="d-flex flex-column justify-content-center align-items-center gap-2 py-3">
                                            <img src="{{ asset('public/assets/admin-module/img/empty-icons/no-data-found.svg') }}" alt="" width="100">
                                            <p class="text-center">{{translate('no_data_available')}}</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-end">
                        {{-- {{ $customers->links() }} --}}
                    </div>

                </div>
            </div>
        </div>
    </div>
    <!-- End Main Content -->


@endsection
