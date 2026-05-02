<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Customer;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Usuarios aleatorios
        User::factory()->count(6)->create();

        // Admin
        User::factory()->create([
            'name' => 'User',
            'email' => 'admin@example.com',
            'role' => 'administrador',
            'nombre' => 'Juan',
            'password' => Hash::make('123456789'),
        ]);


        Customer::factory()->count(100)->create();

        // Orders
        $this->call([
            OrderSeeder::class,
        ]);
    }
}