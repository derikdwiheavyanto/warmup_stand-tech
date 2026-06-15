<?php

namespace App\Http\Controllers;

use App\Service\DriverService;
use App\Service\TruckService;
use Exception;
use Illuminate\Http\Request;

class TruckController extends Controller
{

    protected TruckService $truck_service;
    protected DriverService $driver_service;


    public function __construct(TruckService $truck_service, DriverService $driver_service)
    {
        $this->truck_service = $truck_service;
        $this->driver_service = $driver_service;
    }

    public function index()
    {

        return view('pages.truck.index');
    }

    public function getData()
    {
        return $this->truck_service->getTruckDataTable();
    }

    public function create()
    {
        return view('pages.truck.create');
    }
    public function store(Request $request)
    {
        $truck_input = $request->validate([
            'merk' => 'required|string',
            'no_police' => 'required|string',
            'color' => 'required|string',
        ]);

        $this->truck_service->createTruck($truck_input);

        return redirect()->route('truck.index')->with('success', 'Driver created successfully.');
    }

    public function edit(int $id)
    {
        $truck = $this->truck_service->getTruckById($id);

        return view('pages.truck.edit', compact('truck'));
    }

    public function update(Request $request, int $id)
    {
        $truck_input = $request->validate([
            'merk' => 'required|string',
            'no_police' => 'required|string|unique:trucks,no_police,' . $id,
            'color' => 'required|string',
        ]);
        try {
            $truck_input['id'] = $id;

            $this->truck_service->updateTruck($truck_input);

            return redirect()->route('truck.show', $id)->with('success', 'Truck updated successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to update truck : ' . $th->getMessage());
        }
    }

    public function show(int $id)
    {
        $truck = $this->truck_service->getTruckById($id);
        $truck_summary = $this->truck_service->truckSummary($id);
        $truck_assignment_history = $this->truck_service->getHistoryAssignment($id);
        $truck_history_no_police = $this->truck_service->getHistoryNoPolice($id);

        $available_drivers = $this->driver_service->getAvailableDrivers();

        return view('pages.truck.show', compact(
            'truck',
            'truck_summary',
            'truck_assignment_history',
            'truck_history_no_police',
            'available_drivers'
        ));
    }

    public function assignDriver(Request $request,int $id)
    {
        $request->validate([
            'id_driver' => 'required|integer'
        ]);

        try {
            $this->truck_service->assignDriver($id, $request->id_driver);
            return redirect()->back()->with('success', 'Pengemudi berhasil ditugaskan ke truk ini.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal menugaskan pengemudi: ' . $e->getMessage());
        }
    }

    public function releaseDriver(int $id)
    {
        try {
            $this->truck_service->releaseDriver($id);
            return redirect()->back()->with('success', 'Pengemudi berhasil dilepas dari tugas.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Gagal melepas pengemudi: ' . $e->getMessage());
        }
    }

    public function destroy(int $id)
    {
        try {
            $this->truck_service->deleteTruck($id);
            return redirect()->back()->with('success', 'Driver deleted successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to delete driver : ' . $th->getMessage());
        }
    }
}
