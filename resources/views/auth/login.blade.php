@extends('layouts.app')

@section('title', 'Login')
@section('content')
<div class="card">
    <div class="logo">
        <h1>🔐 Login</h1>
        <p>Access your account</p>
    </div>
    
    @if($errors->any())
        <div class="alert alert-error">
            Invalid email or password.
        </div>
    @endif
    
    <form method="POST" action="{{ route('login') }}">
        @csrf
        
        <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" 
                   placeholder="Enter your email" required>
        </div>
        
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" 
                   placeholder="Enter your password" required>
        </div>
        
        <button type="submit" class="btn">Login</button>
    </form>
    
    <div class="links">
        Don't have an account? <a href="{{ route('register') }}">Register here</a>
        <br><br>
        <a href="{{ url('/') }}">← Back to Home</a>
    </div>
</div>
@endsection