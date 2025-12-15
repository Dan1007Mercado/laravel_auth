@extends('layouts.app')

@section('title', 'Register')
@section('content')
<div class="card">
    <div class="card-body">
        <h4 class="card-title mb-4">Registration Form</h4>
        
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register.submit') }}">
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Full Name *</label>
                <input type="text" 
                       class="form-control @error('name') is-invalid @enderror" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}"
                       placeholder="Enter your full name">
                @error('name')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email Address *</label>
                <input type="email" 
                       class="form-control @error('email') is-invalid @enderror" 
                       id="email" 
                       name="email" 
                       value="{{ old('email') }}"
                       placeholder="Enter your email">
                @error('email')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password *</label>
                <input type="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       id="password" 
                       name="password"
                       placeholder="Enter password (min 6 characters)">
                @error('password')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Confirm Password *</label>
                <input type="password" 
                       class="form-control" 
                       id="password_confirmation" 
                       name="password_confirmation"
                       placeholder="Confirm your password">
            </div>

            <div class="mb-3">
                <label for="age" class="form-label">Age *</label>
                <input type="number" 
                       class="form-control @error('age') is-invalid @enderror" 
                       id="age" 
                       name="age" 
                       value="{{ old('age') }}"
                       placeholder="Enter your age (18-100)">
                @error('age')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="bio" class="form-label">Bio (Optional)</label>
                <textarea class="form-control @error('bio') is-invalid @enderror" 
                          id="bio" 
                          name="bio" 
                          rows="3"
                          placeholder="Tell us something about yourself">{{ old('bio') }}</textarea>
                @error('bio')
                    <div class="error-message">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-lg">
                    Submit Registration
                </button>
            </div>

            <div class="text-center mt-3">
                <a href="{{ url('/') }}" class="text-decoration-none">
                    ← Back to Home
                </a>
            </div>
        </form>
    </div>
</div>
@endsection