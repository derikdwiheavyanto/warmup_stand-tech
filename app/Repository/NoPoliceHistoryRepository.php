<?php

namespace App\Repository;


use App\Models\PoliceNumberHistory;

class NoPoliceHistoryRepository
{
    public function createHistoryNoPolice(int $id, string $old_no_police, string $new_no_police)
    {

        PoliceNumberHistory::create([
            'id_truck' => $id,
            'old_no_police' => $old_no_police,
            'new_no_police' => $new_no_police,
            'changed_at' => now(),
        ]);
    }
}
