<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run()
    {
        Room::create([
            'name' => 'โรงแรมริมทะเล',
            'capacity' => 2,
            'price' => 1500,
            'image_url' => 'https://www.chillpainai.com/src/wewakeup/scoop/img_scoop/scoop/kat/pattaya/u%20pattaya/10628196_980755035296321_166182560962308817_n.jpg'
        ]);

        Room::create([
            'name' => 'รีสอร์ทในป่า',
            'capacity' => 4,
            'price' => 2200,
            'image_url' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=800&q=80'
        ]);

        Room::create([
            'name' => 'คอนโดใจกลางเมือง',
            'capacity' => 3,
            'price' => 1800,
            'image_url' => 'https://cdn.ennxo.com/uploads/products/640/f45682f3dd704276a35afacb90b01466.jpg'
        ]);
    }
}
