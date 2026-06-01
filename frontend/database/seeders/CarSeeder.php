<?php

namespace Database\Seeders;

use App\Models\Car;
use Illuminate\Database\Seeder;

class CarSeeder extends Seeder
{
    public function run()
    {
        $cars = [
            [
                'car_name' => 'Fortuner',
                'brand' => 'Toyota',
                'price' => 3500.00,
                'transmission' => 'Matic',
                'status' => 'available',
                'seats' => 7,
                'fuel_type' => 'Diesel',
                'description' => 'Spacious SUV perfect for family trips and adventures.',
            ],
            [
                'car_name' => 'Montero',
                'brand' => 'Mitsubishi',
                'price' => 3500.00,
                'transmission' => 'Matic',
                'status' => 'available',
                'seats' => 7,
                'fuel_type' => 'Diesel',
                'description' => 'Powerful SUV with excellent off-road capabilities.',
            ],
            [
                'car_name' => 'Wigo',
                'brand' => 'Toyota',
                'price' => 1500.00,
                'transmission' => 'Matic',
                'status' => 'available',
                'seats' => 5,
                'fuel_type' => 'Gasoline',
                'description' => 'Compact and economical city car.',
            ],
            [
                'car_name' => 'Vios',
                'brand' => 'Toyota',
                'price' => 1800.00,
                'transmission' => 'Matic',
                'status' => 'available',
                'seats' => 5,
                'fuel_type' => 'Gasoline',
                'description' => 'Reliable sedan perfect for business and city driving.',
            ],
            [
                'car_name' => 'Innova',
                'brand' => 'Toyota',
                'price' => 2800.00,
                'transmission' => 'Matic',
                'status' => 'available',
                'seats' => 7,
                'fuel_type' => 'Diesel',
                'description' => 'Versatile MPV great for families and groups.',
            ],
            [
                'car_name' => 'Expander',
                'brand' => 'Mitsubishi',
                'price' => 2500.00,
                'transmission' => 'Matic',
                'status' => 'available',
                'seats' => 7,
                'fuel_type' => 'Gasoline',
                'description' => 'Modern MPV with spacious interior.',
            ],
            [
                'car_name' => 'Rush',
                'brand' => 'Toyota',
                'price' => 2500.00,
                'transmission' => 'Matic',
                'status' => 'available',
                'seats' => 7,
                'fuel_type' => 'Gasoline',
                'description' => 'Stylish crossover SUV.',
            ],
            [
                'car_name' => 'Avanza',
                'brand' => 'Toyota',
                'price' => 2500.00,
                'transmission' => 'Matic',
                'status' => 'available',
                'seats' => 7,
                'fuel_type' => 'Gasoline',
                'description' => 'Affordable MPV with great fuel efficiency.',
            ],
            [
                'car_name' => 'Raize',
                'brand' => 'Toyota',
                'price' => 2200.00,
                'transmission' => 'Matic',
                'status' => 'available',
                'seats' => 5,
                'fuel_type' => 'Gasoline',
                'description' => 'Compact SUV with modern design.',
            ],
            [
                'car_name' => 'Van',
                'brand' => 'Toyota',
                'price' => 3800.00,
                'transmission' => 'Manual',
                'status' => 'available',
                'seats' => 10,
                'fuel_type' => 'Diesel',
                'description' => 'Large van perfect for group tours and transfers.',
            ],
            [
                'car_name' => 'Van Premium',
                'brand' => 'Toyota',
                'price' => 4500.00,
                'transmission' => 'Matic',
                'status' => 'available',
                'seats' => 10,
                'fuel_type' => 'Diesel',
                'description' => 'Premium automatic van for luxury group travel.',
            ],
        ];

        foreach ($cars as $car) {
            Car::create($car);
        }
    }
}
