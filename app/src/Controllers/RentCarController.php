<?php

namespace App\Controllers;

use App\Models\RentCarModel;
use App\Models\CarModel;
use App\Models\CustomerModel;
use App\Exceptions\NotFoundException;

class RentCarController extends AbstractController
{
    public function getByCustomer()
    {
        $properties = [];

        $model = new RentCarModel($this->db);
        $rents = $model->getByCustomerId($this->userId);
        $properties += ['rents' => $rents];
        return $this->render('showRentCar.twig', $properties);
    }

    public function rent()
    {
        $properties = [];

        if (!$this->request->getParams()->has("id")) {
            header("Location: /cars");
        }
        $carId = $this->request->getParams()->getNumber("id");
        $model = new CarModel($this->db);
        try {
            $car = $model->getById($carId);
        } catch (NotFoundException $e) {
            $errorController = new ErrorController($this->request);
            return $errorController->notFound();
        }
        $properties += ['car' => $car];
        if (!$this->request->isPost()) {
            return $this->render('rentCar.twig', $properties);
        }
        $params = $this->request->getParams();
        if (!$params->has('start') || $params->getString('start') == "") {
            $properties += ['errorMessage' => 'Enter  begin of rent.'];
            $this->log->warning("Customer (" . $this->userId . ") :No beginning of rent entered while renting car");
            return $this->render('rentCar.twig', $properties);
        }
        if (!$params->has('end') || $params->getString('end') == "") {
            $properties += ['errorMessage' => 'Enter  end of rent.'];
            $this->log->warning("Customer (" . $this->userId . ") :No end of rent entered while renting car");
            return $this->render('rentCar.twig', $properties);
        }


        $start = $params->getString('start');
        $end = $params->getString('end');


        $customerModel = new CustomerModel($this->db);
        $customer = $customerModel->getById($this->userId);

        $carModel = new CarModel($this->db);
        $car = $carModel->getById($carId);

        $rentCarModel = new RentCarModel($this->db);

        if ($customer->getCustomerPoints() < $car->getPointsRequired()) {
            $properties += ['errorMessage' => 'You dont have enough points.'];
            $this->log->warning("Customer (" . $this->userId . ") :Does not have ebough points while renting car");
            return $this->render('rentCar.twig', $properties);
        }

        $startDate = strtotime($start);
        $endDate = strtotime($end);

        if ($endDate < $startDate) {
            $properties += ['errorMessage' => 'End of rent cannot be before start of rent .'];
            $this->log->warning("Customer (" . $this->userId . ") :End of rent is before start of rent while renting car");
            return $this->render('rentCar.twig', $properties);
        }

        if ($startDate < strtotime('now')) {
            $properties += ['errorMessage' => 'You can only rent car in a future days '];
            $this->log->warning("Customer (" . $this->userId . ") :Start of rent is in a past while renting car");
            return $this->render('rentCar.twig', $properties);
        }
        $occupiedDates = [];
        for ($i = $startDate; $i <= $endDate; $i += 86400) {
            $date = date('Y-m-d', $i) . " ";
            $numberOfRents = $rentCarModel->getNumberOfRentsByDate($date);
            if ($car->getAmount() <= $numberOfRents) {
                $occupiedDates[] = $date;
            }
        }
        if (!empty($occupiedDates)) {

            $properties += ['errorMessage' => 'All vehicles are booked in the following days:'];
            $properties += ['dates' => $occupiedDates];
            $this->log->warning("Customer (" . $this->userId . ") :All vehicles are booked while renting car");
            return $this->render('rentCar.twig', $properties);
        }
        $rentCarModel->rentCar($this->userId, $carId, $start, $end);
        $this->log->info("Customer (" . $this->userId . ") :Vehicle successfully rented");
        header("Location: /myRents");
    }

    public function getUnpaid()
    {
        $properties = [];

        $model = new RentCarModel($this->db);
        $rents = $model->getUnpaid();
        $properties += ['rents' => $rents];
        return $this->render('unpaidRents.twig', $properties);
    }
}
