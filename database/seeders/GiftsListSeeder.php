<?php

namespace Database\Seeders;

use App\Models\GiftsList;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GiftsListSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GiftsList::create([
            'user_id' => 1,
            'friend_id' => 1,
            'friend_nickname' => 'Henryk',
            'is_official' => true,
            'is_official' => false,
        ]);

        GiftsList::create([
            'user_id' => 1,
            'friend_id' => null,
            'friend_nickname' => 'Marek',
            'is_official' => false,
            'is_official' => false,
        ]);
    }
}
