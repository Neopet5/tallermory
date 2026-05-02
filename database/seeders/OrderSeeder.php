<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Order;
use App\Models\Customer;
use App\Models\User;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $customers = Customer::all();
        $users = User::all();

        $services = [
            ['desc' => 'Ajuste de anillo', 'min' => 150, 'max' => 400],
            ['desc' => 'Pulido y limpieza', 'min' => 100, 'max' => 300],
            ['desc' => 'Cambio de piedra', 'min' => 300, 'max' => 800],
            ['desc' => 'Soldadura', 'min' => 200, 'max' => 500],
            ['desc' => 'Hechura de anillo', 'min' => 800, 'max' => 2000],
        ];

        foreach (range(1, 15) as $i) {

            $items = [];

            // generar 1 a 3 items por orden
            foreach (range(1, rand(1, 3)) as $j) {
                $service = collect($services)->random();

                $items[] = [
                    'description' => $service['desc'],
                    'price' => rand($service['min'], $service['max'])
                ];
            }

            $total = collect($items)->sum('price');

            Order::create([
                'customer_id' => $customers->random()->id,
                'user_id' => $users->random()->id,
                'service_type' => collect(['reparacion', 'hechura'])->random(),
                'is_urgent' => rand(0,1),

                'items' => $items,
                'total' => $total,
                'advance' => rand(0, $total),

                'delivery_date' => now()->addDays(rand(1, 10)),
                'status' => collect([
                    'en_proceso',
                    'terminado',
                    'entregado'
                ])->random(),
            ]);
        }
    }
}
