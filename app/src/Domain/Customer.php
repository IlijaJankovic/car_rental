<?php

namespace App\Domain;

class Customer
{
    private $id;
    private $name;
    private $surname;
    private $date_of_birth;
    private $customer_points;
    private $user_id;

    public function getId(): int
    {
        return $this->id;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getSurname(): string
    {
        return $this->surname;
    }
    public function getdateOfBirth(): string
    {
        return $this->date_of_birth;
    }
    public function getCustomerPoints(): int
    {
        return $this->customer_points;
    }
    public function getUserId(): int
    {
        return $this->user_id;
    }
}
