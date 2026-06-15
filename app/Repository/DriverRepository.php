<?php

namespace App\Repository;

use App\Models\Driver;
use App\Models\Truck;
use Illuminate\Database\Eloquent\Builder;

class DriverRepository
{

    public function getDriversQuery()
    {
        return Driver::query();
    }
    public function getTotalDrivers()
    {
        return Driver::count();
    }

    public function getTotalAvalaibleDrivers()
    {
        return Driver::whereDoesntHave('drivers_trucks_history', function (Builder $query) {
            $query->where('end_date', null);
        })->count();
    }

    public function createDriver(array $data)
    {
        return Driver::create($data);
    }

    public function getByDriverId(int $id)
    {
        return Driver::find($id);
    }

    public function updateDriver(array $data)
    {
        Driver::where('id', $data['id'])->update($data);
    }

    public function deleteDriver(int $id)
    {
        Driver::where('id', $id)->delete();
    }

    public function getCurrentDriverTruck(int $id)
    {
        $truck_id = Driver::find($id)->drivers_trucks_history()->whereNull('end_date')->value('id_truck');
        return Truck::find($truck_id);
    }

    public function countDriverTruck(int $id)
    {
        return Driver::find($id)->drivers_trucks_history()->whereNotNull('end_date')->count();
    }

    public function driverLastAssignment(int $id)
    {
        return Driver::find($id)->drivers_trucks_history()->whereNotNull('end_date')->latest('end_date')->value('end_date');
    }

    public function historyAssigment(int $id)
    {
        return Driver::find($id)->drivers_trucks_history()->with('truck')->whereNotNull('end_date')->get()->sortByDesc('end_date');
    }

    public function checkDriverTruck(int $id){
        return Driver::find($id)->drivers_trucks_history()->whereNull('end_date')->exists();
    }

    public function availableDrivers(){
        return Driver::whereDoesntHave('drivers_trucks_history', function (Builder $query) {
            $query->whereNull('end_date');
        })->get(['id', 'name','age']);
    }
}
