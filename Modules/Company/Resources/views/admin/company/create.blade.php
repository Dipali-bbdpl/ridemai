@extends('adminmodule::layouts.master')

@section('title', translate('create_company'))

@push('css_or_js')
@endpush

@section('content')
    <!-- Main Content -->
    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex align-items-center gap-3 justify-content-between mb-4">
                <h2 class="fs-22 text-capitalize">{{ translate('create_company') }}</h2>
            </div>

            <form id="company_form" action="{{ route('admin.company.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-primary text-uppercase mb-4">{{ translate('company_information') }}</h5>

                                <div class="row align-items-end">
                                    <div class="col-sm-6 col-xl-4 mb-3">
                                        <label class="mb-2">{{ translate('business_name') }} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="full_name" class="form-control"
                                            value="{{ old('full_name') }}" required>
                                    </div>

                                    <div class="col-sm-6 col-xl-4 mb-3">
                                        <label class="mb-2">{{ translate('business_email') }} <span
                                                class="text-danger">*</span></label>
                                        <input type="email" name="email" class="form-control"
                                            value="{{ old('email') }}" required>
                                    </div>

                                    <div class="col-sm-6 col-xl-4 mb-3">
                                        <label class="mb-2">{{ translate('business_phone') }} <span
                                                class="text-danger">*</span></label>
                                        <input type="text" name="phone" class="form-control"
                                            value="{{ old('phone') }}" required>
                                    </div>

                                    <div class="col-sm-6 col-xl-4 mb-3">
                                        <label class="mb-2">{{ translate('address') }}</label>
                                        <input type="text" name="business_address" class="form-control"
                                            value="{{ old('business_address') }}">
                                    </div>

                                    <div class="col-sm-6 col-xl-4 mb-3">
                                        <label class="mb-2">{{ translate('tin_number') }}</label>
                                        <input type="text" name="tin_number" class="form-control"
                                            value="{{ old('tin_number') }}">
                                    </div>

                                    <div class="col-sm-6 col-xl-4 mb-3">
                                        <label class="mb-2">{{ translate('contact_person_name') }}</label>
                                        <input type="text" name="contact_person_name" class="form-control"
                                            value="{{ old('contact_person_name') }}">
                                    </div>
                                    {{-- Password --}}
                                    <div class="col-sm-6 col-xl-4 mb-3">
                                        <label class="mb-2">{{ translate('password') }} <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="password" name="password" id="password" class="form-control"
                                                placeholder="{{ translate('enter_password') }}" required>
                                            <button class="btn btn-outline-secondary" type="button"
                                                onclick="togglePassword('password')">
                                                <i class="bi bi-eye" id="togglePasswordIcon"></i>
                                            </button>
                                        </div>
                                    </div>

                                    {{-- Confirm Password --}}
                                    <div class="col-sm-6 col-xl-4 mb-3">
                                        <label class="mb-2">{{ translate('confirm_password') }} <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <input type="password" name="confirm_password" id="password_confirmation"
                                                class="form-control" placeholder="{{ translate('confirm_password') }}"
                                                required>
                                            <button class="btn btn-outline-secondary" type="button"
                                                onclick="togglePassword('password_confirmation')">
                                                <i class="bi bi-eye" id="togglePasswordConfirmationIcon"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-xl-4 mb-3">
                                        <label class="mb-2">{{ translate('fleet_type') }} <span
                                                class="text-danger">*</span></label>
                                        <select name="fleet_type" class="form-control" required>
                                            <option value="" disabled selected>{{ translate('select_fleet_type') }}</option>
                                            <option value="taxi">{{ translate('Taxi') }}</option>
                                            <option value="lh_vehicle">{{ translate('LH Vehicle') }}</option>
                                            <option value="both">{{ translate('Both') }}</option>
                                        </select>
                                    </div>

                                    <div class="col-sm-6 col-xl-4 mb-3">
                                        <label class="mb-2">{{ translate('company_request_status') }}</label>
                                        <select name="company_request_status" class="form-control">
                                            <option value="pending">{{ translate('Pending') }}</option>
                                            <option value="approved">{{ translate('Approved') }}</option>
                                            <option value="denied">{{ translate('Denied') }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Upload Document --}}
                   <div class="col-12">
    <div class="card mt-3">
        <div class="card-body">
            <h5 class="mb-4 text-capitalize">{{ translate('upload_business_registration_document') }}</h5>

            <div class="d-flex flex-wrap gap-3">
                <div class="upload-file file__input" id="file__input">
                    <input type="file" class="upload-file__input2" name="other_documents"
                           accept=".jpg,.jpeg,.png,.pdf" onchange="previewFile(this)">
                    <div class="upload-file__img2">
                        <div class="upload-box rounded media gap-4 align-items-center p-4 px-lg-5 position-relative" style="overflow: hidden;">
                            <i class="bi bi-cloud-arrow-up-fill fs-20"></i>
                            <div class="media-body">
                                <p class="text-muted mb-2 fs-12">{{ translate('upload') }}</p>
                                <h6 class="fs-12 text-capitalize">{{ translate('file_or_image') }}</h6>
                            </div>
                            <!-- Image preview inside the box -->
                            <img id="preview-image" src="" alt="preview" class="position-absolute top-0 start-0 w-100 h-100 object-fit-cover d-none" style="z-index: 1; border-radius: 12px;">
                        </div>
                    </div>
                </div>
                <small class="text-muted">{{ translate('Accepted: JPG, JPEG, PNG, PDF') }}</small>
            </div>
        </div>
    </div>
</div>


                {{-- Submit --}}
                <div class="d-flex justify-content-end gap-3 mt-4">
                    <button class="btn btn-secondary" type="reset">{{ translate('reset') }}</button>
                    <button class="btn btn-primary" type="submit">{{ translate('submit') }}</button>
                </div>
            </form>
        </div>
    </div>
    <!-- End Main Content -->
@endsection

@push('script')
    <script>
        "use strict";
        // You can attach any preview logic or validation here if needed
    </script>
    <script>
    function togglePassword(fieldId) {
        const input = document.getElementById(fieldId);
        const icon = fieldId === 'password' ? document.getElementById('togglePasswordIcon') : document.getElementById('togglePasswordConfirmationIcon');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.remove('bi-eye');
            icon.classList.add('bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.remove('bi-eye-slash');
            icon.classList.add('bi-eye');
        }
    }
</script>
<script>
    function previewFile(input) {
        const file = input.files[0];
        const preview = document.getElementById('preview-image');

        if (file && file.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function (e) {
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            }
            reader.readAsDataURL(file);
        } else {
            preview.src = '';
            preview.classList.add('d-none');
        }
    }
</script>

@endpush