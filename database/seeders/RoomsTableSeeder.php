<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RoomsTableSeeder extends Seeder
{
    public function run()
    {
        DB::table('rooms')->insert([
            [
                'name' => 'Deluxe Room',
                'price' => 1200,
                'image_url' => 'deluxe.jpg'
            ],
            [
                'name' => 'Suite',
                'price' => 2500,
                'image_url' => 'suite.jpg'
            ]
        ]);
    }
}

