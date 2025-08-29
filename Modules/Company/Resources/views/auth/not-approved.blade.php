@extends('layouts.company-auth')

@section('content')
    <div class="alert alert-info mt-5 text-center">
        <h4>{{ translate('Registration Successful!') }}</h4>
        <p>{{ translate('Your account is pending admin approval. You will be notified once it is approved.') }}</p>
    </div>
@endsection
