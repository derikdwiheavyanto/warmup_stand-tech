<?php

namespace App\Service;

use App\Repository\DriverRepository;

class DriverTruckHistoryService
{

    protected DriverRepository $driverRepository;

    public function __construct(DriverRepository $driverRepository)
    {
        $this->driverRepository = $driverRepository;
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

    
}
