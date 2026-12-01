<?php

namespace App\Controllers;

use App\Models\EmployeeModel;
use App\Models\CarModel;
use App\Models\CustomerModel;
use App\Models\RentCarModel;
use App\Models\RatingModel;

class DefaultController extends AbstractController
{
    public function home()
    {
        $properties = [];

        $customerModel = new CustomerModel($this->db);
        $numberOfCustomers = $customerModel->getNumberOfCustomers();

        $rentCarModel = new RentCarModel($this->db);
        $numberOfRents = $rentCarModel->getNumberOfRents();

        $carModel = new CarModel($this->db);
        $numberOfModels = $carModel->getNumberOfModels();
        $numberOfAvailableCars = $carModel->getNumberOfAvailableCars();

        $ratingModel = new RatingModel($this->db);
        $averageRating = $ratingModel->getAverageRating();
        $totalRates = $ratingModel->getTotalRates();

        $properties += [
            'numberOfCustomers' => $numberOfCustomers,
            'numberOfRents' => $numberOfRents,
            'numberOfModels' => $numberOfModels,
            'numberOfAvailableCars' => $numberOfAvailableCars,
            'averageRating' => $averageRating,
            'totalRates' => $totalRates
        ];

        return $this->render('home.twig', $properties);
    }
}
