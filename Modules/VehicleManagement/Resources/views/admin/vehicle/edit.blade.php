@section('title', translate('edit_vehicle'))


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
                <h2 class="fs-22 text-capitalize">{{ translate('edit_vehicle') }}</h2>
            </div>
@php
    $isCompany = auth()->guard('company')->check();
    $formRoute = $isCompany
        ? route('company.vehicle.update', ['id' => $vehicle->id])
        : route('admin.vehicle.update', ['id' => $vehicle->id]);
@endphp
@php
    $routePrefix = auth()->guard('company')->check() ? 'company.' : 'super-admin.';
@endphp

            <form action="{{ $formRoute }}" enctype="multipart/form-data" method="POST">
 

                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="text-primary text-uppercase mb-4">{{ translate('vehicle_information') }}</h5>
                                <div class="row align-items-end">
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4 text-capitalize">
                                            <label for="brand_id" class="mb-2">{{ translate('vehicle_brand') }} <span
                                                    class="text-danger">*</span></label>
                                           <select class="js-select-ajax" name="brand_id" id="brand_id"
    onchange="ajax_models('{{ url('/') }}/{{ $routePrefix }}/vehicle/attribute-setup/model/ajax-models/'+this.value)"
    required>
    @if (isset($vehicle->brand))
        <option value="{{ $vehicle->brand->id }}" selected="selected">{{ $vehicle->brand->name }}</option>
    @endif
</select>

                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4" id="model-selector">
                                            <label for="model_id" class="mb-2">{{ translate('vehicle_model') }}
                                                <span class="text-danger">*</span></label>
                                            <select class="js-select-ajax theme-input-style w-100 form-control"
    name="model_id" id="model_id"
    data-placeholder="{{ translate('please_select_vehicle_model') }}"
    required>
    @if (isset($vehicle->model))
        <option value="{{ $vehicle->model->id }}" selected="selected">{{ $vehicle->model->name }}</option>
    @endif
</select>

                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4 text-capitalize">
                                            <label for="vehicle_category"
                                                class="mb-2">{{ translate('vehicle_category') }} <span
                                                    class="text-danger">*</span></label>
                                           <select class="js-select-ajax" id="vehicle_category" name="category_id" required>
    <option value="0" selected disabled>{{ translate('select_vehicle_category') }}</option>
    @if (isset($vehicle->category))
        <option value="{{ $vehicle->category->id }}" selected="selected">{{ $vehicle->category->name }}</option>
    @endif
</select>

                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4">
                                            <label for="licence_plate_num"
                                                class="mb-2">{{ translate('licence_plate_number') }} <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" id="licence_plate_number" class="form-control"
                                                name="licence_plate_number" value="{{ $vehicle->licence_plate_number }}"
                                                placeholder="Ex: DB-3212 " required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4">
                                            <label for="licence_expire_date"
                                                class="mb-2">{{ translate('licence_expire_date') }} <span
                                                    class="text-danger">*</span></label>
                                            <input type="date" id="licence_expire_date" name="licence_expire_date"
                                                value="{{ $vehicle->licence_expire_date->format('Y-m-d') }}"
                                                class="form-control" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4">
                                            <label for="vin_number" class="mb-2">{{ strtoupper(translate('vin')) }}
                                                {{ translate('number') }}
                                            </label>
                                            <input type="text" id="vin_number" class="form-control" name="vin_number"
                                                value="{{ $vehicle->vin_number }}" placeholder="Ex: 1HGBH41JXMN109186">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4">
                                            <label for="transmission" class="mb-2">{{ translate('transmission') }}
                                            </label>
                                            <input type="text" id="transmission" class="form-control"
                                                value="{{ $vehicle->transmission }}" name="transmission"
                                                placeholder="Ex: AMT">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4">
                                            <label for="parcel_weight_capacity"
                                                class="mb-2">{{ translate('parcel_weight_capacity') }}
                                                ({{businessConfig(key: 'parcel_weight_unit')?->value ?? 'kg'}})
                                            </label>
                                            <input type="number" maxlength="999999999"
                                                value="{{ $vehicle?->parcel_weight_capacity ?? '' }}"
                                                id="parcel_weight_capacity" class="form-control"
                                                name="parcel_weight_capacity" placeholder="Ex: 10">
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4 text-capitalize">
                                            <label for="fuel_type" class="mb-2">{{ translate('fuel_type') }} <span
                                                    class="text-danger">*</span></label>
                                            <select class="js-select" id="fuel_type" name="fuel_type" required>
                                                @foreach(FUEL_TYPES as $key => $value)
                                                    <option value="{{$key}}" {{ $key == $vehicle->fuel_type ? 'selected' : '' }}>{{ translate($key) }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4 text-capitalize">
                                            <label for="ownership" class="mb-2">{{ translate('ownership') }} <span
                                                    class="text-danger">*</span></label>
                                            <select class="js-select" id="ownership" name="ownership" required>
                                                <option value="0" selected disabled>{{ translate('select_owner') }}
                                                </option>
                                                <option value="admin"
                                                    {{ 'admin' == $vehicle->ownership ? 'selected' : '' }}>
                                                    {{ translate('admin') }}</option>
                                                <option value="driver"
                                                    {{ 'driver' == $vehicle->ownership ? 'selected' : '' }}>
                                                    {{ translate('driver') }}</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-sm-6 col-xl-4">
                                        <div class="mb-4 text-capitalize">
                                            <label for="driver" class="mb-2">{{ translate('driver') }} <span
                                                    class="text-danger">*</span></label>
                                            <select class="js-select" id="driver" name="driver_id" required>
                                                <option value="0" selected disabled>{{ translate('select_driver') }}
                                                </option>
                                                @if (isset($vehicle->driver))
                                                    <option value="{{ $vehicle->driver->id }}" selected="selected">
                                                        {{ $vehicle->driver?->first_name }}
                                                        {{ $vehicle->driver?->last_name }}</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
         @php
    // Raw document data from DB
    $storedDocuments = is_array($vehicle->documents) ? $vehicle->documents : json_decode($vehicle->documents, true);

    // Map numeric title to readable name
    $titleMap = [
        1 => 'identity',
        2 => 'wheel_tax',
        3 => 'psv_license',
        4 => 'plate_photo',
    ];

    // Reverse map for later use
    $reverseMap = array_flip($titleMap);

    // Convert stored numeric-title docs to readable keys
    $documents = collect($storedDocuments)->mapWithKeys(function ($doc) use ($titleMap) {
        $name = $titleMap[$doc['title']] ?? null;
        return $name ? [$name => $doc['path']] : [];
    });

    $documentTitles = ['identity', 'wheel_tax', 'psv_license', 'plate_photo'];
@endphp

<div class="card border analytical_data">
    <div class="card-body">
        <h5 class="text-primary mb-3 text-uppercase">{{ translate('attached_documents') }}</h5>

        <div class="d-flex flex-wrap gap-3">
            @foreach ($documentTitles as $title)
                @php
                    $path = $documents[$title] ?? '';
                    $fullPath = $path ? asset('storage/app/public/vehicle/document/' . $path) : null;
                    $extension = pathinfo($path, PATHINFO_EXTENSION);
                @endphp

                <div class="text-center" style="width: 23%; min-width: 220px;">
                    <div class="text-primary text-capitalize text-center fs-14 fw-bold mb-2">
                        {{ str_replace('_', ' ', $title) }}
                    </div>

                    <div class="upload-preview-box border border-C5D2D2 rounded p-2"
                         id="preview_{{ $title }}"
                         onclick="document.getElementById('file_{{ $title }}').click()"
                         style="cursor: pointer; height: 160px; display: flex; align-items: center; justify-content: center; overflow: hidden;">

                        @if ($fullPath)
                            @if (in_array(strtolower($extension), ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                <img src="{{ $fullPath }}" alt="{{ $title }}"
                                     class="w-100 h-100 object-fit-contain rounded" />
                            @elseif (strtolower($extension) === 'pdf')
                                <embed src="{{ $fullPath }}" type="application/pdf"
                                       width="100%" height="100%" style="border-radius: 4px;" />
                            @else
                                <span class="text-muted small">Unsupported file type</span>
                            @endif
                        @else
                            <span class="text-muted small">Click to upload</span>
                        @endif
                    </div>

                    <input type="file"
                           id="file_{{ $title }}"
                           name="documents[{{ $reverseMap[$title] ?? '' }}]"
                           class="d-none"
                           accept="image/*,application/pdf"
                           onchange="previewImage(this, '{{ $title }}')">

                    @if ($fullPath)
                        <input type="hidden" name="existing_documents[{{ $reverseMap[$title] ?? '' }}]" value="{{ $path }}">
                    @endif
                </div>
            @endforeach
        </div>
    </div>
</div>






                    <div class="d-flex justify-content-end gap-3 mt-3">
                        <button class="btn btn-primary" type="submit">{{ translate('update') }}</button>
                    </div>
                </form>
            </div>
        </div>
        <!-- End Main Content -->
    @endsection
    @php
        $isCompany = auth()->guard('company')->check();
    @endphp

    @push('script')
        <script src="{{ asset('public/assets/admin-module/js/vehicle-management/vehicle/create.js') }}"></script>
        <script>
        "use strict";
        function ajax_models(route) {
            $.get({
                url: route,
                dataType: 'json',
                success: function(response) {
                    $('#model-selector').html(response.template);
                }
            });
        }
        $('#brand_id').select2({
            ajax: {
                url: '{{ $isCompany ? route('company.vehicle.attribute-setup.brand.all-brands', ['status' => 'active']) : route('admin.vehicle.attribute-setup.brand.all-brands', ['status' => 'active']) }}',
                data: function(params) {
                    return {
                        q: params.term,
                        page: params.page
                    };
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                }
            }
        });
        $('#vehicle_category').select2({
            ajax: {
                url: '{{ $isCompany ? route('company.vehicle.attribute-setup.category.all-categories', ['status' => 'active']) : route('admin.vehicle.attribute-setup.category.all-categories', ['status' => 'active']) }}',
                data: function(params) {
                    return {
                        q: params.term,
                        page: params.page
                    };
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                }
            }
        });
        $('.js-select-driver').select2({
            ajax: {
                url: '{{ $isCompany ? route('company.driver.get-all-ajax-vehicle') : route('admin.driver.get-all-ajax-vehicle') }}',
                data: function(params) {
                    return {
                        search: params.term,
                        page: params.page
                    };
                },
                processResults: function(data) {
                    return {
                        results: data
                    };
                }
            }
        });
    </script>

<script>
    function previewImage(input, title) {
        if (input.files && input.files[0]) {
            const file = input.files[0];
            const preview = document.getElementById('preview_' + title);
            const fileType = file.type;

            if (fileType === 'application/pdf') {
                const fileURL = URL.createObjectURL(file);
                preview.innerHTML = `
                    <embed src="${fileURL}" type="application/pdf"
                        width="100%" height="100%" style="border-radius: 4px;" />
                `;
            } else if (fileType.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    preview.innerHTML = `
                        <img src="${e.target.result}"
                            class="w-100 h-100 object-fit-contain rounded" />
                    `;
                };
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = `<span class="text-muted small">Unsupported file type</span>`;
            }
        }
    }
</script>

@endpush


