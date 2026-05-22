<?php

namespace Database\Seeders;

use Domain\Driver\Models\Entities\Driver;
use Illuminate\Database\Seeder;

class DriverSeeder extends Seeder
{
    // Drivers spread around Riyadh city center (24.7136° N, 46.6753° E)
    private array $drivers = [
        ['name' => 'Ali Hassan',    'phone' => '+966501111001', 'latitude' => 24.7136, 'longitude' => 46.6753, 'is_available' => true],
        ['name' => 'Omar Khalid',   'phone' => '+966501111002', 'latitude' => 24.7250, 'longitude' => 46.6900, 'is_available' => true],
        ['name' => 'Fahad Nasser',  'phone' => '+966501111003', 'latitude' => 24.6980, 'longitude' => 46.6600, 'is_available' => true],
        ['name' => 'Salem Turki',   'phone' => '+966501111004', 'latitude' => 24.7400, 'longitude' => 46.7100, 'is_available' => true],
        ['name' => 'Majed Faisal',  'phone' => '+966501111005', 'latitude' => 24.6850, 'longitude' => 46.7200, 'is_available' => false],
        ['name' => 'Rami Abdullah', 'phone' => '+966501111006', 'latitude' => 24.7600, 'longitude' => 46.6400, 'is_available' => true],
        ['name' => 'Khaled Saeed',  'phone' => '+966501111007', 'latitude' => 24.7050, 'longitude' => 46.7350, 'is_available' => true],
        ['name' => 'Walid Hamza',   'phone' => '+966501111008', 'latitude' => 24.7300, 'longitude' => 46.6500, 'is_available' => false],
    ];

    public function run(): void
    {
        foreach ($this->drivers as $driver) {
            Driver::create($driver);
        }
    }
}
