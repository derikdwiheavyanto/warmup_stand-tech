<?php

namespace App\Service;

use App\Repository\DriverRepository;
use Yajra\DataTables\DataTables;

class DriverService
{

    protected DriverRepository $driverRepository;

    public function __construct(DriverRepository $driverRepository)
    {
        $this->driverRepository = $driverRepository;
    }

    public function getTotalDrivers()
    {
        return $this->driverRepository->getTotalDrivers();
    }

    public function getTotalAvalaibleDrivers()
    {
        return $this->driverRepository->getTotalAvalaibleDrivers();
    }

    public function getDriversDataTable()
    {
        $query = $this->driverRepository->getDriversQuery();

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('action', function ($row) {
                return '
                    <a href="' . route('driver.show', $row->id) . '" class="btn btn-sm btn-info text-white"><i class="bi bi-eye"></i></a>
                    <button data-url="' . route('driver.destroy', $row->id) . '" class="btn btn-sm btn-danger btn-delete"><i class="bi bi-trash"></i></button>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    public function createDriver(array $data)
    {

        return $this->driverRepository->createDriver($data);
    }

    public function getDriverById(int $id)
    {
        return $this->driverRepository->getByDriverId($id);
    }

    public function updateDriver(array $data)
    {
        return $this->driverRepository->updateDriver($data);
    }
    public function deleteDriver(int $id)
    {
        return $this->driverRepository->deleteDriver($id);
    }

    public function driverSummary(int $id)
    {
        $current_truck = $this->driverRepository->getCurrentDriverTruck($id);
        $total_assignment = $this->driverRepository->countDriverTruck($id);
        $last_assignment = $this->driverRepository->driverLastAssignment($id);

        return [
            'current_truck' => $current_truck,
            'total_assignment' => $total_assignment,
            'last_assignment' => $last_assignment
        ];
    }

    public function getHistoryAssignment(int $id)
    {
        return $this->driverRepository->historyAssigment($id);
    }

    public function getAvailableDrivers()
    {
        return $this->driverRepository->availableDrivers();
    }
}
