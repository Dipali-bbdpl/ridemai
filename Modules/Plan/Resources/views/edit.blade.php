@extends('adminmodule::layouts.master')

@section('content')
<div class="main-content">
    <div class="container-fluid">
        <div class="d-flex align-items-center justify-content-between gap-3 mb-4">
            <h2 class="fs-22 text-capitalize">{{ translate('edit_plan') }}</h2>
        </div>

        <form action="{{ route('module.plan.update', $plan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="text-primary text-uppercase mb-4">{{ translate('plan_information') }}</h5>

                    <!-- Row 1 -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <label for="name" class="form-label">{{ translate('Name') }} <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" placeholder="Enter Name"
                                   value="{{ old('name', $plan->name) }}" required>
                            @error('name') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-2">
                            <label for="price" class="form-label">{{ translate('Price') }} <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price" class="form-control" placeholder="Enter Price"
                                   value="{{ old('price', $plan->price) }}" required>
                            @error('price') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-2">
                            <label for="free_trial" class="form-label">{{ translate('Free Trial (days)') }}</label>
                            <input type="number" name="free_trial" id="free_trial" class="form-control" placeholder="Days"
                                   value="{{ old('free_trial', $plan->free_trial ?? 0) }}">
                            @error('free_trial') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>

                        <div class="col-md-2">
                            <label for="duration" class="form-label">{{ translate('Duration') }} <span class="text-danger">*</span></label>
                            <select name="duration" id="duration" class="form-select" required>
                                <option value="1" {{ old('duration', $plan->duration) == 1 ? 'selected' : '' }}>{{ translate('Daily') }}</option>
                                <option value="7" {{ old('duration', $plan->duration) == 7 ? 'selected' : '' }}>{{ translate('Weekly') }}</option>
                                <option value="30" {{ old('duration', $plan->duration) == 30 ? 'selected' : '' }}>{{ translate('Monthly') }}</option>
                                <option value="365" {{ old('duration', $plan->duration) == 365 ? 'selected' : '' }}>{{ translate('Yearly') }}</option>
                            </select>
                            @error('duration') <small class="text-danger">{{ $message }}</small> @enderror
                        </div>
                        
                          <!-- Status Field -->
          <div class="col-md-3 mb-3">
    <label class="form-label d-block mb-2">{{ translate('Status') }}</label>
    <label class="switcher">
        <input type="checkbox"
               class="switcher_input"
               id="statusToggle"
               {{ old('status', $plan->status) ? 'checked' : '' }}>
        <span class="switcher_control"></span>
    </label>

    <!-- Hidden input that will hold the actual status value -->
    <input type="hidden" name="status" id="statusInput" value="{{ old('status', $plan->status) ? 1 : 0 }}">
</div>


                    <!-- Row 2: Description + Status -->
                    <div class="row mb-4 align-items-end">
                        <!-- Description Field -->
                        <div class="col-md-9">
                            <label class="form-label d-flex justify-content-between align-items-center mb-2">
                                <span>{{ translate('Description') }}</span>
                                <button type="button" id="add-description" class="btn btn-sm btn-outline-primary ms-2">
                                    <i class="bi bi-plus-circle"></i>
                                </button>
                            </label>

                            <div id="description-wrapper">
                                @if(!empty($plan->descriptions) && is_array($plan->descriptions))
                                    @foreach($plan->descriptions as $index => $desc)
                                        <div class="description-group d-flex align-items-center gap-2 mb-2">
                                            <input type="text" name="descriptions[]" class="form-control"
                                                   value="{{ $desc }}" placeholder="Enter Description" required>
                                            <button type="button" class="btn btn-link text-danger p-0 remove-description" {{ $index == 0 ? 'style=display:none' : '' }}>
                                                <i class="bi bi-x-lg fs-5"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="description-group d-flex align-items-center gap-2 mb-2">
                                        <input type="text" name="descriptions[]" class="form-control" placeholder="Enter Description" required>
                                        <button type="button" class="btn btn-link text-danger p-0 remove-description" style="display: none;">
                                            <i class="bi bi-x-lg fs-5"></i>
                                        </button>
                                    </div>
                                @endif
                            </div>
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
                    <i class="bi bi-save me-1"></i> {{ translate('update') }}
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
        newGroup.className = 'description-group d-flex align-items-center gap-2 mb-2';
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

<script>
    $(document).ready(function () {
        $('#statusToggle').on('change', function () {
            $('#statusInput').val($(this).is(':checked') ? 1 : 0);
        });
    });
</script>

@endpush

