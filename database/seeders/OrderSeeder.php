<?php

namespace Database\Seeders;

use Domain\Order\Models\Entities\Order;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $orders = [
            [
                'customer_name'         => 'Ahmad Al-Rashid',
                'pickup_latitude'       => 24.7200,
                'pickup_longitude'      => 46.6800,
                'destination_latitude'  => 24.7500,
                'destination_longitude' => 46.7100,
                'status'                => 'pending',
            ],
            [
                'customer_name'         => 'Sara Al-Otaibi',
                'pickup_latitude'       => 24.6950,
                'pickup_longitude'      => 46.6650,
                'destination_latitude'  => 24.7100,
                'destination_longitude' => 46.6900,
                'status'                => 'pending',
            ],
            [
                'customer_name'         => 'Nora Al-Qahtani',
                'pickup_latitude'       => 24.7350,
                'pickup_longitude'      => 46.7050,
                'destination_latitude'  => 24.7600,
                'destination_longitude' => 46.6800,
                'status'                => 'pending',
            ],
            [
                'customer_name'         => 'Turki Al-Shammari',
                'pickup_latitude'       => 24.7050,
                'pickup_longitude'      => 46.6700,
                'destination_latitude'  => 24.6800,
                'destination_longitude' => 46.7000,
                'status'                => 'assigned',
                'driver_id'             => 2,
                'assigned_at'           => now()->subMinutes(10),
            ],
            [
                'customer_name'         => 'Hessa Al-Dossari',
                'pickup_latitude'       => 24.7500,
                'pickup_longitude'      => 46.6950,
                'destination_latitude'  => 24.7200,
                'destination_longitude' => 46.7300,
                'status'                => 'in_progress',
                'driver_id'             => 3,
                'assigned_at'           => now()->subMinutes(25),
            ],
            [
                'customer_name'         => 'Faris Al-Harbi',
                'pickup_latitude'       => 24.6800,
                'pickup_longitude'      => 46.7150,
                'destination_latitude'  => 24.7400,
                'destination_longitude' => 46.6600,
                'status'                => 'completed',
                'driver_id'             => 1,
                'assigned_at'           => now()->subHours(2),
            ],
        ];

        foreach ($orders as $order) {
            Order::create($order);
        }
    }
}
