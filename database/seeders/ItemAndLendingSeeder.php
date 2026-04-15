<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use App\Models\Item;
use App\Models\Lending;
use Carbon\Carbon;

class ItemAndLendingSeeder extends Seeder
{
    public function run()
    {
        // Setup categories
        $katDapur = Category::create([
            'name' => 'Alat Dapur',
            'division_pj' => 'Dapur Umum'
        ]);

        $katElektronik = Category::create([
            'name' => 'Elektronik',
            'division_pj' => 'IT Dept'
        ]);

        // Setup items
        $item1 = Item::create([
            'category_id' => $katDapur->id,
            'name' => 'Piring',
            'total' => 100,
            'repair' => 0
        ]);

        $item2 = Item::create([
            'category_id' => $katElektronik->id,
            'name' => 'Komputer',
            'total' => 130,
            'repair' => 3
        ]);

        $item3 = Item::create([
            'category_id' => $katElektronik->id,
            'name' => 'Laptop',
            'total' => 215,
            'repair' => 0
        ]);

        $item4 = Item::create([
            'category_id' => $katDapur->id,
            'name' => 'Gelas',
            'total' => 50,
            'repair' => 0
        ]);

        // Setup lending for Komputer (matches screenshot 1 row format)
        Lending::create([
            'item_id' => $item2->id,
            'name' => 'Pak Asep',
            'keterangan' => 'Untuk di lab',
            'date' => Carbon::parse('2023-01-14'),
            'total_lent' => 25,
            'returned' => false,
            'user_name' => 'operator wikrama'
        ]);
        
        // Add another lending just to make count > 1
        Lending::create([
            'item_id' => $item3->id,
            'name' => 'Bu Ina',
            'keterangan' => 'Untuk Rapat',
            'date' => Carbon::now(),
            'total_lent' => 5,
            'returned' => true,
            'user_name' => 'admin wikrama'
        ]);
    }
}
