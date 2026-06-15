<?php

namespace Database\Factories;

use App\Models\Truck;
use Illuminate\Database\Eloquent\Factories\Factory;

class PoliceNumberHistoryFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        $no_police = $this->faker->unique()->regexify('(A|B|L|AG|AD|AE) 8[0-9]{3} [A-Z]{1,3}');

        return [
            'id_truck' => Truck::inRandomOrder()->first()->id ?? Truck::factory(),
            'old_no_police' => $no_police,
            'new_no_police' => $no_police,
            'changed_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ];
    }
}
