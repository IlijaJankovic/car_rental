<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use App\Models\RentCarModel;

class PaymentController extends AbstractController
{
    public function makePayment()
    {
        $properties = [];


        if ($this->request->isPost()) {
            $params = $this->request->getParams();
            $totalPrice = $params->getNumber('totalPrice');
            $rentCarId = $params->getNumber('rentCarId');
            $days = $params->getNumber('days');
            $model = new PaymentModel($this->db);
            $model->makePayment($totalPrice, $this->userId, $rentCarId, $days, $this->userId);
            header("Location: /unpaidRents");
        }

        if (!$this->request->getParams()->has("id")) {
            header("Location: /unpaidRents");
        }

        $rentId = $this->request->getParams()->getNumber("id");
        $model = new RentCarModel($this->db);
        $rent = $model->getById($rentId);
        $properties += ['rent' => $rent];

        $start = strtotime($rent->getStart());
        $end = strtotime($rent->getEnd());
        $days = round(($end - $start) / (60 * 60 * 24)) + 1;

        $customer = $rent->getCustomer();

        $points = $customer->getCustomerPoints();

        $discount = 0;

        if ($points >= 50) {
            $discount = 0.2;
        } else if ($points >= 30) {
            $discount = 0.15;
        } else if ($points >= 10) {
            $discount = 0.1;
        }

        $price = $rent->getCar()->getPricePerDay();
        $price -= $price * $discount;
        $totalPrice = $price * $days;
        $properties += ['totalPrice' => $totalPrice];
        $properties += ['days' => $days];
        if (!$this->request->isPost()) {
            return $this->render('makePayment.twig', $properties);
        }

        $this->log->info("EMPLOYEE (" . $this->userId . ") :Payment successfully executed");
    }
}
