<?php

namespace Database\Factories;

use App\Models\Driver;
use App\Models\Truck;
use Illuminate\Database\Eloquent\Factories\Factory;

class DriverTruckHistoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $startDate = $this->faker->dateTimeBetween('-2 years', '-2 months');
        $endDate = $this->faker->dateTimeBetween($startDate, '-1 month');

        return [
            'id_driver'  => Driver::inRandomOrder()->first()?->id ?? Driver::factory(),
            'id_truck'   => Truck::inRandomOrder()->first()?->id ?? Truck::factory(),
            'start_date' => $startDate,
            'end_date'   => $endDate,
        ];
    }

    public function active()
    {
        return $this->state(function (array $attributes) {
            return [
                'start_date' => $this->faker->dateTimeBetween('-25 days', 'now')->format('Y-m-d'),
                'end_date'   => null,
            ];
        });
    }
}
