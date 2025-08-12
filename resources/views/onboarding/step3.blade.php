@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Step 3: Company Details</h2>
    <form method="POST" action="{{ route('onboarding.step3.store') }}">
        @csrf

        <div class="mb-3">
            <label for="company_name" class="form-label">Company Name</label>
            <input type="text" name="company_name" id="company_name"
                   value="{{ old('company_name', $session->company_name ?? '') }}"
                   class="form-control @error('company_name') is-invalid @enderror" required>
            @error('company_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="subdomain" class="form-label">Desired Subdomain</label>
            <div class="input-group">
                <input type="text" name="subdomain" id="subdomain"
                       value="{{ old('subdomain', $session->subdomain ?? '') }}"
                       class="form-control @error('subdomain') is-invalid @enderror" required>
                <span class="input-group-text">.myapp.test</span>
                @error('subdomain')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="industry" class="form-label">Industry (optional)</label>
            <input type="text" name="industry" id="industry"
                   value="{{ old('industry', $session->company_meta['industry'] ?? '') }}"
                   class="form-control @error('industry') is-invalid @enderror">
            @error('industry')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="company_size" class="form-label">Company Size (optional)</label>
            <input type="text" name="company_size" id="company_size"
                   value="{{ old('company_size', $session->company_meta['company_size'] ?? '') }}"
                   class="form-control @error('company_size') is-invalid @enderror">
            @error('company_size')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Next</button>
    </form>
</div>
@endsection
