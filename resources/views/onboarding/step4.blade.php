@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Step 4: Billing Information</h2>
    <form method="POST" action="{{ route('onboarding.step4.store') }}">
        @csrf

        <div class="mb-3">
            <label for="billing_name" class="form-label">Billing Name</label>
            <input type="text" name="billing_name" id="billing_name"
                   value="{{ old('billing_name', $session->billing_name ?? '') }}"
                   class="form-control @error('billing_name') is-invalid @enderror" required>
            @error('billing_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="billing_address" class="form-label">Billing Address</label>
            <textarea name="billing_address" id="billing_address"
                      class="form-control @error('billing_address') is-invalid @enderror" required>{{ old('billing_address', $session->billing_address ?? '') }}</textarea>
            @error('billing_address')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="billing_country" class="form-label">Country</label>
            <input type="text" name="billing_country" id="billing_country"
                   value="{{ old('billing_country', $session->billing_country ?? '') }}"
                   class="form-control @error('billing_country') is-invalid @enderror" required>
            @error('billing_country')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="billing_phone" class="form-label">Phone</label>
            <input type="text" name="billing_phone" id="billing_phone"
                   value="{{ old('billing_phone', $session->billing_phone ?? '') }}"
                   class="form-control @error('billing_phone') is-invalid @enderror" required>
            @error('billing_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Next</button>
    </form>
</div>
@endsection
