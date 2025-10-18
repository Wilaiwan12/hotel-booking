@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <h2>รายการห้องทั้งหมด</h2>
    <a href="{{ route('rooms.create') }}" class="btn btn-primary mb-3">สร้างห้องใหม่</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ชื่อ</th>
                <th>ความจุ</th>
                <th>ราคา</th>
                <th>การกระทำ</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rooms as $room)
                <tr>
                    <td>{{ $room->name }}</td>
                    <td>{{ $room->capacity }}</td>
                    <td>{{ number_format($room->price) }} บาท</td>
                    <td>
                        <a href="{{ route('rooms.show', $room) }}" class="btn btn-info btn-sm">ดู</a>
                        <a href="{{ route('rooms.edit', $room) }}" class="btn btn-warning btn-sm">แก้ไข</a>
                        <form action="{{ route('rooms.destroy', $room) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('คุณต้องการลบห้องนี้จริงหรือไม่?')" class="btn btn-danger btn-sm">ลบ</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
