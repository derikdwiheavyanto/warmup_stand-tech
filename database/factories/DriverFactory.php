<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class DriverFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {

        $name = $this->faker->name();
        $age = $this->faker->numberBetween(18, 65);
        $address = $this->faker->address();
        $phone = $this->faker->unique()->phoneNumber();

        return [
            'name' => $name,
            'age' => $age,
            'address' => $address,
            'phone' => $phone
        ];
    }
}
