@extends('adminmodule::layouts.master')
@section('title', translate('trashed_companies'))

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <h2 class="fs-22 mb-3 text-capitalize">{{ translate('trashed_companies') }}</h2>

        <div class="card">
            <div class="card-body">
                <div class="table-top d-flex flex-wrap justify-content-between gap-3">
                    <form method="GET" class="search-form search-form_style-two">
                        <div class="input-group search-form__input_group">
                            <span class="search-form__icon"><i class="bi bi-search"></i></span>
                            <input type="search" name="search" class="theme-input-style search-form__input"
                                   value="{{ request()->get('search') }}" placeholder="{{ translate('search_by_name_email_phone') }}">
                        </div>
                        <button type="submit" class="btn btn-primary search-submit">{{ translate('search') }}</button>
                    </form>
                </div>

                <div class="table-responsive mt-3">
                    <table class="table table-borderless align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>{{ translate('SL') }}</th>
                                <th>{{ translate('business_name') }}</th>
                                <th>{{ translate('email') }}</th>
                                <th>{{ translate('phone') }}</th>
                                <th class="text-center">{{ translate('action') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($companies as $key => $company)
                                <tr>
                                    <td>{{ $companies->firstItem() + $key }}</td>
                                    <td>{{ $company->business_name }}</td>
                                    <td>{{ $company->business_email }}</td>
                                    <td>{{ $company->business_phone }}</td>
                                    <td class="text-center">
                                        <form action="{{ route('admin.company.requests.restore', $company->id) }}" method="POST" class="d-inline-block">
                                            @csrf @method('PUT')
                                            <button type="submit" class="btn btn-outline-success btn-sm">
                                                <i class="bi bi-arrow-clockwise"></i> {{ translate('restore') }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.company.requests.permanent-delete', $company->id) }}" method="POST" class="d-inline-block" onsubmit="return confirm('{{ translate('are_you_sure_to_permanently_delete') }}');">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="bi bi-trash-fill"></i> {{ translate('delete_permanently') }}
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center">{{ translate('no_data_available') }}</td>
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
@endsection
