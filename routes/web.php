<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RoomController;
use App\Models\Room;

// หน้า Welcome
Route::get('/', function () {
    // ดึงห้องทั้งหมดจากฐานข้อมูล
    $rooms = Room::all();

    // ดึงเฉพาะห้องที่เป็น featured (ถ้ามี column is_featured)
    $featuredRooms = Room::where('is_featured', true)->get();

    return view('welcome', compact('rooms', 'featuredRooms'));
});

// Resource สำหรับจัดการห้องพัก
Route::resource('rooms', RoomController::class);

// 🔐 Auth Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ลืมรหัสผ่าน → ไปสมัครสมาชิก
Route::get('/forgot-password', function () {
    return redirect()->route('register');
})->name('password.request');

Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

// หน้า Home หลังล็อกอินหรือสมัครสมาชิกสำเร็จ
Route::get('/home', function () {
    return view('home'); // สร้างไฟล์ resources/views/home.blade.php ด้วย
})->name('home');
