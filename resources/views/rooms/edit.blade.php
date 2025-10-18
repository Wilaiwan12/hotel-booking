@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>แก้ไขห้อง: {{ $room->name }}</h2>

    <form action="{{ route('rooms.update', $room) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>ชื่อห้อง</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', $room->name) }}" required>
        </div>

        <div class="mb-3">
            <label>ความจุ</label>
            <input type="number" name="capacity" class="form-control" value="{{ old('capacity', $room->capacity) }}" required>
        </div>

        <div class="mb-3">
            <label>ราคา</label>
            <input type="number" name="price" class="form-control" value="{{ old('price', $room->price) }}" required>
        </div>

        <div class="mb-3">
            <label>เพิ่มรูปใหม่ (เลือกหลายไฟล์ได้)</label>
            <input type="file" name="images[]" multiple class="form-control">
        </div>

        <h4>รูปเดิม</h4>
        <div class="row">
            @foreach($room->images as $img)
            <div class="col-md-3 mb-3 text-center">
                <img src="{{ asset('storage/'.$img->image_url) }}" class="img-fluid mb-1" style="height:100px; object-fit:cover;">
                <div>
                    <label>
                        <input type="checkbox" name="delete_images[]" value="{{ $img->id }}">
                        ลบรูปนี้
                    </label>
                </div>
            </div>
            @endforeach
        </div>

        <button type="submit" class="btn btn-primary">อัปเดตห้อง</button>
        <a href="{{ route('rooms.show', $room) }}" class="btn btn-secondary">กลับ</a>
    </form>
</div>
@endsection
