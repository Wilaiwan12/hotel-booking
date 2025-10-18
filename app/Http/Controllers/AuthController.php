<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // -------------------------------
    // แสดงหน้าเข้าสู่ระบบ
    // -------------------------------
    public function showLoginForm()
    {
        return view('auth.login'); // resources/views/auth/login.blade.php
    }

    // -------------------------------
    // เข้าสู่ระบบ
    // -------------------------------
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->remember)) {
            $request->session()->regenerate();

            // 👇 เข้าสู่ระบบสำเร็จ → ไปหน้าแรก
            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'อีเมลหรือรหัสผ่านไม่ถูกต้อง',
        ])->onlyInput('email');
    }

    // -------------------------------
    // แสดงหน้าสมัครสมาชิก
    // -------------------------------
    public function showRegisterForm()
    {
        return view('auth.register'); // resources/views/auth/register.blade.php
    }
public function register(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|string|email|max:255|unique:users',
        'password' => 'required|string|min:6|confirmed',
    ]);

    $user = User::create([
        'name' => $validated['name'],
        'email' => $validated['email'],
        'password' => Hash::make($validated['password']),
    ]);

    Auth::login($user);

    // 👉 สมัครเสร็จแล้วกลับหน้า welcome
    return redirect('/')->with('success', 'สมัครสมาชิกสำเร็จ! ยินดีต้อนรับเข้าสู่ระบบ');
}


    // -------------------------------
    // แสดงหน้าลืมรหัสผ่าน
    // -------------------------------
    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password'); // resources/views/auth/forgot-password.blade.php
    }

    // -------------------------------
    // ลืมรหัสผ่าน → ไปสมัครสมาชิก
    // -------------------------------
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'nullable|email',
        ]);

        return redirect()->route('register')->with('status', 'โปรดสมัครสมาชิกใหม่เพื่อใช้งานระบบ');
    }

    // -------------------------------
    // ออกจากระบบ
    // -------------------------------
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // 👇 กลับหน้าแรก
        return redirect('/');
    }
    
}
