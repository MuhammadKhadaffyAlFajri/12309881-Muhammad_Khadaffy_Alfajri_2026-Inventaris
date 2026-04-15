<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Lending;
use Carbon\Carbon;

class FixLendingDateSeeder extends Seeder
{
    public function run(): void
    {
        Lending::truncate();

        $items = \App\Models\Item::all();

        Lending::create([
            'item_id' => $items[0]->id,
            'name' => 'Test User',
            'date' => Carbon::parse('2024-10-13 11:30:00'),
            'total_lent' => 5,
            'returned' => false,
            'user_name' => 'staff',
        ]);

        Lending::create([
            'item_id' => $items[1]->id,
            'name' => 'Test Returned',
            'date' => Carbon::parse('2024-10-13 14:45:00'),
            'total_lent' => 2,
            'returned' => true,
            'return_date' => Carbon::parse('2024-10-13 16:20:00'),
            'user_name' => 'staff',
        ]);
    }
}

