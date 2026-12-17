<?php

namespace Database\Seeders;

use App\Enums\Fuel;
use App\Enums\Transmission;
use App\Models\Car;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => 'password123']
        );

        $economy = Category::create(['name' => 'Ekonomiskā']);
        $comfort = Category::create(['name' => 'Komforta']);
        $suv = Category::create(['name' => 'Apvidus']);
        $van = Category::create(['name' => 'Mikroautobuss']);

        $cars = [
            [$economy, 'Volkswagen', 'Polo', 2021, 5, Transmission::Manual, Fuel::Petrol, 25, 'Ekonomisks auto pilsētai.'],
            [$economy, 'Toyota', 'Yaris', 2022, 5, Transmission::Automatic, Fuel::Hybrid, 32, 'Hibrīds ar ļoti zemu patēriņu.'],
            [$comfort, 'Skoda', 'Octavia', 2020, 5, Transmission::Manual, Fuel::Diesel, 35, 'Plašs salons un liels bagāžnieks.'],
            [$comfort, 'Tesla', 'Model 3', 2023, 5, Transmission::Automatic, Fuel::Electric, 65, 'Elektroauto ar autopilotu.'],
            [$comfort, 'Volkswagen', 'Passat', 2021, 5, Transmission::Automatic, Fuel::Diesel, 45, 'Ērts gariem braucieniem.'],
            [$suv, 'Toyota', 'RAV4', 2022, 5, Transmission::Automatic, Fuel::Hybrid, 60, 'Pilnpiedziņas apvidus auto.'],
            [$suv, 'Nissan', 'Qashqai', 2021, 5, Transmission::Manual, Fuel::Petrol, 48, 'Kompakts krosoveris.'],
            [$van, 'Mercedes-Benz', 'Vito', 2020, 8, Transmission::Automatic, Fuel::Diesel, 85, 'Astoņvietīgs, piemērots grupām.'],
        ];

        foreach ($cars as [$category, $brand, $model, $year, $seats, $transmission, $fuel, $price, $description]) {
            Car::create([
                'category_id' => $category->id,
                'brand' => $brand,
                'model' => $model,
                'year' => $year,
                'seats' => $seats,
                'transmission' => $transmission,
                'fuel' => $fuel,
                'price_per_day' => $price,
                'is_available' => true,
                'description' => $description,
            ]);
        }
    }
}
