@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2 class="mb-3">{{ $room->name }}</h2>
    <p><strong>ความจุ:</strong> {{ $room->capacity }} คน</p>
    <p><strong>ราคา:</strong> {{ number_format($room->price) }} บาท/คืน</p>

    <!-- แสดงรูปหลัก (image_url) ถ้ามี -->
    @if($room->image_url)
        <img src="{{ $room->image_url }}" alt="{{ $room->name }}" class="img-fluid mb-3 rounded">
    @endif

    <!-- แสดงรูปหลายรูปจาก room_images -->
    @if($room->images->count())
        <h4>รูปภาพเพิ่มเติม</h4>
        <div class="row mb-4">
            @foreach($room->images as $img)
            <div class="col-md-4 mb-2">
                <img src="{{ asset('storage/'.$img->image_url) }}" alt="{{ $room->name }}" class="img-fluid rounded">
            </div>
            @endforeach
        </div>
    @endif

    <!-- ปุ่มแก้ไข / ลบ / กลับ -->
    <a href="{{ route('rooms.edit', $room) }}" class="btn btn-warning">แก้ไข</a>
    <form action="{{ route('rooms.destroy', $room) }}" method="POST" style="display:inline;">
        @csrf
        @method('DELETE')
        <button type="submit" onclick="return confirm('คุณต้องการลบห้องนี้จริงหรือไม่?')" class="btn btn-danger">ลบ</button>
    </form>
    <a href="{{ route('rooms.index') }}" class="btn btn-secondary">กลับไปหน้ารายการห้อง</a>
</div>
@endsection
