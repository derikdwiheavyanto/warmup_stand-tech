<?php

namespace App\Service;

use App\Repository\DriverRepository;
use App\Repository\DriverTruckHistoryRepository;
use App\Repository\NoPoliceHistoryRepository;
use App\Repository\TruckRepository;
use Yajra\DataTables\Facades\DataTables;

class TruckService
{

    protected TruckRepository $truckRepository;
    protected DriverRepository $driverRepository;
    protected DriverTruckHistoryRepository $driverTruckHistoryRepository;
    protected NoPoliceHistoryRepository $noPoliceHistoryRepository;

    public function __construct(TruckRepository $truckRepository, DriverRepository $driverRepository, DriverTruckHistoryRepository $driverTruckHistoryRepository, NoPoliceHistoryRepository $noPoliceHistoryRepository)
    {
        $this->truckRepository = $truckRepository;
        $this->driverRepository = $driverRepository;
        $this->driverTruckHistoryRepository = $driverTruckHistoryRepository;
        $this->noPoliceHistoryRepository = $noPoliceHistoryRepository;
    }

    public function getTotalTrucks()
    {
        return $this->truckRepository->getTotalTrucks();
    }

    public function getTotalIdleTruck()
    {
        return $this->truckRepository->getTotalIdleTruck();
    }

    public function getTruckDataTable()
    {
        $query = $this->truckRepository->getTruckQuery();

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn("status", function ($row) {

                if ($row->drivers_trucks_history->whereNull('end_date')->isNotEmpty()) {
                    return '<span class="badge bg-success">Beroperasi</span>';
                }
                return '<span class="badge bg-secondary">Tersedia (Idle)</span>';
            })
            ->addColumn("action", function ($row) {
                return '
                <a href="' . route('truck.show', $row->id) . '" class="btn btn-sm btn-info text-white"><i class="bi bi-eye"></i></a>
                <button data-url="' . route('truck.destroy', $row->id) . '" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></button>
            ';
            })
            ->filterColumn('status', function ($query, $keyword) {
                $keyword = strtolower($keyword);
                if (\Illuminate\Support\Str::contains('beroperasi', $keyword)) {
                    $query->whereHas('drivers_trucks_history', function ($q) {
                        $q->whereNull('end_date');
                    });
                } else if (\Illuminate\Support\Str::contains('idle', $keyword) | \Illuminate\Support\Str::contains('tersedia', $keyword)) {
                    $query->whereDoesntHave('drivers_trucks_history', function ($q) {
                        $q->whereNull('end_date');
                    });
                }
            })
            ->rawColumns(['status', 'action'])
            ->make(true);
    }

    public function createTruck(array $data)
    {
        $uniqueId = substr(uniqid(), 7, 5);

        $code_truck = 'TRK-' . strtoupper($uniqueId);

        $data['code_truck'] = $code_truck;

        $this->truckRepository->createTruck($data);
    }

    public function getTruckById(int $id)
    {
        return $this->truckRepository->getTruckById($id);
    }

    public function updateTruck(array $data)
    {
        $id = $data['id'];
        $truck = $this->truckRepository->getTruckById($id);

        $old_no_police = $truck->no_police;
        $new_no_police = $data['no_police'];
        $isNoPoliceChange = $old_no_police != $new_no_police;

        if ($isNoPoliceChange) {
            $this->noPoliceHistoryRepository->createHistoryNoPolice($id, $old_no_police, $new_no_police);
        }

        $this->truckRepository->updateTruck($data);
    }

    public function deleteTruck(int $id)
    {
        $this->truckRepository->deleteTruck($id);
    }

    public function truckSummary(int $id)
    {
        $current_driver = $this->truckRepository->getCurrentDriver($id);
        $total_assignment = $this->truckRepository->totalAssigment($id);
        $last_assignment = $this->truckRepository->getLastAssigment($id);

        return [
            'current_driver' => $current_driver,
            'total_assignment' => $total_assignment,
            'last_assignment' => $last_assignment
        ];
    }

    public function getHistoryAssignment(int $id)
    {
        return $this->truckRepository->getHistoryAsignment($id);
    }

    public function getHistoryNoPolice(int $id)
    {
        return $this->truckRepository->getHistoryNoPolice($id);
    }


    public function assignDriver(int $truck_id, int $driver_id)
    {
        $isDriverBussy = $this->driverRepository->checkDriverTruck($driver_id);

        if ($isDriverBussy) {
            throw new \Exception("Pengemudi sedang ditugaskan ke kendaraan lain.");
        }

        $this->driverTruckHistoryRepository->assignDriverToTruck($truck_id, $driver_id);
    }

    public function releaseDriver(int $truckId)
    {
        return $this->driverTruckHistoryRepository->releaseDriverFromTruck($truckId);
    }
}
