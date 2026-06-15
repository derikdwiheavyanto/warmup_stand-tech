<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TruckFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        $uniqueId = substr(uniqid(), 7, 5);

        $code_truck = 'TRK-' . strtoupper($uniqueId);
        $no_police = $this->faker->unique()->regexify('(A|B|L|AG|AD|AE) 8[0-9]{3} [A-Z]{1,3}');
        $merk = $this->faker->randomElement(['Hino', 'Isuzu', 'Mitsubishi', 'Fuso', 'Mercedes-Benz']);
        $color = $this->faker->randomElement(['Merah', 'Biru', 'Hijau', 'Kuning', 'Hitam', 'Putih']);

        return [
            'code_truck' => $code_truck,
            'no_police' => $no_police,
            'merk' => $merk,
            'color' => $color,
        ];
    }
}
