<?php

namespace Database\Seeders;

use App\Models\DriverTruckHistory;
use Illuminate\Database\Seeder;

class DriverTruckHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {


        DriverTruckHistory::factory()->count(3555)->create();

        for ($i = 1; $i <= 445; $i++) {
            DriverTruckHistory::factory()->active()->create([
                'id_driver' => $i,
                'id_truck'  => $i,
            ]);
        }

        $this->command->info('Proses seeding berbasis full-factory selesai sukses!');
    }
}
