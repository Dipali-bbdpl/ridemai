@section('title', translate('company_list'))

@extends('adminmodule::layouts.master')

@push('css_or_js')
@endpush

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <h2 class="fs-22 mb-3 text-capitalize">{{ translate('company_list') }}</h2>

        <div class="row g-4 mt-30">
            <div class="col-12">
                <div class="d-flex flex-wrap justify-content-between align-items-center my-3 gap-3">
                    <ul class="nav nav--tabs p-1 rounded bg-white" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ !request()->has('status') || request()->get('status') == 'all' ? 'active' : '' }}"
                                href="{{ url()->current() }}?status=all">
                                {{ translate('all') }}
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ request()->get('status') == 'approved' ? 'active' : '' }}"
                                href="{{ url()->current() }}?status=approved">
                                {{ translate('approved') }}
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ request()->get('status') == 'denied' ? 'active' : '' }}"
                                href="{{ url()->current() }}?status=denied">
                                {{ translate('denied') }}
                            </a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a class="nav-link {{ request()->get('status') == 'pending' ? 'active' : '' }}"
                                href="{{ url()->current() }}?status=pending">
                                {{ translate('pending') }}
                            </a>
                        </li>
                    </ul>

                    <div class="d-flex align-items-center gap-2">
                        <span class="text-muted">{{ translate('total_companies') }}:</span>
                        <span class="text-primary fs-16 fw-bold">{{ $companies->total() }}</span>
                    </div>
                </div>

               <div class="card">
    <div class="card-body">
       <div class="table-top d-flex flex-wrap justify-content-between gap-3">
    <form method="GET" action="{{ route('admin.company.index') }}" class="search-form search-form_style-two">
        <div class="input-group search-form__input_group">
            <span class="search-form__icon"><i class="bi bi-search"></i></span>
            <input type="search" name="search" class="theme-input-style search-form__input"
                   value="{{ request()->get('search') }}" placeholder="{{ translate('search_by_name_email_phone') }}">
        </div>
        <button type="submit" class="btn btn-primary search-submit">{{ translate('search') }}</button>
    </form>

    <div class="d-flex flex-wrap gap-2">
        @can('super-admin')
            <a href="{{ route('admin.company.index', ['status' => request('status')]) }}"
               class="btn btn-outline-primary px-3" data-bs-toggle="tooltip" data-bs-title="{{ translate('refresh') }}">
                <i class="bi bi-arrow-repeat"></i>
            </a>

            <a href="{{ route('admin.company.trashed') }}"
               class="btn btn-outline-primary px-3" data-bs-toggle="tooltip" data-bs-title="{{ translate('manage_trashed_data') }}">
                <i class="bi bi-recycle"></i>
            </a>
        @endcan

        @can('company_export')
    <div class="dropdown">
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="dropdown">
            <i class="bi bi-download"></i> {{ translate('download') }}
            <i class="bi bi-caret-down-fill"></i>
        </button>
        <ul class="dropdown-menu">
            <li>
                <a class="dropdown-item"
                   href="{{ route('admin.company.export', ['file' => 'excel', 'status' => request('status', 'all'), 'search' => request('search')]) }}">
                    {{ translate('excel') }}
                </a>
            </li>
        </ul>
    </div>
@endcan

        <a href="{{ route('admin.company.create') }}" class="btn btn-primary text-capitalize">
            <i class="bi bi-plus fs-16"></i> {{ translate('add_new_company') }}
        </a>
    </div>
</div>

                        <div class="table-responsive mt-3">
                            <table class="table table-borderless align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>{{ translate('SL') }}</th>
                                        <th>{{ translate('business_name') }}</th>
                                        <th>{{ translate('email') }}</th>
                                        <th>{{ translate('phone') }}</th>
                                        <th>{{ translate('fleet_type') }}</th>
                                        <th>{{ translate('status') }}</th>
                                        <th class="text-center">{{ translate('action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($companies as $key => $company)
                                        <tr>
                                            <td>{{ $companies->firstItem() + $key }}</td>
                                           <td>{{ trim($company->first_name . ' ' . $company->last_name) ?: 'N/A' }}</td>
                                            <td>{{ $company->email }}</td>
                                            <td>{{ $company->phone }}</td>
                                            <td>{{ ucfirst($company->fleet_type) }}</td>
                                            <td>
                                                <span class="badge bg-{{ $company->company_request_status == 'approved' ? 'success' : ($company->company_request_status == 'pending' ? 'warning' : 'danger') }}">
                                                    {{ $company->company_request_status }}
                                                </span>
                                            </td>
                                           <td class="text-center">
    <div class="d-inline-flex gap-2">
        <a href="{{ route('admin.company.requests.show', $company->id) }}" class="btn btn-outline-info btn-sm px-2" title="{{ translate('View') }}">
            <i class="bi bi-eye-fill"></i>
        </a>
        <a href="{{ route('admin.company.requests.edit', $company->id) }}" class="btn btn-outline-primary btn-sm px-2" title="{{ translate('Edit') }}">
            <i class="bi bi-pencil-fill"></i>
        </a>
        <form action="{{ route('admin.company.requests.permanent-delete', $company->id) }}" method="POST" onsubmit="return confirm('{{ translate('Are you sure you want to delete this company?') }}');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm px-2" title="{{ translate('Delete') }}">
                <i class="bi bi-trash-fill"></i>
            </button>
        </form>
    </div>
</td>

                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7">
                                                <div class="text-center py-3">
                                                    <img src="{{ asset('public/assets/admin-module/img/empty-icons/no-data-found.svg') }}" width="100" alt="">
                                                    <p>{{ translate('no_data_available') }}</p>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-end">
                            {!! $companies->links() !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- container -->
</div>
@endsection

@push('script')
@endpush
