<?php

namespace App\Repository;

use App\Models\Driver;
use App\Models\PoliceNumberHistory;
use App\Models\Truck;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Date;

class TruckRepository
{

    public function getTruckQuery()
    {
        return Truck::query();
    }
    public function getTotalTrucks()
    {
        return Truck::count();
    }

    public function getTotalIdleTruck()
    {
        return Truck::whereDoesntHave('drivers_trucks_history', function (Builder $query) {
            $query->where('end_date', null);
        })->count();
    }

    public function createTruck(array $data)
    {
        Truck::create($data);
    }

    public function getTruckById(int $id)
    {
        return Truck::find($id);
    }

    public function updateTruck(array $data)
    {
        Truck::where('id', $data['id'])->update($data);
    }

    public function deleteTruck(int $id)
    {
        Truck::where('id', $id)->delete();
    }

    public function getCurrentDriver(int $id)
    {
        $id_driver = Truck::find($id)->drivers_trucks_history()->whereNull('end_date')->value('id_driver');

        return Driver::find($id_driver);
    }

    public function totalAssigment(int $id): int
    {
        return Truck::find($id)->drivers_trucks_history()->whereNotNull('end_date')->count();
    }

    public function getLastAssigment(int $id)
    {
        return Truck::find($id)->drivers_trucks_history()->whereNotNull('end_date')->latest('end_date')->value('end_date');
    }

    public function getHistoryAsignment(int $id)
    {
        return Truck::find($id)->drivers_trucks_history()->with('driver')->whereNotNull('end_date')->get()->sortByDesc('end_date');
    }

    public function getHistoryNoPolice(int $id){
        return Truck::find($id)->no_police_history()->get()->sortByDesc('changed_at');
    }
}
