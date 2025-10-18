@extends('layouts.app')

@section('content')

<!-- 1. Hero Section -->
<div class="room-hero-bg">
    <div class="text-center pt-24 pb-12 md:pt-48 md:pb-24">
        <h1 class="text-white text-4xl md:text-6xl font-extrabold" style="text-shadow: 2px 2px 4px rgba(0,0,0,0.5);">
            จองห้องพักในราคาถูกใจ
        </h1>
        <p class="text-white text-xl mt-4" style="text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">
            ค้นหาและจองห้องพักที่ดีที่สุดสำหรับคุณ
        </p>
    </div>
</div>

<!-- 2. Main Content -->
<div class="container main-content-pushup">
    <div class="bg-white p-5 md:p-8 rounded-4 shadow-xl">

        <!-- Featured Rooms -->
        <div class="text-center mb-5 mt-3">
            <h2 class="fw-bold text-accent-blue">ห้องพักแนะนำ 🌟</h2>
            <p class="text-muted">เลือกห้องพักยอดนิยมในราคาพิเศษ</p>
        </div>

        <div class="row mb-5">
            @foreach($featuredRooms as $room)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 rounded-4 h-100 overflow-hidden card-hover-effect">
                    @php
                        $imageUrl = $room->images->first()->image_url ?? $room->image_url ?? 'https://placehold.co/400x220/E0F7FA/000?text=No+Image';
                        $imageUrl = Str::startsWith($imageUrl, ['http://','https://']) ? $imageUrl : Storage::url($imageUrl);
                    @endphp
                    <img src="{{ $imageUrl }}" 
                        class="card-img-top rounded-top-4" 
                        alt="{{ $room->name }}" 
                        style="height:220px; object-fit:cover; transition: transform 0.3s;"
                        onmouseover="this.style.transform='scale(1.05)';" 
                        onmouseout="this.style.transform='scale(1)';">

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-accent-blue fw-semibold">{{ $room->name }}</h5>
                        <p class="card-text text-muted">รองรับ {{ $room->capacity }} คน</p>
                        <p class="fw-bold text-accent-blue">{{ number_format($room->price) }} บาท/คืน</p>

                        <a href="{{ route('rooms.show', $room->id) }}" class="btn btn-accent-blue mt-auto w-100 rounded-pill shadow-sm">
                            ดูรายละเอียด
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- All Rooms -->
        <div class="text-center mb-5">
            <h2 class="fw-bold text-accent-blue">ห้องพักทั้งหมด 🌴</h2>
        </div>

        <div class="row">
            @foreach($rooms as $room)
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 rounded-4 h-100 overflow-hidden card-hover-effect">
                    @php
                        $imageUrl = $room->images->first()->image_url ?? $room->image_url ?? 'https://placehold.co/400x220/E0F7FA/000?text=No+Image';
                        $imageUrl = Str::startsWith($imageUrl, ['http://','https://']) ? $imageUrl : Storage::url($imageUrl);
                    @endphp
                    <img src="{{ $imageUrl }}" 
                        class="card-img-top rounded-top-4" 
                        alt="{{ $room->name }}" 
                        style="height:220px; object-fit:cover; transition: transform 0.3s;"
                        onmouseover="this.style.transform='scale(1.05)';" 
                        onmouseout="this.style.transform='scale(1)';">

                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title text-accent-blue fw-semibold">{{ $room->name }}</h5>
                        <p class="card-text text-muted">รองรับ {{ $room->capacity }} คน</p>
                        <p class="fw-bold text-accent-blue">{{ number_format($room->price) }} บาท/คืน</p>

                        <a href="{{ route('rooms.show', $room->id) }}" class="btn btn-accent-blue mt-auto w-100 rounded-pill shadow-sm">
                            ดูรายละเอียด
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

    </div>
</div>

<style>
.text-accent-blue { color: #1991d9 !important; }
.btn-accent-blue { background-color: #1991d9; border-color: #1991d9; color: white; font-weight:600; transition:0.3s; }
.btn-accent-blue:hover { background-color:#167fc4; border-color:#167fc4; color:white; }

.room-hero-bg {
    background-image: url('https://youimg1.tripcdn.com/target/100s1f000001gx55z9991.jpg');
    background-size: cover;
    background-position: center top;
    background-repeat: no-repeat;
    height: 450px; width:100%; margin-top:-16px; position: relative; z-index:0;
}

.main-content-pushup { margin-top:-200px; position: relative; z-index:1; padding-bottom:50px; }

.card-hover-effect:hover { transform: translateY(-5px); transition: transform 0.3s ease-in-out; }
.card-hover-effect { transition: transform 0.3s ease-in-out; }

.card-body { padding:1.5rem; }

@media (max-width:768px){
    .room-hero-bg { height:350px; }
    .main-content-pushup { margin-top:-100px; }
}
</style>

@endsection
