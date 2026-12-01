<?php

namespace App\Domain;

class Payment
{
    private $employee;
    private $rentCar;
    private $totalPrice;

    public function getEmployee()
    {
        return $this->employee;
    }

    public function setEmployee($employee)
    {
        $this->employee = $employee;
    }

    public function getRentCar()
    {
        return $this->rentCar;
    }

    public function setRentCar($rentCar)
    {
        $this->rentCar = $rentCar;
    }

    public function getTotalPrice()
    {
        return $this->totalPrice;
    }

    public function setTotalPrice($totalPrice)
    {
        $this->totalPrice = $totalPrice;
    }
}
