@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Step 5: Confirm Your Details</h2>
    <form method="POST" action="{{ route('onboarding.step5.store') }}">
        @csrf
        <div class="mb-3">
            <h4>Account</h4>
            <p><strong>Name:</strong> {{ $session->full_name }}</p>
            <p><strong>Email:</strong> {{ $session->email }}</p>
        </div>

        <div class="mb-3">
            <h4>Company</h4>
            <p><strong>Name:</strong> {{ $session->company_name }}</p>
            <p><strong>Subdomain:</strong> {{ $session->subdomain }}.myapp.test</p>
        </div>

        <div class="mb-3">
            <h4>Billing</h4>
            <p><strong>Name:</strong> {{ $session->billing_name }}</p>
            <p><strong>Address:</strong> {{ $session->billing_address }}</p>
            <p><strong>Country:</strong> {{ $session->billing_country }}</p>
            <p><strong>Phone:</strong> {{ $session->billing_phone }}</p>
        </div>

        <button type="submit" class="btn btn-success">Complete Onboarding</button>
    </form>
</div>
@endsection
