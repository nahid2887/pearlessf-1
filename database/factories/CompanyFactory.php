<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class CompanyFactory extends Factory
{
    protected $model = Company::class;

    public function definition(): array
    {
        return [
            'name' => fake()->company(),
            'house' => fake()->buildingNumber() . ', ' . fake()->streetName(),
            'city' => fake()->city(),
            'zip_code' => fake()->postcode(),
            'contact_primary' => fake()->phoneNumber(),
            'contact_alternative' => fake()->optional()->phoneNumber(),
            'email_primary' => fake()->companyEmail(),
            'email_alternative' => fake()->optional()->companyEmail(),
            'logo' => null, // You can add random logos later
            'created_at' => fake()->dateTimeBetween('-2 years', 'now'),
            'updated_at' => fake()->dateTimeBetween('-1 year', 'now'),
        ];
    }

    public function run(): void
    {
        $this->call([
            CompanySeeder::class,
            OrderSeeder::class,
            TaskSeeder::class,
        ]);
    }
}
