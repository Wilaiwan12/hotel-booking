<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;
use App\Models\RoomImage;
use Illuminate\Support\Facades\Storage;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::with('images')->get();
        return view('rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('rooms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer',
            'price' => 'required|integer',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048'
        ]);

        $room = Room::create($validated);

        // อัปโหลดหลายรูป
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('rooms', 'public');
                $room->images()->create(['image_url' => $path]);
            }
        }

        return redirect()->route('rooms.index')->with('success', 'สร้างห้องเรียบร้อยแล้ว');
    }

    public function show(Room $room)
    {
        $room->load('images');
        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room)
    {
        $room->load('images');
        return view('rooms.edit', compact('room'));
    }

    public function update(Request $request, Room $room)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'capacity' => 'required|integer',
            'price' => 'required|integer',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'delete_images.*' => 'nullable|integer'
        ]);

        $room->update([
            'name' => $validated['name'],
            'capacity' => $validated['capacity'],
            'price' => $validated['price'],
        ]);

        // ลบรูปเดิมที่เลือก
        if ($request->filled('delete_images')) {
            foreach ($request->delete_images as $imgId) {
                $img = $room->images()->find($imgId);
                if ($img) {
                    Storage::disk('public')->delete($img->image_url);
                    $img->delete();
                }
            }
        }

        // อัปโหลดรูปใหม่
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('rooms', 'public');
                $room->images()->create(['image_url' => $path]);
            }
        }

        return redirect()->route('rooms.show', $room)->with('success', 'อัปเดตห้องเรียบร้อยแล้ว');
    }

    public function destroy(Room $room)
    {
        // ลบรูปทั้งหมดก่อนลบห้อง
        foreach ($room->images as $img) {
            Storage::disk('public')->delete($img->image_url);
        }
        $room->delete();

        return redirect()->route('rooms.index')->with('success', 'ลบห้องเรียบร้อยแล้ว');
    }
}
