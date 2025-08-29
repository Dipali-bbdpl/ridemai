@extends('adminmodule::layouts.master')

@section('title', translate('edit_company_request'))

@section('content')
    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex align-items-center gap-3 justify-content-between mb-4">
                <h2 class="fs-22 text-capitalize">{{ translate('edit_company') }}</h2>
            </div>

            <form action="{{ route('admin.company.requests.update', $company->id) }}" method="POST"
                enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="card">
                    <div class="card-body">
                        <h5 class="text-primary text-uppercase mb-4">{{ translate('company_information') }}</h5>
                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <label class="mb-2">{{ translate('business_name') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="full_name" class="form-control" value="{{ old('full_name', trim($company->first_name . ' ' . $company->last_name) ?: 'N/A' ) }}" required>

                            </div>

                            
                            <div class="col-md-6 mb-3">
                                <label class="mb-2">{{ translate('business_email') }} <span
                                        class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ $company->email }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="mb-2">{{ translate('business_phone') }} <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="phone" class="form-control"
                                    value="{{ $company->phone }}" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="mb-2">{{ translate('address') }}</label>
                                <input type="text" name="business_address" class="form-control"
                                    value="{{ $company->business_address }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="mb-2">{{ translate('tin_number') }}</label>
                                <input type="text" name="tin_number" class="form-control"
                                    value="{{ $company->tin_number }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="mb-2">{{ translate('contact_person_name') }}</label>
                                <input type="text" name="contact_person_name" class="form-control"
                                    value="{{ $company->contact_person_name }}">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="mb-2">{{ translate('password') }}</label>
                                <div class="input-group">
                                    <input type="password" name="password" id="password" class="form-control"
                                        placeholder="{{ translate('Leave blank to keep current password') }}">
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="togglePassword('password')">
                                        <i class="bi bi-eye" id="password-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="mb-2">{{ translate('confirm_password') }}</label>
                                <div class="input-group">
                                    <input type="password" name="confirm_password" id="confirm_password"
                                        class="form-control" placeholder="{{ translate('Confirm new password') }}">
                                    <button type="button" class="btn btn-outline-secondary"
                                        onclick="togglePassword('confirm_password')">
                                        <i class="bi bi-eye" id="confirm_password-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="mb-2">{{ translate('fleet_type') }}</label>
                                <select name="fleet_type" class="form-control" required>
                                    <option value="taxi" {{ $company->fleet_type == 'taxi' ? 'selected' : '' }}>Taxi</option>
                                    <option value="lh_vehicle" {{ $company->fleet_type == 'lh_vehicle' ? 'selected' : '' }}>LH
                                        Vehicle</option>
                                    <option value="both" {{ $company->fleet_type == 'both' ? 'selected' : '' }}>Both</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="mb-2">{{ translate('company_request_status') }}</label>
                                <select name="company_request_status" class="form-control">
                                    <option value="approved" {{ $company->company_request_status == 'approved' ? 'selected' : '' }}>{{ translate('Approved') }}</option>
                                    <option value="denied" {{ $company->company_request_status == 'denied' ? 'selected' : '' }}>{{ translate('Denied') }}</option>
                                    <option value="pending" {{ $company->company_request_status == 'pending' ? 'selected' : '' }}>{{ translate('Pending') }}</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="mb-2">{{ translate('business_registration_document') }}</label>

                                {{-- Title above image preview --}}
                                <h6 class="text-muted mb-2">{{ translate('Business Registration Document Preview') }}</h6>

                                {{-- Hidden file input --}}
                                <input type="file" name="other_documents" id="upload-document" class="d-none"
                                    accept=".jpg,.jpeg,.png" onchange="previewDocument(this)">

                                {{-- Preview box --}}
                                <div id="document-preview" onclick="triggerUpload()"
                                    style="cursor: pointer; display: inline-block;">
                                    @if($company->other_documents && Str::endsWith($company->other_documents, ['.jpg', '.jpeg', '.png']))
                                        @php
                                            $file = ltrim($company->other_documents, '/');
                                            $url =  asset("storage/app/public/business/business_registration_document/{$file}");
                                            
                                        @endphp
                                        <img src="{{ $url }}" alt="Document Preview" class="img-thumbnail"
                                            style="max-width: 150px;" id="document-image">
                                    @else
                                        <img src="{{ asset('public/assets/admin-module/img/icons/file-placeholder.png') }}"
                                            alt="Upload Document" class="img-thumbnail" style="max-width: 150px;"
                                            id="document-image">
                                    @endif
                                    <div class="text-muted small mt-1 text-center">{{ translate('Click to change') }}</div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-3 mt-4">
                    <button class="btn btn-secondary" type="reset">{{ translate('reset') }}</button>
                    <button class="btn btn-primary" type="submit">{{ translate('update') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function triggerUpload() {
            document.getElementById('upload-document').click();
        }

        function previewDocument(input) {
            if (input.files && input.files[0]) {
                let reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById('document-image').src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    @push('script')
<script>
    function togglePassword(fieldId) {
        const input = document.getElementById(fieldId);
        const icon = document.getElementById(`${fieldId}-eye`);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.remove("bi-eye");
            icon.classList.add("bi-eye-slash");
        } else {
            input.type = "password";
            icon.classList.remove("bi-eye-slash");
            icon.classList.add("bi-eye");
        }
    }
</script>
@endpush

@endpush