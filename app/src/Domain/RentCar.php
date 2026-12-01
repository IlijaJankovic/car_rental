<?php

namespace App\Domain;

class RentCar
{
    private $id;
    private $car;
    private $customer;
    private $start;
    private $end;


    public function getCar(): Car
    {
        return $this->car;
    }


    public function setCar($car)
    {
        $this->car = $car;

        return $this;
    }

    public function getId(): int
    {
        return $this->id;
    }


    public function setId($id)
    {
        $this->id = $id;

        return $this;
    }
    public function getCustomer(): Customer
    {
        return $this->customer;
    }

    public function setCustomer($customer)
    {
        $this->customer = $customer;

        return $this;
    }

    public function getStart(): string
    {
        return $this->start;
    }

    public function setStart($start)
    {
        $this->start = $start;

        return $this;
    }

    public function getEnd(): string
    {
        return $this->end;
    }

    public function setEnd($end)
    {
        $this->end = $end;

        return $this;
    }
}
