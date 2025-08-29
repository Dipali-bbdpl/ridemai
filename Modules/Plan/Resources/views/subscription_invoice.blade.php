<!DOCTYPE html>
<lang="en">
@php
    $businessName = businessConfig('business_name', 'business_information')?->value ?? 'RideMai';
    $businessLogo = businessConfig('header_logo', 'business_information')?->value;
    $businessContactEmail = businessConfig('business_contact_email', 'business_information')?->value ?? 'ridemai96@gmail.com';
    $businessContactPhone = businessConfig('business_contact_phone', 'business_information')?->value ?? '+61 413 178 867';

    $price = (float) $subscription->amount;
    $discount = (float) ($subscription->discount ?? 0);
    $taxPercent = (float) ($subscription->tax_percent ?? 0);
    $tax = ($price * $taxPercent) / 100;
    $total = $price + $tax - $discount;

    $start = $subscription->start_date ? date('F d, Y', strtotime($subscription->start_date)) : 'N/A';
    $end = $subscription->end_date ? date('F d, Y', strtotime($subscription->end_date)) : 'N/A';
@endphp

<head>
  <meta charset="UTF-8">
  <title>{{ $businessName }} Invoice</title>
  <style>
    
    body {
      font-family: Arial, sans-serif;
      font-size: 14px;
      color: #333;
      margin: 40px;
    }
.header {
  
  justify-content: space-between;
  align-items: flex-start;
  margin-bottom: 30px;
}

.receipt-label {
  background-color: #e0fffb;  
  color: black;
  padding: 10px 16px;
  font-weight: bold;
  font-size: 14px;
  display: inline-block;
  border-radius: 4px;
  text-align: left;        /* LEFT ALIGN text inside the box */
  width: 240px;            /* Optional: ensures neat box */
  line-height: 1.5;
}

.receipt-label .receipt-date {
  font-size: 13px;
  color: white;
  font-weight: normal;
}


    .company-info {
      width: 60%;
    }

    .company-info h2 {
      font-size: 22px;
      margin: 10px 0 5px;
      color:rgb(37, 34, 58);
    }

    .contact {
      font-size: 13px;
      color: #777;
      line-height: 1.6;
    }

  .receipt-label {
 background-color: #e0fffb;
  color: black;
  padding: 10px 16px;
  font-weight: bold;
  font-size: 14px;
  display: inline-block;
  border-radius: 4px;
  text-align: left; /* Align text to left inside the box */
  width: 200px;     /* Optional: set fixed width for cleaner alignment */
}


    .receipt-date {
      font-size: 13px;
      color: #666;
    }

    .recipient {
      margin: 4px 0 20px;
    }

    .recipient strong {
      display: block;
      margin-bottom: 10px;
      font-size: 15px;
    }

    .recipient div {
      margin-bottom: 4px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 20px;
    }

    th {
       background-color: #e0fffb;  
      color: black;
      padding: 10px;
      text-align: left;
    }

    td {
      padding: 10px;
      border-bottom: 1px solid #ddd;
    }

    .totals {
      width: 300px;
      float: right;
      margin-top: 20px;
    }

    .totals td {
      padding: 8px;
    }

    .totals tr:last-child td {
      font-weight: bold;
      font-size: 16px;
      border-top: 2px solid #333;
    }

    .footer {
      clear: both;
      text-align: center;
      font-size: 12px;
      color: #999;
      border-top: 1px solid #ccc;
      padding-top: 20px;
      margin-top: 60px;
    }
  </style>
</head>

<br>
<div class="header">
  <div style="text-align: right;">
    <img height="50"
         src="{{ $businessLogo ? asset('storage/app/public/business/'.$businessLogo) : asset('public/assets/admin-module/img/invoice-logo.png') }}"
         alt="{{ $businessName }}">
  </div>
        
    <h2 style="
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 24px;
    font-weight: 600;
    color: #1a1a1a;
    margin: 0 0 8px 0;
    letter-spacing: 0.5px;
">
    {{ $businessName }}
</h2>

    <div class="contact">
            <strong>Phone:</strong> {{ $businessContactPhone }}  | 
<strong>Email:</strong> {{ $businessContactEmail }}<br>
     <strong>Web:</strong> {{ url('/') }}

  </div>
 <div class="receipt-info" style="text-align: right;">
  <div style="display: inline-block; text-align: left;">
    <div class="receipt-label">
      Receipt for <span style="color: black;">#RID{{ $subscription->id }}</span>
    </div>
    <div class="receipt-date">
      Transaction Date: {{ date('F d, Y', strtotime($subscription->created_at ?? now())) }}
    </div>
  </div>
</div>


<div class="recipient">
  <strong>User Details:</strong>
  <div>{{ $subscription->user->first_name ?? '' }} {{ $subscription->user->last_name ?? '' }}</div>
  <div> {{ $subscription->user->email }}</div>
  <div> {{ $subscription->user->phone }}</div>
</div>
 <div class="border mb-4 p-3" style="background-color: #EDF9F859; border-color: #14b19e29 !important;">
<div style="margin: 20px 0; font-size: 14px; color: #444;">
    <p>
        Thank you for subscribing to our {{ $subscription->plan->name ?? 'plan' }}. We hope it brings great value to your ride experience.
    </p>
    <p>
        Your subscription is valid from <strong>{{ date('F d, Y', strtotime($subscription->starts_at)) }}</strong> to  <strong>{{ date('F d, Y', strtotime($subscription->ends_at)) }}</strong>.
        You can manage or cancel your subscription anytime through your dashboard.
    </p>
    <p>
        For questions or support, feel free to reach out to us. We’re here to help!
    </p>
</div>
</div>
  </br>
<table>
  <thead>
    <tr>
      <th>PRODUCT / SERVICE</th>
      <th>Plan</th>
      <th>Amount</th>
      <th>Start Date</th>
      <th>End Date</th>
    </tr>
  </thead>
  <tbody>
    <tr>
      <td>{{ $subscription->plan->name ?? 'N/A' }}</td>
      <td>{{ $subscription->plan->description }}</td>
      <td>${{ number_format($total, 2) }}</td>

      <td>{{ date('F d, Y', strtotime($subscription->starts_at)) }}</td>
      <td>{{ date('F d, Y', strtotime($subscription->ends_at)) }}</td>
    </tr>
  </tbody>
</table>
</div>
</br>

 <div class="border mb-4 p-3" style="background-color: #EDF9F859; border-color: #14b19e29 !important;">
        <div class="text-dark">
            <h4 class="fw-medium text-primary" style="margin:0 0 10px">
                {{ translate('Payment_Info') }}:
            </h4>
         <table style="width: 100%;">
    <tbody>
        <!-- <tr>
            <td style="padding: 4px;">
                <strong>{{ translate('A.C_Name') }}:</strong>
                <span class="fw-medium text-dark">
                    {{ $user->first_name ?? '' }} {{ $user->last_name ?? '' }}
                </span>
            </td>
        </tr>
        <tr>
            <td style="padding: 4px;">
                <strong>{{ translate('Phone') }}:</strong>
                <span class="fw-medium text-dark">{{$user->phone ?? '' }}</span>
            </td>
        </tr>
        <tr> -->
            <td style="padding: 4px;">
                <strong>{{ translate('Payment_Type') }}:</strong>
                <span class="fw-medium text-dark">M-Paisa</span>
            </td>
        </tr>
       @php
    $var = $subscription->status === 'active' ? 'Paid' : 'UnPaid';
@endphp

        <tr>
            <td style="padding: 4px;">
                <strong>{{ translate('Payment_Status') }}:</strong>
                <span class="fw-medium text-dark">{{ $var?? '' }}</span>
            </td>
        </tr>
         <tr>
            <td style="padding: 4px;">
                <strong>{{ translate('Payment_transaction_id	') }}:</strong>
                <span class="fw-medium text-dark">{{ $subscription->transaction_id	 ?? '' }}</span>
            </td>
        </tr>
    </tbody>
</table>

        </div>
    </div>
</div>

</br>
</br>

  <p class="text-dark">
        {{ translate('Thank_you_for_choosing') }} {{ $businessName }}.
        {{ translate('please') }} <a href="{{ url('/') }}" class="text-primary">
            {{ translate('contact_us') }}</a> {{ translate('for any queries') }}.
    </p>
    {{-- <p>{{translate('Fare does not include fees that may be charged by your bank')}}
        . {{translate('Please contact your bank directly for inquiries')}}.</p> --}}

    <div class="p-3" style="background-color: #e0fffb">
        <table class="w-100">
            <tbody>
            <tr>
                <td class="text-start">
                    <a href="{{ url('/') }}">{{ url('/') }}</a>
                </td>
                <td class="text-center">
                    <a href="tel:{{ $businessContactPhone }}">{{ $businessContactPhone }}</a>
                </td>
                <td class="text-end">
                    <a href="mailto:{{ $businessContactEmail }}">
                        {{ $businessContactEmail }}
                            </a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</body>

<script>
    window.print();
</script>
</html>