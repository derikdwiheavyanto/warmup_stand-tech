<?php

namespace App\Repository;

use App\Models\Driver;
use App\Models\DriverTruckHistory;
use App\Models\PoliceNumberHistory;
use Illuminate\Database\Eloquent\Builder;

class DriverTruckHistoryRepository
{

    public function assignDriverToTruck(int $truckId, int $driverId)
    {
        return DriverTruckHistory::create([
            'id_truck'   => $truckId,
            'id_driver'  => $driverId,
            'start_date' => now()->format('Y-m-d H:i:s'),
            'end_date'   => null,
        ]);
    }

    public function releaseDriverFromTruck(int $truckId)
    {
        return DriverTruckHistory::where('id_truck', $truckId)
            ->whereNull('end_date')
            ->update([
                'end_date' => now()->format('Y-m-d H:i:s'),
            ]);
    }
}
