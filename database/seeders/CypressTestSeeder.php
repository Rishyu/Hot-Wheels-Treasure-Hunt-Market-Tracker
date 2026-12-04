<?php

namespace Database\Seeders;

use App\Models\ApprovedPrice;
use App\Models\Car;
use App\Models\PriceSubmission;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CypressTestSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Cypress Collector Account
        |--------------------------------------------------------------------------
        */

        $user = User::updateOrCreate(
            [
                'email' => 'cypress@example.com',
            ],
            [
                'name' => 'Cypress Collector',
                'username' => 'cypresscollector',
                'password' => Hash::make('password'),
                'role' => 'collector',
                'email_verified_at' => now(),
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | Existing Favorite Car
        |--------------------------------------------------------------------------
        */

        $favoriteCar = Car::updateOrCreate(
            [
                'model_name' => 'Mazda 787B',
            ],
            [
                'series_name' => 'Factory Fresh',
                'release_year' => 2020,
                'category' => 'TH',
                'description' => 'Cypress favorite test car.',
                'image' => null,
            ]
        );

        $user->favorites()->syncWithoutDetaching([
            $favoriteCar->id,
        ]);


        /*
        |--------------------------------------------------------------------------
        | Advanced Search / Filter / Sort Test Cars
        |--------------------------------------------------------------------------
        |
        | Alpha = oldest + cheapest + TH
        | Beta  = middle year + middle price + STH
        | Gamma = newest + most expensive + STH
        |
        */

        $cars = [
            [
                'model_name' => 'Cypress Alpha',
                'series_name' => 'Cypress Filter Series',
                'release_year' => 2020,
                'category' => 'TH',
                'price' => 10.00,
            ],

            [
                'model_name' => 'Cypress Beta',
                'series_name' => 'Cypress Filter Series',
                'release_year' => 2024,
                'category' => 'STH',
                'price' => 50.00,
            ],

            [
                'model_name' => 'Cypress Gamma',
                'series_name' => 'Cypress Filter Series',
                'release_year' => 2026,
                'category' => 'STH',
                'price' => 100.00,
            ],
        ];


        foreach ($cars as $data) {

            /*
            |--------------------------------------------------------------------------
            | Create / Update Car
            |--------------------------------------------------------------------------
            */

            $car = Car::updateOrCreate(
                [
                    'model_name' => $data['model_name'],
                ],
                [
                    'series_name' => $data['series_name'],
                    'release_year' => $data['release_year'],
                    'category' => $data['category'],
                    'description' =>
                        'Car created for Cypress advanced filter testing.',
                    'image' => null,
                ]
            );


            /*
            |--------------------------------------------------------------------------
            | Create Approved Price Submission
            |--------------------------------------------------------------------------
            */

            $submission = PriceSubmission::updateOrCreate(
                [
                    'car_id' => $car->id,
                    'price' => $data['price'],
                    'submission_date' => '2026-12-01',
                ],
                [
                    'user_id' => $user->id,
                    'currency' => 'CAD',
                    'source_type' => 'curated',
                    'status' => 'Approved',
                ]
            );


            /*
            |--------------------------------------------------------------------------
            | Create Approved Price
            |--------------------------------------------------------------------------
            */

            ApprovedPrice::updateOrCreate(
                [
                    'price_submission_id' => $submission->id,
                ],
                [
                    'car_id' => $car->id,
                    'price' => $data['price'],
                    'currency' => 'CAD',
                    'approved_at' => now(),
                ]
            );
        }
    }
}