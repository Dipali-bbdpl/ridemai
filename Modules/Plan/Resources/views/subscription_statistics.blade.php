<div class="row justify-content-center g-2 g-xl-3">
    <div class="col-xl-2 col-lg-3 col-md-4 col-6">
        <div class="card border text-center analytical_data">
            <div class="card-body">
                <div class="analytical_data-icon rounded-circle mx-auto">
                    <img src="{{ asset('public/assets/admin-module/img/svg/total_customer.svg') }}" class="svg" alt="">
                </div>
                <h3 class="analytical_data-count">{{ $total }}</h3>
                <div class="fw-semibold text-capitalize">{{ translate('total_subscription') }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-3 col-md-4 col-6">
        <div class="card border text-center analytical_data analytical_data-color2">
            <div class="card-body">
                <div class="analytical_data-icon rounded-circle mx-auto">
                    <img src="{{ asset('public/assets/admin-module/img/svg/active_customer.svg') }}" class="svg" alt="">
                </div>
                <h3 class="analytical_data-count">{{ $active }}</h3>
                <div class="fw-semibold text-capitalize">{{ translate('active_subscription') }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-3 col-md-4 col-6">
        <div class="card border text-center analytical_data analytical_data-color3">
            <div class="card-body">
                <div class="analytical_data-icon rounded-circle mx-auto">
                    <img src="{{ asset('public/assets/admin-module/img/svg/inactive_customer.svg') }}" class="svg" alt="">
                </div>
                <h3 class="analytical_data-count">{{ $expired }}</h3>
                <div class="fw-semibold text-capitalize">{{ translate('expire_subscription') }}</div>
            </div>
        </div>
    </div>
    <div class="col-xl-2 col-lg-3 col-md-4 col-6">
        <div class="card border text-center analytical_data analytical_data-color4">
            <div class="card-body">
                <div class="analytical_data-icon rounded-circle mx-auto">
                    <img src="{{ asset('public/assets/admin-module/img/svg/inactive_customer.svg') }}" class="svg" alt="">
                </div>
                <h3 class="analytical_data-count">{{ $pending }}</h3>
                <div class="fw-semibold text-capitalize">{{ translate('pending_subscription') }}</div>
            </div>
        </div>
    </div>




{{-- Confirmation Popup --}}
<div id="statusConfirmPopup" style="display:none; position:fixed; top:0; left:0; right:0; bottom:0; z-index:9999; background:rgba(0,0,0,0.6); align-items:center; justify-content:center;">
    <div style="background:#fff; padding:20px; border-radius:8px; text-align:center; max-width:400px; width:90%;">
        <h5 class="mb-3">{{ translate('are_you_sure_to_change_status') }}?</h5>
        <button id="confirmYesBtn" class="btn btn-success me-2">{{ translate('yes') }}</button>
        <button id="confirmNoBtn" class="btn btn-danger">{{ translate('no') }}</button>
    </div>
</div>

@push('script')
<script>
    let currentCheckbox = null;
    let currentStatus = null;
    let currentUrl = null;

    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.subscription-status-checkbox').forEach(function (checkbox) {
            checkbox.addEventListener('change', function (e) {
                e.preventDefault();
                this.checked = !this.checked;

                currentCheckbox = this;
                currentStatus = this.checked ? 1 : 0;
                currentUrl = this.dataset.url;

                document.getElementById('statusConfirmPopup').style.display = 'flex';
            });
        });

        document.getElementById('confirmYesBtn').addEventListener('click', function () {
            document.getElementById('statusConfirmPopup').style.display = 'none';

            currentCheckbox.checked = currentStatus === 1;

            fetch(currentUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({
                    id: currentCheckbox.dataset.id,
                    status: currentStatus
                })
            })
            .then(response => response.json())
            .then(data => {
                console.log("Status updated:", data);
            })
            .catch(error => {
                console.error("Error:", error);
                currentCheckbox.checked = !currentStatus;
            });
        });

        document.getElementById('confirmNoBtn').addEventListener('click', function () {
            document.getElementById('statusConfirmPopup').style.display = 'none';
            currentCheckbox.checked = !currentStatus;
        });
    });
</script>
@endpush
