<?php

namespace Database\Seeders;

use App\Models\PoliceNumberHistory;
use Illuminate\Database\Seeder;

class PoliceNumberHistorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        PoliceNumberHistory::factory()->count(4000)->create();
    }
}
