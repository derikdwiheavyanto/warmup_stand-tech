<?php

namespace App\Http\Controllers;

use App\Service\DriverService;
use App\Service\DriverTruckHistoryService;
use App\Service\TruckService;
use Illuminate\Http\Request;

class DriversController extends Controller
{

    protected DriverService $driver_service;
    protected TruckService $truck_service;

    protected DriverTruckHistoryService $truck_history_service;

    public function __construct(DriverService $driver_service, TruckService $truck_service, DriverTruckHistoryService $truck_history_service)
    {
        $this->driver_service = $driver_service;
        $this->truck_service = $truck_service;
        $this->truck_history_service = $truck_history_service;
    }

    public function index()
    {

        return view('pages.drivers.index');
    }

    public function getData()
    {
        return $this->driver_service->getDriversDataTable();
    }

    public function create()
    {
        return view('pages.drivers.create');
    }
    public function store(Request $request)
    {
        $driver_data = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|numeric',
            'address' => 'required|string',
            'phone' => 'required|string|unique:drivers,phone'
        ]);

        $this->driver_service->createDriver($driver_data);

        return redirect()->route('driver.index')->with('success', 'Driver created successfully.');
    }

    public function edit(int $id)
    {
        $driver = $this->driver_service->getDriverById($id);

        return view('pages.drivers.edit', compact('driver'));
    }

    public function update(Request $request, int $id)
    {
        $driver_data = $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|numeric',
            'address' => 'required|string',
            'phone' => 'required|string|unique:drivers,phone'
        ]);
        try {

            $driver_data['id'] = $id;

            $this->driver_service->updateDriver($driver_data);

            return redirect()->route('driver.index')->with('success', 'Driver updated successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to update driver : ' . $th->getMessage());
        }
    }

    public function show(int $id)
    {
        $driver = $this->driver_service->getDriverById($id);
        $driver_summary = $this->driver_service->driverSummary($id);
        // dd($driver_summary);
        $driver_assignment_history = $this->driver_service->getHistoryAssignment($id);
        
        return view('pages.drivers.show', compact('driver','driver_summary','driver_assignment_history'));
    }

    public function destroy(int $id)
    {
        try {
            $this->driver_service->deleteDriver($id);
            return redirect()->back()->with('success', 'Driver deleted successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to delete driver : ' . $th->getMessage());
        }
    }
}
