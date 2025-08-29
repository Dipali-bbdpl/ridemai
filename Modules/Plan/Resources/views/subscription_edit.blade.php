@extends('adminmodule::layouts.master')

@section('title', translate('edit_subscription'))

@push('styles')
<!-- Select2 CSS for better dropdown UI -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/css/select2.min.css" rel="stylesheet">
<style>
    .select2-container .select2-selection--multiple {
        border: 1px solid #ced4da;
        border-radius: 8px;
        padding: 6px;
        min-height: 42px;
    }
    .form-check-input {
        width: 50px;
        height: 25px;
        cursor: pointer;
    }
</style>
@endpush

@section('content')
    <div class="main-content">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fs-22 text-capitalize">
                    <i class="bi bi-pencil-square me-2"></i> {{ translate('Edit Subscription') }}
                </h2>
            </div>

            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <form action="{{ route('module.plan.subscription.update', $subscription->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="row">
                            <!-- Subscription Name -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="plan_name" class="form-label">{{ translate('Plan Name') }}</label>
                                    <input type="text" name="plan_name" id="plan_name" class="form-control @error('plan_name') is-invalid @enderror" value="{{ old('plan_name', $subscription->plan_name) }}" required>
                                    @error('plan_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Price -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="price" class="form-label">{{ translate('Price') }}</label>
                                    <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" value="{{ old('price', $subscription->price) }}" required>
                                    @error('price')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Duration -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="duration" class="form-label">{{ translate('Duration') }}</label>
                                    <select name="duration" id="duration" class="form-control select2 @error('duration') is-invalid @enderror" required>
                                        <option value="daily" {{ $subscription->duration == 'daily' ? 'selected' : '' }}>{{ translate('Daily') }}</option>
                                        <option value="monthly" {{ $subscription->duration == 'monthly' ? 'selected' : '' }}>{{ translate('Monthly') }}</option>
                                        <option value="yearly" {{ $subscription->duration == 'yearly' ? 'selected' : '' }}>{{ translate('Yearly') }}</option>
                                    </select>
                                    @error('duration')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Service Categories -->
                            @php
                                    $selectedCategories = is_array($subscription->service_categories) 
                                        ? $subscription->service_categories 
                                        : explode(',', $subscription->service_categories);
                                @endphp
                                
                                <select name="service_categories[]" id="service_categories" class="form-control select2 @error('service_categories') is-invalid @enderror" multiple>
                                    <option value="ride" {{ in_array('ride', $selectedCategories) ? 'selected' : '' }}>Ride</option>
                                    <option value="intercity" {{ in_array('intercity', $selectedCategories) ? 'selected' : '' }}>Intercity</option>
                                    <option value="package" {{ in_array('package', $selectedCategories) ? 'selected' : '' }}>Package</option>
                                    <option value="schedule" {{ in_array('schedule', $selectedCategories) ? 'selected' : '' }}>Schedule</option>
                                    <option value="rental" {{ in_array('rental', $selectedCategories) ? 'selected' : '' }}>Rental</option>
                                </select>


                            <!-- Description -->
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="description" class="form-label">{{ translate('Description') }}</label>
                                    <textarea name="description" id="description" class="form-control @error('description') is-invalid @enderror" rows="4">{{ old('description', $subscription->description) }}</textarea>
                                    @error('description')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>
                            </div>

                            <!-- Status Switch -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label class="form-label">{{ translate('Status') }}</label>
                                    <div class="form-check form-switch">
                                        <input type="checkbox" class="form-check-input" id="status" name="status" value="1" {{ $subscription->status ? 'checked' : '' }}>
                                        <label class="form-check-label" for="status">{{ translate('Active') }}</label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('module.plan.subscription.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left me-1"></i> {{ translate('Cancel') }}
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-1"></i> {{ translate('Update Subscription') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<!-- Select2 JS for dropdowns -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.0.13/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('.select2').select2({
            placeholder: "{{ translate('Select an option') }}",
            allowClear: true,
            width: '100%'
        });

        // Ensure the status switch is checked based on value
        $('#status').on('change', function() {
            $(this).val(this.checked ? 1 : 0);
        });
    });
</script>
@endpush