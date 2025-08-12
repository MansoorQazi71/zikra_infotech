@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>Step 1: Account Information</h2>
    <form method="POST" action="{{ route('onboarding.step1.store') }}">
        @csrf
        <div class="mb-3">
            <label for="full_name" class="form-label">Full Name</label>
            <input type="text" name="full_name" id="full_name"
                   value="{{ old('full_name', $session->full_name ?? '') }}"
                   class="form-control @error('full_name') is-invalid @enderror" required>
            @error('full_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" name="email" id="email"
                   value="{{ old('email', $session->email ?? '') }}"
                   class="form-control @error('email') is-invalid @enderror" required>
            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>

        <button type="submit" class="btn btn-primary">Next</button>
    </form>
</div>
@endsection
