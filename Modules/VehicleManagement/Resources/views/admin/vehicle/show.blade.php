@section('title', translate('vehicle_details'))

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
            <h2 class="fs-22 mb-3">{{ translate('vehicle') }} #{{ $vehicle->ref_id }}</h2>

            <div class="card border analytical_data mb-3">
                <div class="card-body">
                    <div class="row gy-4">
                        <div class="col-lg-6">
                            <div class="">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-4">
                                    <h5 class="d-flex align-items-center gap-2 text-primary">
                                        <i class="bi bi-person-fill-gear"></i>
                                        {{ translate('vehicle_info') }}
                                    </h5>
                                </div>

                                <div class="media gap-3 gap-lg-4">
                                    <div class="avatar avatar-135 rounded">
                                        <img src="{{ onErrorImage(
                                            $vehicle?->model?->image,
                                            asset('storage/app/public/vehicle/model') . '/' . $vehicle?->model?->image,
                                            asset('public/assets/admin-module/img/media/upload-file.png'),
                                            'vehicle/model/',
                                        ) }}"
                                             class="rounded dark-support fit-object-contain" alt="">
                                    </div>
                                    <div class="media-body">
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <h6 class="mb-10">{{ $vehicle?->brand?->name }}
                                                - {{ $vehicle?->model?->name }}</h6>
                                            <div class="row g-2 w-100">
                                                <div class="col-sm-6">
                                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                                        <span class="text-muted">{{ translate('brand') }} -
                                                        </span><span
                                                            class="text-dark">{{ $vehicle?->brand?->name }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                                        <span class="text-muted">{{ translate('category') }} -
                                                        </span><span
                                                            class="text-dark">{{ $vehicle?->category?->name }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                                        <span class="text-muted">{{ translate('model') }} -
                                                        </span><span
                                                            class="text-dark">{{ $vehicle?->model?->name }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                                        <span class="text-muted">{{ translate('owner') }} -
                                                        </span><span
                                                            class="text-dark text-capitalize">{{ $vehicle->ownership }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="">
                                <div class="d-flex align-items-start justify-content-between gap-2 mb-4">
                                    <h5 class="d-flex align-items-center gap-2">
                                        <i class="bi bi-person-fill-gear text-primary"></i>
                                        {{ translate('driver_details') }}
                                    </h5>
                                </div>

                                <div class="media gap-3 gap-lg-4">
                                    <div class="avatar avatar-135 rounded">
                                        <img src="{{ onErrorImage(
                                            $vehicle?->driver?->profile_image,
                                            asset('storage/app/public/driver/profile') . '/' . $vehicle?->driver?->profile_image,
                                            asset('public/assets/admin-module/img/avatar/avatar.png'),
                                            'driver/profile/',
                                        ) }}"
                                             class="rounded dark-support fit-object" alt="">
                                    </div>
                                    <div class="media-body">
                                        <div class="d-flex flex-column align-items-start gap-1">
                                            <h6 class="mb-2"><a href="{{route('admin.driver.show', ['id' => $vehicle?->driver?->id])}}">{{ $vehicle?->driver?->first_name }}
                                                    {{ $vehicle?->driver?->last_name }}</a></h6>
                                            <div class="badge bg-primary text-capitalize">
                                                {{ $vehicle?->driver?->level?->name ?? translate('no_level_found') }}
                                            </div>
                                            <a href="tel:{{ $vehicle?->driver?->phone }}">{{ $vehicle?->driver?->phone }}</a>
                                            <a href="mailto:{{$vehicle?->driver?->email}}">{{ $vehicle?->driver?->email }}</a>
                                        </div>
                                    </div>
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
                                <td>{{ translate('viin') }}</td>
                                <td>{{ $vehicle->vin_number }}</td>
                                <td>{{ translate('fuel_type') }}</td>
                                <td>{{ $vehicle->fuel_type }}</td>
                            </tr>
                            <tr>
                                <td>{{ translate('licence_plate_number') }}</td>
                                <td>{{ $vehicle->licence_plate_number }}</td>
                                <td>{{ translate('engine') }}</td>
                                <td>{{ $vehicle?->model?->engine }} {{ translate('cc') }}</td>
                            </tr>
                            <tr>
                                <td>{{ translate('licence_expire_date') }}</td>
                                <td>{{ \Carbon\Carbon::parse($vehicle->licence_expire_date)->format('Y-m-d') }}</td>
                                <td>{{ translate('seat_capacity') }}</td>
                                <td>{{ $vehicle?->model?->seat_capacity }}</td>
                            </tr>
                            <tr>
                                <td>{{ translate('transmission') }}</td>
                                <td>{{ $vehicle->transmission }}</td>
                                <td>{{ translate('hatch_bag_capacity') }}</td>
                                <td>{{ $vehicle?->model?->hatch_bag_capacity }}</td>
                            </tr>
                            </tbody>
                        </table>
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







        </div>
    </div>
    
    <!-- End Main Content -->
@endsection

@push('script')
@endpush
