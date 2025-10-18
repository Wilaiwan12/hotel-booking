@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background: linear-gradient(to bottom, #d6efff, #81d4fa);">
    <div class="card shadow-lg border-0" style="width: 100%; max-width: 400px; border-radius: 1rem;">
        <div class="card-body p-5 text-center">
            
            <div class="mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="#1991d9" class="bi bi-person-fill" viewBox="0 0 16 16">
                  <path d="M3 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H3zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                </svg>
            </div>
            
            <h1 class="text-center mb-1" style="color: #1991d9; font-weight: 700;">HotelBooking</h1>
            <h2 class="text-center mb-5" style="color: #555; font-size: 1.5rem;">User Login</h2>

            @if ($errors->any())
                <div class="alert alert-danger p-2 small">
                    <ul class="mb-0 list-unstyled">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="mb-4">
                    <input type="email" name="email" class="form-control form-control-lg custom-input" placeholder="Email" value="{{ old('email') }}" required>
                </div>

                <div class="mb-4">
                    <input type="password" name="password" class="form-control form-control-lg custom-input" placeholder="Password" required>
                </div>

                <div class="text-center mb-4 me-1">
                    <a href="{{ route('password.request') }}" class="text-info small" style="color: #1991d9 !important; text-decoration: none;">
                        Forgot Password?
                    </a>
                </div>

                <button type="submit" class="btn w-100 py-3 text-white fw-bold login-btn" 
                        style="background-color: #1991d9; border-color: #1991d9; border-radius: 2rem; font-size: 1.1rem; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                    เข้าสู่ระบบ (Login)
                </button>
            </form>
            
            <div class="text-center mt-4">
                <span style="color: #6c757d;">ยังไม่มีบัญชี?</span> 
                <a href="{{ route('register') }}" style="color: #1991d9; text-decoration: none; font-weight: bold;">
                    สร้างบัญชี (Create Account)
                </a>
            </div>
            
        </div>
    </div>
</div>

<style>
/* 1. Global Background/Card Style */
body {
    /* Gradient: จากฟ้าอ่อนมาก (#d6efff) ไป ฟ้าอ่อน (#81d4fa) */
    background: linear-gradient(to bottom, #d6efff, #81d4fa) !important; 
}
.card.shadow-lg {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
}

/* 2. Custom Input Styles (Bright Blue Focus) */
.custom-input {
    border-radius: 0.75rem; 
    border: none; 
    /* Shadow uses the new accent color for subtle glow */
    box-shadow: inset 0 1px 3px rgba(0,0,0,.1), 0 0 0 0.2rem rgba(25, 145, 217, 0.1); 
}

.custom-input:focus {
    /* New accent blue focus border and stronger shadow */
    border-color: #1991d9 !important;
    box-shadow: 0 0 0 0.2rem rgba(25, 145, 217, 0.5) !important;
}

/* 3. Button Hover Effect */
.login-btn:hover {
    background-color: #167fc4 !important; /* Slightly darker new accent blue on hover */
    border-color: #167fc4 !important;
}
</style>
@endsection