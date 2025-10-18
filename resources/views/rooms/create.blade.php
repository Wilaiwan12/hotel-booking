@extends('layouts.app')

@section('content')
<div class="container mt-5" style="max-width:600px;">
    <h2 class="mb-4">สร้างห้องพัก</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('rooms.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
            <label>ชื่อห้อง</label>
            <input type="text" name="name" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>จำนวนคน</label>
            <input type="number" name="capacity" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>ราคา</label>
            <input type="number" name="price" class="form-control" required>
        </div>

        <div class="mb-3">
            <label>รูปภาพหลายไฟล์</label>
            <input type="file" name="images[]" class="form-control" multiple>
        </div>

        <button type="submit" class="btn btn-primary">บันทึก</button>
    </form>
</div>
@endsection
