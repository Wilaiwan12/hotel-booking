<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ระบบจองห้องพัก</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
/* ------------------------------------------------ */
/* 1. ACCENT COLOR DEFINITION (Bright Blue: #1991d9) */
/* ------------------------------------------------ */
.accent-blue-text {
    color: #1991d9 !important;
}

.accent-blue-btn-solid {
    background-color: #1991d9;
    border-color: #1991d9;
    color: white;
    font-weight: 600;
}
.accent-blue-btn-solid:hover {
    background-color: #167fc4;
    border-color: #167fc4;
    color: white;
}

.accent-blue-btn-outline {
    border-color: #1991d9;
    color: #1991d9;
    font-weight: 600;
}
.accent-blue-btn-outline:hover {
    background-color: #1991d9;
    color: white;
}

/* 2. GRADIENT BAR STYLE */
.navbar-gradient-bar {
    height: 5px; /* ความหนาของแถบ gradient */
    /* Gradient สีฟ้าอ่อนไปฟ้าสดใส */
    background: linear-gradient(to right, #91c8ff, #1991d9); 
}

/* 3. Hero Section (สำหรับหน้า Home) */
.hero {
    background: url('https://cdn.pixabay.com/photo/2017/06/03/21/16/hotel-2361112_1280.jpg') center/cover no-repeat;
    color: white;
    height: 60vh;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    position: relative;
}

.hero::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.4);
}

.hero > div {
    position: relative;
    z-index: 2;
}

/* กล่องค้นหา */
.search-box {
    background: white;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    border-radius: 10px;
    padding: 20px;
    margin-top: -50px;
    position: relative;
    z-index: 10;
}
    </style>
</head>
<body>

    {{-- Navbar --}}
    <nav class="navbar navbar-expand-lg bg-white shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold accent-blue-text" href="{{ url('/') }}" style="font-size: 1.8rem;">
                HotelBooking
            </a>
            
            <div class="ms-auto">
                @guest
                    <a href="{{ route('login') }}" 
                       class="btn accent-blue-btn-outline me-2 rounded-3 px-3">
                        เข้าสู่ระบบ
                    </a>
                    <a href="{{ route('register') }}" 
                       class="btn accent-blue-btn-solid rounded-3 px-3">
                        สร้างบัญชีผู้ใช้
                    </a>
                @else
                    <span class="me-3">ยินดีต้อนรับ, {{ Auth::user()->name }}</span>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-danger btn-sm">ออกจากระบบ</button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>
    
    <div class="navbar-gradient-bar"></div>

    <div>
        @yield('content')
    </div>

    <footer class="text-center py-4 mt-5 bg-light">
        <p class="mb-0">© 2025 HotelBooking System | จัดทำโดย WILAIWAN</p>
    </footer>

</body>
</html>