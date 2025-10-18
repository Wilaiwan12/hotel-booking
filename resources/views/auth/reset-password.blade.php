@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width: 500px;">
    <h2 class="text-center mb-4">ตั้งรหัสผ่านใหม่</h2>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.update') }}">
        @csrf

        {{-- token ที่มาจากอีเมล --}}
        <input type="hidden" name="token" value="{{ request()->route('token') }}">
        <input type="hidden" name="email" value="{{ request()->email }}">

        <div class="mb-3">
            <label for="password" class="form-label">รหัสผ่านใหม่</label>
            <input 
                type="password" 
                name="password" 
                id="password" 
                class="form-control" 
                placeholder="••••••••" 
                required>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">ยืนยันรหัสผ่านใหม่</label>
            <input 
                type="password" 
                name="password_confirmation" 
                id="password_confirmation" 
                class="form-control" 
                placeholder="••••••••" 
                required>
        </div>

        <button type="submit" class="btn btn-primary w-100">บันทึกรหัสผ่านใหม่</button>
    </form>
</div>
@endsection
