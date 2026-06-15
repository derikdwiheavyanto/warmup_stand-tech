<?php

namespace App\Http\Controllers;

use App\Service\DriverService;
use App\Service\TruckService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{

    protected DriverService $driver_service;
    protected TruckService $truck_service;

    public function __construct(DriverService $driver_service, TruckService $truck_service)
    {
        $this->driver_service = $driver_service;
        $this->truck_service = $truck_service;
    }

    public function index()
    {

        $total_drivers = $this->driver_service->getTotalDrivers();
        $total_trucks = $this->truck_service->getTotalTrucks();
        $total_available_drivers = $this->driver_service->getTotalAvalaibleDrivers();
        $total_idle_trucks = $this->truck_service->getTotalIdleTruck();

        return view('pages.dashboard.index', compact(
            'total_drivers',
            'total_trucks',
            'total_available_drivers',
            'total_idle_trucks'
        ));
    }
}
