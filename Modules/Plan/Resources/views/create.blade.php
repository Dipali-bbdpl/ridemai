@extends('adminmodule::layouts.master')

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <h2 class="fs-22 text-capitalize">{{ translate('create_plan') }}</h2>
        </div>

        <form action="{{ route('module.plan.store') }}" method="POST">
            @csrf

            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="text-primary text-uppercase mb-4">{{ translate('plan_information') }}</h5>

                    <!-- Row 1 -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label for="name" class="form-label">{{ translate('Name') }} <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name" value="{{ old('name') }}" required>
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="price" class="form-label">{{ translate('Price') }} <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price" class="form-control" placeholder="Enter Price" value="{{ old('price') }}" required>
                            @error('price') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="free_trial" class="form-label">{{ translate('Free Trial (days)') }}</label>
                            <input type="number" name="free_trial" id="free_trial" class="form-control" placeholder="Enter Days" value="{{ old('free_trial', $plan->free_trial ?? 0) }}">
                            @error('free_trial') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                    </div>

                    <!-- Row 2 -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <label for="duration" class="form-label">{{ translate('Duration') }} <span class="text-danger">*</span></label>
                            <select name="duration" id="duration" class="form-select" required>
                                <option value="1">{{ translate('Daily') }}</option>
                                <option value="7">{{ translate('Weekly') }}</option>
                                <option value="30">{{ translate('Monthly') }}</option>
                                <option value="365">{{ translate('Yearly') }}</option>
                            </select>
                            @error('duration') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-5 " >
                            <label class="form-label d-flex justify-content-between">
                                <span>{{ translate('Description') }}</span>
                                <button type="button" id="add-description" class="btn btn-sm btn-outline-primary p-1">
                                    <i class="bi bi-plus-circle"></i>
                                </button>
                            </label>
                            <div id="description-wrapper">
                                <div class="description-group d-flex gap-6 mb-6">
                                    <input type="text" name="descriptions[]" class="form-control" placeholder="Enter Description" required>
                                    <button type="button" class="btn btn-link text-danger p-0 remove-description" style="display: none;">
                                        <i class="bi bi-x-lg fs-5"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
<div class="col-md-3 mb-3">
    <label class="form-label d-block">{{ translate('Status') }}</label>
    <label class="switcher">
        <input class="switcher_input " type="checkbox" checked
               data-url="http://localhost/ridemai/admin/driver/update-status"
               id="e4d1cbbc-f837-49ad-bca2-dfd4f224426b">
        <span class="switcher_control"></span>
    </label>
</div>

                    </div>
                </div>
            </div>

            <!-- Submit / Cancel Buttons -->
            <div class="d-flex justify-content-end gap-3">
                <a href="{{ route('module.plan.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-1"></i> {{ translate('cancel') }}
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save me-1"></i> {{ translate('save') }}
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('script')
<script>
    document.getElementById('add-description').addEventListener('click', function () {
        const wrapper = document.getElementById('description-wrapper');
        const newGroup = document.createElement('div');
        newGroup.className = 'description-group d-flex gap-2 mb-2';
        newGroup.innerHTML = `
            <input type="text" name="descriptions[]" class="form-control" placeholder="Enter Description" required>
            <button type="button" class="btn btn-link text-danger p-0 remove-description">
                <i class="bi bi-x-lg fs-5"></i>
            </button>
        `;
        wrapper.appendChild(newGroup);
        bindRemoveButtons();
    });

    function bindRemoveButtons() {
        document.querySelectorAll('.remove-description').forEach(btn => {
            btn.style.display = 'inline-block';
            btn.onclick = function () {
                const group = btn.closest('.description-group');
                if (group) group.remove();
            };
        });
    }

    bindRemoveButtons();
</script>
@endpush
