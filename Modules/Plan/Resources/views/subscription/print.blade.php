<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('public/assets/admin-module/css/bootstrap.min.css')}}"/>
    <link rel="stylesheet" href="{{asset('public/assets/admin-module/css/style.css')}}"/>
    <style>
        .invoice-container {
            background-color: var(--bs-white);
            padding: 2.5rem 1.875rem;
            margin: 0.5rem auto;
            max-inline-size: 43.75rem;
        }
    </style>
</head>

<body>
<div class="container" id="printableTable">

    <div class="row mb-4">
        <h4 class="col-12 fw-medium text-primary mb-2">{{ translate('subscription_list') }}</h4>
    </div>

   <table class="table table-borderless table-striped">
    <thead>
        <tr>
            <th>{{ translate('SL') }}</th>
            <th>{{ translate('ID') }}</th>
            <th>{{ translate('User') }}</th>
            <th>{{ translate('Plan') }}</th>
            <th>{{ translate('Transaction ID') }}</th>
            <th>{{ translate('Amount') }}</th>
            <th>{{ translate('Starts At') }}</th>
            <th>{{ translate('Ends At') }}</th>
            <th>{{ translate('Created At') }}</th>
            <th>{{ translate('Request ID') }}</th>
            <th>{{ translate('Status') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data as $key => $d)
            <tr>
                <td>{{ ++$key }}</td>
                <td>{{ $d['id'] }}</td>
                <td>{{ $d['user']['full_name'] ?? 'N/A' }}</td>
                <td>{{ $d['plan'] ?? 'N/A' }}</td>
                <td>{{ $d['transaction_id'] }}</td>
                <td>{{ $d['amount'] }}</td>
                <td>{{ $d['starts_at'] }}</td>
                <td>{{ $d['ends_at'] }}</td>
                <td>{{ $d['created_at'] }}</td>
                <td>{{ $d['request_id'] }}</td>
                <td>
                    @php
                        $now = \Carbon\Carbon::now();
                        $status = $d['status'];
                        $endsAt = \Carbon\Carbon::parse($d['ends_at']);

                        if ($status === 'pending') {
                            echo '<span class="badge bg-warning">Pending</span>';
                        } elseif ($endsAt->lt($now)) {
                            echo '<span class="badge bg-danger">Expired</span>';
                        } else {
                            echo '<span class="badge bg-success">Active</span>';
                        }
                    @endphp
                </td>
            </tr>
        @endforeach
    </tbody>
</table>


    <p>{{translate('note:_this_is_software_generated_copy')}}</p>
</div>

<iframe name="print_frame" width="0" height="0" frameborder="0" src="about:blank"></iframe>

</body>

</html>

<script>
    "use strict";
    window.frames["print_frame"].document.body.innerHTML = document.getElementById("printableTable").innerHTML;
    window.frames["print_frame"].window.focus();
    window.frames["print_frame"].window.print();

</script>
