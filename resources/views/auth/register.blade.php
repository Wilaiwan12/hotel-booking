@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="min-height: 100vh; background: linear-gradient(to bottom, #d6efff, #81d4fa);">
    <div class="card shadow-lg border-0" style="width: 100%; max-width: 400px; border-radius: 1rem;">
        <div class="card-body p-5 text-center">
            
            <div class="mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="#1991d9" class="bi bi-person-plus-fill" viewBox="0 0 16 16">
                  <path d="M1 14s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H1zm5-6a3 3 0 1 0 0-6 3 3 0 0 0 0 6z"/>
                  <path fill-rule="evenodd" d="M13.5 5a.5.5 0 0 1 .5.5V7h1.5a.5.5 0 0 1 0 1H14v1.5a.5.5 0 0 1-1 0V8h-1.5a.5.5 0 0 1 0-1H13V5.5a.5.5 0 0 1 .5-.5z"/>
                </svg>
            </div>
            
            <h2 class="text-center mb-5" style="color: #1991d9; font-size: 1.8rem; font-weight: 700;">สร้างบัญชีใหม่</h2>
            
            @if (session('status'))
                <div class="alert alert-success p-2 small">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('register.submit') }}">
                @csrf

                <div class="mb-4">
                    <input type="text" name="name" id="name" class="form-control form-control-lg custom-input" placeholder="ชื่อ (Name)" value="{{ old('name') }}" required>
                    @error('name')
                        <div class="text-start text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <input type="email" name="email" id="email" class="form-control form-control-lg custom-input" placeholder="อีเมล (Email)" value="{{ old('email') }}" required>
                    @error('email')
                        <div class="text-start text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <input type="password" name="password" id="password" class="form-control form-control-lg custom-input" placeholder="รหัสผ่าน (Password)" required>
                    @error('password')
                        <div class="text-start text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-5">
                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-lg custom-input" placeholder="ยืนยันรหัสผ่าน (Confirm Password)" required>
                </div>

                <button type="submit" class="btn w-100 py-3 text-white fw-bold register-btn" 
                        style="background-color: #1991d9; border-color: #1991d9; border-radius: 2rem; font-size: 1.1rem; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);">
                    สมัครสมาชิก
                </button>
            </form>
            
            <div class="text-center mt-4">
                <span style="color: #6c757d;">มีบัญชีอยู่แล้ว?</span> 
                <a href="{{ route('login') }}" style="color: #1991d9; text-decoration: none; font-weight: bold;">
                    เข้าสู่ระบบ
                </a>
            </div>
            
        </div>
    </div>
</div>

<style>
/* --- STYLES TO MATCH LOGIN PAGE (Bright Blue Theme) --- */

/* 1. Global Background/Card Style */
body {
    /* Gradient: Bright Sky Blue */
    background: linear-gradient(to bottom, #d6efff, #81d4fa) !important; 
}
.card.shadow-lg {
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
}

/* 2. Custom Input Styles (Removed default labels, used placeholders) */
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
.register-btn:hover {
    background-color: #167fc4 !important; /* Slightly darker new accent blue on hover */
    border-color: #167fc4 !important;
}
</style>
@endsection