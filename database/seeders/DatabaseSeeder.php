<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Wikrama',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admi1'),
            'role' => 'admin',
            'initial_password' => 'admi1',
            'is_password_changed' => false,
        ]);

        User::create([
            'name' => 'Operator Wikrama',
            'email' => 'operator@gmail.com',
            'password' => Hash::make('oper2'),
            'role' => 'staff',
            'initial_password' => 'oper2',
            'is_password_changed' => false,
        ]);

        $this->call(ItemAndLendingSeeder::class);
    }
}
