@extends('layouts.app')

@section('title', 'Register')
@section('content')
<div class="card">
    <div class="logo">
        <h1>📝 Register</h1>
        <p>Create a new account</p>
    </div>
    
    <form method="POST" action="{{ route('register') }}">
        @csrf
        
        <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" 
                   placeholder="Enter your name" required>
            @error('name')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" 
                   placeholder="Enter your email" required>
            @error('email')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" 
                   placeholder="Create password (min 6 characters)" required>
            @error('password')
                <div class="error">{{ $message }}</div>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input type="password" id="password_confirmation" name="password_confirmation" 
                   placeholder="Repeat your password" required>
        </div>
        
        <button type="submit" class="btn">Register</button>
    </form>
    
    <div class="links">
        Already have an account? <a href="{{ route('login') }}">Login here</a>
        <br><br>
        <a href="{{ url('/') }}">← Back to Home</a>
    </div>
</div>
@endsection