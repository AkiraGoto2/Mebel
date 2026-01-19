<?php

namespace Database\Seeders;

use App\Models\Furniture;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Furniture::create(['title'=>'Табурет','price'=>'500']);
        Furniture::create(['title'=>'Стул','price'=>'1500']);
        Furniture::create(['title'=>'Кресло','price'=>'3000']);
        Furniture::create(['title'=>'Диван','price'=>'10000']);

        User::create([
            'firstname' => 'Admin',
            'middlename' => 'Admin',
            'lastname' => 'Admin',
            
            'email' => 'test@example.com',

            'login' => 'admin',

            'password' => Hash::make('admin2025'),
            
            'tel' => '8 900 000 00 00',
            'role'=>'admin'
        ]);
    }
}
