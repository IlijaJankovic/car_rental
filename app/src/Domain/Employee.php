<?php

namespace App\Domain;

class Employee
{
    private $id;
    private $name;
    private $surname;
    private $date_of_birth;
    private $employed_since;
    private $user_id;

    public function getId()
    {
        return $this->id;
    }

    public function getName()
    {
        return $this->name;
    }

    public function getSurname()
    {
        return $this->surname;
    }

    public function getDateOfBirth()
    {
        return $this->date_of_birth;
    }

    public function getEmployedSince()
    {
        return $this->employed_since;
    }

    public function getUserId()
    {
        return $this->user_id;
    }
}
