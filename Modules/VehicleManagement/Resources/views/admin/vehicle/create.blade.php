@section('title', translate('add_New_Vehicle'))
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
            <div class="d-flex align-items-center gap-3 justify-content-between mb-4">
                <h2 class="fs-22 text-capitalize">{{ translate('add_New_Vehicle') }}</h2>
            </div>
            @php
                $isCompany = auth()->guard('company')->check();
            @endphp
            @php
                $prefix = auth()->guard('company')->check() ? 'company' : 'admin';
            @endphp
            <form id="vehicle_form"
                action="{{ $isCompany ? route('company.vehicle.store') : route('admin.vehicle.store') }}"
                enctype="multipart/form-data" method="POST">

                @csrf

                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-primary text-uppercase mb-4">{{ translate('vehicle_information') }}
                                </h5>

                                <div class="row align-items-end">
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4 text-capitalize">
                                            <label for="brand_id" class="mb-2">{{ translate('vehicle_brand') }}
                                                <span class="text-danger">*</span></label>
                                            <select class="js-select-ajax" name="brand_id" id="brand_id"
                                                data-placeholder="{{ translate('select_brand') }}"
                                                onchange="ajax_models('{{ url($prefix . '/vehicle/attribute-setup/model/ajax-models/')}}/'+this.value)"
                                                required>


                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4" id="model-selector">
                                            <label for="model_id" class="mb-2">{{ translate('vehicle_model') }}
                                                <span class="text-danger">*</span></label>
                                            <select class="js-select-ajax theme-input-style w-100 form-control"
                                                name="model_id" id="model_id"
                                                data-placeholder="{{ translate('please_select_vehicle_model') }}" required>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4 text-capitalize">
                                            <label for="vehicle_category" class="mb-2">{{ translate('vehicle_category') }}
                                                <span class="text-danger">*</span></label>
                                            <select id="vehicle_category" class="js-select-ajax" name="category_id"
                                                data-placeholder="{{ translate('select_vehicle_category') }}" required>

                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4">
                                            <label for="licence_plate_num"
                                                class="mb-2">{{ translate('licence_plate_number') }} <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" value="{{ old('licence_plate_number') }}"
                                                id="licence_plate_number" class="form-control" name="licence_plate_number"
                                                placeholder="Ex: DB-3212 " required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4">
                                            <label for="licence_expire_date"
                                                class="mb-2">{{ translate('licence_expire_date') }} <span
                                                    class="text-danger">*</span></label>
                                            <input type="date" id="licence_expire_date" name="licence_expire_date"
                                                class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4">
                                            <label for="vin_number" class="mb-2">{{ strtoupper(translate('vin')) }}
                                                {{ translate('number') }}
                                            </label>
                                            <input type="text" value="{{ old('vin_number') }}" id="vin_number"
                                                class="form-control" name="vin_number" placeholder="Ex: 1HGBH41JXMN109186">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4">
                                            <label for="transmission" class="mb-2">{{ translate('transmission') }}
                                            </label>
                                            <input type="text" value="{{ old('transmission') }}" id="transmission"
                                                class="form-control" name="transmission" placeholder="Ex: AMT">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4">
                                            <label for="parcel_weight_capacity"
                                                class="mb-2">{{ translate('parcel_weight_capacity') }}
                                                ({{businessConfig(key: 'parcel_weight_unit')?->value ?? 'kg'}})
                                            </label>
                                            <input type="number" maxlength="99999999"
                                                value="{{ old('parcel_weight_capacity') }}" id="parcel_weight_capacity"
                                                class="form-control" name="parcel_weight_capacity" placeholder="Ex: 10">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4 text-capitalize">
                                            <label for="fuel_type" class="mb-2">{{ translate('fuel_type') }} <span
                                                    class="text-danger">*</span></label>
                                            <select class="js-select" id="fuel_type" name="fuel_type" required>
                                                <option value="" selected disabled>
                                                    {{ translate('select_fuel_type') }}
                                                </option>
                                                @foreach(FUEL_TYPES as $key => $value)
                                                    <option value="{{$key}}">{{ translate($key) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4 text-capitalize">
                                            <label for="ownership" class="mb-2">{{ translate('ownership') }} <span
                                                    class="text-danger">*</span></label>
                                            <select class="js-select required" id="ownership" name="ownership" required>
                                                <option value="" selected disabled>
                                                    {{ translate('select_owner') }}
                                                </option>
                                                <option value="admin">{{ translate('admin') }}</option>
                                                <option value="driver">{{ translate('driver') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4 text-capitalize">
                                            <label for="driver" class="mb-2">{{ translate('driver') }} <span
                                                    class="text-danger">*</span></label>
                                            <select required class="js-select-driver required" id="driver" name="driver_id">
                                                <option value="" selected disabled>
                                                    {{ translate('select_driver') }}
                                                </option>

                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

               <div class="card mt-3">
    <div class="card-body">
        <h5 class="text-primary text-uppercase mb-4">{{ translate('upload_Other_Documents') }}</h5>
        <div class="d-flex flex-wrap gap-3">
            @php
                $documentFields = [
                    'identity' => 'identity image',
                    'wheel_tax' => 'vehicle registration/wheel tax document',
                    'psv_license' => 'psv_license document',
                    'plate_photo' => 'picture of vehicle with number plate'
                ];

                $reverseMap = [
                    'identity' => 1,
                    'wheel_tax' => 2,
                    'psv_license' => 3,
                    'plate_photo' => 4
                ];
            @endphp

            @foreach ($documentFields as $key => $title)
                <div class="upload-file file__input" style="width: 23%; min-width: 220px;">
                    <input type="file" name="documents[{{ $reverseMap[$key] }}]"
                           class="upload-file__input2 file-input"
                           data-title="{{ $title }}"
                           data-key="{{ $key }}"
                           id="file_{{ $key }}"
                           accept="image/*,application/pdf">

                    <div class="upload-file__img2" id="preview_wrapper_{{ $key }}">
                        <div class="upload-box rounded media gap-4 align-items-center p-4 px-lg-5">
                            <i class="bi bi-cloud-arrow-up-fill fs-20"></i>
                            <div class="media-body">
                                <p class="text-muted mb-2 fs-12">{{ translate('click_to_upload') }}</p>
                                <h6 class="fs-12 text-capitalize">{{ str_replace('_', ' ', $title) }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>


                    <div class="d-flex justify-content-end gap-3 mt-3">
                        <button class="btn btn-primary" type="submit">{{ translate('save') }}</button>
                    </div>
            </form>
        </div>
    </div>
    <!-- End Main Content -->
@endsection
@php
    $isCompany = auth()->guard('company')->check(); // ✅ This is enough for company login
    $brandRoute = $isCompany ? route('company.vehicle.attribute-setup.brand.all-brands', ['status' => 'active']) : route('admin.vehicle.attribute-setup.brand.all-brands', ['status' => 'active']);
    $categoryRoute = $isCompany ? route('company.vehicle.attribute-setup.category.all-categories', ['status' => 'active']) : route('admin.vehicle.attribute-setup.category.all-categories', ['status' => 'active']);
    $driverRoute = $isCompany ? route('company.driver.get-all-ajax-driver') : route('admin.driver.get-all-ajax-vehicle');
@endphp
@push('script')
    <script src="{{ asset('public/assets/admin-module/js/vehicle-management/vehicle/create.js') }}"></script>
    <script>
        "use strict";

        function ajax_models(route) {
            $.get({
                url: route,
                dataType: 'json',
                success: function (response) {
                    $('#model-selector').html(response.template);
                }
            });
        }

        $('#brand_id').select2({
            ajax: {
                url: '{{ $brandRoute }}',
                data: function (params) {
                    return {
                        q: params.term,
                        page: params.page,
                    };
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                }
            }
        });

        $('#vehicle_category').select2({
            ajax: {
                url: '{{ $categoryRoute }}',
                data: function (params) {
                    return {
                        q: params.term,
                        page: params.page
                    };
                },
                processResults: function (data) {
                    return {
                        results: data
                    };
                }
            }
        });

         $('.js-select-driver').select2({
        ajax: {
            url: '{{ $driverRoute }}',
            data: function (params) {
                return {
                    search: params.term,
                    page: params.page,
                    only_company_drivers: {{ $isCompany ? '1' : '0' }}
                };
            },
            processResults: function (data) {
                return {
                    results: data
                };
            }
        }
    });

        $('#vehicle_form').on('submit', function (event) {
            if ($('#model_id').val() === null) {
                toastr.error('{{ translate('fill_up_vehicle_model') }}')
                event.preventDefault()
            }
            if ($('#fuel_type').val() === null) {
                toastr.error('{{ translate('fill_up_fuel_type') }}')
                event.preventDefault()
            }
            if ($('#ownership').val() === null) {
                toastr.error('{{ translate('fill_up_ownership') }}')
                event.preventDefault()
            }
            if ($('#driver').val() === null) {
                toastr.error('{{ translate('fill_up_driver') }}')
                event.preventDefault()
            }
        });

    </script>

   <script>
    "use strict";

    document.querySelectorAll('.upload-file__input2').forEach(input => {
        input.addEventListener('change', function () {
            const file = this.files[0];
            const key = this.dataset.key;
            const title = this.dataset.title;
            const wrapper = document.getElementById(`preview_wrapper_${key}`);

            if (file) {
                const fileType = file.type;
                if (fileType.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function (e) {
                        wrapper.innerHTML = `
                            <div class="border border-C5D2D2 rounded p-3 d-flex flex-column justify-content-start gap-2 text-decoration-none" style="min-width: 260px;">
                                <div class="text-primary text-capitalize text-center fs-14 fw-bold mb-2">
                                    ${title.replace(/_/g, ' ')}
                                </div>
                                <div class="w-100 d-flex align-items-center justify-content-center">
                                    <img src="${e.target.result}" alt="${title}" class="rounded" style="width: 100%; height: 100px; object-fit: cover; object-position: center;">
                                </div>
                            </div>`;
                    };
                    reader.readAsDataURL(file);
                } else if (fileType === 'application/pdf') {
                    wrapper.innerHTML = `
                        <div class="border border-C5D2D2 rounded p-3 d-flex flex-column justify-content-start gap-2 text-decoration-none" style="min-width: 260px;">
                            <div class="text-primary text-capitalize text-center fs-14 fw-bold mb-2">
                                ${title.replace(/_/g, ' ')}
                            </div>
                            <div class="w-100 d-flex align-items-center justify-content-center">
                                <embed src="${URL.createObjectURL(file)}" type="application/pdf" width="100%" height="100px" style="border-radius: 4px;"/>
                            </div>
                        </div>`;
                } else {
                    wrapper.innerHTML = `<div class="text-danger">Unsupported file type</div>`;
                }
            }
        });
    });
</script>
@endpush