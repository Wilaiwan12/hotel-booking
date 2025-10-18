<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Room;

class HomeController extends Controller
{
    public function index()
    {
        // ห้องพักแนะนำ
        $featuredRooms = [
            [
                'id' => 1,
                'name' => 'โรงแรมริมทะเล',
                'capacity' => 2,
                'price' => 1500,
                'image_url' => 'https://images.unsplash.com/photo-1551907234-8d4ffb7c6c3f?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 2,
                'name' => 'รีสอร์ทในป่า',
                'capacity' => 4,
                'price' => 2200,
                'image_url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80',
            ],
            [
                'id' => 3,
                'name' => 'คอนโดใจกลางเมือง',
                'capacity' => 3,
                'price' => 1800,
                'image_url' => 'https://images.unsplash.com/photo-1560185127-6b13c0b144fb?auto=format&fit=crop&w=800&q=80',
            ],
        ];

        $rooms = Room::all();

        return view('welcome', compact('featuredRooms', 'rooms'));
    }
}
